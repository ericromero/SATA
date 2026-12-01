<x-layouts.app>
    <div class="py-12 bg-gray-50 min-h-screen" x-data="observacionesF2()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Botón de regreso exclusivo al Menú Carga de F2 -->
            <div class="mb-6">
                <a href="{{ route('titulacion.menu_f2') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Volver al Menú Carga de F2
                </a>
            </div>

            <!-- Encabezado del Alumno y Folio F2 -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-[#130b2e] text-white flex items-center justify-center font-extrabold text-lg shadow-sm flex-shrink-0">
                        AN
                    </div>
                    <div>
                        <span class="inline-block bg-indigo-100 text-indigo-800 text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-1">
                            Fase II • Evaluación de Sínodo
                        </span>
                        <h1 class="text-2xl font-extrabold text-[#11052b] tracking-tight">Hola, Armando Núñez</h1>
                        <p class="text-gray-500 font-medium text-xs">No. Cuenta: 320191963 • Folio F2: <strong class="text-gray-700">#ID-213828129-F2</strong></p>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-right shadow-2xs">
                    <p class="text-[10px] font-bold uppercase text-gray-400">Ventana de Evaluación</p>
                    <p class="text-xs font-extrabold text-indigo-700">Plazo máximo: 21 días</p>
                </div>
            </div>

            <!-- ================= ESTADO 1: DETALLE DE OBSERVACIONES (E.REV.02) ================= -->
            <div x-show="!enviado" x-transition>

                <!-- Banner de Alerta Código E.REV.02 -->
                <div class="bg-red-50 border-l-4 border-red-600 p-5 rounded-r-xl shadow-xs mb-6 flex items-start gap-4">
                    <div class="bg-red-100 text-red-600 p-2 rounded-full mt-0.5 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="bg-red-600 text-white text-[10px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider">Error E.REV.02</span>
                            <h2 class="text-base sm:text-lg font-extrabold text-red-900">Tu trabajo final requiere ajustes del Sínodo</h2>
                        </div>
                        <p class="text-red-800 text-xs sm:text-sm leading-relaxed">
                            Uno de los integrantes de tu jurado examinador ha registrado observaciones sobre tu documento recepcional. Atiende los señalamientos y vuelve a cargar tu PDF para obtener su voto aprobatorio.
                        </p>
                    </div>
                </div>

                <!-- Estatus del Ciclo de Evaluación por Sinodal -->
                <div class="bg-white rounded-xl shadow-xs border border-gray-200 p-5 mb-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-gray-500">Estatus de Votos del Sínodo (2 / 4 Completados)</h3>
                        <span class="text-[11px] font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full">1 Sinodal con observaciones</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <template x-for="sinodal in estadoSinodales" :key="sinodal.cargo">
                            <div class="p-3 rounded-xl border text-xs"
                                 :class="{
                                     'bg-green-50/60 border-green-200': sinodal.estatus === 'aprobado',
                                     'bg-red-50/70 border-red-300': sinodal.estatus === 'ajustes',
                                     'bg-gray-50 border-gray-200': sinodal.estatus === 'pendiente'
                                 }">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-[10px] font-extrabold uppercase text-gray-500" x-text="sinodal.cargo"></span>
                                    <span x-show="sinodal.estatus === 'aprobado'" class="text-[10px] font-extrabold text-green-700">✓ Voto OK</span>
                                    <span x-show="sinodal.estatus === 'ajustes'" class="text-[10px] font-extrabold text-red-700">! Ajustes</span>
                                    <span x-show="sinodal.estatus === 'pendiente'" class="text-[10px] font-bold text-gray-500">En lectura</span>
                                </div>
                                <p class="font-bold text-gray-900 line-clamp-1" x-text="sinodal.nombre"></p>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Tarjeta de Retroalimentación Emitida por el Sinodal -->
                <div class="bg-white rounded-xl shadow-xs border border-gray-200 mb-8 overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex flex-wrap justify-between items-center gap-2">
                        <h3 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Observaciones Registradas al Trabajo Final
                        </h3>
                        <span class="text-xs font-semibold text-gray-600 bg-gray-200 px-3 py-1 rounded-full">Emitido hace 1 día</span>
                    </div>

                    <div class="p-6">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-full bg-[#11052b] text-white flex items-center justify-center font-bold text-xs flex-shrink-0">
                                JV
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <p class="text-sm font-extrabold text-gray-900">DR. JUAN VELÁZQUEZ</p>
                                    <span class="text-[11px] font-bold bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded">Secretario(a) de Sínodo</span>
                                </div>

                                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm text-gray-700 leading-relaxed mt-2">
                                    <p class="mb-3">Estimado sustentante, tras revisar el manuscrito final de su tesis, solicito atender los siguientes puntos para poder emitir mi voto aprobatorio:</p>
                                    <ul class="list-disc pl-5 space-y-1.5 mb-3 text-red-700 font-medium">
                                        <li>Incluir en el apartado de resultados los intervalos de confianza y tamaños del efecto en la Tabla 3.</li>
                                        <li>Homologar las referencias bibliográficas del capítulo de discusión conforme a la séptima edición del manual APA.</li>
                                        <li>Verificar la numeración de páginas en el índice general respecto a los anexos finales.</li>
                                    </ul>
                                    <p class="text-xs text-gray-600">Por favor atiende los señalamientos indicados y vuelve a cargar la versión corregida de tu documento final.</p>
                                </div>

                                <!-- Documento Evaluado -->
                                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 bg-white border border-gray-200 p-3 rounded-xl max-w-md">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-8 h-8 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path></svg>
                                        <div>
                                            <p class="text-xs font-bold text-gray-900">tesis_final_armando_2026.pdf</p>
                                            <p class="text-[10px] text-red-600 font-semibold">Requiere ajustes (E.REV.02)</p>
                                        </div>
                                    </div>
                                    <button type="button" @click="alert('Descargando tesis_final_armando_2026.pdf...')" class="text-indigo-600 hover:text-indigo-800 text-xs font-bold underline">
                                        Descargar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Zona de Subida de Trabajo Final Corregido -->
                <div class="bg-white rounded-xl shadow-xs border border-gray-200 overflow-hidden">
                    <div class="p-6 md:p-8">
                        <h3 class="text-lg font-bold text-gray-900 mb-1">Volver a Cargar Documento Corregido</h3>
                        <p class="text-xs sm:text-sm text-gray-500 mb-6">Sube la nueva versión en PDF de tu trabajo recepcional con los ajustes solicitados por el sínodo.</p>

                        <input type="file" x-ref="archivoCorreccionF2" accept=".pdf" class="hidden" @change="seleccionarArchivo($event)">

                        <!-- Drag & Drop Zone -->
                        <div @click="$refs.archivoCorreccionF2.click()"
                             :class="archivoNombre ? 'border-indigo-500 bg-indigo-50/40' : 'border-gray-300 bg-gray-50 hover:border-indigo-500 hover:bg-indigo-50/30'"
                             class="w-full border-2 border-dashed rounded-xl py-10 px-4 flex flex-col items-center justify-center cursor-pointer transition-colors text-center mb-6">

                            <template x-if="!archivoNombre">
                                <div class="flex flex-col items-center">
                                    <svg class="w-10 h-10 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                    <span class="text-gray-700 text-sm font-bold">Haz clic para seleccionar el PDF corregido de tu Trabajo Final</span>
                                    <span class="text-gray-400 text-xs mt-1">Formato único: PDF • Tamaño máximo: 20 MB</span>
                                </div>
                            </template>

                            <template x-if="archivoNombre">
                                <div class="flex flex-col items-center">
                                    <svg class="w-10 h-10 text-green-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-indigo-800 text-sm font-extrabold" x-text="archivoNombre"></span>
                                    <span class="text-gray-500 text-xs mt-0.5" x-text="'Tamaño: ' + archivoTamano"></span>
                                    <span class="text-indigo-600 text-xs mt-2 font-bold underline">Clic para cambiar archivo</span>
                                </div>
                            </template>
                        </div>

                        <div class="flex justify-end">
                            <button type="button" @click="enviarCorreccionF2()" :disabled="procesando"
                                    class="bg-[#130b2e] hover:bg-[#20134a] text-white px-8 py-3 rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2"
                                    :class="{'opacity-75 cursor-not-allowed': procesando}">
                                <svg x-show="procesando" style="display: none;" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span x-text="procesando ? 'Enviando documento al sínodo...' : 'Subir versión corregida y notificar al Sínodo'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= ESTADO 2: CONFIRMACIÓN DE REENVÍO AL SÍNODO ================= -->
            <div x-show="enviado" style="display: none;" x-transition.duration.400ms class="bg-white rounded-2xl shadow-xs border border-green-200 p-10 md:p-12 text-center mt-6">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>

                <span class="inline-block bg-indigo-100 text-indigo-800 text-xs font-extrabold px-3 py-1 rounded-full mb-3">
                    Estatus actualizado: En Revisión por Sínodo
                </span>

                <h2 class="text-2xl font-extrabold text-gray-900 mb-2">¡Documento corregido enviado al Sínodo!</h2>
                <p class="text-sm text-gray-600 mb-8 max-w-lg mx-auto leading-relaxed">
                    El archivo <strong class="text-gray-900" x-text="archivoNombre"></strong> ha sido turnado nuevamente a <strong>DR. JUAN VELÁZQUEZ</strong> para validar las correcciones y registrar su voto aprobatorio.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('titulacion.menu_f2') }}" class="w-full sm:w-auto bg-[#130b2e] hover:bg-[#20134a] text-white px-8 py-3 rounded-xl text-sm font-bold shadow-sm transition">
                        Regresar al Menú Carga de F2
                    </a>
                    <a href="{{ route('titulacion.firmas_revision_f2') }}" class="w-full sm:w-auto bg-white border border-gray-300 hover:bg-gray-50 text-gray-800 px-6 py-3 rounded-xl text-sm font-bold transition">
                        Ir a Seguimiento de Votos y Firmas →
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script>
        function observacionesF2() {
            return {
                archivoNombre: '',
                archivoTamano: '',
                enviado: false,
                procesando: false,

                estadoSinodales: [
                    { cargo: 'Presidente', nombre: 'DRA. CÁRDENAS LÓPEZ', estatus: 'aprobado' },
                    { cargo: 'Vocal', nombre: 'DRA. ROJAS FERNÁNDEZ', estatus: 'aprobado' },
                    { cargo: 'Secretario', nombre: 'DR. JUAN VELÁZQUEZ', estatus: 'ajustes' },
                    { cargo: 'Suplente 1', nombre: 'MTRO. ERICK ROMERO', estatus: 'pendiente' }
                ],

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

                enviarCorreccionF2() {
                    if (!this.archivoNombre) {
                        alert('Por favor adjunta la versión corregida de tu trabajo final en PDF antes de subirlo.');
                        return;
                    }
                    this.procesando = true;
                    setTimeout(() => {
                        this.procesando = false;
                        this.enviado = true;
                    }, 1000);
                }
            }
        }
    </script>
</x-layouts.app>