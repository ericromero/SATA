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
                <a href="{{ route('buzon.alumno.grupos') }}" class="flex items-center gap-3 px-6 py-4 border-l-4 border-teal-500 text-[#2a1054] font-bold bg-gray-50 border-b border-gray-100">Mis Grupos</a>
                <a href="{{ route('buzon.alumno.avisos') }}" class="flex items-center gap-3 px-6 py-4 text-gray-600 font-medium hover:bg-gray-50">Avisos</a>
            </div>
            <div class="flex-1 p-6">
                <a href="{{ route('buzon.alumno.grupos') }}" class="text-xs font-bold text-[#5b4cff] hover:underline">← Volver a Mis Grupos</a>
            </div>
        </aside>

        <!-- DIRECTORIO DEL GRUPO -->
        <main class="flex-1 bg-gray-50 overflow-y-auto p-8">
            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-800">{{ $grupo->display_name }}</h3>
                <p class="text-sm text-gray-500">Compañeros de clase</p>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl divide-y divide-gray-100 shadow-sm">
                @if($profesor)
                    <div class="p-5 flex items-center justify-between bg-purple-50/70">
                        <div>
                            <p class="font-bold text-sm text-[#2a1054]">{{ $profesor->name }}</p>
                            <p class="text-xs text-gray-500">{{ $profesor->email }}</p>
                            <span class="inline-block mt-1 text-[10px] font-bold uppercase text-white bg-[#2a1054] px-2 py-0.5 rounded">Profesor</span>
                        </div>
                        <a href="{{ route('buzon.alumno.chats', ['user_id' => $profesor->id]) }}" class="bg-[#2a1054] hover:bg-[#3b1c70] text-white text-xs font-bold px-4 py-2 rounded-lg transition">
                            Enviar mensaje
                        </a>
                    </div>
                @endif

                @forelse($companeros ?? [] as $companero)
                    <div class="p-5 flex items-center justify-between hover:bg-gray-50">
                        <div>
                            <p class="font-bold text-sm text-gray-800">{{ $companero->name }}</p>
                            <p class="text-xs text-gray-400">{{ $companero->email }}</p>
                        </div>
                        <a href="{{ route('buzon.alumno.chats', ['user_id' => $companero->id]) }}" class="bg-[#5b4cff] hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-lg transition">
                            Enviar mensaje
                        </a>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400 text-sm">
                        No hay otros compañeros registrados en este grupo.
                    </div>
                @endforelse
            </div>
        </main>
    </div>
</x-app-layout>