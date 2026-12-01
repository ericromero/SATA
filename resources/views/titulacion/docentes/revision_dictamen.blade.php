<x-layouts.app>
    <div class="py-12 bg-gray-50 min-h-screen" x-data="invitacionDocenteF1()">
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
                        <h1 class="text-3xl font-extrabold text-[#11052b] tracking-tight">Invitaciones a Proyectos (F1)</h1>
                        <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1 rounded-full">Panel Docente</span>
                    </div>
                    <p class="text-gray-500 text-sm mt-1">Revisa las invitaciones de los sustentantes para participar como Director(a) o Revisor(a) de proyecto.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- ================= COLUMNA IZQUIERDA: LISTA DE NOTIFICACIONES DE ALUMNOS ================= -->
                <div class="lg:col-span-4 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                        <h2 class="font-bold text-gray-900 text-sm">Invitaciones Recibidas</h2>
                        <span class="bg-[#130b2e] text-white text-xs font-bold px-2.5 py-0.5 rounded-full" x-text="invitaciones.length"></span>
                    </div>

                    <div class="divide-y divide-gray-100">
                        <template x-for="item in invitaciones" :key="item.id">
                            <div @click="seleccionarInvitacion(item)"
                                 :class="invitacionActiva && invitacionActiva.id === item.id ? 'bg-indigo-50/70 border-l-4 border-indigo-600' : 'hover:bg-gray-50 border-l-4 border-transparent'"
                                 class="p-4 cursor-pointer transition-all">
                                <div class="flex justify-between items-start gap-2 mb-1">
                                    <h3 class="font-bold text-gray-900 text-sm leading-snug" x-text="item.alumno"></h3>
                                    <span x-show="item.estatus === 'pendiente'" class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Pendiente</span>
                                    <span x-show="item.estatus === 'aceptada'" class="bg-green-100 text-green-800 text-[10px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Aceptada</span>
                                    <span x-show="item.estatus === 'rechazada'" class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded-full whitespace-nowrap">Rechazada</span>
                                </div>
                                <p class="text-xs text-gray-500 mb-2">
                                    Cuenta: <span class="font-semibold text-gray-700" x-text="item.cuenta"></span> • 
                                    <span class="font-semibold text-indigo-700" x-text="item.modalidad"></span>
                                </p>
                                <p class="text-xs text-gray-600 line-clamp-2 italic" x-text="'&quot;' + item.titulo + '&quot;'"></p>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- ================= COLUMNA DERECHA: DETALLE DE INVITACIÓN ================= -->
                <div class="lg:col-span-8">
                    <template x-if="invitacionActiva">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                            <!-- Cabecera del Expediente: Datos del estudiante, Modalidad y Botón Ver Anteproyecto -->
                            <div class="p-6 md:p-8 border-b border-gray-200 bg-gray-50/60 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-600" x-text="'Expediente #' + invitacionActiva.folio"></span>
                                        <span class="bg-indigo-100 text-indigo-900 text-[11px] font-extrabold px-2.5 py-0.5 rounded-full" x-text="'Modalidad: ' + invitacionActiva.modalidad"></span>
                                    </div>
                                    <h2 class="text-xl font-extrabold text-gray-900" x-text="invitacionActiva.alumno"></h2>
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-gray-600">
                                        <span>No. Cuenta: <strong class="text-gray-800" x-text="invitacionActiva.cuenta"></strong></span>
                                        <span>•</span>
                                        <span>Correo: <strong class="text-gray-800" x-text="invitacionActiva.correo"></strong></span>
                                        <span>•</span>
                                        <span>Área: <strong class="text-gray-800" x-text="invitacionActiva.area"></strong></span>
                                    </div>
                                </div>

                                <!-- ÚNICO BOTÓN EN CABECERA: VER ANTEPROYECTO -->
                                <button type="button" @click="modalAnteproyecto = true"
                                        class="bg-[#130b2e] hover:bg-[#20134a] text-white px-5 py-2.5 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 shadow-sm flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Ver Anteproyecto
                                </button>
                            </div>

                            <!-- Título y Modalidad del Proyecto -->
                            <div class="p-6 md:p-8 border-b border-gray-200 space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="bg-gray-50 p-3.5 rounded-lg border border-gray-200">
                                        <span class="block text-[10px] font-bold uppercase text-gray-400 tracking-wider">Modalidad del Proyecto</span>
                                        <span class="text-sm font-extrabold text-indigo-900 mt-0.5 block" x-text="invitacionActiva.modalidad"></span>
                                    </div>
                                    <div class="bg-gray-50 p-3.5 rounded-lg border border-gray-200">
                                        <span class="block text-[10px] font-bold uppercase text-gray-400 tracking-wider">Rol Solicitado al Docente</span>
                                        <span class="text-sm font-extrabold text-gray-900 mt-0.5 block" x-text="invitacionActiva.rolInvitado"></span>
                                    </div>
                                </div>

                                <div>
                                    <h3 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-2">Título del Proyecto</h3>
                                    <p class="text-sm font-semibold text-gray-900 bg-gray-50 p-4 rounded-lg border border-gray-200" x-text="invitacionActiva.titulo"></p>
                                </div>
                            </div>

                            <!-- COMPONENTE DE DECISIÓN DE INVITACIÓN -->
                            <div x-show="!respuestaEnviada" class="p-6 md:p-8">
                                
                                <!-- Aviso de Invitación al Docente -->
                                <div class="bg-indigo-50/80 border border-indigo-200 rounded-xl p-4 mb-6 flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-extrabold text-indigo-950">Has sido invitado a participar en este proyecto</h3>
                                        <p class="text-xs text-indigo-800 mt-0.5 leading-relaxed">
                                            El estudiante <strong x-text="invitacionActiva.alumno"></strong> solicita tu participación como <strong x-text="invitacionActiva.rolInvitado"></strong>. Revisa el anteproyecto y decide si deseas aceptar o rechazar la invitación.
                                        </p>
                                    </div>
                                </div>

                                <!-- Selector de Respuesta: Aceptar vs Rechazar -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                                    <button type="button" @click="decision = 'aceptar'"
                                            :class="decision === 'aceptar' ? 'border-green-600 bg-green-50 ring-2 ring-green-200' : 'border-gray-200 bg-white hover:bg-gray-50'"
                                            class="p-4 rounded-xl border-2 text-left transition flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-gray-900">Aceptar Invitación</p>
                                            <p class="text-xs text-gray-500 mt-0.5">Confirma tu participación y notifica al alumno.</p>
                                        </div>
                                    </button>

                                    <button type="button" @click="decision = 'rechazar'"
                                            :class="decision === 'rechazar' ? 'border-red-600 bg-red-50 ring-2 ring-red-200' : 'border-gray-200 bg-white hover:bg-gray-50'"
                                            class="p-4 rounded-xl border-2 text-left transition flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm text-gray-900">Rechazar Invitación</p>
                                            <p class="text-xs text-gray-500 mt-0.5">Declina la solicitud e indica un breve motivo.</p>
                                        </div>
                                    </button>
                                </div>

                                <!-- SI ACEPTA: Botón de confirmación directa -->
                                <div x-show="decision === 'aceptar'" x-transition class="flex justify-end pt-2">
                                    <button type="button" @click="confirmarRespuesta()"
                                            class="bg-[#10b981] hover:bg-[#059669] text-white px-8 py-3 rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        Aceptar y Notificar al Alumno
                                    </button>
                                </div>

                                <!-- SI RECHAZA: Pequeño campo de comentario únicamente -->
                                <div x-show="decision === 'rechazar'" style="display: none;" x-transition class="space-y-4">
                                    <div class="bg-red-50/50 border border-red-200 rounded-xl p-4">
                                        <label class="block text-xs font-bold text-red-900 mb-1.5">Motivo del rechazo (Comentario breve para el alumno)</label>
                                        <textarea x-model="motivoRechazo" rows="3"
                                                  placeholder="Ej. Por el momento tengo el cupo completo de dirección de tesis para este semestre..."
                                                  class="w-full rounded-lg border-gray-300 bg-white text-sm text-gray-900 focus:border-red-500 focus:ring-red-500"></textarea>
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="button" @click="confirmarRespuesta()"
                                                class="bg-[#d33a36] hover:bg-red-700 text-white px-8 py-3 rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2">
                                            Rechazar Invitación
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- ALERTA POST-RESPUESTA -->
                            <div x-show="respuestaEnviada" style="display: none;" x-transition class="p-8 text-center bg-gray-50">
                                <!-- Alerta si Aceptó -->
                                <template x-if="decision === 'aceptar'">
                                    <div class="bg-green-50 border border-green-200 rounded-xl p-6 max-w-lg mx-auto">
                                        <div class="w-12 h-12 rounded-full bg-green-100 text-green-600 mx-auto mb-3 flex items-center justify-center">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <h3 class="text-lg font-extrabold text-green-900 mb-1">¡Invitación Aceptada!</h3>
                                        <p class="text-sm text-green-800 mb-4">Se ha enviado la notificación de aceptación al alumno <strong x-text="invitacionActiva.alumno"></strong> para continuar con el trámite de su F1.</p>
                                        <button type="button" @click="respuestaEnviada = false" class="bg-white border border-green-300 text-green-900 px-5 py-2 rounded-lg text-xs font-bold hover:bg-green-100 transition">Cambiar respuesta</button>
                                    </div>
                                </template>

                                <!-- Alerta si Rechazó -->
                                <template x-if="decision === 'rechazar'">
                                    <div class="bg-red-50 border border-red-200 rounded-xl p-6 max-w-lg mx-auto">
                                        <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 mx-auto mb-3 flex items-center justify-center">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </div>
                                        <h3 class="text-lg font-extrabold text-red-900 mb-1">Invitación Rechazada</h3>
                                        <p class="text-sm text-red-800 mb-2">Se ha notificado al estudiante junto con tu comentario:</p>
                                        <p class="text-xs italic bg-white border border-red-200 text-gray-700 p-3 rounded-lg mb-4" x-text="'&quot;' + motivoRechazo + '&quot;'"></p>
                                        <button type="button" @click="respuestaEnviada = false" class="bg-white border border-red-300 text-red-900 px-5 py-2 rounded-lg text-xs font-bold hover:bg-red-100 transition">Cambiar respuesta</button>
                                    </div>
                                </template>
                            </div>

                        </div>
                    </template>
                </div>

            </div>
        </div>

        <!-- ================= MODAL: VER ANTEPROYECTO (SIN FORMA 1) ================= -->
        <div x-show="modalAnteproyecto" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div x-show="modalAnteproyecto" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-80" @click="modalAnteproyecto = false"></div>

                <div x-show="modalAnteproyecto" x-transition class="relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden border border-gray-200">
                    
                    <div class="bg-[#11052b] text-white px-6 py-4 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <h3 class="text-sm font-bold">Anteproyecto Adjunto por el Alumno</h3>
                        </div>
                        <button type="button" @click="modalAnteproyecto = false" class="text-gray-300 hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <div class="p-6 md:p-8 max-h-[75vh] overflow-y-auto">
                        <template x-if="invitacionActiva">
                            <div class="space-y-4 text-center">
                                <div class="w-14 h-14 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center mx-auto">
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>
                                </div>

                                <div>
                                    <h4 class="text-base font-extrabold text-gray-900" x-text="invitacionActiva.archivoPdf"></h4>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Sustentante: <span class="font-semibold text-gray-700" x-text="invitacionActiva.alumno"></span> • 
                                        Modalidad: <span class="font-semibold text-indigo-700" x-text="invitacionActiva.modalidad"></span>
                                    </p>
                                </div>

                                <div class="text-left bg-gray-50 p-5 rounded-xl border border-gray-200 text-xs text-gray-700 space-y-2">
                                    <p class="font-bold text-gray-900 uppercase">Título del Protocolo:</p>
                                    <p class="font-semibold text-gray-800" x-text="invitacionActiva.titulo"></p>
                                    <p class="font-bold text-gray-900 uppercase pt-2">Síntesis del Anteproyecto:</p>
                                    <p class="leading-relaxed" x-text="invitacionActiva.resumenProtocolo"></p>
                                </div>

                                <div class="pt-2 flex justify-center gap-3">
                                    <button type="button" @click="alert('Descargando ' + invitacionActiva.archivoPdf)"
                                            class="bg-[#130b2e] hover:bg-indigo-900 text-white px-6 py-2.5 rounded-xl text-xs font-bold transition flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        Descargar Anteproyecto (PDF)
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="bg-gray-50 px-6 py-3 border-t border-gray-200 flex justify-end">
                        <button type="button" @click="modalAnteproyecto = false" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-lg text-xs font-bold transition">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function invitacionDocenteF1() {
            return {
                modalAnteproyecto: false,
                decision: 'aceptar',
                respuestaEnviada: false,
                motivoRechazo: '',

                invitaciones: [
                    {
                        id: 1,
                        folio: 'F1-2026-084',
                        alumno: 'NUÑEZ BADILLO ARMANDO ADAIR',
                        cuenta: '320191963',
                        correo: 'armando@comunidad.unam.mx',
                        modalidad: 'Tesis',
                        area: 'Psicología Clínica y de la Salud',
                        rolInvitado: 'Director(a) de Proyecto',
                        titulo: 'Efectividad de las intervenciones cognitivo-conductuales digitales en estudiantes universitarios con ansiedad académica.',
                        archivoPdf: 'anteproyecto_nunez_2026.pdf',
                        resumenProtocolo: 'Protocolo de investigación orientado a evaluar el impacto de intervenciones digitales basadas en terapia cognitivo-conductual para reducir niveles de ansiedad académica en estudiantes de licenciatura.',
                        estatus: 'pendiente'
                    },
                    {
                        id: 2,
                        folio: 'F1-2026-085',
                        alumno: 'BONILLA VAZQUEZ ALEJANDRA',
                        cuenta: '307233530',
                        correo: 'psico_ale@outlook.com',
                        modalidad: 'Tesina',
                        area: 'Psicología Educativa',
                        rolInvitado: 'Revisor(a) de Proyecto',
                        titulo: 'Estrategias de autorregulación emocional en adolescentes de nivel medio superior.',
                        archivoPdf: 'anteproyecto_bonilla_2026.pdf',
                        resumenProtocolo: 'Revisión documental y propuesta de intervención psicoeducativa enfocada en el fortalecimiento de la autorregulación emocional en estudiantes de bachillerato.',
                        estatus: 'pendiente'
                    }
                ],

                invitacionActiva: null,

                init() {
                    this.invitacionActiva = this.invitaciones[0];
                },

                seleccionarInvitacion(item) {
                    this.invitacionActiva = item;
                    this.respuestaEnviada = false;
                    this.decision = 'aceptar';
                    this.motivoRechazo = '';
                },

                confirmarRespuesta() {
                    if (this.decision === 'rechazar' && this.motivoRechazo.trim() === '') {
                        alert('Por favor escribe un breve comentario indicando el motivo del rechazo.');
                        return;
                    }

                    if (this.decision === 'aceptar') {
                        this.invitacionActiva.estatus = 'aceptada';
                        alert('Se ha enviado la notificación de aceptación al alumno ' + this.invitacionActiva.alumno + '.');
                    } else {
                        this.invitacionActiva.estatus = 'rechazada';
                    }

                    this.respuestaEnviada = true;
                }
            }
        }
    </script>
</x-layouts.app>