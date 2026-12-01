<x-app-layout>
    <div class="flex w-full overflow-hidden bg-white" style="height: calc(100vh - 65px);">
        <!-- MENÚ LATERAL PRINCIPAL (MORADO) -->
        <aside class="w-64 bg-[#2a1054] text-white flex flex-col flex-shrink-0 h-full shadow-2xl z-20">
            <div class="p-6 flex items-center gap-4 border-b border-[#3b1c70]">
                <div class="w-10 h-10 bg-white rounded flex items-center justify-center text-[#2a1054] font-bold text-xl">Ψ</div>
                <div>
                    <h1 class="text-sm font-bold leading-tight">Facultad de Psicología</h1>
                    <span class="text-xs uppercase tracking-wider text-teal-300 font-semibold">Vista Alumno</span>
                </div>
            </div>
            <nav class="flex-1 py-4 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 text-sm font-medium hover:bg-[#3b1c70] transition gap-3">
                    <svg style="width: 20px; height: 20px;" class="opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Inicio
                </a>
                <a href="{{ route('buzon.alumno.index') }}" class="flex items-center justify-between px-6 py-3 text-sm font-medium bg-[#3b1c70] border-l-4 border-red-500">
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
                <a href="{{ route('buzon.alumno.chats') }}" class="flex items-center gap-3 px-6 py-4 text-gray-600 font-medium hover:bg-gray-50 border-b border-gray-100">Chats</a>
                <a href="{{ route('buzon.alumno.grupos') }}" class="flex items-center gap-3 px-6 py-4 text-gray-600 font-medium hover:bg-gray-50 border-b border-gray-100">Mis Grupos</a>
                <a href="{{ route('buzon.alumno.avisos') }}" class="flex items-center gap-3 px-6 py-4 border-l-4 border-teal-500 text-[#2a1054] font-bold bg-gray-50">Avisos</a>
            </div>
            <div class="flex-1 p-6 text-xs text-gray-500 leading-relaxed">
                Aquí recibes únicamente los avisos enviados por el profesor a tus grupos inscritos (solo lectura).
            </div>
        </aside>

        <!-- AVISOS RECIBIDOS -->
        <main class="flex-1 bg-gray-50 overflow-y-auto p-8">
            <h3 class="font-bold text-xl text-gray-800 mb-6">Avisos Recibidos</h3>
            <div class="space-y-4">
                @forelse($avisos ?? [] as $aviso)
                    <div class="bg-white border border-gray-200 text-gray-800 px-6 py-5 rounded-xl shadow-sm w-full max-w-3xl">
                        <div class="flex items-center justify-between border-b pb-2 mb-3">
                            <span class="text-lg font-bold text-[#5b4cff]" style="font-size: 1.15rem;">
                                {{ $aviso->Title }}
                            </span>
                            <span class="text-xs text-gray-400" style="font-size: 0.75rem;">
                                {{ \Carbon\Carbon::parse($aviso->created_at)->format('d/m/Y H:i') }}
                            </span>
                        </div>

                        <p class="text-base text-gray-800 leading-relaxed whitespace-pre-line mb-4" style="font-size: 1rem;">
                            {{ $aviso->content }}
                        </p>

                        <div class="pt-2 border-t border-gray-100 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500" style="font-size: 0.75rem;">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="font-semibold text-gray-400">Grupo:</span>
                                @foreach($aviso->grupos_lista as $nombreGrupo)
                                    <span class="bg-indigo-50 text-indigo-700 font-semibold px-2 py-0.5 rounded" style="font-size: 0.72rem;">
                                        {{ $nombreGrupo }}
                                    </span>
                                @endforeach
                            </div>
                            <span>Publicado por: <strong class="text-gray-700">{{ $aviso->autor_nombre ?? 'Profesor' }}</strong></span>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-sm">
                        No tienes avisos publicados para tus grupos todavía.
                    </div>
                @endforelse
            </div>
        </main>
    </div>
</x-app-layout>