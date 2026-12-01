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
                <a href="{{ route('buzon.crear-mensaje') }}" class="flex items-center justify-between px-6 py-4 border-l-4 border-teal-500 text-[#2a1054] font-bold bg-gray-50">
                    <span>Chats</span>
                    @if(($chatsSinLeer ?? 0) > 0)
                        <span style="background-color: #ef4444; color: #ffffff; font-size: 11px; font-weight: 700; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center;">
                            {{ $chatsSinLeer }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('buzon.grupos') }}" class="flex items-center gap-3 px-6 py-4 text-gray-600 font-medium hover:bg-gray-50 border-b border-gray-100">Mis Grupos</a>
                <a href="{{ route('buzon.crear-aviso') }}" class="flex items-center gap-3 px-6 py-4 text-gray-600 font-medium hover:bg-gray-50">Avisos</a>
            </div>

            <!-- BOTÓN DE MENSAJE MASIVO -->
            <div class="p-4 bg-white border-b border-gray-200">
                <a href="{{ route('buzon.crear-mensaje', ['masivo' => 1]) }}"
                   style="{{ ($modoMasivo ?? false) ? 'background-color: #4f46e5; color: #ffffff;' : 'background-color: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe;' }}"
                   class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-bold transition shadow-sm">
                    <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Mensaje Masivo
                </a>
            </div>

            <div class="flex-1 overflow-y-auto bg-[#eef0f3]">
                <div class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Chats Activos</div>
                @forelse($alumnos ?? [] as $alumno)
                    @php
                        $idAlumno = data_get($alumno, 'id');
                        $esActivo = (!$modoMasivo && $alumnoSeleccionado == $idAlumno);
                        $sinLeerAlumno = (int) ($noLeidosPorAlumno[$idAlumno] ?? 0);
                    @endphp
                    <a href="?user_id={{ $idAlumno }}"
                       style="{{ $sinLeerAlumno > 0 && !$esActivo ? 'background-color: #fef2f2; border-left: 4px solid #ef4444;' : '' }}"
                       class="flex items-center justify-between px-6 py-4 border-b border-gray-200 transition {{ $esActivo ? 'bg-white shadow-sm border-l-4 border-[#5b4cff]' : 'hover:bg-gray-200' }}">
                        <div class="truncate pr-2">
                            <span style="{{ $sinLeerAlumno > 0 ? 'font-weight: 800; color: #111827;' : '' }}"
                                  class="text-sm block truncate {{ $esActivo ? 'font-bold text-[#5b4cff]' : ($sinLeerAlumno > 0 ? 'font-extrabold text-gray-900' : 'font-medium text-gray-700') }}">
                                {{ data_get($alumno, 'name', data_get($alumno, 'nombre')) }}
                            </span>
                            @if($sinLeerAlumno > 0)
                                <span style="color: #dc2626; font-size: 11px; font-weight: 700;">
                                    ● Nuevo mensaje
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            @if($sinLeerAlumno > 0)
                                <span style="background-color: #ef4444; color: #ffffff; font-size: 11px; font-weight: 700; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center;">
                                    {{ $sinLeerAlumno }}
                                </span>
                            @endif
                            <svg style="width: 16px; height: 16px;" class="text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-4 text-sm text-gray-500 italic">No hay alumnos.</div>
                @endforelse
            </div>
        </aside>

        <!-- ÁREA DERECHA: MODO MASIVO O CHAT INDIVIDUAL -->
        <main class="flex-1 bg-white flex flex-col h-full relative">
            @if($modoMasivo ?? false)
                <!-- ENCABEZADO MENSAJE MASIVO -->
                <div class="p-6 border-b border-gray-200 bg-white shadow-sm flex items-center justify-between z-10">
                    <div>
                        <h3 class="font-bold text-lg text-gray-800">Mensaje Masivo a Alumnos</h3>
                        <p class="text-xs text-gray-500">El mensaje llegará de forma directa e individual al chat de cada alumno seleccionado.</p>
                    </div>
                    <span id="contador-seleccionados" style="background-color: #eef2ff; color: #4338ca; font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 9999px;">
                        0 seleccionados
                    </span>
                </div>

                @if(session('success'))
                    <div class="mx-8 mt-4 px-4 py-2.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mx-8 mt-4 px-4 py-2.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('buzon.guardar-mensaje') }}" method="POST" class="flex-1 flex flex-col overflow-hidden bg-gray-50">
                    @csrf
                    <div class="flex-1 overflow-y-auto p-8 space-y-6">
                        <!-- Selección de destinatarios -->
                        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-gray-200">
                                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                                    <input type="checkbox" id="check-todos-alumnos" class="rounded text-[#5b4cff] focus:ring-[#5b4cff]">
                                    <span class="text-sm font-bold text-gray-800">Seleccionar todos los alumnos ({{ count($alumnos ?? []) }})</span>
                                </label>

                                <input type="text" id="filtro-alumnos-masivo" placeholder="Filtrar alumno por nombre..."
                                       class="bg-gray-50 border border-gray-300 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-[#5b4cff] outline-none w-64">
                            </div>

                            <div id="lista-checkbox-alumnos" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2.5 max-h-64 overflow-y-auto pr-1">
                                @forelse($alumnos ?? [] as $al)
                                    <label data-nombre="{{ mb_strtolower($al->name) }}"
                                           class="item-alumno-masivo flex items-center gap-2.5 px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg cursor-pointer hover:bg-indigo-50 text-sm transition">
                                        <input type="checkbox" name="user_ids[]" value="{{ $al->id }}" class="checkbox-alumno-masivo rounded text-[#5b4cff] focus:ring-[#5b4cff]">
                                        <div class="truncate">
                                            <span class="font-medium text-gray-800 block truncate">{{ $al->name }}</span>
                                            <span class="text-xs text-gray-400 block truncate">{{ $al->email }}</span>
                                        </div>
                                    </label>
                                @empty
                                    <p class="text-sm text-gray-400 italic col-span-3">No hay alumnos registrados.</p>
                                @endforelse
                            </div>
                        </div>

                        <!-- Redacción del mensaje masivo -->
                        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Mensaje para los alumnos seleccionados</label>
                            <textarea name="contenido" rows="4" required placeholder="Escribe aquí el mensaje que recibirán los alumnos seleccionados..."
                                      class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-[#5b4cff] outline-none resize-none">{{ old('contenido') }}</textarea>
                            <div class="flex justify-end mt-4">
                                <button type="submit" style="background-color: #4f46e5; color: #ffffff;" class="hover:bg-indigo-700 font-bold rounded-lg px-6 py-2.5 transition shadow">
                                    Enviar Mensaje Masivo
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

            @elseif($alumnoSeleccionado)
                <div class="p-6 border-b border-gray-200 bg-white shadow-sm flex items-center justify-between z-10">
                    <h3 class="font-bold text-lg text-gray-800">Mensaje para: {{ $alumnoActual->name ?? $alumnoActual->nombre ?? 'Alumno' }}</h3>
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
                            $cuerpoMsg = data_get($msg, 'content', data_get($msg, 'body', ''));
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
                                    <form id="form-edit-{{ $msg->Id_message }}" action="{{ route('buzon.actualizar-mensaje', $msg->Id_message) }}" method="POST" class="hidden mt-1 space-y-2">
                                        @csrf
                                        @method('PUT')
                                        <textarea name="contenido" rows="2" required class="w-full bg-white border border-indigo-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#5b4cff] outline-none resize-none">{{ $cuerpoMsg }}</textarea>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" onclick="cancelarEdicion({{ $msg->Id_message }})" class="px-3 py-1 text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-md">Cancelar</button>
                                            <button type="submit" class="px-3 py-1 text-xs font-bold text-white bg-[#5b4cff] hover:bg-indigo-700 rounded-md">Guardar cambios</button>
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
                                                <form action="{{ route('buzon.eliminar-mensaje', $msg->Id_message) }}" method="POST" onsubmit="return confirm('¿Eliminar este mensaje?');" class="inline">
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
                    <form action="{{ route('buzon.guardar-mensaje') }}" method="POST" class="flex flex-col gap-3">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $alumnoSeleccionado }}">
                        <textarea name="contenido" placeholder="Escribe el cuerpo del mensaje aquí..." required rows="3" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-[#5b4cff] outline-none resize-none"></textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-[#5b4cff] hover:bg-indigo-700 text-white font-bold rounded-lg px-6 py-2 transition shadow">Enviar Mensaje</button>
                        </div>
                    </form>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center bg-gray-50">
                    <svg style="width: 64px; height: 64px;" class="text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    <h3 class="text-xl font-bold text-gray-500">Tus Mensajes</h3>
                    <p class="text-gray-400 mt-2 text-sm">Selecciona un alumno a la izquierda o usa <strong>Mensaje Masivo</strong> para escribir a varios a la vez.</p>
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

            // Lógica de Mensaje Masivo
            const checkTodos = document.getElementById('check-todos-alumnos');
            const checkboxes = document.querySelectorAll('.checkbox-alumno-masivo');
            const contadorSel = document.getElementById('contador-seleccionados');
            const filtroInput = document.getElementById('filtro-alumnos-masivo');

            const actualizarContador = () => {
                if (!contadorSel) return;
                const total = document.querySelectorAll('.checkbox-alumno-masivo:checked').length;
                contadorSel.textContent = `${total} seleccionado${total === 1 ? '' : 's'}`;
                if (checkTodos && checkboxes.length > 0) {
                    checkTodos.checked = (total === checkboxes.length);
                }
            };

            if (checkTodos) {
                checkTodos.addEventListener('change', () => {
                    checkboxes.forEach(cb => {
                        if (cb.closest('.item-alumno-masivo').style.display !== 'none') {
                            cb.checked = checkTodos.checked;
                        }
                    });
                    actualizarContador();
                });
            }

            checkboxes.forEach(cb => cb.addEventListener('change', actualizarContador));

            if (filtroInput) {
                filtroInput.addEventListener('input', () => {
                    const termino = filtroInput.value.trim().toLowerCase();
                    document.querySelectorAll('.item-alumno-masivo').forEach(item => {
                        const nombre = item.dataset.nombre || '';
                        item.style.display = nombre.includes(termino) ? '' : 'none';
                    });
                });
            }

            // Temporizador de 2 minutos para editar/eliminar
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