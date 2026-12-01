<x-app-layout>
    <div class="flex w-full overflow-hidden bg-white" style="height: calc(100vh - 65px);">
        <!-- MENÚ SECUNDARIO (GRIS) -->
        <aside class="w-80 bg-[#eef0f3] border-r border-gray-200 flex flex-col flex-shrink-0 h-full z-10">
            <div class="p-6 flex items-center justify-between border-b-2 border-gray-300 bg-white shadow-sm">
                <h2 class="text-xl font-bold text-gray-800">Buzón</h2>
                @if(($notificacionesSinLeer ?? 0) > 0)
                    <span style="background-color: #ef4444; color: #ffffff; font-size: 12px; font-weight: 700; min-width: 22px; height: 22px; padding: 0 7px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center;">
                        {{ $notificacionesSinLeer }}
                    </span>
                @endif
            </div>
            <div class="bg-white border-b border-gray-200">
                <a href="{{ route('buzon.alumno.chats') }}" class="flex items-center justify-between px-6 py-4 border-l-4 border-teal-500 text-[#2a1054] font-bold bg-gray-50">
                    <span>Chats</span>
                    @if(($chatsSinLeer ?? 0) > 0)
                        <span style="background-color: #ef4444; color: #ffffff; font-size: 11px; font-weight: 700; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center;">
                            {{ $chatsSinLeer }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('buzon.alumno.grupos') }}" class="flex items-center gap-3 px-6 py-4 text-gray-600 font-medium hover:bg-gray-50 border-b border-gray-100">Mis Grupos</a>
                <a href="{{ route('buzon.alumno.avisos') }}" class="flex items-center gap-3 px-6 py-4 text-gray-600 font-medium hover:bg-gray-50">Avisos</a>
            </div>
            <div class="flex-1 overflow-y-auto bg-[#eef0f3]">
                <div class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Compañeros de clase</div>
                @forelse($contactos ?? [] as $contacto)
                    @php
                        $idContacto = data_get($contacto, 'id');
                        $esActivo = ($contactoSeleccionado == $idContacto);
                        $esProfe = (bool) data_get($contacto, 'es_profesor', false);
                        $sinLeerContacto = (int) ($noLeidosPorContacto[$idContacto] ?? 0);
                    @endphp
                    <a href="?user_id={{ $idContacto }}"
                       style="{{ $sinLeerContacto > 0 && !$esActivo ? 'background-color: #fef2f2; border-left: 4px solid #ef4444;' : '' }}"
                       class="flex items-center justify-between px-6 py-4 border-b border-gray-200 transition {{ $esActivo ? 'bg-white shadow-sm border-l-4 border-[#5b4cff]' : ($esProfe ? 'bg-purple-100/70 hover:bg-purple-100' : 'hover:bg-gray-200') }}">
                        <div class="truncate pr-2">
                            <span style="{{ $sinLeerContacto > 0 ? 'font-weight: 800; color: #111827;' : '' }}"
                                  class="text-sm block truncate {{ $esActivo ? 'font-bold text-[#5b4cff]' : ($sinLeerContacto > 0 ? 'font-extrabold text-gray-900' : ($esProfe ? 'font-bold text-[#2a1054]' : 'font-medium text-gray-700')) }}">
                                {{ data_get($contacto, 'name') }}
                            </span>
                            <div class="flex items-center gap-2 mt-1">
                                @if($esProfe)
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-white bg-[#2a1054] px-2 py-0.5 rounded">
                                        Profesor
                                    </span>
                                @endif
                                @if($sinLeerContacto > 0)
                                    <span style="color: #dc2626; font-size: 11px; font-weight: 700;">
                                        ● Nuevo mensaje
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            @if($sinLeerContacto > 0)
                                <span style="background-color: #ef4444; color: #ffffff; font-size: 11px; font-weight: 700; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center;">
                                    {{ $sinLeerContacto }}
                                </span>
                            @endif
                            <svg style="width: 16px; height: 16px;" class="text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-4 text-sm text-gray-500 italic">No hay compañeros disponibles.</div>
                @endforelse
            </div>
        </aside>

        <!-- ÁREA DE CHAT (DERECHA) -->
        <main class="flex-1 bg-white flex flex-col h-full relative">
            @if($contactoSeleccionado)
                <div class="p-6 border-b border-gray-200 bg-white shadow-sm flex items-center justify-between z-10">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-lg text-gray-800">{{ $contactoActual->name ?? 'Contacto' }}</h3>
                            @if($contactoActual->es_profesor ?? false)
                                <span class="text-[11px] font-bold uppercase tracking-wider text-white bg-[#2a1054] px-2.5 py-0.5 rounded">Profesor</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-400">{{ $contactoActual->email ?? '' }}</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="mx-8 mt-4 px-4 py-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mx-8 mt-4 px-4 py-2.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Historial -->
                <div id="chat-scroll" class="flex-1 overflow-y-auto p-8 space-y-4 bg-gray-50">
                    @forelse($mensajesChat ?? [] as $msg)
                        @php
                            $cuerpoMsg = data_get($msg, 'content', '');
                            $horaEnvio = \Carbon\Carbon::parse($msg->created_at)->format('H:i');
                            $fueEditado = $msg->updated_at && $msg->created_at && $msg->updated_at != $msg->created_at;
                            $leido = (bool) $msg->IsRead;
                        @endphp

                        <div class="flex {{ $msg->es_mio ? 'justify-end' : 'justify-start' }}">
                            <div class="{{ $msg->es_mio ? ($leido ? 'bg-blue-50 border-blue-400' : 'bg-white border-gray-200') : 'bg-gray-200/70 border-gray-300' }} border text-gray-800 px-5 py-4 rounded-xl shadow-sm w-3/4 transition-colors">

                                <div id="texto-msg-{{ $msg->Id_message }}">
                                    <p class="text-sm leading-relaxed whitespace-pre-line">{{ $cuerpoMsg }}</p>

                                    <div class="flex items-center justify-end gap-2 mt-2 text-[11px]">
                                        @if($fueEditado)
                                            <span class="italic text-gray-400">(editado)</span>
                                        @endif
                                        <span class="text-gray-400">{{ $horaEnvio }}</span>

                                        @if($msg->es_mio)
                                            @if($leido)
                                                <span class="inline-flex items-center gap-1 text-blue-600 font-bold" title="Leído por el destinatario">
                                                    <svg style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 20 20"><path d="M3 3a1 1 0 011-1h10.586a1 1 0 01.707 1.707L13.414 5.5l1.879 1.793A1 1 0 0114.586 9H5v8a1 1 0 11-2 0V3z"/></svg>
                                                    Leído
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-gray-400" title="Enviado (pendiente de lectura)">
                                                    <svg style="width:14px;height:14px;" fill="currentColor" viewBox="0 0 20 20"><path d="M3 3a1 1 0 011-1h10.586a1 1 0 01.707 1.707L13.414 5.5l1.879 1.793A1 1 0 0114.586 9H5v8a1 1 0 11-2 0V3z"/></svg>
                                                    Enviado
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                @if($msg->puede_editar)
                                    <form id="form-edit-{{ $msg->Id_message }}" action="{{ route('buzon.alumno.actualizar-mensaje', $msg->Id_message) }}" method="POST" class="hidden mt-1 space-y-2">
                                        @csrf
                                        @method('PUT')
                                        <textarea name="contenido" rows="2" required class="w-full bg-white border border-indigo-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#5b4cff] outline-none resize-none">{{ $cuerpoMsg }}</textarea>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" onclick="cancelarEdicion({{ $msg->Id_message }})" class="px-3 py-1 text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-md">Cancelar</button>
                                            <button type="submit" class="px-3 py-1 text-xs font-bold text-white bg-[#5b4cff] hover:bg-indigo-700 rounded-md">Guardar</button>
                                        </div>
                                    </form>
                                @endif

                                @if($msg->puede_editar || $msg->puede_eliminar)
                                    <div id="acciones-msg-{{ $msg->Id_message }}" data-segundos="{{ $msg->segundos_restantes }}" class="mt-3 pt-2 border-t border-gray-200/70 flex items-center justify-between text-xs">
                                        <span class="text-amber-600 font-medium">
                                            Disponible por <span class="contador-tiempo font-bold"></span>
                                        </span>
                                        <div class="flex items-center gap-3">
                                            @if($msg->puede_editar)
                                                <button type="button" onclick="activarEdicion({{ $msg->Id_message }})" class="text-indigo-600 hover:text-indigo-800 font-semibold">Editar</button>
                                            @endif
                                            @if($msg->puede_eliminar)
                                                <form action="{{ route('buzon.alumno.eliminar-mensaje', $msg->Id_message) }}" method="POST" onsubmit="return confirm('¿Eliminar este mensaje?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Eliminar</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="flex h-full items-center justify-center text-gray-400 text-sm">
                            No hay historial. Escribe el primer mensaje.
                        </div>
                    @endforelse
                </div>

                <!-- Formulario de envío -->
                <div class="bg-white p-6 w-full border-t border-gray-200">
                    <form action="{{ route('buzon.alumno.guardar-mensaje') }}" method="POST" class="flex flex-col gap-3">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $contactoSeleccionado }}">
                        <textarea name="contenido" placeholder="Escribe tu mensaje aquí..." required rows="2" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-[#5b4cff] outline-none resize-none"></textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-[#5b4cff] hover:bg-indigo-700 text-white font-bold rounded-lg px-6 py-2 transition shadow">Enviar Mensaje</button>
                        </div>
                    </form>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center bg-gray-50">
                    <svg style="width: 64px; height: 64px;" class="text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <h3 class="text-xl font-bold text-gray-500">Tus Mensajes</h3>
                    <p class="text-gray-400 mt-2 text-sm">Selecciona a tu profesor o a un compañero de clase a la izquierda.</p>
                </div>
            @endif
        </main>
    </div>

    <script>
        function activarEdicion(id) {
            document.getElementById('texto-msg-' + id).classList.add('hidden');
            document.getElementById('form-edit-' + id).classList.remove('hidden');
        }

        function cancelarEdicion(id) {
            document.getElementById('form-edit-' + id).classList.add('hidden');
            document.getElementById('texto-msg-' + id).classList.remove('hidden');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const chatScroll = document.getElementById('chat-scroll');
            if (chatScroll) chatScroll.scrollTop = chatScroll.scrollHeight;

            document.querySelectorAll('[id^="acciones-msg-"]').forEach((barra) => {
                let segundos = parseInt(barra.dataset.segundos, 10);
                const spanTiempo = barra.querySelector('.contador-tiempo');
                const idMsg = barra.id.replace('acciones-msg-', '');

                const actualizar = () => {
                    if (segundos <= 0) {
                        barra.remove();
                        const formEdit = document.getElementById('form-edit-' + idMsg);
                        const textoMsg = document.getElementById('texto-msg-' + idMsg);
                        if (formEdit) formEdit.remove();
                        if (textoMsg) textoMsg.classList.remove('hidden');
                        return;
                    }
                    const min = Math.floor(segundos / 60);
                    const seg = String(segundos % 60).padStart(2, '0');
                    if (spanTiempo) spanTiempo.textContent = `${min}:${seg}`;
                    segundos--;
                };

                actualizar();
                setInterval(actualizar, 1000);
            });
        });
    </script>
</x-app-layout>