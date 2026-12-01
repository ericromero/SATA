<x-layouts.app>
    <div class="py-12 bg-gray-50 min-h-screen" x-data="{ modalInstrucciones: null }">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <!-- Título Principal -->
            <div class="mb-6">
                <h1 class="text-3xl font-extrabold text-[#11052b] tracking-tight">Menú del Sistema de Titulación</h1>
            </div>

            <!-- ================= TARJETA SUPERIOR: CONSULTAR ESTATUS Y ACCESOS ================= -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8 mb-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">

                    <!-- COLUMNA IZQUIERDA (4 cols): Consultar Estatus + Botón Entrar -->
                    <div class="lg:col-span-4 flex flex-col items-start">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full mb-2">
                            Seguimiento General
                        </span>
                        <h2 class="text-2xl font-extrabold text-[#11052b] tracking-tight">Consultar Estatus</h2>
                        <p class="text-sm text-gray-500 mt-1 mb-5">Revisa tu progreso de titulación</p>

                        <a href="#"
                           class="w-full sm:w-auto min-w-[170px] bg-[#130b2e] hover:bg-[#20134a] text-white px-7 py-2.5 rounded-xl text-sm font-bold italic text-center shadow-sm transition">
                            Entrar
                        </a>
                    </div>

                    <!-- COLUMNA CENTRAL (3 cols): Gráfica Circular de Progreso (40%) -->
                    <div class="lg:col-span-3 flex flex-col items-center justify-center py-2">
                        <div class="relative w-28 h-28 flex items-center justify-center">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="10" fill="transparent" class="text-gray-200" />
                                <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="10" fill="transparent"
                                        stroke-dasharray="251.3"
                                        stroke-dashoffset="150.8"
                                        stroke-linecap="round"
                                        class="text-amber-400 transition-all duration-700" />
                            </svg>
                            <span class="absolute text-xl font-extrabold text-gray-900">40%</span>
                        </div>
                        <span class="text-[11px] font-semibold text-gray-400 mt-1">Avance global</span>
                    </div>

                    <!-- COLUMNA DERECHA (5 cols): Bandeja de Pendientes y Gestión de Proyecto -->
                    <div class="lg:col-span-5 lg:border-l lg:border-gray-100 lg:pl-6 flex flex-col gap-3">

                        <!-- Opción 1: Bandeja de Pendientes (Docentes) -->
                        <a href="{{ route('titulacion.bandeja_docentes') }}"
                           class="group flex items-center justify-between gap-4 p-3.5 rounded-xl border border-gray-100 bg-gray-50/70 hover:bg-indigo-50/60 hover:border-indigo-200 transition">
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <h3 class="text-sm font-extrabold text-gray-900 group-hover:text-indigo-900 transition">
                                        Bandeja de Pendientes
                                    </h3>
                                    <span class="text-[10px] font-bold bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded-full">
                                        Docentes
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5">Revisa los pendientes para evaluación</p>
                            </div>

                            <div class="w-11 h-11 rounded-xl bg-[#130b2e] group-hover:bg-[#4f39f6] text-white flex items-center justify-center flex-shrink-0 shadow-xs transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                        </a>

                       <!-- Opción 2: Gestión de Proyecto -->
                        <a href="{{ route('titulacion.menu_gestion') }}"
                            class="group flex items-center justify-between gap-4 p-3.5 rounded-xl border border-gray-100 bg-gray-50/70 hover:bg-indigo-50/60 hover:border-indigo-200 transition">
                            <div>
                                <h3 class="text-sm font-extrabold text-gray-900 group-hover:text-indigo-900 transition">
                                    Gestión de Proyecto
                                </h3>
                                <p class="text-xs text-gray-500 mt-0.5">Modifica o elimina tu proyecto</p>
                            </div>

                            <div class="w-11 h-11 rounded-xl bg-[#130b2e] group-hover:bg-[#4f39f6] text-white flex items-center justify-center flex-shrink-0 shadow-xs transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </a>

                    </div>

                </div>
            </div>

            <!-- ================= FLUJO SECUENCIAL CONECTADO (5 ETAPAS) ================= -->
            <div class="max-w-5xl mx-auto">

                <!-- FILA SUPERIOR: ETAPAS 1 -> 2 -> 3 -->
                <div class="relative grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Línea conectora horizontal (1 - 2 - 3) -->
                    <div class="hidden md:block absolute top-1/2 left-[16%] right-[16%] h-0.5 bg-indigo-200 z-0"></div>

                    <!-- ETAPA 1: Requisitos previos -->
                    <div class="relative z-10 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between text-center hover:shadow-md transition">
                        <div>
                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 font-extrabold text-sm flex items-center justify-center mx-auto mb-4">
                                1
                            </div>
                            <h3 class="text-base font-extrabold text-gray-900 mb-2">Requisitos previos</h3>
                            <p class="text-xs text-gray-500 leading-relaxed mb-6">
                                Cumple con tu servicio social, créditos y acreditación de idioma.
                            </p>
                        </div>
                        <div class="space-y-2.5">
                            <button type="button" @click="modalInstrucciones = 'requisitos'"
                                    class="w-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-800 py-2 px-4 rounded-lg text-xs font-bold transition">
                                Ver instrucciones
                            </button>
                            <a href="{{ route('titulacion.requisitos') }}"
                               class="block w-full bg-[#4f39f6] hover:bg-indigo-700 text-white py-2.5 px-4 rounded-lg text-xs font-bold transition">
                                Ir a esa etapa
                            </a>
                        </div>
                    </div>

                    <!-- ETAPA 2: Modalidad y Registro de F1 (Etapas fusionadas) -->
                    <div class="relative z-10 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between text-center hover:shadow-md transition">
                        <div>
                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 font-extrabold text-sm flex items-center justify-center mx-auto mb-4">
                                2
                            </div>
                            <h3 class="text-base font-extrabold text-gray-900 mb-2">Modalidad y Registro de F1</h3>
                            <p class="text-xs text-gray-500 leading-relaxed mb-6">
                                Selecciona cómo trabajarás tu proyecto y registra tu F1 para su aprobación.
                            </p>
                        </div>
                        <div class="space-y-2.5">
                            <button type="button" @click="modalInstrucciones = 'f1'"
                                    class="w-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-800 py-2 px-4 rounded-lg text-xs font-bold transition">
                                Ver instrucciones
                            </button>
                            <a href="{{ route('titulacion.menu_f1') }}"
                               class="block w-full bg-[#4f39f6] hover:bg-indigo-700 text-white py-2.5 px-4 rounded-lg text-xs font-bold transition">
                                Ir a esa etapa
                            </a>
                        </div>
                    </div>

                    <!-- ETAPA 3: Formato (F2) -->
                    <div class="relative z-10 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between text-center hover:shadow-md transition">
                        <div>
                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 font-extrabold text-sm flex items-center justify-center mx-auto mb-4">
                                3
                            </div>
                            <h3 class="text-base font-extrabold text-gray-900 mb-2">Formato (F2)</h3>
                            <p class="text-xs text-gray-500 leading-relaxed mb-6">
                                Carga tu F2 para validar la continuidad oficial de tu proyecto.
                            </p>
                        </div>
                        <div class="space-y-2.5">
                            <button type="button" @click="modalInstrucciones = 'f2'"
                                    class="w-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-800 py-2 px-4 rounded-lg text-xs font-bold transition">
                                Ver instrucciones
                            </button>
                            <a href="{{ route('titulacion.menu_f2') }}"
                               class="block w-full bg-[#4f39f6] hover:bg-indigo-700 text-white py-2.5 px-4 rounded-lg text-xs font-bold transition">
                                Ir a esa etapa
                            </a>
                        </div>
                    </div>
                </div>

                <!-- CONECTOR VERTICAL DERECHO (Conecta Etapa 3 hacia Etapa 4) -->
                <div class="hidden md:grid md:grid-cols-3 gap-6">
                    <div></div>
                    <div></div>
                    <div class="flex justify-center">
                        <div class="w-0.5 h-10 bg-indigo-200"></div>
                    </div>
                </div>

                <!-- FILA INFERIOR: ETAPA 5 (Centro) <- ETAPA 4 (Derecha) -->
                <div class="relative grid grid-cols-1 md:grid-cols-3 gap-6 mt-6 md:mt-0">
                    <!-- Línea conectora horizontal (5 - 4) -->
                    <div class="hidden md:block absolute top-1/2 left-[50%] right-[16%] h-0.5 bg-indigo-200 z-0"></div>

                    <!-- Espacio vacío izquierda (Columna 1) -->
                    <div class="hidden md:block"></div>

                    <!-- ETAPA 5: Concluido (Columna 2 en escritorio) -->
                    <div class="order-2 md:order-1 relative z-10 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between text-center hover:shadow-md transition">
                        <div>
                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 font-extrabold text-sm flex items-center justify-center mx-auto mb-4">
                                5
                            </div>
                            <h3 class="text-base font-extrabold text-gray-900 mb-2">Concluido</h3>
                            <p class="text-xs text-gray-500 leading-relaxed mb-6">
                                Emisión de título y acto protocolario. ¡Felicidades!
                            </p>
                        </div>
                        <div class="space-y-2.5">
                            <button type="button" @click="modalInstrucciones = 'concluido'"
                                    class="w-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-800 py-2 px-4 rounded-lg text-xs font-bold transition">
                                Ver instrucciones
                            </button>
                            <a href="#"
                               class="block w-full bg-[#a59bf9] hover:bg-indigo-500 text-white py-2.5 px-4 rounded-lg text-xs font-bold transition">
                                Ir a esa etapa
                            </a>
                        </div>
                    </div>

                    <!-- ETAPA 4: Fase 3 (Columna 3 en escritorio, debajo de Etapa 3) -->
                    <div class="order-1 md:order-2 relative z-10 bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between text-center hover:shadow-md transition">
                        <div>
                            <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-700 font-extrabold text-sm flex items-center justify-center mx-auto mb-4">
                                4
                            </div>
                            <h3 class="text-base font-extrabold text-gray-900 mb-2">Fase 3</h3>
                            <p class="text-xs text-gray-500 leading-relaxed mb-6">
                                Revisión final y correcciones con tus docentes asignados.
                            </p>
                        </div>
                        <div class="space-y-2.5">
                            <button type="button" @click="modalInstrucciones = 'f3'"
                                    class="w-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-800 py-2 px-4 rounded-lg text-xs font-bold transition">
                                Ver instrucciones
                            </button>
                            <a href="#"
                               class="block w-full bg-[#a59bf9] hover:bg-indigo-500 text-white py-2.5 px-4 rounded-lg text-xs font-bold transition">
                                Ir a esa etapa
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- ================= MODAL DE INSTRUCCIONES POR ETAPA ================= -->
        <div x-show="modalInstrucciones !== null" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div x-show="modalInstrucciones !== null" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-75" @click="modalInstrucciones = null"></div>

                <div x-show="modalInstrucciones !== null" x-transition class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full p-6 border-t-4 border-[#4f39f6]">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
                        <h3 class="text-lg font-extrabold text-gray-900">Guía de la Etapa</h3>
                        <button type="button" @click="modalInstrucciones = null" class="text-gray-400 hover:text-gray-700">✕</button>
                    </div>

                    <div class="text-sm text-gray-600 space-y-2 leading-relaxed">
                        <p x-show="modalInstrucciones === 'requisitos'">Cumple con tu servicio social liberado, el 100% de créditos del plan de estudios y tu acreditación de idioma extranjero.</p>
                        <p x-show="modalInstrucciones === 'f1'">Selecciona tu modalidad de titulación (individual o en equipo), elige a tu Director(a) y Revisor(a), sube tu anteproyecto en PDF y recaba las 4 firmas oficiales del Formato 1.</p>
                        <p x-show="modalInstrucciones === 'f2'">Carga tu trabajo recepcional concluido para obtener el Visto Bueno de Director y Revisor, selecciona el cuerpo de sínodo asignado por Coordinación y reúne los 4 votos aprobatorios.</p>
                        <p x-show="modalInstrucciones === 'f3'">Con el Formato F2 liberado, realiza la revisión final de estudios y gestiona la programación de tu examen profesional (Forma 3).</p>
                        <p x-show="modalInstrucciones === 'concluido'">Emisión de acta de examen profesional, título universitario y acto protocolario. ¡Felicidades!</p>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="modalInstrucciones = null" class="bg-[#4f39f6] hover:bg-indigo-700 text-white px-5 py-2 rounded-xl text-xs font-bold transition">
                            Entendido
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-layouts.app>