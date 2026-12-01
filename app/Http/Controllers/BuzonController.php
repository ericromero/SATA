<?php

namespace App\Http\Controllers;

use App\Mail\NotificacionBuzonMail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class BuzonController extends Controller
{
    private function esProfesor(): bool
    {
        $user = Auth::user();
        return $user && $user->email === 'admin@sata.com';
    }

    private function registrarNotificacion($userId, string $metodo = 'chat'): void
    {
        if (!Schema::hasTable('notification_deliveries')) {
            return;
        }

        $ahora = now();
        DB::table('notification_deliveries')->insert([
            'delivery_method' => $metodo,
            'scheduledd_for'  => $ahora,
            'sent_at'         => $ahora,
            'Status'          => false,
            'User_id'         => $userId,
            'created_at'      => $ahora,
            'updated_at'      => $ahora,
        ]);
    }

    private function enviarCorreoNotificacion(
        $destinatarioId,
        string $remitenteNombre,
        string $tipo,
        string $titulo,
        string $cuerpo,
        string $urlDestino
    ): void {
        $destinatario = DB::table('users')->where('id', $destinatarioId)->first();
        if (!$destinatario || empty($destinatario->email)) {
            return;
        }

        $enviado = false;
        try {
            Mail::to($destinatario->email)->send(new NotificacionBuzonMail(
                $destinatario->name ?? 'Usuario',
                $remitenteNombre,
                $tipo,
                $titulo,
                $cuerpo,
                $urlDestino
            ));
            $enviado = true;
        } catch (\Throwable $e) {
            Log::error('Error enviando correo de Buzón SATA: ' . $e->getMessage());
        }

        if (Schema::hasTable('notification_deliveries')) {
            $ahora = now();
            DB::table('notification_deliveries')->insert([
                'delivery_method' => 'email',
                'scheduledd_for'  => $ahora,
                'sent_at'         => $enviado ? $ahora : null,
                'Status'          => $enviado,
                'User_id'         => $destinatarioId,
                'created_at'      => $ahora,
                'updated_at'      => $ahora,
            ]);
        }
    }

    private function marcarNotificacionesChatLeidas($userId, int $cantidad): void
    {
        if ($cantidad <= 0 || !Schema::hasTable('notification_deliveries')) {
            return;
        }

        $ids = DB::table('notification_deliveries')
            ->where('User_id', $userId)
            ->where('delivery_method', 'chat')
            ->where('Status', false)
            ->orderBy('Id_notification')
            ->limit($cantidad)
            ->pluck('Id_notification');

        if ($ids->isNotEmpty()) {
            DB::table('notification_deliveries')
                ->whereIn('Id_notification', $ids)
                ->update(['Status' => true, 'updated_at' => now()]);
        }
    }

    // =========================================================================
    // SECCIÓN PROFESOR
    // =========================================================================

    public function index()
    {
        if (!$this->esProfesor()) {
            return redirect()->route('buzon.alumno.index');
        }

        $mensajes = Schema::hasTable('messages') ? DB::table('messages')->orderByDesc('Id_message')->get() : collect();
        $avisos = Schema::hasTable('ads') ? DB::table('ads')->orderByDesc('Id_ads')->get() : collect();
        $usuarios = DB::table('users')->pluck('name', 'id');
        $grupos = DB::table('groups')->get()->keyBy('id');
        $adGroups = Schema::hasTable('ad_group') ? DB::table('ad_group')->get()->groupBy('Id_ads') : collect();

        return view('buzon.index', compact('mensajes', 'avisos', 'usuarios', 'grupos', 'adGroups'));
    }

    public function crearMensaje(Request $request)
    {
        if (!$this->esProfesor()) {
            return redirect()->route('buzon.alumno.chats', $request->query());
        }

        $yo = Auth::id();
        $alumnos = DB::table('users')->where('id', '!=', $yo)->orderBy('name')->get();
        $modoMasivo = $request->boolean('masivo');
        $alumnoSeleccionado = $modoMasivo ? null : $request->query('user_id');
        $mensajesChat = collect();
        $alumnoActual = null;

        if ($alumnoSeleccionado) {
            $alumnoActual = DB::table('users')->where('id', $alumnoSeleccionado)->first();

            // Marcar como leídos SOLO los mensajes que este alumno me envió
            $cantidadLeidos = DB::table('messages')
                ->where('sender_id', $alumnoSeleccionado)
                ->where('User_id', $yo)
                ->where('IsRead', false)
                ->update(['IsRead' => true, 'Message_Status' => 2]);

            $this->marcarNotificacionesChatLeidas($yo, $cantidadLeidos);

            $mensajesChat = DB::table('messages')
                ->leftJoin('message_policies', 'messages.Id_message', '=', 'message_policies.Id_message')
                ->where(function ($query) use ($yo, $alumnoSeleccionado) {
                    $query->where(function ($q) use ($yo, $alumnoSeleccionado) {
                        $q->where('messages.sender_id', $yo)
                          ->where('messages.User_id', $alumnoSeleccionado);
                    })->orWhere(function ($q) use ($yo, $alumnoSeleccionado) {
                        $q->where('messages.sender_id', $alumnoSeleccionado)
                          ->where('messages.User_id', $yo);
                    });
                })
                ->select(
                    'messages.*',
                    'message_policies.edit_window_minutes',
                    'message_policies.delete_window_minutes',
                    'message_policies.Status as policy_status'
                )
                ->orderBy('messages.created_at', 'asc')
                ->get()
                ->map(function ($msg) use ($yo) {
                    $esMio = ((int) $msg->sender_id === (int) $yo);
                    $limiteEdicion = $msg->edit_window_minutes
                        ? Carbon::parse($msg->edit_window_minutes)
                        : Carbon::parse($msg->created_at)->addMinutes(2);
                    $limiteEliminacion = $msg->delete_window_minutes
                        ? Carbon::parse($msg->delete_window_minutes)
                        : Carbon::parse($msg->created_at)->addMinutes(2);
                    $activa = $msg->policy_status === null ? true : (bool) $msg->policy_status;

                    $msg->es_mio = $esMio;
                    $msg->puede_editar = $esMio && $activa && now()->lt($limiteEdicion);
                    $msg->puede_eliminar = $esMio && $activa && now()->lt($limiteEliminacion);
                    $msg->segundos_restantes = max(0, (int) now()->diffInSeconds($limiteEdicion, false));

                    return $msg;
                });
        }

        // Conteo de mensajes sin leer agrupado por cada alumno remitente
        $noLeidosPorAlumno = DB::table('messages')
            ->where('User_id', $yo)
            ->where('IsRead', false)
            ->select('sender_id', DB::raw('COUNT(*) as total'))
            ->groupBy('sender_id')
            ->pluck('total', 'sender_id');

        return view('buzon.crear-mensaje', compact(
            'alumnos',
            'modoMasivo',
            'alumnoSeleccionado',
            'mensajesChat',
            'alumnoActual',
            'noLeidosPorAlumno'
        ));
    }

    public function guardarMensaje(Request $request)
    {
        abort_unless($this->esProfesor(), 403);
        $remitente = Auth::user();

        // Envío masivo (múltiples alumnos seleccionados)
        if ($request->has('user_ids')) {
            $request->validate([
                'user_ids'   => 'required|array|min:1',
                'user_ids.*' => 'exists:users,id',
                'contenido'  => 'required|string',
            ], [
                'user_ids.required' => 'Debes seleccionar al menos un alumno.',
                'user_ids.min'      => 'Debes seleccionar al menos un alumno.',
            ]);

            $ahora = now();
            $limiteDosMinutos = $ahora->copy()->addMinutes(2);
            $destinatarios = collect($request->user_ids)->unique();

            foreach ($destinatarios as $destinatarioId) {
                $messageId = DB::table('messages')->insertGetId([
                    'content'        => $request->contenido,
                    'User_id'        => $destinatarioId,
                    'sender_id'      => $remitente->id,
                    'Message_Status' => 1,
                    'IsRead'         => false,
                    'created_at'     => $ahora,
                    'updated_at'     => $ahora,
                ]);

                $this->registrarNotificacion($destinatarioId, 'chat');
                $this->enviarCorreoNotificacion(
                    $destinatarioId,
                    $remitente->name,
                    'chat',
                    'Mensaje de tu profesor',
                    $request->contenido,
                    route('buzon.alumno.chats', ['user_id' => $remitente->id])
                );

                if (Schema::hasTable('message_policies')) {
                    DB::table('message_policies')->insert([
                        'edit_window_minutes'   => $limiteDosMinutos,
                        'delete_window_minutes' => $limiteDosMinutos,
                        'Status'                => true,
                        'Id_message'            => $messageId,
                        'created_at'            => $ahora,
                        'updated_at'            => $ahora,
                    ]);
                }
            }

            $total = $destinatarios->count();
            return redirect()
                ->route('buzon.crear-mensaje', ['masivo' => 1])
                ->with('success', "Mensaje masivo y correo enviados correctamente a {$total} alumno(s).");
        }

        // Envío individual (chat 1 a 1)
        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'contenido' => 'required|string',
        ]);

        $ahora = now();
        $messageId = DB::table('messages')->insertGetId([
            'content'        => $request->contenido,
            'User_id'        => $request->user_id,
            'sender_id'      => $remitente->id,
            'Message_Status' => 1,
            'IsRead'         => false,
            'created_at'     => $ahora,
            'updated_at'     => $ahora,
        ]);

        $this->registrarNotificacion($request->user_id, 'chat');
        $this->enviarCorreoNotificacion(
            $request->user_id,
            $remitente->name,
            'chat',
            'Mensaje de tu profesor',
            $request->contenido,
            route('buzon.alumno.chats', ['user_id' => $remitente->id])
        );

        if (Schema::hasTable('message_policies')) {
            $limiteDosMinutos = $ahora->copy()->addMinutes(2);
            DB::table('message_policies')->insert([
                'edit_window_minutes'   => $limiteDosMinutos,
                'delete_window_minutes' => $limiteDosMinutos,
                'Status'                => true,
                'Id_message'            => $messageId,
                'created_at'            => $ahora,
                'updated_at'            => $ahora,
            ]);
        }

        return redirect()
            ->route('buzon.crear-mensaje', ['user_id' => $request->user_id])
            ->with('success', 'Mensaje y notificación por correo enviados. Tienes 2 minutos para editarlo o eliminarlo.');
    }

    public function actualizarMensaje(Request $request, $id)
    {
        abort_unless($this->esProfesor(), 403);
        $request->validate(['contenido' => 'required|string']);

        $mensaje = DB::table('messages')->where('Id_message', $id)->first();
        abort_if(!$mensaje || (int) $mensaje->sender_id !== (int) Auth::id(), 403);

        $policy = Schema::hasTable('message_policies')
            ? DB::table('message_policies')->where('Id_message', $id)->where('Status', true)->first()
            : null;

        $limiteEdicion = $policy && $policy->edit_window_minutes
            ? Carbon::parse($policy->edit_window_minutes)
            : Carbon::parse($mensaje->created_at)->addMinutes(2);

        if (now()->gte($limiteEdicion)) {
            return redirect()
                ->route('buzon.crear-mensaje', ['user_id' => $mensaje->User_id])
                ->with('error', 'El tiempo límite de 2 minutos para editar este mensaje ha expirado.');
        }

        DB::table('messages')->where('Id_message', $id)->update([
            'content'    => $request->contenido,
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('buzon.crear-mensaje', ['user_id' => $mensaje->User_id])
            ->with('success', 'Mensaje actualizado correctamente.');
    }

    public function eliminarMensaje($id)
    {
        abort_unless($this->esProfesor(), 403);
        $mensaje = DB::table('messages')->where('Id_message', $id)->first();
        abort_if(!$mensaje || (int) $mensaje->sender_id !== (int) Auth::id(), 403);

        $policy = Schema::hasTable('message_policies')
            ? DB::table('message_policies')->where('Id_message', $id)->where('Status', true)->first()
            : null;

        $limiteEliminacion = $policy && $policy->delete_window_minutes
            ? Carbon::parse($policy->delete_window_minutes)
            : Carbon::parse($mensaje->created_at)->addMinutes(2);

        if (now()->gte($limiteEliminacion)) {
            return redirect()
                ->route('buzon.crear-mensaje', ['user_id' => $mensaje->User_id])
                ->with('error', 'El tiempo límite de 2 minutos para eliminar este mensaje ha expirado.');
        }

        $userId = $mensaje->User_id;
        DB::table('messages')->where('Id_message', $id)->delete();

        return redirect()
            ->route('buzon.crear-mensaje', ['user_id' => $userId])
            ->with('success', 'Mensaje eliminado.');
    }

    public function crearAviso()
    {
        if (!$this->esProfesor()) {
            return redirect()->route('buzon.alumno.avisos');
        }

        $grupos = DB::table('groups')->get();
        $colPivot = Schema::hasColumn('group_user', 'Id_group') ? 'Id_group' : 'group_id';

        foreach ($grupos as $grupo) {
            $grupo->display_name = $grupo->name ?? $grupo->nombre ?? 'Grupo #' . $grupo->id;
            $grupo->alumnos_count = DB::table('group_user')->where($colPivot, $grupo->id)->count();
        }

        $registros = DB::table('ads')
            ->leftJoin('ad_group', 'ads.Id_ads', '=', 'ad_group.Id_ads')
            ->leftJoin('groups', 'ad_group.Id_group', '=', 'groups.id')
            ->select(
                'ads.Id_ads',
                'ads.Title',
                'ads.content',
                'ads.created_at',
                'groups.name as grupo_nombre'
            )
            ->orderByDesc('ads.created_at')
            ->get();

        $avisosEnviados = $registros->groupBy('Id_ads')->map(function ($items) {
            $aviso = $items->first();
            $aviso->grupos_destino = $items->pluck('grupo_nombre')->filter()->unique()->values();
            return $aviso;
        })->values();

        return view('buzon.crear-aviso', compact('grupos', 'avisosEnviados'));
    }

    public function guardarAviso(Request $request)
    {
        abort_unless($this->esProfesor(), 403, 'Solo los profesores pueden crear avisos.');

        $request->validate(['titulo' => 'required', 'grupos_destino' => 'required|array', 'mensaje' => 'required']);

        $remitente = Auth::user();
        $adId = DB::table('ads')->insertGetId([
            'Title'      => $request->titulo,
            'content'    => $request->mensaje,
            'User_id'    => $remitente->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $colUser = Schema::hasColumn('group_user', 'User_id') ? 'User_id' : 'user_id';
        $colGroup = Schema::hasColumn('group_user', 'Id_group') ? 'Id_group' : 'group_id';
        $alumnosNotificados = collect();

        foreach ($request->grupos_destino as $groupId) {
            DB::table('ad_group')->insert([
                'Id_ads'     => $adId,
                'Id_group'   => $groupId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $alumnosGrupo = DB::table('group_user')->where($colGroup, $groupId)->pluck($colUser);
            foreach ($alumnosGrupo as $alumnoId) {
                if ((int) $alumnoId !== (int) $remitente->id && !$alumnosNotificados->contains($alumnoId)) {
                    $alumnosNotificados->push($alumnoId);
                    $this->registrarNotificacion($alumnoId, 'aviso');
                    $this->enviarCorreoNotificacion(
                        $alumnoId,
                        $remitente->name,
                        'aviso',
                        $request->titulo,
                        $request->mensaje,
                        route('buzon.alumno.avisos')
                    );
                }
            }
        }

        return redirect()->route('buzon.crear-aviso')->with('success', 'Aviso publicado y notificado por correo.');
    }

    public function grupos()
    {
        if (!$this->esProfesor()) {
            return redirect()->route('buzon.alumno.grupos');
        }

        $grupos = DB::table('groups')->get();
        $colPivotGroup = Schema::hasColumn('group_user', 'Id_group') ? 'Id_group' : 'group_id';

        foreach ($grupos as $grupo) {
            $grupo->display_name = $grupo->name ?? $grupo->nombre ?? 'Grupo #' . $grupo->id;
            $grupo->alumnos_count = DB::table('group_user')->where($colPivotGroup, $grupo->id)->count();
        }

        return view('buzon.grupos', compact('grupos'));
    }

    public function alumnosPorGrupo($grupoId)
    {
        if (!$this->esProfesor()) {
            return redirect()->route('buzon.alumno.companeros', $grupoId);
        }

        $colGroupUser_User = Schema::hasColumn('group_user', 'User_id') ? 'User_id' : 'user_id';
        $colGroupUser_Group = Schema::hasColumn('group_user', 'Id_group') ? 'Id_group' : 'group_id';
        $colGroups_Id = Schema::hasColumn('groups', 'Id_group') ? 'Id_group' : 'id';

        $grupo = DB::table('groups')->where($colGroups_Id, $grupoId)->first();
        abort_if(!$grupo, 404);

        $grupo->display_name = $grupo->name ?? $grupo->nombre ?? ('Grupo #' . $grupoId);

        $alumnos = DB::table('users')
            ->join('group_user', 'users.id', '=', 'group_user.' . $colGroupUser_User)
            ->where('group_user.' . $colGroupUser_Group, $grupoId)
            ->select('users.*')
            ->orderBy('users.name')
            ->get();

        return view('buzon.alumnos', compact('grupo', 'alumnos'));
    }

    // =========================================================================
    // SECCIÓN ALUMNO (Rutas /buzon/alumno/...)
    // =========================================================================

    private function obtenerAlumnoActual()
    {
        $user = Auth::user();
        if ($user && $user->email !== 'admin@sata.com') {
            return $user;
        }

        $colUser = Schema::hasColumn('group_user', 'User_id') ? 'User_id' : 'user_id';
        $primerAlumnoId = DB::table('group_user')->value($colUser);

        return $primerAlumnoId
            ? DB::table('users')->where('id', $primerAlumnoId)->first()
            : $user;
    }

    private function obtenerProfesor()
    {
        return DB::table('users')->where('email', 'admin@sata.com')->first()
            ?? DB::table('users')->orderBy('id')->first();
    }

    private function gruposInscritosAlumno($alumnoId)
    {
        $colGroup = Schema::hasColumn('group_user', 'Id_group') ? 'Id_group' : 'group_id';
        $colUser = Schema::hasColumn('group_user', 'User_id') ? 'User_id' : 'user_id';

        return DB::table('group_user')
            ->where($colUser, $alumnoId)
            ->pluck($colGroup);
    }

    public function alumnoIndex()
    {
        $alumno = $this->obtenerAlumnoActual();
        return view('buzon.alumno.index', compact('alumno'));
    }

    public function alumnoChats(Request $request)
    {
        $alumno = $this->obtenerAlumnoActual();
        $yo = $alumno->id;
        $profesor = $this->obtenerProfesor();
        $misGrupos = $this->gruposInscritosAlumno($yo);

        $colGroup = Schema::hasColumn('group_user', 'Id_group') ? 'Id_group' : 'group_id';
        $colUser = Schema::hasColumn('group_user', 'User_id') ? 'User_id' : 'user_id';

        $companerosIds = DB::table('group_user')
            ->whereIn($colGroup, $misGrupos)
            ->where($colUser, '!=', $yo)
            ->pluck($colUser)
            ->unique();

        $companeros = DB::table('users')
            ->whereIn('id', $companerosIds)
            ->when($profesor, fn($q) => $q->where('id', '!=', $profesor->id))
            ->orderBy('name')
            ->get()
            ->map(function ($u) {
                $u->es_profesor = false;
                return $u;
            });

        $contactos = collect();
        if ($profesor && (int) $profesor->id !== (int) $yo) {
            $profesor->es_profesor = true;
            $contactos->push($profesor);
        }
        $contactos = $contactos->concat($companeros);

        $contactoSeleccionado = $request->query('user_id');
        $mensajesChat = collect();
        $contactoActual = null;

        if ($contactoSeleccionado) {
            $contactoActual = DB::table('users')->where('id', $contactoSeleccionado)->first();
            if ($contactoActual) {
                $contactoActual->es_profesor = ($profesor && (int) $contactoActual->id === (int) $profesor->id);
            }

            $cantidadLeidos = DB::table('messages')
                ->where('sender_id', $contactoSeleccionado)
                ->where('User_id', $yo)
                ->where('IsRead', false)
                ->update([
                    'IsRead'         => true,
                    'Message_Status' => 2,
                ]);

            $this->marcarNotificacionesChatLeidas($yo, $cantidadLeidos);

            $mensajesChat = DB::table('messages')
                ->leftJoin('message_policies', 'messages.Id_message', '=', 'message_policies.Id_message')
                ->where(function ($query) use ($yo, $contactoSeleccionado) {
                    $query->where(function ($q) use ($yo, $contactoSeleccionado) {
                        $q->where('messages.sender_id', $yo)
                          ->where('messages.User_id', $contactoSeleccionado);
                    })->orWhere(function ($q) use ($yo, $contactoSeleccionado) {
                        $q->where('messages.sender_id', $contactoSeleccionado)
                          ->where('messages.User_id', $yo);
                    });
                })
                ->select(
                    'messages.*',
                    'message_policies.edit_window_minutes',
                    'message_policies.delete_window_minutes',
                    'message_policies.Status as policy_status'
                )
                ->orderBy('messages.created_at', 'asc')
                ->get()
                ->map(function ($msg) use ($yo) {
                    $esMio = ((int) $msg->sender_id === (int) $yo);

                    $limiteEdicion = $msg->edit_window_minutes
                        ? Carbon::parse($msg->edit_window_minutes)
                        : Carbon::parse($msg->created_at)->addMinutes(2);

                    $limiteEliminacion = $msg->delete_window_minutes
                        ? Carbon::parse($msg->delete_window_minutes)
                        : Carbon::parse($msg->created_at)->addMinutes(2);

                    $activa = $msg->policy_status === null ? true : (bool) $msg->policy_status;

                    $msg->es_mio = $esMio;
                    $msg->puede_editar = $esMio && $activa && now()->lt($limiteEdicion);
                    $msg->puede_eliminar = $esMio && $activa && now()->lt($limiteEliminacion);
                    $msg->segundos_restantes = max(0, (int) now()->diffInSeconds($limiteEdicion, false));

                    return $msg;
                });
        }

        $noLeidosPorContacto = DB::table('messages')
            ->where('User_id', $yo)
            ->where('IsRead', false)
            ->select('sender_id', DB::raw('COUNT(*) as total'))
            ->groupBy('sender_id')
            ->pluck('total', 'sender_id');

        return view('buzon.alumno.chats', compact(
            'alumno',
            'contactos',
            'contactoSeleccionado',
            'contactoActual',
            'mensajesChat',
            'noLeidosPorContacto'
        ));
    }

    public function alumnoGuardarMensaje(Request $request)
    {
        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'contenido' => 'required|string',
        ]);

        $alumno = $this->obtenerAlumnoActual();
        $ahora = now();

        $messageId = DB::table('messages')->insertGetId([
            'content'        => $request->contenido,
            'User_id'        => $request->user_id,
            'sender_id'      => $alumno->id,
            'Message_Status' => 1,
            'IsRead'         => false,
            'created_at'     => $ahora,
            'updated_at'     => $ahora,
        ]);

        $destinatario = DB::table('users')->where('id', $request->user_id)->first();
        $urlChatDestino = ($destinatario && $destinatario->email === 'admin@sata.com')
            ? route('buzon.crear-mensaje', ['user_id' => $alumno->id])
            : route('buzon.alumno.chats', ['user_id' => $alumno->id]);

        $this->registrarNotificacion($request->user_id, 'chat');
        $this->enviarCorreoNotificacion(
            $request->user_id,
            $alumno->name,
            'chat',
            'Nuevo mensaje en Buzón SATA',
            $request->contenido,
            $urlChatDestino
        );

        if (Schema::hasTable('message_policies')) {
            $limiteDosMinutos = $ahora->copy()->addMinutes(2);
            DB::table('message_policies')->insert([
                'edit_window_minutes'   => $limiteDosMinutos,
                'delete_window_minutes' => $limiteDosMinutos,
                'Status'                => true,
                'Id_message'            => $messageId,
                'created_at'            => $ahora,
                'updated_at'            => $ahora,
            ]);
        }

        return redirect()
            ->route('buzon.alumno.chats', ['user_id' => $request->user_id])
            ->with('success', 'Mensaje y correo enviados. Tienes 2 minutos para editarlo o eliminarlo.');
    }

    public function alumnoActualizarMensaje(Request $request, $id)
    {
        $request->validate(['contenido' => 'required|string']);

        $alumno = $this->obtenerAlumnoActual();
        $mensaje = DB::table('messages')->where('Id_message', $id)->first();
        abort_if(!$mensaje || (int) $mensaje->sender_id !== (int) $alumno->id, 403);

        $policy = Schema::hasTable('message_policies')
            ? DB::table('message_policies')->where('Id_message', $id)->where('Status', true)->first()
            : null;

        $limiteEdicion = $policy && $policy->edit_window_minutes
            ? Carbon::parse($policy->edit_window_minutes)
            : Carbon::parse($mensaje->created_at)->addMinutes(2);

        if (now()->gte($limiteEdicion)) {
            return redirect()
                ->route('buzon.alumno.chats', ['user_id' => $mensaje->User_id])
                ->with('error', 'El tiempo límite de 2 minutos para editar ha expirado.');
        }

        DB::table('messages')->where('Id_message', $id)->update([
            'content'    => $request->contenido,
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('buzon.alumno.chats', ['user_id' => $mensaje->User_id])
            ->with('success', 'Mensaje actualizado.');
    }

    public function alumnoEliminarMensaje($id)
    {
        $alumno = $this->obtenerAlumnoActual();
        $mensaje = DB::table('messages')->where('Id_message', $id)->first();
        abort_if(!$mensaje || (int) $mensaje->sender_id !== (int) $alumno->id, 403);

        $policy = Schema::hasTable('message_policies')
            ? DB::table('message_policies')->where('Id_message', $id)->where('Status', true)->first()
            : null;

        $limiteEliminacion = $policy && $policy->delete_window_minutes
            ? Carbon::parse($policy->delete_window_minutes)
            : Carbon::parse($mensaje->created_at)->addMinutes(2);

        if (now()->gte($limiteEliminacion)) {
            return redirect()
                ->route('buzon.alumno.chats', ['user_id' => $mensaje->User_id])
                ->with('error', 'El tiempo límite de 2 minutos para eliminar ha expirado.');
        }

        $destinatarioId = $mensaje->User_id;
        DB::table('messages')->where('Id_message', $id)->delete();

        return redirect()
            ->route('buzon.alumno.chats', ['user_id' => $destinatarioId])
            ->with('success', 'Mensaje eliminado.');
    }

    public function alumnoGrupos()
    {
        $alumno = $this->obtenerAlumnoActual();
        $misGruposIds = $this->gruposInscritosAlumno($alumno->id);

        $grupos = DB::table('groups')->whereIn('id', $misGruposIds)->get();
        $colPivotGroup = Schema::hasColumn('group_user', 'Id_group') ? 'Id_group' : 'group_id';

        foreach ($grupos as $grupo) {
            $grupo->display_name = $grupo->name ?? $grupo->nombre ?? 'Grupo #' . $grupo->id;
            $grupo->alumnos_count = DB::table('group_user')->where($colPivotGroup, $grupo->id)->count();
        }

        return view('buzon.alumno.grupos', compact('alumno', 'grupos'));
    }

    public function alumnoCompaneros($grupoId)
    {
        $alumno = $this->obtenerAlumnoActual();
        $profesor = $this->obtenerProfesor();
        $misGruposIds = $this->gruposInscritosAlumno($alumno->id);
        abort_unless($misGruposIds->contains($grupoId), 403);

        $colGroupUser_User = Schema::hasColumn('group_user', 'User_id') ? 'User_id' : 'user_id';
        $colGroupUser_Group = Schema::hasColumn('group_user', 'Id_group') ? 'Id_group' : 'group_id';

        $grupo = DB::table('groups')->where('id', $grupoId)->first();
        abort_if(!$grupo, 404);
        $grupo->display_name = $grupo->name ?? $grupo->nombre ?? ('Grupo #' . $grupoId);

        $companeros = DB::table('users')
            ->join('group_user', 'users.id', '=', 'group_user.' . $colGroupUser_User)
            ->where('group_user.' . $colGroupUser_Group, $grupoId)
            ->where('users.id', '!=', $alumno->id)
            ->select('users.*')
            ->orderBy('users.name')
            ->get()
            ->map(function ($u) use ($profesor) {
                $u->es_profesor = ($profesor && (int) $u->id === (int) $profesor->id);
                return $u;
            });

        return view('buzon.alumno.companeros', compact('alumno', 'profesor', 'grupo', 'companeros'));
    }

    public function alumnoAvisos()
    {
        $alumno = $this->obtenerAlumnoActual();
        $misGruposIds = $this->gruposInscritosAlumno($alumno->id);

        if (Schema::hasTable('notification_deliveries')) {
            DB::table('notification_deliveries')
                ->where('User_id', $alumno->id)
                ->where('delivery_method', 'aviso')
                ->where('Status', false)
                ->update(['Status' => true, 'updated_at' => now()]);
        }

        $registros = DB::table('ads')
            ->join('ad_group', 'ads.Id_ads', '=', 'ad_group.Id_ads')
            ->join('groups', 'ad_group.Id_group', '=', 'groups.id')
            ->leftJoin('users', 'ads.User_id', '=', 'users.id')
            ->whereIn('ad_group.Id_group', $misGruposIds)
            ->select(
                'ads.Id_ads',
                'ads.Title',
                'ads.content',
                'ads.created_at',
                'groups.name as grupo_nombre',
                'users.name as autor_nombre'
            )
            ->orderByDesc('ads.created_at')
            ->get();

        $avisos = $registros->groupBy('Id_ads')->map(function ($items) {
            $aviso = $items->first();
            $aviso->grupos_lista = $items->pluck('grupo_nombre')->filter()->unique()->values();
            return $aviso;
        })->values();

        return view('buzon.alumno.avisos', compact('alumno', 'avisos'));
    }
}