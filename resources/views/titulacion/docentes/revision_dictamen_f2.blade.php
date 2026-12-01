<x-layouts.app>
    <div class="py-12 bg-gray-50 min-h-screen" x-data="revisionDictamenF2()">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <!-- Navegación superior -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <button type="button"
                            onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ route('titulacion.bandeja_docentes') }}'"
                            class="inline-flex items-center gap-1.5 text-sm text-indigo-600 hover:text-indigo-800 font-semibold mb-2 transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        Regresar
                    </button>
                    <div class="flex items-center gap-3">
                        <h1 class="text-3xl font-extrabold text-[#11052b] tracking-tight">Revisión y Dictamen de Sínodo (F2)</h1>
                        <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1 rounded-full">Panel Sínodo</span>
                    </div>
                    <p class="text-gray-500 text-sm mt-1">Evalúa el trabajo final del sustentante (plazo máximo 21 días) para emitir voto aprobatorio o solicitar ajustes.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- COLUMNA IZQUIERDA: BANDEJA DE ALUMNOS -->
                <div class="lg:col-span-4 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                        <h2 class="font-bold text-gray-900 text-sm">Trabajos Finales por Evaluar</h2>
                        <span class="bg-[#130b2e] text-white text-xs font-bold px-2.5 py-0.5 rounded-full" x-text="solicitudes.length"></span>
                    </div>

                    <div class="divide-y divide-gray-100">
                        <template x-for="item in solicitudes" :key="item.id">
                            <div @click="seleccionarSolicitud(item)"
                                 :class="solicitudActiva && solicitudActiva.id === item.id ? 'bg-indigo-50/70 border-l-4 border-indigo-600' : 'hover:bg-gray-50 border-l-4 border-transparent'"
                                 class="p-4 cursor-pointer transition-all">
                                <div class="flex justify-between items-start gap-2 mb-1">
                                    <h3 class="font-bold text-gray-900 text-sm leading-snug" x-text="item.alumno"></h3>
                                    <span x-show="item.estatus === 'pendiente'" class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap">En Revisión</span>
                                    <span x-show="item.estatus === 'aprobado'" class="bg-green-100 text-green-800 text-[10px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Voto Aprobado</span>
                                    <span x-show="item.estatus === 'rechazado'" class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Ajustes (E.REV.02)</span>
                                </div>
                                <p class="text-xs text-gray-500 mb-2">Cuenta: <span class="font-semibold text-gray-700" x-text="item.cuenta"></span> • <span x-text="item.modalidad"></span></p>
                                <p class="text-xs text-gray-600 line-clamp-2 italic" x-text="'&quot;' + item.titulo + '&quot;'"></p>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- COLUMNA DERECHA: ÁREA DE DICTAMEN F2 -->
                <div class="lg:col-span-8">
                    <template x-if="solicitudActiva">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                            <div class="p-6 md:p-8 border-b border-gray-200 bg-gray-50/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-600" x-text="'Expediente #' + solicitudActiva.folio"></span>
                                    <h2 class="text-xl font-extrabold text-gray-900 mt-0.5" x-text="solicitudActiva.alumno"></h2>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Cargo asignado: <span class="font-semibold text-gray-700" x-text="solicitudActiva.cargoSinodo"></span> | 
                                        Área: <span class="font-semibold text-gray-700" x-text="solicitudActiva.area"></span>
                                    </p>
                                </div>

                                <button type="button" @click="modalVistaPrevia = true; tabPreview = 'f2'"
                                        class="bg-white border-2 border-[#130b2e] text-[#130b2e] hover:bg-[#130b2e] hover:text-white px-5 py-2.5 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 shadow-sm flex-shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Vista Previa F2 / Tesis PDF
                                </button>
                            </div>

                            <div class="p-6 md:p-8 border-b border-gray-200">
                                <h3 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-2">Título del Trabajo Final</h3>
                                <p class="text-sm font-semibold text-gray-900 bg-gray-50 p-4 rounded-lg border border-gray-200" x-text="solicitudActiva.titulo"></p>
                            </div>

                            <div x-show="!dictamenEmitido" class="p-6 md:p-8">
                                <h3 class="text-base font-bold text-gray-900 mb-4">Resolución del Sinodal</h3>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                                    <button type="button" @click="tipoDictamen = 'aprobar'"
                                            :class="tipoDictamen === 'aprobar' ? 'border-green-600 bg-green-50 ring-2 ring-green-200' : 'border-gray-200 bg-white hover:bg-gray-50'"
                                            class="p-4 rounded-xl border-2 text-left transition flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-gray-900">Otorgar Voto Aprobatorio</p>
                                            <p class="text-xs text-gray-500 mt-0.5">Registra tu voto favorable para liberar el Formato F2.</p>
                                        </div>
                                    </button>

                                    <button type="button" @click="tipoDictamen = 'rechazar'"
                                            :class="tipoDictamen === 'rechazar' ? 'border-red-600 bg-red-50 ring-2 ring-red-200' : 'border-gray-200 bg-white hover:bg-gray-50'"
                                            class="p-4 rounded-xl border-2 text-left transition flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-gray-900">Solicitar Ajustes (E.REV.02)</p>
                                            <p class="text-xs text-gray-500 mt-0.5">Notifica al alumno correcciones antes del voto.</p>
                                        </div>
                                    </button>
                                </div>

                                <!-- PANEL A: VOTO APROBATORIO -->
                                <div x-show="tipoDictamen === 'aprobar'" x-transition class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Observaciones finales de aprobación (Opcional)</label>
                                        <textarea x-model="comentarioAprobacion" rows="3" placeholder="Ej. El documento cumple con el rigor metodológico requerido para examen profesional..." class="w-full rounded-lg border-gray-300 text-sm text-gray-900 focus:border-green-500 focus:ring-green-500"></textarea>
                                    </div>
                                    <div class="flex justify-end pt-2">
                                        <button type="button" @click="confirmarDictamen()" class="bg-[#10b981] hover:bg-[#059669] text-white px-8 py-3 rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Registrar Voto Aprobatorio
                                        </button>
                                    </div>
                                </div>

                                <!-- PANEL B: OBSERVACIONES F2 -->
                                <div x-show="tipoDictamen === 'rechazar'" style="display: none;" x-transition class="space-y-6">
                                    <div class="bg-red-50/50 border border-red-200 rounded-xl p-5">
                                        <label class="block text-xs font-bold text-red-900 uppercase tracking-wider mb-1">1. Señalamientos Específicos al Trabajo Final</label>
                                        <div class="flex gap-2 mb-4 mt-2">
                                            <input type="text" x-model="nuevaObservacion" @keydown.enter.prevent="agregarPunto()" placeholder="Escribe una observación puntual y presiona Agregar..." class="flex-1 rounded-lg border-gray-300 text-sm text-gray-900 focus:border-red-500 focus:ring-red-500">
                                            <button type="button" @click="agregarPunto()" class="bg-[#130b2e] text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-indigo-900 transition">Agregar</button>
                                        </div>

                                        <div class="bg-white rounded-lg border border-gray-200 p-4">
                                            <template x-if="listaObservaciones.length > 0">
                                                <ul class="space-y-2">
                                                    <template x-for="(obs, idx) in listaObservaciones" :key="idx">
                                                        <li class="flex items-start justify-between gap-3 text-sm text-red-700 font-medium bg-red-50/70 px-3 py-2 rounded-md">
                                                            <div class="flex items-start gap-2">
                                                                <span class="font-bold">•</span>
                                                                <span x-text="obs"></span>
                                                            </div>
                                                            <button type="button" @click="eliminarPunto(idx)" class="text-gray-400 hover:text-red-600 text-xs font-bold">Quitar</button>
                                                        </li>
                                                    </template>
                                                </ul>
                                            </template>
                                            <p x-show="listaObservaciones.length === 0" class="text-xs text-gray-400 italic text-center py-2">Aún no has agregado señalamientos puntuales.</p>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">2. Instrucciones Generales para el Alumno</label>
                                        <textarea x-model="comentarioGeneral" rows="3" class="w-full rounded-lg border-gray-300 text-sm text-gray-900 focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                    </div>

                                    <div class="flex justify-end pt-2">
                                        <button type="button" @click="confirmarDictamen()" class="bg-[#d33a36] hover:bg-red-700 text-white px-8 py-3 rounded-xl text-sm font-bold shadow-md transition">
                                            Enviar Observaciones (E.REV.02)
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div x-show="dictamenEmitido" style="display: none;" x-transition class="p-8 text-center bg-gray-50">
                                <h3 class="text-xl font-extrabold text-gray-900 mb-2" x-text="tipoDictamen === 'aprobar' ? '¡Voto Aprobatorio Registrado!' : '¡Observaciones Enviadas al Sustentante!'"></h3>
                                <p class="text-sm text-gray-600 max-w-md mx-auto mb-6" x-text="tipoDictamen === 'aprobar' ? 'Tu voto quedó asentado en el expediente del Formato F2.' : 'El alumno recibió la notificación E.REV.02 para realizar las correcciones solicitadas.'"></p>
                                <button type="button" @click="dictamenEmitido = false" class="bg-[#130b2e] text-white px-6 py-2.5 rounded-lg text-xs font-bold hover:bg-indigo-900 transition">Modificar Resolución</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- MODAL VISTA PREVIA F2 / TESIS -->
        <div x-show="modalVistaPrevia" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div x-show="modalVistaPrevia" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-80" @click="modalVistaPrevia = false"></div>
                <div x-show="modalVistaPrevia" x-transition class="relative bg-white rounded-2xl shadow-2xl max-w-3xl w-full overflow-hidden border border-gray-200 p-6">
                    <div class="flex justify-between items-center border-b pb-3 mb-4">
                        <h3 class="font-bold text-gray-900">Expediente Digital F2</h3>
                        <button type="button" @click="modalVistaPrevia = false" class="text-gray-400 hover:text-gray-700">✕</button>
                    </div>
                    <template x-if="solicitudActiva">
                        <div class="text-xs space-y-3">
                            <p><span class="font-bold">Alumno:</span> <span x-text="solicitudActiva.alumno"></span> (<span x-text="solicitudActiva.cuenta"></span>)</p>
                            <p><span class="font-bold">Documento Adjunto:</span> <span x-text="solicitudActiva.archivoPdf"></span></p>
                            <div class="bg-gray-50 p-4 rounded-lg border">
                                <p class="font-bold mb-1">Resumen del Trabajo Recepcional:</p>
                                <p class="text-gray-600">Versión concluida con visto bueno de Director y Revisor, turnada al jurado examinador para dictamen.</p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <script>
        function revisionDictamenF2() {
            return {
                modalVistaPrevia: false,
                tabPreview: 'f2',
                tipoDictamen: 'aprobar',
                dictamenEmitido: false,
                comentarioAprobacion: '',
                comentarioGeneral: 'Por favor atiende los señalamientos indicados y vuelve a cargar la versión corregida de tu documento final.',
                nuevaObservacion: '',
                listaObservaciones: [],
                solicitudes: [
                    {
                        id: 1,
                        folio: 'ID-213828129-F2',
                        alumno: 'NUÑEZ BADILLO ARMANDO ADAIR',
                        cuenta: '320191963',
                        modalidad: 'Tesis',
                        area: 'Psicología Clínica y de la Salud',
                        cargoSinodo: 'Secretario(a)',
                        titulo: 'Efectividad de las intervenciones cognitivo-conductuales digitales en estudiantes universitarios con ansiedad académica.',
                        archivoPdf: 'tesis_final_armando_2026.pdf',
                        estatus: 'pendiente'
                    }
                ],
                solicitudActiva: null,
                init() { this.solicitudActiva = this.solicitudes[0]; },
                seleccionarSolicitud(item) {
                    this.solicitudActiva = item;
                    this.dictamenEmitido = false;
                    this.listaObservaciones = [];
                },
                agregarPunto() {
                    if (this.nuevaObservacion.trim() === '') return;
                    this.listaObservaciones.push(this.nuevaObservacion.trim());
                    this.nuevaObservacion = '';
                },
                eliminarPunto(index) { this.listaObservaciones.splice(index, 1); },
                confirmarDictamen() {
                    if (this.tipoDictamen === 'rechazar' && this.listaObservaciones.length === 0) {
                        alert('Agrega al menos una observación antes de solicitar ajustes.');
                        return;
                    }
                    this.solicitudActiva.estatus = this.tipoDictamen === 'aprobar' ? 'aprobado' : 'rechazado';
                    this.dictamenEmitido = true;
                }
            }
        }
    </script>
</x-layouts.app>