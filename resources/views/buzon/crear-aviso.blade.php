<x-app-layout>
    <div class="flex w-full overflow-hidden bg-white" style="height: calc(100vh - 65px);">
        <!-- MENÚ LATERAL PRINCIPAL (MORADO) -->
        <aside class="w-64 bg-[#2a1054] text-white flex flex-col flex-shrink-0 h-full shadow-2xl z-20">
            <div class="p-6 flex items-center gap-4 border-b border-[#3b1c70]">
                <div class="w-10 h-10 bg-white rounded flex items-center justify-center text-[#2a1054] font-bold text-xl">Ψ</div>
                <h1 class="text-sm font-bold leading-tight">Facultad de Psicología</h1>
            </div>
            <nav class="flex-1 py-4 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 text-sm font-medium hover:bg-[#3b1c70] transition gap-3">
                    <svg style="width: 20px; height: 20px;" class="opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Inicio
                </a>
                <a href="{{ route('buzon.index') }}" class="flex items-center justify-between px-6 py-3 text-sm font-medium bg-[#3b1c70] border-l-4 border-red-500">
                    <span class="flex items-center gap-3">
                        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        Buzón
                    </span>
                    @if(($notificacionesSinLeer ?? 0) > 0)
                        <span style="background-color: #ef4444; color: #ffffff; font-size: 11px; font-weight: 700; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center;">
                            {{ $notificacionesSinLeer }}
                        </span>
                    @endif
                </a>
            </nav>
        </aside>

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
                <a href="{{ route('buzon.crear-mensaje') }}" class="flex items-center gap-3 px-6 py-4 text-gray-600 font-medium hover:bg-gray-50 border-b border-gray-100">Chats</a>
                <a href="{{ route('buzon.grupos') }}" class="flex items-center gap-3 px-6 py-4 text-gray-600 font-medium hover:bg-gray-50 border-b border-gray-100">Mis Grupos</a>
                <a href="{{ route('buzon.crear-aviso') }}" class="flex items-center gap-3 px-6 py-4 border-l-4 border-teal-500 text-[#2a1054] font-bold bg-gray-50">Avisos</a>
            </div>
            <div class="flex-1 p-6 text-xs text-gray-500 leading-relaxed">
                Publica avisos para uno o varios grupos y consulta debajo los comunicados que has enviado.
            </div>
        </aside>

        <!-- ÁREA PRINCIPAL -->
        <main class="flex-1 bg-gray-50 flex flex-col h-full overflow-y-auto p-8 space-y-8">
            @if(session('success'))
                <div class="px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Formulario para enviar aviso -->
            <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                <h3 class="font-bold text-lg text-gray-800 mb-4">Nuevo Aviso</h3>
                <form action="{{ route('buzon.guardar-aviso') }}" method="POST" class="flex flex-col gap-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Título</label>
                        <input type="text" name="titulo" placeholder="Escribe el título del aviso..." required class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#5b4cff] outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Selecciona los grupos</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            @foreach($grupos as $grupo)
                                <label class="flex items-center gap-2.5 px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-lg cursor-pointer hover:bg-indigo-50 text-sm">
                                    <input type="checkbox" name="grupos_destino[]" value="{{ $grupo->id }}" class="rounded text-[#5b4cff] focus:ring-[#5b4cff]">
                                    <span class="font-medium text-gray-700">{{ $grupo->display_name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Mensaje del aviso</label>
                        <textarea name="mensaje" placeholder="Escribe el contenido del aviso aquí..." required rows="3" class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-[#5b4cff] outline-none resize-none"></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-[#5b4cff] hover:bg-indigo-700 text-white font-bold rounded-lg px-6 py-2 transition shadow">
                            Publicar Aviso
                        </button>
                    </div>
                </form>
            </div>

            <!-- Avisos enviados -->
            <div>
                <h3 class="font-bold text-base text-gray-700 mb-4">Avisos Enviados</h3>
                <div class="space-y-4">
                    @forelse($avisosEnviados ?? [] as $aviso)
                        <div class="flex justify-end">
                            <div class="bg-white border border-gray-200 text-gray-800 px-5 py-4 rounded-xl shadow-sm w-3/4">
                                <span class="text-lg font-bold text-[#5b4cff] mb-2 block border-b pb-1.5" style="font-size: 1.15rem;">
                                    {{ $aviso->Title }}
                                </span>
                                <p class="text-base text-gray-800 leading-relaxed whitespace-pre-line" style="font-size: 1rem;">
                                    {{ $aviso->content }}
                                </p>

                                <div class="mt-3 pt-2 border-t border-gray-100 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500" style="font-size: 0.75rem;">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-semibold text-gray-400">Enviado a:</span>
                                        @forelse($aviso->grupos_destino as $nombreGrupo)
                                            <span class="bg-indigo-50 text-indigo-700 font-semibold px-2 py-0.5 rounded" style="font-size: 0.72rem;">
                                                {{ $nombreGrupo }}
                                            </span>
                                        @empty
                                            <span class="italic text-gray-400">Sin grupo asignado</span>
                                        @endforelse
                                    </div>
                                    <span class="text-gray-400">
                                        {{ \Carbon\Carbon::parse($aviso->created_at)->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-sm">
                            Aún no has enviado ningún aviso.
                        </div>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
</x-app-layout>