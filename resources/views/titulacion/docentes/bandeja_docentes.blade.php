<x-layouts.app>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Navegación Superior -->
            <div class="mb-8">
                <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1 mb-3 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Volver al Menú Principal
                </a>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="bg-[#130b2e] text-white text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full">
                        Módulo Exclusivo Docentes
                    </span>
                    <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full">
                        3 Pendientes en total
                    </span>
                </div>

                <h1 class="text-3xl font-extrabold text-[#11052b] tracking-tight mt-2">Bandeja de Pendientes Académicos</h1>
                <p class="text-sm text-gray-500 mt-1">Selecciona el módulo que deseas gestionar: invitaciones para dirigir o revisar proyectos (Fase I) o evaluación de trabajos finales como sínodo (Fase II).</p>
            </div>

            <!-- ================= TARJETAS SEPARADAS POR PROCESO ================= -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">

                <!-- OPCIÓN 1: INVITACIONES A PROYECTOS (FASE I) -->
                <div class="bg-white rounded-2xl shadow-sm border-2 border-indigo-100 hover:border-indigo-600 hover:shadow-md transition-all p-7 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-5">
                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider bg-indigo-50 text-indigo-800 px-3 py-1 rounded-lg">
                                Fase I • Registro F1
                            </span>
                            <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                2 Invitaciones
                            </span>
                        </div>

                        <div class="w-12 h-12 bg-indigo-50 text-indigo-700 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>

                        <h2 class="text-xl font-extrabold text-gray-900 mb-2">Invitaciones a Proyectos</h2>
                        <p class="text-xs text-gray-600 leading-relaxed mb-5">
                            Consulta las solicitudes de estudiantes que te proponen como <strong>Director(a)</strong> o <strong>Revisor(a)</strong> de su proyecto de titulación. Revisa su anteproyecto en PDF para aceptar o declinar la invitación.
                        </p>

                        <div class="bg-gray-50 rounded-xl border border-gray-100 p-3.5 mb-6 space-y-1.5 text-xs">
                            <p class="font-bold text-gray-700">Acciones disponibles:</p>
                            <ul class="text-gray-600 space-y-1 pl-4 list-disc">
                                <li>Visualizar datos del sustentante, modalidad y anteproyecto.</li>
                                <li>Aceptar participación o rechazar con breve comentario.</li>
                            </ul>
                        </div>
                    </div>

                    <a href="{{ route('titulacion.revision_dictamen') }}"
                       class="w-full bg-[#130b2e] hover:bg-[#20134a] text-white py-3 px-5 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 shadow-sm">
                        Entrar a Invitaciones (F1)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

                <!-- OPCIÓN 2: REVISIÓN Y VOTO DE SÍNODO (FASE II) -->
                <div class="bg-white rounded-2xl shadow-sm border-2 border-indigo-100 hover:border-indigo-600 hover:shadow-md transition-all p-7 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-5">
                            <span class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider bg-indigo-50 text-indigo-800 px-3 py-1 rounded-lg">
                                Fase II • Jurado y F2
                            </span>
                            <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-extrabold bg-red-50 text-red-700">
                                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                                1 Por Evaluar
                            </span>
                        </div>

                        <div class="w-12 h-12 bg-indigo-50 text-indigo-700 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>

                        <h2 class="text-xl font-extrabold text-gray-900 mb-2">Revisión y Voto de Sínodo</h2>
                        <p class="text-xs text-gray-600 leading-relaxed mb-5">
                            Evalúa los trabajos recepcionales concluidos en los que fuiste designado como integrante del <strong>jurado examinador (sínodo)</strong> dentro del plazo máximo de 21 días.
                        </p>

                        <div class="bg-gray-50 rounded-xl border border-gray-100 p-3.5 mb-6 space-y-1.5 text-xs">
                            <p class="font-bold text-gray-700">Acciones disponibles:</p>
                            <ul class="text-gray-600 space-y-1 pl-4 list-disc">
                                <li>Emitir voto aprobatorio para liberar el Formato F2.</li>
                                <li>Registrar observaciones puntuales al documento (E.REV.02).</li>
                            </ul>
                        </div>
                    </div>

                    <a href="{{ route('titulacion.revision_dictamen_f2') }}"
                       class="w-full bg-[#130b2e] hover:bg-[#20134a] text-white py-3 px-5 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 shadow-sm">
                        Entrar a Revisión de Sínodo (F2)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-layouts.app>