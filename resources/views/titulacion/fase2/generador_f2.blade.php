<x-layouts.app>
    <div class="py-12 bg-gray-50 min-h-screen" x-data="generadorF2()">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Navegación Superior -->
            <div class="mb-8">
                <a href="{{ route('titulacion.menu_f2') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1 mb-2 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Volver al Menú Carga de F2
                </a>
                <div class="flex items-center gap-3">
                    <span class="bg-[#130b2e] text-white text-xs font-extrabold px-2.5 py-1 rounded-lg">PASO 02</span>
                    <h1 class="text-3xl font-extrabold text-[#11052b] tracking-tight">Generador de Formato F2</h1>
                </div>
                <p class="text-sm text-gray-500 mt-1">Selecciona el cuerpo de sínodo asignado por Coordinación, verifica la aceptación de sus 3 integrantes y genera tu Forma 2.</p>
            </div>

            <!-- ================= ESTADO 1: SELECCIÓN DE CUERPO DE SÍNODO Y VALIDACIÓN ================= -->
            <div x-show="!f2Generado" x-transition class="space-y-6">

                <!-- Resumen del Expediente Heredado de F1 -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-4 mb-4">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Datos Precargados del Sistema</span>
                            <h2 class="text-base font-bold text-gray-900">Expediente del Sustentante</h2>
                        </div>
                        <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">✓ VoBo Director y Revisor OK</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                            <p class="text-[11px] font-bold uppercase text-gray-400">Pasante</p>
                            <p class="font-bold text-gray-900 mt-0.5" x-text="datosAlumno.nombre"></p>
                            <p class="text-xs text-gray-500" x-text="'Cuenta: ' + datosAlumno.cuenta"></p>
                        </div>
                        <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                            <p class="text-[11px] font-bold uppercase text-gray-400">Opción y Procedencia</p>
                            <p class="font-bold text-gray-900 mt-0.5" x-text="datosAlumno.modalidad"></p>
                            <p class="text-xs text-gray-500" x-text="'Sistema: ' + datosAlumno.sistema"></p>
                        </div>
                        <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                            <p class="text-[11px] font-bold uppercase text-gray-400">Área Académica</p>
                            <p class="font-bold text-gray-900 mt-0.5" x-text="datosAlumno.area"></p>
                            <p class="text-xs text-gray-500">Plan de Estudios Vigente</p>
                        </div>
                    </div>

                    <div class="mt-4 bg-gray-50 p-3.5 rounded-xl border border-gray-100">
                        <p class="text-[11px] font-bold uppercase text-gray-400">Título del Trabajo Recepcional</p>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5" x-text="datosAlumno.titulo"></p>
                    </div>
                </div>

                <!-- Propuesta del Jurado: Presidente y Vocal Fijos + Selector de Cuerpo de Sínodo -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-gray-100 pb-4 mb-6">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Integración del Jurado Examinador (Sínodo)</h2>
                            <p class="text-xs text-gray-500">Presidente y Vocal provienen de F1. Selecciona el cuerpo de 3 sinodales asignado por Coordinación.</p>
                        </div>
                        <a href="{{ route('titulacion.buscador_docentes') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 underline">
                            Consultar perfiles en Buscador →
                        </a>
                    </div>

                    <!-- Base Fija desde F1: Presidente y Vocal -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="bg-indigo-50/50 border border-indigo-200 rounded-xl p-4">
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-extrabold uppercase text-indigo-900">1. Presidente (Director)</label>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold bg-indigo-100 text-indigo-800 px-2.5 py-0.5 rounded-full">
                                    🔒 Vinculado F1
                                </span>
                            </div>
                            <div class="w-full rounded-lg border border-indigo-200 bg-white/80 px-3.5 py-2 text-sm font-bold text-gray-800" x-text="juradoBase.presidente"></div>
                        </div>

                        <div class="bg-indigo-50/50 border border-indigo-200 rounded-xl p-4">
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-extrabold uppercase text-indigo-900">2. Vocal (Revisor)</label>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold bg-indigo-100 text-indigo-800 px-2.5 py-0.5 rounded-full">
                                    🔒 Vinculado F1
                                </span>
                            </div>
                            <div class="w-full rounded-lg border border-indigo-200 bg-white/80 px-3.5 py-2 text-sm font-bold text-gray-800" x-text="juradoBase.vocal"></div>
                        </div>
                    </div>

                    <!-- SELECTOR COMPRIMIDO: CUERPO DE SÍNODO (SUGERIDO POR COORDINACIÓN) -->
                    <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 mb-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                            <label class="text-sm font-extrabold text-gray-900">Selecciona el cuerpo que estará en tu sínodo</label>
                            <span class="text-[11px] font-bold text-indigo-700 bg-indigo-100 px-2.5 py-0.5 rounded-full w-fit">Asignación de Coordinación</span>
                        </div>
                        <p class="text-xs text-gray-500 mb-3">Elige la terna de sinodales (Secretario y Suplentes) propuesta por la Coordinación según la afinidad temática de tu proyecto.</p>

                        <select x-model="cuerpoSeleccionadoId" @change="seleccionarCuerpo()"
                                class="w-full rounded-xl border-gray-300 bg-white text-sm font-semibold text-gray-900 py-3 px-4 shadow-2xs focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Selecciona el cuerpo que estará en tu sínodo --</option>
                            <template x-for="cuerpo in cuerposDisponibles" :key="cuerpo.id">
                                <option :value="cuerpo.id" x-text="cuerpo.nombre + ' — (' + cuerpo.especialidad + ')'"></option>
                            </template>
                        </select>
                    </div>

                    <!-- TARJETAS DE LOS 3 SUJETOS DEL SÍNODO CON SEMÁFORO DE VALIDACIÓN -->
                    <div x-show="cuerpoActual" style="display: none;" x-transition class="space-y-4">
                        
                        <!-- Barra de estado y simulador rápido para pruebas -->
                        <div class="flex flex-wrap items-center justify-between gap-3 bg-white border border-gray-200 rounded-xl px-4 py-3">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-extrabold text-gray-700">Validación de Invitaciones al Sínodo:</span>
                                <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full"
                                      :class="todosAceptados ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800'"
                                      x-text="conteoAceptados + ' / 3 Aceptados'"></span>
                            </div>

                            <!-- Botón rápido para probar la aceptación de los 3 sujetos -->
                            <div class="flex items-center gap-2">
                                <button type="button" @click="aceptarTodos()" class="text-[11px] font-bold bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded-lg transition">
                                    Simular 3 Aceptados (Verde)
                                </button>
                                <button type="button" @click="reiniciarEstados()" class="text-[11px] font-bold bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1 rounded-lg transition">
                                    Resetear
                                </button>
                            </div>
                        </div>

                        <!-- Grid de los 3 Integrantes Iluminados según Estado -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <template x-for="(miembro, idx) in miembrosSinodo" :key="idx">
                                <div class="rounded-2xl border-2 p-4 transition-all duration-200 flex flex-col justify-between shadow-2xs"
                                     :class="{
                                         'bg-green-50/70 border-green-500': miembro.estado === 'aceptado',
                                         'bg-amber-50/70 border-amber-400': miembro.estado === 'pendiente',
                                         'bg-red-50/70 border-red-500': miembro.estado === 'rechazado'
                                     }">
                                    <div>
                                        <!-- Encabezado de tarjeta: Cargo + Badge Semáforo -->
                                        <div class="flex items-center justify-between gap-2 mb-2">
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-gray-600" x-text="miembro.cargo"></span>

                                            <!-- VERDE: ACEPTADO -->
                                            <span x-show="miembro.estado === 'aceptado'" class="inline-flex items-center gap-1 bg-green-600 text-white text-[10px] font-extrabold px-2.5 py-0.5 rounded-full">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                                Aceptado
                                            </span>

                                            <!-- AMARILLO: PENDIENTE CON RELOJITO -->
                                            <span x-show="miembro.estado === 'pendiente'" class="inline-flex items-center gap-1 bg-amber-400 text-amber-950 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Pendiente
                                            </span>

                                            <!-- ROJO: RECHAZADO -->
                                            <span x-show="miembro.estado === 'rechazado'" class="inline-flex items-center gap-1 bg-red-600 text-white text-[10px] font-extrabold px-2.5 py-0.5 rounded-full">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                Rechazado
                                            </span>
                                        </div>

                                        <!-- Nombre del Sinodal -->
                                        <p class="text-sm font-extrabold text-gray-900 leading-snug mb-1" x-text="miembro.nombre"></p>
                                        <p class="text-[11px] text-gray-600" x-text="miembro.adscripcion"></p>
                                    </div>

                                    <!-- Selector de estado individual (para probar cada color en vivo) -->
                                    <div class="mt-4 pt-3 border-t border-black/10 flex items-center justify-between gap-1">
                                        <span class="text-[10px] font-bold text-gray-500">Simular:</span>
                                        <div class="flex gap-1">
                                            <button type="button" @click="miembro.estado = 'aceptado'" title="Aceptado (Verde)"
                                                    class="w-5 h-5 rounded-full bg-green-500 hover:ring-2 ring-green-300 transition"></button>
                                            <button type="button" @click="miembro.estado = 'pendiente'" title="Pendiente (Amarillo)"
                                                    class="w-5 h-5 rounded-full bg-amber-400 hover:ring-2 ring-amber-300 transition"></button>
                                            <button type="button" @click="miembro.estado = 'rechazado'" title="Rechazado (Rojo)"
                                                    class="w-5 h-5 rounded-full bg-red-500 hover:ring-2 ring-red-300 transition"></button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Alerta si alguno rechazó (Rojo) -->
                        <div x-show="hayRechazado" style="display: none;" class="bg-red-50 border-l-4 border-red-600 p-4 rounded-r-xl text-xs text-red-800">
                            <strong>Atención:</strong> Uno o más integrantes del cuerpo de sínodo rechazaron la invitación. Selecciona otro cuerpo sugerido por Coordinación o solicita una reasignación.
                        </div>
                    </div>

                    <!-- Botón de Generación (Solo activo cuando los 3 sinodales están en Verde) -->
                    <div class="mt-8 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <p class="text-xs text-gray-500">
                            <span x-show="!cuerpoActual">Selecciona un cuerpo de sínodo para visualizar a sus 3 integrantes.</span>
                            <span x-show="cuerpoActual && !todosAceptados" style="display: none;" class="text-amber-700 font-semibold">La generación de F2 se habilitará cuando los 3 sinodales acepten la invitación (verde).</span>
                            <span x-show="todosAceptados" style="display: none;" class="text-green-700 font-bold">✓ Los 3 sinodales han aceptado. Listo para generar Forma 2.</span>
                        </p>

                        <button type="button" @click="procesarGeneracionF2()" :disabled="!todosAceptados || procesando"
                                :class="todosAceptados ? 'bg-[#130b2e] hover:bg-[#20134a] text-white shadow-md cursor-pointer' : 'bg-gray-200 text-gray-400 cursor-not-allowed'"
                                class="w-full sm:w-auto px-8 py-3.5 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2">
                            <svg x-show="procesando" style="display: none;" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span x-text="procesando ? 'Generando Formato F2...' : 'Generar Formato F2'"></span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- ================= ESTADO 2: GENERACIÓN EXITOSA Y DETALLES ================= -->
            <div x-show="f2Generado" style="display: none;" x-transition class="space-y-6">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 text-center">
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-2xs">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path></svg>
                    </div>

                    <h2 class="text-2xl font-extrabold text-gray-900 italic">¡¡Generación Exitosa!!</h2>
                    <p class="text-sm text-gray-600 italic mt-1 max-w-2xl mx-auto">
                        El formato F2 ha sido procesado correctamente con tu cuerpo de sínodo aceptado y está listo para revisión.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-2xl mx-auto mt-8">
                        <button type="button" @click="modalF2Visible = true"
                                class="w-full bg-[#130b2e] hover:bg-[#20134a] text-white py-3.5 px-6 rounded-xl text-sm font-extrabold uppercase tracking-wider shadow-md transition flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            Vista Previa
                        </button>

                        <button type="button" @click="descargarPDF()"
                                class="w-full bg-[#130b2e] hover:bg-[#20134a] text-white py-3.5 px-6 rounded-xl text-sm font-extrabold uppercase tracking-wider shadow-md transition flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Descargar Formato F2
                        </button>
                    </div>
                </div>

                <!-- Detalles del Documento -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                    <h3 class="text-center text-sm font-extrabold text-gray-800 italic mb-6">Detalles del documento</h3>

                    <div class="bg-gray-50 rounded-xl border border-gray-200 divide-y divide-gray-200">
                        <div class="p-4 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-extrabold text-gray-800">Folio de registro</p>
                                <p class="text-sm text-gray-600 italic mt-0.5" x-text="folioRegistro"></p>
                            </div>
                        </div>
                        <div class="p-4 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-extrabold text-gray-800">Fecha de generación</p>
                                <p class="text-sm text-gray-600 italic mt-0.5" x-text="'Generado el ' + fechaGeneracion"></p>
                            </div>
                        </div>
                        <div class="p-4 flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-extrabold text-gray-800">Título Trabajo / Proyecto</p>
                                <p class="text-sm text-gray-600 italic mt-0.5" x-text="datosAlumno.titulo"></p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex flex-col items-center">
                        <template x-if="!enviadoARevision">
                            <div class="w-full max-w-md flex flex-col items-center gap-3">
                                <button type="button" @click="enviadoARevision = true"
                                        class="w-full bg-[#130b2e] hover:bg-[#20134a] text-white py-3.5 px-8 rounded-xl text-base font-extrabold italic shadow-lg transition">
                                    Enviar a revisión
                                </button>
                                <button type="button" @click="f2Generado = false" class="text-xs text-gray-500 hover:text-indigo-600 underline">
                                    Volver a selección de sínodo
                                </button>
                            </div>
                        </template>

                        <template x-if="enviadoARevision">
                            <div class="w-full bg-green-50 border border-green-200 rounded-xl p-5 text-center">
                                <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 mb-2">
                                    Estatus actualizado: En Revisión por Sínodo
                                </span>
                                <p class="text-sm font-bold text-green-900">¡Tu Formato F2 y trabajo final han sido turnados a los sinodales!</p>
                                <div class="mt-4">
                                    <a href="{{ route('titulacion.menu_f2') }}" class="bg-white border border-gray-300 text-gray-800 px-5 py-2.5 rounded-lg text-xs font-bold hover:bg-gray-50 transition">
                                        Volver al Menú Carga de F2
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

        </div>

        <!-- ================= MODAL OFICIAL: FORMA 2 ================= -->
        <div x-show="modalF2Visible" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div x-show="modalF2Visible" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-80" @click="modalF2Visible = false"></div>

                <div x-show="modalF2Visible" x-transition class="relative bg-white rounded-2xl shadow-2xl max-w-4xl w-full p-6 md:p-10 text-gray-900 border-t-8 border-[#130b2e]">
                    
                    <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-6">
                        <h3 class="text-lg md:text-xl font-bold text-gray-900">Se ha creado tu F2 con el Sínodo validado</h3>
                        <button type="button" @click="modalF2Visible = false" class="bg-gray-100 hover:bg-gray-200 text-gray-600 p-2 rounded-full transition">✕</button>
                    </div>

                    <div class="border border-gray-300 p-6 md:p-10 bg-white shadow-inner max-h-[70vh] overflow-y-auto text-xs leading-relaxed">
                        <div class="flex justify-between items-start mb-6">
                            <div class="w-24 text-center">
                                <div class="w-14 h-16 border border-gray-400 mx-auto flex items-center justify-center text-[9px] font-bold text-gray-500">UNAM</div>
                                <p class="text-[7px] uppercase font-bold mt-1">Universidad Nacional Autónoma de México</p>
                            </div>
                            <div class="text-center flex-1">
                                <p class="font-bold uppercase">División de Estudios Profesionales</p>
                                <p class="font-bold uppercase">Facultad de Psicología</p>
                                <p class="font-extrabold uppercase mt-1">FORMA 2</p>
                            </div>
                            <div class="w-24 text-center">
                                <div class="w-14 h-14 border border-gray-400 mx-auto flex items-center justify-center text-[9px] font-bold text-gray-500">PSI</div>
                                <p class="text-[8px] font-bold mt-1">Facultad de Psicología</p>
                            </div>
                        </div>

                        <div class="flex justify-end mb-6">
                            <p class="font-bold uppercase text-[11px]">SISTEMA DE PROCEDENCIA: <span class="underline font-normal" x-text="datosAlumno.sistema"></span></p>
                        </div>

                        <div class="mb-6 font-bold uppercase text-[11px] leading-snug">
                            <p>DR. GERMÁN PALAFOX PALAFOX</p>
                            <p>DIRECTOR, FACULTAD DE PSICOLOGÍA</p>
                            <p>PRESENTE</p>
                        </div>

                        <p class="mb-6 text-justify">
                            Me permito proponer a usted el jurado que examinará a el pasante
                            <span class="font-bold uppercase underline px-1" x-text="datosAlumno.nombre"></span>
                            con número de cuenta: <span class="font-bold underline px-1" x-text="datosAlumno.cuenta"></span>
                            quien sustentará la <span class="font-bold uppercase" x-text="datosAlumno.modalidad"></span> cuyo título es:
                            <span class="font-bold uppercase underline px-1" x-text="datosAlumno.titulo"></span>.
                            Para obtener el Título de: <span class="font-bold">LICENCIADO EN PSICOLOGÍA.</span>
                        </p>

                        <div class="space-y-2.5 mb-8 pl-2 text-[11px]">
                            <p><span class="font-bold inline-block w-28">PRESIDENTE:</span> <span class="uppercase" x-text="juradoBase.presidente"></span></p>
                            <p><span class="font-bold inline-block w-28">VOCAL:</span> <span class="uppercase" x-text="juradoBase.vocal"></span></p>
                            <p><span class="font-bold inline-block w-28">SECRETARIO:</span> <span class="uppercase" x-text="miembrosSinodo[0] ? miembrosSinodo[0].nombre : ''"></span></p>
                            <p><span class="font-bold inline-block w-28">SUPLENTE:</span> <span class="uppercase" x-text="miembrosSinodo[1] ? miembrosSinodo[1].nombre : ''"></span></p>
                            <p><span class="font-bold inline-block w-28">SUPLENTE:</span> <span class="uppercase" x-text="miembrosSinodo[2] ? miembrosSinodo[2].nombre : ''"></span></p>
                        </div>

                        <div class="mb-12 text-[11px]">
                            <p class="font-bold uppercase">ATENTAMENTE</p>
                            <p class="font-bold uppercase">“POR MI RAZA HABLARÁ EL ESPÍRITU”</p>
                            <p>Ciudad Universitaria, Cd. Mx., <span class="underline" x-text="fechaGeneracion"></span></p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="modalF2Visible = false" class="bg-[#130b2e] hover:bg-[#20134a] text-white px-8 py-2.5 rounded-xl text-sm font-extrabold italic shadow-md transition">
                            Regresar
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function generadorF2() {
            return {
                procesando: false,
                f2Generado: false,
                modalF2Visible: false,
                enviadoARevision: false,
                folioRegistro: '#ID-213828129-F2',
                fechaGeneracion: new Date().toLocaleDateString('es-MX', { day: 'numeric', month: 'long', year: 'numeric' }),
                cuerpoSeleccionadoId: '',

                datosAlumno: {
                    nombre: 'NUÑEZ BADILLO ARMANDO ADAIR',
                    cuenta: '320191963',
                    modalidad: 'TESIS',
                    sistema: 'ESCOLARIZADO',
                    area: 'Psicología Clínica y de la Salud',
                    titulo: 'EFECTIVIDAD DE LAS INTERVENCIONES COGNITIVO-CONDUCTUALES DIGITALES EN ESTUDIANTES UNIVERSITARIOS CON ANSIEDAD ACADÉMICA.'
                },

                juradoBase: {
                    presidente: 'DRA. CÁRDENAS LÓPEZ MARÍA GEORGINA',
                    vocal: 'DRA. ROJAS FERNÁNDEZ GILDA TERESA'
                },

                cuerposDisponibles: [
                    {
                        id: 'cuerpo_1',
                        nombre: 'Cuerpo de Sínodo 01 (Sugerido por Coordinación)',
                        especialidad: 'Psicología Clínica y de la Salud',
                        integrantes: [
                            { cargo: '3. Secretario(a)', nombre: 'DR. JUAN VELÁZQUEZ', adscripcion: 'Neurociencias / Clínica', estado: 'aceptado' },
                            { cargo: '4. Suplente 1', nombre: 'MTRO. ERICK ROMERO', adscripcion: 'Psicología Clínica', estado: 'pendiente' },
                            { cargo: '5. Suplente 2', nombre: 'DRA. MANOLA HERNÁNDEZ HERNÁNDEZ', adscripcion: 'Psicología y Salud', estado: 'pendiente' }
                        ]
                    },
                    {
                        id: 'cuerpo_2',
                        nombre: 'Cuerpo de Sínodo 02 (Alternativa Coordinación)',
                        especialidad: 'Intervención Cognitivo-Conductual',
                        integrantes: [
                            { cargo: '3. Secretario(a)', nombre: 'DR. ALONSO PAIPAL', adscripcion: 'Psicología Organizacional', estado: 'aceptado' },
                            { cargo: '4. Suplente 1', nombre: 'DR. JORGE LUIS NEQUIS', adscripcion: 'Metodología y Evaluación', estado: 'rechazado' },
                            { cargo: '5. Suplente 2', nombre: 'MTRO. ERICK ROMERO', adscripcion: 'Psicología Clínica', estado: 'pendiente' }
                        ]
                    }
                ],

                miembrosSinodo: [],

                get cuerpoActual() {
                    return this.cuerposDisponibles.find(c => c.id === this.cuerpoSeleccionadoId) || null;
                },

                get conteoAceptados() {
                    return this.miembrosSinodo.filter(m => m.estado === 'aceptado').length;
                },

                get todosAceptados() {
                    return this.miembrosSinodo.length === 3 && this.conteoAceptados === 3;
                },

                get hayRechazado() {
                    return this.miembrosSinodo.some(m => m.estado === 'rechazado');
                },

                seleccionarCuerpo() {
                    if (!this.cuerpoActual) {
                        this.miembrosSinodo = [];
                        return;
                    }
                    // Clona los 3 integrantes del cuerpo elegido para manejar sus estados de forma reactiva
                    this.miembrosSinodo = JSON.parse(JSON.stringify(this.cuerpoActual.integrantes));
                },

                aceptarTodos() {
                    this.miembrosSinodo.forEach(m => m.estado = 'aceptado');
                },

                reiniciarEstados() {
                    this.seleccionarCuerpo();
                },

                procesarGeneracionF2() {
                    if (!this.todosAceptados) return;
                    this.procesando = true;
                    setTimeout(() => {
                        this.procesando = false;
                        this.f2Generado = true;
                        this.modalF2Visible = true;
                    }, 700);
                },

                descargarPDF() {
                    alert('Descargando archivo oficial: FORMA_2_' + this.datosAlumno.cuenta + '.pdf');
                }
            }
        }
    </script>
</x-layouts.app>