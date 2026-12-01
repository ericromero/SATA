<x-layouts.app>
    <div class="py-12 bg-gray-50 min-h-screen" x-data="cargaDocumentoF2()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Navegación Superior -->
            <div class="mb-8">
                <a href="{{ route('titulacion.menu_f2') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1 mb-2 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Volver al Menú Carga de F2
                </a>
                <div class="flex items-center gap-3">
                    <span class="bg-[#130b2e] text-white text-xs font-extrabold px-2.5 py-1 rounded-lg">PASO 01</span>
                    <h1 class="text-3xl font-extrabold text-[#11052b] tracking-tight">Cargar Documento Final</h1>
                </div>
                <p class="text-sm text-gray-500 mt-1">Sube la versión concluida de tu trabajo recepcional en PDF para solicitar el Visto Bueno de tu Director y Revisor.</p>
            </div>

            <!-- ================= ETAPA 1: CARGA DEL TRABAJO FINAL (PDF) ================= -->
            <div x-show="!solicitudEnviada" x-transition class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 md:p-8">
                    <div class="mb-6">
                        <span class="text-xs font-bold uppercase text-indigo-600 tracking-wider">Proyecto Registrado (F1 Concluido)</span>
                        <h3 class="text-base font-bold text-gray-900 mt-1">Efectividad de las intervenciones cognitivo-conductuales digitales en estudiantes universitarios con ansiedad académica.</h3>
                    </div>

                    <input type="file" x-ref="inputTrabajoFinal" accept=".pdf" class="hidden" @change="seleccionarArchivo($event)">

                    <!-- Zona Drag & Drop PDF -->
                    <div @click="$refs.inputTrabajoFinal.click()"
                         :class="archivoNombre ? 'border-indigo-500 bg-indigo-50/40' : 'border-gray-300 bg-gray-50 hover:border-indigo-500 hover:bg-indigo-50/30'"
                         class="w-full border-2 border-dashed rounded-2xl py-12 px-6 flex flex-col items-center justify-center cursor-pointer transition-all text-center">

                        <template x-if="!archivoNombre">
                            <div class="flex flex-col items-center">
                                <div class="w-14 h-14 bg-white rounded-2xl shadow-sm border border-gray-200 flex items-center justify-center text-indigo-600 mb-4">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                </div>
                                <p class="text-sm font-bold text-gray-800">Haz clic para seleccionar el PDF de tu Trabajo Final</p>
                                <p class="text-xs text-gray-500 mt-1">Formato único permitido: PDF • Tamaño máximo: 20 MB</p>
                            </div>
                        </template>

                        <template x-if="archivoNombre">
                            <div class="flex flex-col items-center">
                                <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center text-green-600 mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <p class="text-sm font-extrabold text-[#11052b]" x-text="archivoNombre"></p>
                                <p class="text-xs text-gray-500 mt-0.5" x-text="'Tamaño: ' + archivoTamano"></p>
                                <span class="mt-3 text-xs font-bold text-indigo-600 underline">Cambiar archivo PDF</span>
                            </div>
                        </template>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="mt-8 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <button type="button" @click="limpiar()" class="w-full sm:w-auto bg-white border border-gray-300 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
                            Limpiar selección
                        </button>

                        <button type="button" @click="subirYSolicitarVoBo()" :disabled="procesando"
                                class="w-full sm:w-auto bg-[#130b2e] hover:bg-[#20134a] text-white px-8 py-3 rounded-xl text-sm font-bold shadow-md transition flex items-center justify-center gap-2">
                            <svg x-show="procesando" style="display: none;" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span x-text="procesando ? 'Subiendo PDF y notificando...' : 'Subir Trabajo Final y Solicitar Visto Bueno'"></span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ================= ETAPA 2: SOLICITUD DE VISTO BUENO (DIRECTOR Y REVISOR) ================= -->
            <div x-show="solicitudEnviada" style="display: none;" x-transition class="space-y-6">

                <!-- Simulador discreto para demostración -->
                <div class="bg-indigo-50/80 border border-indigo-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-extrabold text-indigo-950 uppercase tracking-wider">Simulador de Respuesta Docente (VoBo)</p>
                        <p class="text-xs text-indigo-800">Marca las casillas para simular el Visto Bueno de tu Director y Revisor tras revisar el PDF:</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-lg border border-indigo-200 shadow-2xs">
                            <input type="checkbox" x-model="voboDirector" class="rounded text-green-600 focus:ring-green-500">
                            <span class="text-xs font-bold text-gray-800">VoBo Director</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-white px-3 py-1.5 rounded-lg border border-indigo-200 shadow-2xs">
                            <input type="checkbox" x-model="voboRevisor" class="rounded text-green-600 focus:ring-green-500">
                            <span class="text-xs font-bold text-gray-800">VoBo Revisor</span>
                        </label>
                    </div>
                </div>

                <!-- Tarjeta de Seguimiento del VoBo -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4 mb-6">
                        <div>
                            <span class="text-xs font-bold uppercase text-indigo-600">Documento cargado: <span class="underline" x-text="archivoNombre"></span></span>
                            <h2 class="text-lg font-extrabold text-gray-900 mt-0.5">Estatus de Visto Bueno del Trabajo Final</h2>
                        </div>
                        <span x-show="!voboCompleto" class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Esperando Visto Bueno
                        </span>
                        <span x-show="voboCompleto" style="display: none;" class="inline-flex items-center gap-1.5 bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">
                            ✓ Visto Bueno Aprobado (2/2)
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <!-- Tarjeta Director -->
                        <div class="p-4 rounded-xl border-2 transition"
                             :class="voboDirector ? 'bg-green-50/50 border-green-500' : 'bg-amber-50/50 border-amber-300'">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider" :class="voboDirector ? 'text-green-700' : 'text-amber-700'">1. Director(a) de Proyecto</span>
                                <span x-show="voboDirector" class="text-xs font-extrabold text-green-700">✓ VoBo Otorgado</span>
                                <span x-show="!voboDirector" class="text-xs font-bold text-amber-700 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Pendiente
                                </span>
                            </div>
                            <p class="text-sm font-bold text-gray-900">DRA. CÁRDENAS LÓPEZ MARÍA GEORGINA</p>
                        </div>

                        <!-- Tarjeta Revisor -->
                        <div class="p-4 rounded-xl border-2 transition"
                             :class="voboRevisor ? 'bg-green-50/50 border-green-500' : 'bg-amber-50/50 border-amber-300'">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider" :class="voboRevisor ? 'text-green-700' : 'text-amber-700'">2. Revisor(a) de Proyecto</span>
                                <span x-show="voboRevisor" class="text-xs font-extrabold text-green-700">✓ VoBo Otorgado</span>
                                <span x-show="!voboRevisor" class="text-xs font-bold text-amber-700 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Pendiente
                                </span>
                            </div>
                            <p class="text-sm font-bold text-gray-900">DRA. ROJAS FERNÁNDEZ GILDA TERESA</p>
                        </div>
                    </div>

                    <!-- Aviso cuando falta algún VoBo -->
                    <div x-show="!voboCompleto" class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs text-amber-900 mb-6">
                        Tu trabajo final ya fue enviado a revisión de Director y Revisor. Una vez que ambos registren su <strong>Visto Bueno</strong>, se habilitará el botón para pasar a la generación del Formato F2.
                    </div>

                    <!-- Botones finales -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-gray-100">
                        <button type="button" @click="solicitudEnviada = false; voboDirector = false; voboRevisor = false;"
                                class="w-full sm:w-auto text-xs font-bold text-gray-500 hover:text-indigo-600 underline">
                            Subir una nueva versión del PDF
                        </button>

                        <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
                            <a href="{{ route('titulacion.menu_f2') }}" class="w-full sm:w-auto text-center bg-gray-100 hover:bg-gray-200 text-gray-800 px-5 py-3 rounded-xl text-xs font-bold transition">
                                Volver al Menú F2
                            </a>

                            <a x-show="voboCompleto" style="display: none;" href="{{ route('titulacion.generador_f2') }}"
                               class="w-full sm:w-auto text-center bg-[#130b2e] hover:bg-[#20134a] text-white px-7 py-3 rounded-xl text-sm font-bold shadow-md transition">
                                Continuar a Generador de Formato F2 →
                            </a>

                            <button x-show="!voboCompleto" type="button" disabled
                                    class="w-full sm:w-auto bg-gray-200 text-gray-400 px-7 py-3 rounded-xl text-sm font-bold cursor-not-allowed">
                                Generador F2 (Requiere ambos VoBo)
                            </button>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script>
        function cargaDocumentoF2() {
            return {
                archivoNombre: '',
                archivoTamano: '',
                procesando: false,
                solicitudEnviada: false,
                voboDirector: false,
                voboRevisor: false,

                get voboCompleto() {
                    return this.voboDirector && this.voboRevisor;
                },

                seleccionarArchivo(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    if (file.type !== 'application/pdf') {
                        alert('Solo se permiten archivos en formato PDF.');
                        event.target.value = '';
                        return;
                    }

                    this.archivoNombre = file.name;
                    this.archivoTamano = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
                },

                limpiar() {
                    this.archivoNombre = '';
                    this.archivoTamano = '';
                    this.$refs.inputTrabajoFinal.value = '';
                },

                subirYSolicitarVoBo() {
                    if (!this.archivoNombre) {
                        alert('Por favor selecciona el archivo PDF de tu trabajo final.');
                        return;
                    }
                    this.procesando = true;
                    setTimeout(() => {
                        this.procesando = false;
                        this.solicitudEnviada = true;
                    }, 700);
                }
            }
        }
    </script>
</x-layouts.app>