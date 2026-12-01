<x-layouts.app>
    <div class="py-12 bg-gray-50 min-h-screen" x-data="{ modalAvance: false }">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Navegación y Encabezado -->
            <div class="mb-8">
                <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold inline-flex items-center gap-1 mb-3 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Volver al Menú Principal
                </a>

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-[11px] font-bold uppercase tracking-wider bg-indigo-100 text-indigo-800 mb-2">
                            Gestión de Proyecto
                        </span>
                        <h1 class="text-3xl font-extrabold text-[#11052b] tracking-tight">Modifica o Cancela tu Proyecto</h1>
                        <p class="text-sm text-gray-500 mt-1">Solicita cambios de título, modalidad, integrantes o la baja definitiva de tu trámite de titulación.</p>
                    </div>
                </div>
            </div>

            <!-- ================= TARJETA SUPERIOR: AVANCE DE LA PETICIÓN (75%) ================= -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8 mb-8">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">

                    <!-- Info del trámite actual -->
                    <div class="flex-1 text-center md:text-left">
                        <div class="inline-flex items-center gap-2 mb-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Solicitud en curso</span>
                        </div>
                        <h2 class="text-xl font-extrabold text-gray-900">Avance de tu gestión</h2>
                        <p class="text-sm text-gray-500 mt-1 max-w-lg">
                            Tu petición de ajuste al proyecto registrado se encuentra en la etapa final de dictamen por parte del gestor académico.
                        </p>

                        <div class="mt-5">
                            <button type="button" @click="modalAvance = true"
                                    class="inline-flex items-center justify-center gap-2 bg-[#130b2e] hover:bg-[#20134a] text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-sm transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                Consultar avance
                            </button>
                        </div>
                    </div>

                    <!-- Indicador Circular 75% -->
                    <div class="flex flex-col items-center justify-center md:border-l md:border-gray-100 md:pl-10">
                        <div class="relative w-28 h-28 flex items-center justify-center">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                                <!-- Base gris -->
                                <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="9" fill="transparent" class="text-gray-200" />
                                <!-- Arco 75% (251.3 * 0.25 = 62.8) -->
                                <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="9" fill="transparent"
                                        stroke-dasharray="251.3"
                                        stroke-dashoffset="62.8"
                                        stroke-linecap="round"
                                        class="text-emerald-500 transition-all duration-700" />
                            </svg>
                            <span class="absolute text-2xl font-extrabold text-gray-900">75%</span>
                        </div>
                        <span class="text-[11px] font-semibold text-gray-400 mt-1">3 de 4 pasos completados</span>
                    </div>

                </div>
            </div>

            <!-- ================= ACCIONES PRINCIPALES (2 COLUMNAS) ================= -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">

                <!-- OPCIÓN 1: SOLICITAR MODIFICACIÓN / CANCELACIÓN (ALUMNO) -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition p-7 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-5">
                            <div class="w-12 h-12 bg-indigo-50 text-indigo-700 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-[11px] font-bold bg-red-50 text-red-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Pendiente
                            </span>
                        </div>

                        <h3 class="text-lg font-extrabold text-gray-900 mb-2">Solicitar Modificación / Cancelación</h3>
                        <p class="text-xs text-gray-600 leading-relaxed mb-6">
                            Verifica el estado actual de tu proyecto y levanta una petición formal para editar datos registrados o cancelar tu trámite vigente.
                        </p>
                    </div>

                    <a href="#"
                       class="w-full bg-[#130b2e] hover:bg-[#20134a] text-white py-3 px-5 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2 shadow-xs">
                        Vamos
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

                <!-- OPCIÓN 2: REVISAR PETICIÓN (SOLO GESTOR) -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 border-l-4 border-l-[#130b2e] hover:shadow-md transition p-7 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-indigo-50 text-indigo-700 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-[11px] font-bold text-indigo-600 uppercase tracking-wider">Solo gestor autorizado</span>
                                </div>
                            </div>

                            <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-[11px] font-bold bg-red-50 text-red-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Pendiente
                            </span>
                        </div>

                        <h3 class="text-lg font-extrabold text-gray-900 mb-2">Revisar Petición</h3>
                        <p class="text-xs text-gray-600 leading-relaxed mb-6">
                            Evalúa las solicitudes de modificación o cancelación enviadas por los sustentantes para aprobar o rechazar el cambio en el expediente.
                        </p>
                    </div>

                    <a href="#"
                       class="w-full bg-[#130b2e] hover:bg-[#20134a] text-white py-3 px-5 rounded-xl text-sm font-semibold transition flex items-center justify-center gap-2 shadow-xs">
                        Vamos
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

            </div>

        </div>

        <!-- ================= MODAL: DETALLE DEL AVANCE (75%) ================= -->
        <div x-show="modalAvance" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div x-show="modalAvance" x-transition.opacity class="fixed inset-0 bg-gray-900/70" @click="modalAvance = false"></div>

                <div x-show="modalAvance" x-transition class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border-t-4 border-[#130b2e]">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-5">
                        <div>
                            <h3 class="text-base font-extrabold text-gray-900">Detalle de Seguimiento (75%)</h3>
                            <p class="text-xs text-gray-500">Folio de gestión: #GEST-2026-041</p>
                        </div>
                        <button type="button" @click="modalAvance = false" class="text-gray-400 hover:text-gray-700 cursor-pointer">✕</button>
                    </div>

                    <ol class="space-y-4 text-xs">
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center flex-shrink-0">✓</span>
                            <div>
                                <p class="font-bold text-gray-900">Petición registrada</p>
                                <p class="text-gray-500">Motivo y documentos de respaldo enviados.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center flex-shrink-0">✓</span>
                            <div>
                                <p class="font-bold text-gray-900">Visto bueno de Director(a)</p>
                                <p class="text-gray-500">Validación académica confirmada.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center flex-shrink-0">✓</span>
                            <div>
                                <p class="font-bold text-gray-900">Turnado a Gestor de Titulación</p>
                                <p class="text-gray-500">Expediente en bandeja de revisión.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-amber-100 text-amber-700 font-bold flex items-center justify-center flex-shrink-0">•</span>
                            <div>
                                <p class="font-bold text-gray-900">Resolución final del Gestor</p>
                                <p class="text-amber-700 font-semibold">Pendiente de aprobación o rechazo.</p>
                            </div>
                        </li>
                    </ol>

                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="modalAvance = false" class="bg-[#130b2e] hover:bg-[#20134a] text-white px-5 py-2 rounded-xl text-xs font-bold transition cursor-pointer">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>