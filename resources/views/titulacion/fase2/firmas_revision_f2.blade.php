<x-layouts.app>
    <div class="py-12 bg-gray-50 min-h-screen" x-data="firmasRevisionF2()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <!-- Navegación exclusiva hacia Menú Carga de F2 -->
            <div class="mb-8">
                <a href="{{ route('titulacion.menu_f2') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1 mb-3 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Volver al Menú Carga de F2
                </a>
                <div class="flex items-center gap-3">
                    <span class="bg-[#130b2e] text-white text-xs font-extrabold px-2.5 py-1 rounded-lg">PASO 03</span>
                    <h1 class="text-3xl font-extrabold text-[#11052b] tracking-tight">Seguimiento de Votos y Firmas F2</h1>
                </div>
                <p class="text-sm text-gray-500 mt-1">Monitorea en tiempo real los 4 votos aprobatorios del sínodo y las firmas administrativas finales.</p>
            </div>

            <!-- Contenedor Principal -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-200">

                <!-- ESTADO 1: Antes de Iniciar el Flujo de Firmas -->
                <div x-show="!enviado" class="text-center py-10">
                    <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>

                    <span class="inline-block bg-indigo-50 text-indigo-800 text-xs font-extrabold px-3 py-1 rounded-full mb-3" x-text="'Folio Generado: ' + folioF2"></span>
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Tu Formato F2 está listo para validación final</h2>
                    <p class="text-sm text-gray-500 mb-8 max-w-lg mx-auto leading-relaxed">
                        Al iniciar el seguimiento, el sistema verificará los <strong>4 votos aprobatorios del sínodo</strong> y recabará automáticamente las firmas de <strong>Coordinación de Área</strong>, <strong>Jefatura de División</strong> y <strong>Dirección</strong>.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                        <button type="button" @click="modalComprobanteVisible = true"
                                class="w-full sm:w-auto bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-3 rounded-xl text-sm font-bold transition">
                            Previsualizar Forma 2
                        </button>

                        <button type="button" @click="iniciarFlujoF2()"
                                class="w-full sm:w-auto bg-[#130b2e] hover:bg-[#20134a] text-white px-8 py-3 rounded-xl text-sm font-bold transition shadow-md flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            Enviar F2 a Votos y Firmas
                        </button>
                    </div>
                </div>

                <!-- ESTADO 2: Timeline Automático en Tiempo Real -->
                <div x-show="enviado" style="display: none;">

                    <div class="flex flex-wrap justify-between items-center gap-4 mb-8 border-b border-gray-100 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Cadena de Validación Forma 2</h3>
                            <div class="flex items-center gap-2 mt-1 text-xs">
                                <span class="relative flex h-3 w-3" x-show="pasoActual < 4">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                                </span>
                                <span class="text-gray-500" x-text="pasoActual < 4 ? 'Sincronizando votos y firmas en tiempo real...' : 'Estatus: Listo para Fase III (F3)'"></span>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-[11px] text-gray-400 uppercase font-bold tracking-wider">Última actualización</p>
                            <p class="text-sm font-bold text-indigo-600" x-text="ultimaActualizacion"></p>
                        </div>
                    </div>

                    <!-- TIMELINE VERTICAL (4 ETAPAS DEL DIAGRAMA DE SECUENCIA F2) -->
                    <div class="relative pl-4 sm:pl-6">
                        <template x-for="(etapa, index) in etapasF2" :key="index">
                            <div class="mb-8 relative flex items-start">

                                <!-- Línea conectora -->
                                <div x-show="index !== etapasF2.length - 1"
                                     class="absolute left-[11px] top-8 bottom-[-2rem] w-0.5 transition-colors duration-300"
                                     :class="etapa.estado === 'completado' ? 'bg-indigo-600' : 'bg-gray-200'"></div>

                                <!-- Nodo de estado -->
                                <div class="relative z-10 flex items-center justify-center w-6 h-6 rounded-full mt-1 border-2 transition-colors"
                                     :class="{
                                         'border-indigo-600 bg-indigo-600': etapa.estado === 'completado',
                                         'border-amber-500 bg-white': etapa.estado === 'en_proceso',
                                         'border-gray-300 bg-white': etapa.estado === 'pendiente'
                                     }">
                                    <svg x-show="etapa.estado === 'completado'" class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span x-show="etapa.estado === 'en_proceso'" class="w-2 h-2 bg-amber-500 rounded-full animate-pulse"></span>
                                </div>

                                <!-- Tarjeta de cada Etapa -->
                                <div class="ml-6 flex-1 bg-gray-50 rounded-xl p-4 border transition"
                                     :class="etapa.estado === 'en_proceso' ? 'border-amber-300 shadow-xs bg-amber-50/20' : 'border-gray-100'">
                                    <div class="flex flex-wrap justify-between items-start gap-2 mb-1">
                                        <div>
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-600" x-text="etapa.bloque"></span>
                                            <h4 class="font-bold text-sm" :class="etapa.estado === 'pendiente' ? 'text-gray-500' : 'text-gray-900'" x-text="etapa.titulo"></h4>
                                        </div>

                                        <!-- Badges -->
                                        <span x-show="etapa.estado === 'completado'" class="bg-indigo-100 text-indigo-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase" x-text="etapa.badgeCompletado"></span>
                                        <span x-show="etapa.estado === 'en_proceso'" class="bg-amber-100 text-amber-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase flex items-center gap-1">
                                            <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                            En proceso
                                        </span>
                                        <span x-show="etapa.estado === 'pendiente'" class="bg-gray-200 text-gray-600 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase">Pendiente</span>
                                    </div>

                                    <p class="text-xs text-gray-600 mb-2" x-text="etapa.descripcion"></p>

                                    <!-- Desglose de los 4 votos en el Paso 1 -->
                                    <template x-if="index === 0">
                                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 my-2.5">
                                            <template x-for="voto in votosSinodo" :key="voto.rol">
                                                <div class="bg-white border rounded-lg px-2.5 py-1.5 text-[10px] flex items-center justify-between"
                                                     :class="etapa.estado === 'completado' ? 'border-green-300 text-green-800 font-bold' : 'border-gray-200 text-gray-500'">
                                                    <span x-text="voto.rol"></span>
                                                    <span x-text="etapa.estado === 'completado' ? '✓ Voto' : '•••'"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </template>

                                    <!-- Timestamp de firma/validación -->
                                    <div x-show="etapa.estado === 'completado'" class="flex items-center gap-1 text-[11px] text-gray-500 font-medium mt-1">
                                        <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Validado el: <span x-text="etapa.fecha"></span>
                                    </div>
                                </div>

                            </div>
                        </template>
                    </div>

                    <!-- ================= ALERTA FINAL + COMPROBANTE F2 FIRMADO ================= -->
                    <div x-show="pasoActual === 4" x-transition.duration.500ms class="mt-8 bg-green-50 border border-green-200 rounded-2xl p-6 md:p-8 text-center shadow-2xs">
                        <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>

                        <span class="inline-block bg-white border border-green-300 text-green-800 text-[11px] font-extrabold px-3 py-0.5 rounded-full mb-2">
                            Estatus Actualizado: Listo para Fase III (F3)
                        </span>

                        <h3 class="text-lg font-extrabold text-green-900 mb-1">¡Formato F2 Validado y Firmado!</h3>
                        <p class="text-green-700 text-sm mb-6 max-w-lg mx-auto">
                            Se han confirmado los 4 votos aprobatorios de tu sínodo y las firmas de Coordinación, División y Dirección. Ya puedes descargar tu Forma 2 autorizada.
                        </p>

                        <!-- Botones Ver y Descargar Forma 2 Firmada -->
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mb-4">
                            <button type="button" @click="modalComprobanteVisible = true"
                                    class="w-full sm:w-auto bg-white border-2 border-[#130b2e] text-[#130b2e] hover:bg-indigo-50 px-6 py-2.5 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                Ver F2 Firmado
                            </button>

                            <button type="button" @click="descargarComprobanteF2PDF()"
                                    class="w-full sm:w-auto bg-[#130b2e] hover:bg-[#20134a] text-white px-6 py-2.5 rounded-xl text-sm font-bold transition flex items-center justify-center gap-2 shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Descargar Comprobante F2 (PDF)
                            </button>
                        </div>

                        <p x-show="comprobanteDescargado" style="display: none;" class="text-xs font-bold text-indigo-700 mb-4">
                            ✓ Comprobante descargado: <span class="underline" x-text="'Comprobante_F2_Firmado_' + datosAlumno.cuenta + '.pdf'"></span>
                        </p>

                        <div class="pt-3 border-t border-green-200/70 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('titulacion.menu_f2') }}" class="bg-white border border-gray-300 text-gray-800 px-5 py-2.5 rounded-xl text-xs font-bold hover:bg-gray-50 transition">
                                Volver al Menú Carga de F2
                            </a>
                            <a href="{{ route('dashboard') }}" class="bg-green-600 text-white px-6 py-2.5 rounded-xl text-xs font-bold hover:bg-green-700 transition">
                                Ir al Menú Principal (Fase III) →
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- ================= MODAL: FORMATO OFICIAL FORMA 2 FIRMADA ================= -->
        <div x-show="modalComprobanteVisible" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div x-show="modalComprobanteVisible" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-80" @click="modalComprobanteVisible = false"></div>

                <div x-show="modalComprobanteVisible" x-transition class="relative bg-white shadow-2xl max-w-4xl w-full rounded-2xl overflow-hidden border-t-8 border-[#130b2e] text-gray-900">
                    
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="text-xs font-extrabold px-3 py-1 rounded-full"
                                  :class="pasoActual === 4 ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800'"
                                  x-text="pasoActual === 4 ? 'FORMA 2 AUTORIZADA (LISTA PARA FASE III)' : 'BORRADOR EN VALIDACIÓN'"></span>
                            <span class="text-xs font-bold text-gray-500" x-text="folioF2"></span>
                        </div>
                        <button type="button" @click="modalComprobanteVisible = false" class="text-gray-400 hover:text-gray-700 p-1">✕</button>
                    </div>

                    <!-- Documento Oficial FORMA 2 -->
                    <div class="p-6 md:p-10 max-h-[75vh] overflow-y-auto bg-white text-xs leading-relaxed">
                        <div class="border border-gray-400 p-6 md:p-8">
                            
                            <div class="flex justify-between items-start mb-6 border-b border-gray-200 pb-4">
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

                            <div class="flex justify-between items-center mb-4 text-[11px]">
                                <p class="font-bold">FOLIO: <span class="font-mono font-normal" x-text="folioF2"></span></p>
                                <p class="font-bold uppercase">SISTEMA DE PROCEDENCIA: <span class="underline font-normal" x-text="datosAlumno.sistema"></span></p>
                            </div>

                            <div class="mb-5 font-bold uppercase text-[11px] leading-snug">
                                <p>DR. GERMÁN PALAFOX PALAFOX</p>
                                <p>DIRECTOR, FACULTAD DE PSICOLOGÍA</p>
                                <p>PRESENTE</p>
                            </div>

                            <p class="mb-5 text-justify">
                                Me permito proponer a usted el jurado que examinará a el pasante
                                <span class="font-bold uppercase underline px-1" x-text="datosAlumno.nombre"></span>
                                con número de cuenta: <span class="font-bold underline px-1" x-text="datosAlumno.cuenta"></span>
                                quien sustentará la <span class="font-bold uppercase" x-text="datosAlumno.modalidad"></span> cuyo título es:
                                <span class="font-bold uppercase underline px-1" x-text="datosAlumno.titulo"></span>.
                                Para obtener el Título de: <span class="font-bold">LICENCIADO EN PSICOLOGÍA.</span>
                            </p>

                            <div class="space-y-1.5 mb-6 pl-2 text-[11px]">
                                <p><span class="font-bold inline-block w-28">PRESIDENTE:</span> DRA. CÁRDENAS LÓPEZ MARÍA GEORGINA</p>
                                <p><span class="font-bold inline-block w-28">VOCAL:</span> DRA. ROJAS FERNÁNDEZ GILDA TERESA</p>
                                <p><span class="font-bold inline-block w-28">SECRETARIO:</span> DR. JUAN VELÁZQUEZ</p>
                                <p><span class="font-bold inline-block w-28">SUPLENTE:</span> MTRO. ERICK ROMERO</p>
                                <p><span class="font-bold inline-block w-28">SUPLENTE:</span> DRA. MANOLA HERNÁNDEZ HERNÁNDEZ</p>
                            </div>

                            <!-- Sellos Electrónicos de las 3 Autoridades -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-[10px] uppercase mt-6 pt-4 border-t border-gray-300">
                                <div class="border border-gray-300 p-3 rounded bg-gray-50/50">
                                    <p class="font-bold mb-2">Coordinación del Área de Psicología Clínica y de la Salud</p>
                                    <div x-show="etapasF2[1].estado === 'completado'" class="bg-green-50 border border-green-200 text-green-900 p-2 rounded">
                                        <p class="font-extrabold">✓ FIRMA ELECTRÓNICA REGISTRADA</p>
                                        <p x-text="etapasF2[1].fecha"></p>
                                    </div>
                                    <p x-show="etapasF2[1].estado !== 'completado'" class="text-gray-400 italic">Pendiente de firma</p>
                                </div>

                                <div class="border border-gray-300 p-3 rounded bg-gray-50/50">
                                    <p class="font-bold mb-2">Jefatura de la División de Estudios Profesionales</p>
                                    <div x-show="etapasF2[2].estado === 'completado'" class="bg-green-50 border border-green-200 text-green-900 p-2 rounded">
                                        <p class="font-extrabold">✓ FIRMA ELECTRÓNICA REGISTRADA</p>
                                        <p x-text="etapasF2[2].fecha"></p>
                                    </div>
                                    <p x-show="etapasF2[2].estado !== 'completado'" class="text-gray-400 italic">Pendiente de firma</p>
                                </div>
                            </div>

                            <div class="border border-gray-300 p-3 rounded bg-gray-50/50 text-[10px] uppercase mt-4 max-w-md mx-auto text-center">
                                <p class="font-bold mb-1">Autorización • Dirección de la Facultad de Psicología</p>
                                <p class="font-semibold mb-2">DR. GERMÁN PALAFOX PALAFOX</p>
                                <div x-show="etapasF2[3].estado === 'completado'" class="bg-green-50 border border-green-200 text-green-900 p-2 rounded">
                                    <p class="font-extrabold">✓ AUTORIZACIÓN Y FIRMA ELECTRÓNICA EMITIDA</p>
                                    <p x-text="etapasF2[3].fecha"></p>
                                </div>
                                <p x-show="etapasF2[3].estado !== 'completado'" class="text-gray-400 italic">Pendiente de autorización</p>
                            </div>

                        </div>
                    </div>

                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end gap-3">
                        <button type="button" @click="modalComprobanteVisible = false" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2.5 rounded-xl text-xs font-bold transition">Cerrar</button>
                        <button x-show="pasoActual === 4" type="button" @click="descargarComprobanteF2PDF()" class="bg-[#130b2e] hover:bg-[#20134a] text-white px-6 py-2.5 rounded-xl text-xs font-bold transition">
                            Descargar PDF Oficial
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <script>
        function firmasRevisionF2() {
            return {
                enviado: false,
                pasoActual: 0,
                intervaloProceso: null,
                ultimaActualizacion: '',
                modalComprobanteVisible: false,
                comprobanteDescargado: false,
                folioF2: 'ID-213828129-F2',

                datosAlumno: {
                    nombre: 'NUÑEZ BADILLO ARMANDO ADAIR',
                    cuenta: '320191963',
                    modalidad: 'TESIS',
                    sistema: 'ESCOLARIZADO',
                    titulo: 'EFECTIVIDAD DE LAS INTERVENCIONES COGNITIVO-CONDUCTUALES DIGITALES EN ESTUDIANTES UNIVERSITARIOS CON ANSIEDAD ACADÉMICA.'
                },

                votosSinodo: [
                    { rol: 'Presidente' },
                    { rol: 'Vocal' },
                    { rol: 'Secretario' },
                    { rol: 'Suplente 1' }
                ],

                etapasF2: [
                    {
                        bloque: 'Ciclo de Evaluación (Sínodo)',
                        titulo: '1. Votos Aprobatorios del Sínodo (4/4)',
                        descripcion: 'Validación de los 4 votos aprobatorios del jurado examinador tras evaluar el trabajo final.',
                        badgeCompletado: '4 Votos OK',
                        estado: 'pendiente',
                        fecha: ''
                    },
                    {
                        bloque: 'Cadena Administrativa (1/3)',
                        titulo: '2. Firma del Coordinador de Área',
                        descripcion: 'Visto bueno académico de la Coordinación correspondiente sobre la Forma 2.',
                        badgeCompletado: 'Firmado',
                        estado: 'pendiente',
                        fecha: ''
                    },
                    {
                        bloque: 'Cadena Administrativa (2/3)',
                        titulo: '3. Firma del Jefe de División',
                        descripcion: 'Validación oficial de la División de Estudios Profesionales.',
                        badgeCompletado: 'Firmado',
                        estado: 'pendiente',
                        fecha: ''
                    },
                    {
                        bloque: 'Cadena Administrativa (3/3)',
                        titulo: '4. Firma de Dirección de la Facultad',
                        descripcion: 'Autorización final de Dirección para liberar el pase a Fase III (F3).',
                        badgeCompletado: 'Autorizado',
                        estado: 'pendiente',
                        fecha: ''
                    }
                ],

                iniciarFlujoF2() {
                    this.enviado = true;
                    this.ultimaActualizacion = new Date().toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                    this.etapasF2[0].estado = 'en_proceso';

                    this.intervaloProceso = setInterval(() => {
                        if (this.pasoActual < 4) {
                            this.etapasF2[this.pasoActual].estado = 'completado';
                            this.etapasF2[this.pasoActual].fecha = new Date().toLocaleDateString('es-MX') + ' ' + new Date().toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });

                            this.pasoActual++;

                            if (this.pasoActual < 4) {
                                this.etapasF2[this.pasoActual].estado = 'en_proceso';
                            } else {
                                clearInterval(this.intervaloProceso);
                            }

                            this.ultimaActualizacion = new Date().toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                        }
                    }, 3500);
                },

                descargarComprobanteF2PDF() {
                    const limpiar = (txt) => txt.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[()]/g, '');
                    const lineas = [
                        'UNIVERSIDAD NACIONAL AUTONOMA DE MEXICO',
                        'FACULTAD DE PSICOLOGIA - DIVISION DE ESTUDIOS PROFESIONALES',
                        'COMPROBANTE OFICIAL DE ASIGNACION DE JURADO (FORMA 2 FIRMADA)',
                        '------------------------------------------------------------------------',
                        'Folio F2: ' + this.folioF2,
                        'Estatus: LISTO PARA FASE III (F3)',
                        'Pasante: ' + limpiar(this.datosAlumno.nombre),
                        'No. de Cuenta: ' + this.datosAlumno.cuenta,
                        '------------------------------------------------------------------------',
                        'VALIDACION DE VOTOS Y FIRMAS ADMINISTRATIVAS:',
                        '1. Votos del Sinodo: 4/4 Votos Aprobatorios [' + (this.etapasF2[0].fecha || 'OK') + ']',
                        '2. Coordinador de Area: Firmado [' + (this.etapasF2[1].fecha || 'OK') + ']',
                        '3. Jefe de Division: Firmado [' + (this.etapasF2[2].fecha || 'OK') + ']',
                        '4. Direccion de Facultad: Autorizado [' + (this.etapasF2[3].fecha || 'OK') + ']',
                        '------------------------------------------------------------------------',
                        'Documento generado automaticamente por el Sistema SATA.'
                    ];

                    let stream = 'BT\n/F1 11 Tf\n45 750 Td\n15 TL\n';
                    lineas.forEach((linea, i) => {
                        stream += (i === 0 ? '' : 'T*\n') + '(' + linea + ') Tj\n';
                    });
                    stream += 'ET';

                    const objetos = [
                        '1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj',
                        '2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj',
                        '3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj',
                        '4 0 obj << /Length ' + stream.length + ' >> stream\n' + stream + '\nendstream endobj',
                        '5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj'
                    ];

                    let pdf = '%PDF-1.4\n';
                    const offsets = [0];
                    objetos.forEach(obj => {
                        offsets.push(pdf.length);
                        pdf += obj + '\n';
                    });
                    const xrefPos = pdf.length;
                    pdf += 'xref\n0 ' + (objetos.length + 1) + '\n0000000000 65535 f \n';
                    for (let i = 1; i < offsets.length; i++) {
                        pdf += String(offsets[i]).padStart(10, '0') + ' 00000 n \n';
                    }
                    pdf += 'trailer << /Size ' + (objetos.length + 1) + ' /Root 1 0 R >>\nstartxref\n' + xrefPos + '\n%%EOF';

                    const blob = new Blob([pdf], { type: 'application/pdf' });
                    const url = URL.createObjectURL(blob);
                    const enlace = document.createElement('a');
                    enlace.href = url;
                    enlace.download = 'Comprobante_F2_Firmado_' + this.datosAlumno.cuenta + '.pdf';
                    document.body.appendChild(enlace);
                    enlace.click();
                    document.body.removeChild(enlace);
                    URL.revokeObjectURL(url);

                    this.comprobanteDescargado = true;
                }
            }
        }
    </script>
</x-layouts.app>