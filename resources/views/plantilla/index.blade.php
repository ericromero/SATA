<x-layouts.app>
    <div class="py-12" x-data="gestionPlantilla()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-neutral-800 overflow-hidden shadow-sm sm:rounded-xl p-8 border border-neutral-200 dark:border-neutral-700">

                <!-- Encabezado -->
                <div class="mb-6 border-b border-gray-200 dark:border-neutral-700 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Secretario Técnico</span>
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300">
                                Área: Psicología Clínica
                            </span>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Gestión de Plantilla</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Habilita a los docentes de tu área que participarán en el periodo actual.</p>
                    </div>
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                        &larr; Volver al menú
                    </a>
                </div>

                <!-- Mensaje de confirmación -->
                <div x-show="mensaje" style="display: none;" class="mb-6 p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 flex items-center justify-between text-green-800 dark:text-green-300">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-sm font-medium" x-text="mensaje"></span>
                    </div>
                    <button @click="mensaje = ''" class="text-xs underline">Cerrar</button>
                </div>

                <!-- Buscador rápido -->
                <div class="mb-6 max-w-md">
                    <input type="text" x-model="busqueda" placeholder="Buscar docente por nombre..."
                           class="block w-full rounded-lg border-gray-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Grid de dos columnas (Tu prototipo) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- COLUMNA 1: DOCENTES DEL ÁREA (NO HABILITADOS) -->
                    <div class="flex flex-col justify-between rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50 dark:bg-neutral-900/50 p-6">
                        <div>
                            <div class="flex items-center justify-between border-b border-gray-200 dark:border-neutral-700 pb-4 mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Docentes del área</h3>
                                    <span class="text-xs text-gray-500 dark:text-gray-400" x-text="noHabilitados().length + ' sin habilitar'"></span>
                                </div>
                                <button type="button" @click="modalNuevo = true" :disabled="guardado"
                                        class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-md disabled:opacity-40 disabled:cursor-not-allowed transition shadow-sm">
                                    + Añadir
                                </button>
                            </div>

                            <!-- Lista -->
                            <div class="space-y-2 max-h-96 overflow-y-auto pr-1">
                                <template x-if="noHabilitados().length === 0">
                                    <p class="text-sm text-gray-500 dark:text-gray-400 italic text-center py-8">
                                        No hay docentes pendientes por habilitar.
                                    </p>
                                </template>

                                <template x-for="docente in noHabilitados()" :key="docente.id">
                                    <div class="flex items-center justify-between p-3 rounded-lg bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700 hover:border-indigo-400 dark:hover:border-indigo-500 transition">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 flex items-center justify-center text-xs font-bold"
                                                 x-text="iniciales(docente.nombre)"></div>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="docente.nombre"></p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400" x-text="docente.contrato"></p>
                                            </div>
                                        </div>
                                        <button type="button" @click="habilitar(docente) :disabled="guardado"
                                                class="px-3 py-1.5 text-xs font-semibold rounded-md bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-900/40 dark:text-indigo-300 dark:hover:bg-indigo-900/70 disabled:opacity-40 disabled:cursor-not-allowed transition">
                                            Habilitar &rarr;
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Botones inferiores -->
                        <div class="flex flex-wrap items-center justify-center gap-3 pt-5 mt-6 border-t border-gray-200 dark:border-neutral-700">
                            <button type="button" @click="deshabilitarTodos()" :disabled="guardado"
                                    class="px-4 py-2 rounded-md text-xs font-semibold bg-gray-200 text-gray-700 hover:bg-gray-300 dark:bg-neutral-700 dark:text-gray-200 dark:hover:bg-neutral-600 disabled:opacity-40 disabled:cursor-not-allowed transition">
                                Deshabilitar todos
                            </button>
                            <button type="button" @click="habilitarTodos()" :disabled="guardado"
                                    class="px-4 py-2 rounded-md text-xs font-semibold bg-indigo-600 text-white hover:bg-indigo-700  disabled:opacity-40 disabled:cursor-not-allowed transition shadow-sm">
                                Habilitar todos
                            </button>
                        </div>
                    </div>

                    <!-- COLUMNA 2: DOCENTES HABILITADOS -->
                    <div class="flex flex-col justify-between rounded-xl border border-gray-200 dark:border-neutral-700 bg-gray-50 dark:bg-neutral-900/50 p-6">
                        <div>
                            <div class="flex items-center justify-between border-b border-gray-200 dark:border-neutral-700 pb-4 mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Docentes habilitados</h3>
                                    <span class="text-xs text-green-600 dark:text-green-400 font-medium" x-text="habilitados().length + ' activos para este periodo'"></span>
                                </div>
                            </div>

                            <!-- Lista -->
                            <div class="space-y-2 max-h-96 overflow-y-auto pr-1">
                                <template x-if="habilitados().length === 0">
                                    <p class="text-sm text-gray-500 dark:text-gray-400 italic text-center py-8">
                                        Aún no hay docentes habilitados. Selecciona de la lista izquierda.
                                    </p>
                                </template>

                                <template x-for="docente in habilitados()" :key="docente.id">
                                    <div class="flex items-center justify-between p-3 rounded-lg bg-white dark:bg-neutral-800 border border-green-200 dark:border-green-900/60 transition">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 flex items-center justify-center text-xs font-bold"
                                                 x-text="iniciales(docente.nombre)"></div>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="docente.nombre"></p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400" x-text="docente.contrato"></p>
                                            </div>
                                        </div>
                                        <button type="button" @click="deshabilitar(docente)"
                                                class="px-3 py-1.5 text-xs font-semibold rounded-md bg-red-50 text-red-600 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40 transition">
                                            &larr; Quitar
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Botón Guardar -->
                        <!-- Botones Guardar / Modificar -->
                        <div class="flex flex-wrap items-center justify-center gap-3 pt-5 mt-6 border-t border-gray-200 dark:border-neutral-700">
                            <button type="button" @click="guardarCambios()" :disabled="guardado"
                                    class="px-6 py-2.5 rounded-md text-xs font-semibold uppercase tracking-wider bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-40 disabled:cursor-not-allowed transition shadow-sm">
                                Guardar cambios
                            </button>

                            <button type="button" x-show="guardado" style="display: none;" @click="modificarPlantilla()" :disabled="guardado"
                                    class="px-5 py-2.5 rounded-md text-xs font-semibold uppercase tracking-wider bg-gray-200 text-gray-800 hover:bg-gray-300 dark:bg-neutral-700 dark:text-white dark:hover:bg-neutral-600  disabled:opacity-40 disabled:cursor-not-allowed transition">
                                Modificar plantilla
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- MODAL: AÑADIR NUEVO DOCENTE AL ÁREA -->
        <div x-show="modalNuevo" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-4">
            <div @click.away="modalNuevo = false" class="bg-white dark:bg-neutral-800 rounded-xl shadow-xl border border-gray-200 dark:border-neutral-700 max-w-md w-full p-6 space-y-5">
                <div class="flex justify-between items-center border-b border-gray-200 dark:border-neutral-700 pb-3">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Añadir docente al área</h3>
                    <button @click="modalNuevo = false" class="text-gray-400 hover:text-gray-600 text-xl">&times;</button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">Nombre completo *</label>
                        <input type="text" x-model="nuevoNombre" placeholder="Ej. Dra. Sofía Ramírez"
                               class="block w-full rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">Tipo de contrato</label>
                        <select x-model="nuevoContrato" class="block w-full rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white text-sm">
                            <option value="Asignatura A">Asignatura A</option>
                            <option value="Asignatura B">Asignatura B</option>
                            <option value="Tiempo Completo">Tiempo Completo</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-gray-200 dark:border-neutral-700">
                    <button type="button" @click="modalNuevo = false" class="px-4 py-2 text-xs font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400">Cancelar</button>
                    <button type="button" @click="agregarDocente()" :disabled="!nuevoNombre.trim()"
                            class="px-4 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-700 disabled:opacity-40">
                        Agregar a la lista
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function gestionPlantilla() {
            return {
                busqueda: '',
                mensaje: '',
                guardado: false,
                modalNuevo: false,
                nuevoNombre: '',
                nuevoContrato: 'Asignatura A',
                docentes: [
                    { id: 1, nombre: 'Carlos Martínez', contrato: 'Asignatura A', habilitado: false },
                    { id: 2, nombre: 'Laura Sánchez Ruiz', contrato: 'Tiempo Completo', habilitado: false },
                    { id: 3, nombre: 'Pedro Romero Vega', contrato: 'Asignatura B', habilitado: false },
                    { id: 4, nombre: 'María Torres Gil', contrato: 'Asignatura A', habilitado: false },
                    { id: 5, nombre: 'Javier Moreno Díaz', contrato: 'Asignatura A', habilitado: false },
                    { id: 6, nombre: 'Julián Álvarez', contrato: 'Tiempo Completo', habilitado: false },
                    { id: 7, nombre: 'Itzel Hernández', contrato: 'Tiempo Completo', habilitado: true },
                    { id: 8, nombre: 'Armando Núñez', contrato: 'Asignatura B', habilitado: true },
                    { id: 9, nombre: 'Jorge Nequis', contrato: 'Asignatura A', habilitado: true },
                    { id: 10, nombre: 'Adair Badillo', contrato: 'Asignatura A', habilitado: true },
                    { id: 11, nombre: 'Moisés Meléndez', contrato: 'Tiempo Completo', habilitado: true },
                    { id: 12, nombre: 'Zian Fanti', contrato: 'Tiempo Completo', habilitado: true },
                    { id: 13, nombre: 'Ana García López', contrato: 'Asignatura B', habilitado: true },
                ],

                filtrar(lista) {
                    if (!this.busqueda.trim()) return lista;
                    const q = this.busqueda.toLowerCase();
                    return lista.filter(d => d.nombre.toLowerCase().includes(q));
                },
                noHabilitados() {
                    return this.filtrar(this.docentes.filter(d => !d.habilitado));
                },
                habilitados() {
                    return this.filtrar(this.docentes.filter(d => d.habilitado));
                },
                iniciales(nombre) {
                    return nombre.split(' ').slice(0, 2).map(p => p[0]).join('').toUpperCase();
                },
                habilitar(docente) {
                    docente.habilitado = true;
                },
                deshabilitar(docente) {
                    docente.habilitado = false;
                },
                habilitarTodos() {
                    this.docentes.forEach(d => d.habilitado = true);
                },
                deshabilitarTodos() {
                    this.docentes.forEach(d => d.habilitado = false);
                },
                agregarDocente() {
                    if (!this.nuevoNombre.trim()) return;
                    this.docentes.push({
                        id: Date.now(),
                        nombre: this.nuevoNombre.trim(),
                        contrato: this.nuevoContrato,
                        habilitado: false
                    });
                    this.nuevoNombre = '';
                    this.modalNuevo = false;
                },
                guardarCambios() {
                    const total = this.docentes.filter(d => d.habilitado).length;
                    this.guardado= true;
                    this.mensaje = `Plantilla actualizada: ${total} docentes habilitados para el periodo.`;
                }, 
                modificarPlantilla() {
                this.guardado = false;
                this.mensaje = '';
                }    
            };
        }
    </script>
</x-layouts.app>