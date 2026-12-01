<x-layouts.app>
    <div class="py-12" x-data="misPropuestas()">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-neutral-800 overflow-hidden shadow-sm sm:rounded-xl p-8 border border-neutral-200 dark:border-neutral-700">

                <!-- Encabezado -->
                <div class="mb-8 border-b border-gray-200 dark:border-neutral-700 pb-4 flex justify-between items-center">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Docente</span>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Mis Propuestas</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Revisa tu carga horaria asignada. Puedes aceptar, modificar horarios o solicitar cancelación.</p>
                    </div>
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                        &larr; Volver al menú
                    </a>
                </div>

                <!-- Contenedor con pestañas (justo debajo del Encabezado en my_proposals.blade.php) -->
    <div x-data="{ tab: 'ordinarios' }">
        
        <!-- Tabs -->
        <div class="flex space-x-1 bg-gray-100 dark:bg-neutral-900 p-1 rounded-lg mb-8 max-w-md">
            <button @click="tab = 'ordinarios'" type="button"
                    :class="tab === 'ordinarios' ? 'bg-white dark:bg-neutral-800 shadow text-indigo-600 dark:text-indigo-400' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900'"
                    class="flex-1 py-2 px-4 rounded-md text-sm font-medium transition-all">
                Propuestas Ordinarias
            </button>
            <button @click="tab = 'extraordinarios'" type="button"
                    :class="tab === 'extraordinarios' ? 'bg-white dark:bg-neutral-800 shadow text-indigo-600 dark:text-indigo-400' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900'"
                    class="flex-1 py-2 px-4 rounded-md text-sm font-medium transition-all">
                Exámenes Extraordinarios
            </button>
        </div>

        <!-- Pestaña 1: Ordinarios  -->
        <div x-show="tab === 'ordinarios'">
                  <!-- Mensaje de retroalimentación -->
                  <div x-show="mensaje" style="display: none;" class="mb-6 p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 flex items-center justify-between text-green-800 dark:text-green-300">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-sm font-medium" x-text="mensaje"></span>
                    </div>
                    <button @click="mensaje = ''" class="text-xs underline">Cerrar</button>
                </div>

<!-- Lista de materias asignadas -->
<div class="space-y-4">
    <template x-for="materia in materias" :key="materia.id">
        <div class="p-6 rounded-xl border border-gray-200 dark:border-neutral-700 flex flex-col md:flex-row md:items-center justify-between gap-4 transition-all"
             :class="materia.estado !== 'Pendiente' ? 'bg-gray-100/70 dark:bg-neutral-900/30 opacity-75' : 'bg-gray-50 dark:bg-neutral-900/60'">
            <div class="space-y-2">
                <div class="flex items-center gap-3 flex-wrap">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="materia.nombre"></h3>
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300"
                          x-text="'Gpo: ' + materia.grupo"></span>
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-neutral-200 text-neutral-700 dark:bg-neutral-700 dark:text-neutral-200"
                          x-text="materia.horasRequeridas + ' hrs semanales'"></span>
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full"
                          :class="{
                              'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300': materia.estado === 'Pendiente',
                              'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300': materia.estado === 'Aceptada',
                              'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300': materia.estado === 'En espera de validación',
                              'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300': materia.estado === 'Cancelación solicitada'
                          }"
                          x-text="materia.estado"></span>
                </div>

                <!-- Horarios actuales -->
                <div class="flex flex-wrap gap-2 text-xs text-gray-600 dark:text-gray-400">
                    <template x-for="h in materia.horarios" :key="h.dia">
                        <span class="px-2.5 py-1 rounded-md bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700"
                              x-text="`${h.dia}: ${h.inicio} - ${h.fin}`"></span>
                    </template>
                    <span class="px-2.5 py-1 text-gray-500" x-text="'Aula: ' + materia.aula"></span>
                </div>
            </div>

            <!-- Botones de acción (Solo visibles si sigue Pendiente) -->
            <div x-show="materia.estado === 'Pendiente'" class="flex flex-wrap items-center gap-2 shrink-0">
                <button @click="aceptar(materia)" type="button"
                        class="px-3.5 py-2 bg-green-600 hover:bg-green-700 text-white text-xs font-semibold rounded-md transition">
                    Aceptar
                </button>
                <button @click="abrirEditor(materia)" type="button"
                        class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-md transition">
                    Modificar horario
                </button>
                <button @click="solicitarCancelacion(materia)" type="button"
                        class="px-3.5 py-2 bg-red-600/10 hover:bg-red-600/20 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-800 text-xs font-semibold rounded-md transition">
                    Cancelar
                </button>
            </div>

            <!-- Estado bloqueado (Visible una vez respondida la propuesta) -->
            <div x-show="materia.estado !== 'Pendiente'" style="display: none;"
                 class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border text-xs font-medium shrink-0"
                 :class="{
                     'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-900/20 dark:text-blue-300 dark:border-blue-800': materia.estado === 'En espera de validación',
                     'bg-green-50 text-green-700 border-green-200 dark:bg-green-900/20 dark:text-green-300 dark:border-green-800': materia.estado === 'Aceptada',
                     'bg-red-50 text-red-700 border-red-200 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800': materia.estado === 'Cancelación solicitada'
                 }">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span x-show="materia.estado === 'En espera de validación'">En espera de validación del Secretario Técnico</span>
                <span x-show="materia.estado === 'Aceptada'">Propuesta confirmada</span>
                <span x-show="materia.estado === 'Cancelación solicitada'">Cancelación en revisión</span>
            </div>
        </div>
    </template>
</div>

        <!-- MODAL: PROGRAMACIÓN DE DÍAS Y HORARIOS (Estilo Yahir adaptado a semana) -->
        <div x-show="modalAbierto" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-black/60 backdrop-blur-xs p-4">
            <div @click.away="cerrarEditor()" class="bg-white dark:bg-neutral-800 rounded-xl shadow-xl border border-gray-200 dark:border-neutral-700 max-w-2xl w-full p-6 space-y-6">

                <!-- Título del modal -->
                <div class="flex justify-between items-start border-b border-gray-200 dark:border-neutral-700 pb-4">
                    <div>
                        <div class="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 text-sm font-semibold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Programación de Horario
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mt-1"
                            x-text="materiaActiva ? `${materiaActiva.nombre} (Gpo: ${materiaActiva.grupo})` : ''"></h3>
                    </div>
                    <button @click="cerrarEditor()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-xl leading-none">&times;</button>
                </div>

                <!-- 1. Selector de días (Estética circular) -->
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">
                        Selecciona los días de clase *
                    </label>
                    <div class="grid grid-cols-6 gap-2 text-center bg-gray-50 dark:bg-neutral-900/60 p-4 rounded-xl border border-gray-200 dark:border-neutral-700">
                        <template x-for="dia in diasSemana" :key="dia">
                            <div class="flex flex-col items-center gap-2">
                                <span class="text-xs text-gray-500 dark:text-gray-400 font-medium" x-text="diasCortos[dia]"></span>
                                <button type="button" @click="toggleDia(dia)"
                                        :class="estaSeleccionado(dia)
                                            ? 'bg-indigo-600 text-white shadow-md scale-105'
                                            : 'bg-white dark:bg-neutral-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-neutral-700 hover:border-indigo-400'"
                                        class="w-10 h-10 rounded-full text-xs font-bold flex items-center justify-center transition-all">
                                    <span x-text="diasCortos[dia].slice(0, 2)"></span>
                                </button>
                            </div>
                        </template>
                    </div>

                    <!-- Chips de días seleccionados -->
                    <div class="mt-3 flex flex-wrap items-center gap-2" x-show="horariosEditando.length > 0">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Días seleccionados:</span>
                        <template x-for="bloque in horariosEditando" :key="bloque.dia">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                                <span x-text="bloque.dia"></span>
                                <button type="button" @click="toggleDia(bloque.dia)" class="hover:text-indigo-900 dark:hover:text-white font-bold">&times;</button>
                            </span>
                        </template>
                    </div>
                </div>

                <!-- 2. Horarios independientes por cada día seleccionado -->
                <div class="space-y-3">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Horario por día *
                    </label>

                    <div x-show="horariosEditando.length === 0" class="text-sm text-gray-500 dark:text-gray-400 italic py-4 text-center border border-dashed border-gray-300 dark:border-neutral-700 rounded-lg">
                        Selecciona al menos un día arriba para asignar sus horarios.
                    </div>

                    <template x-for="(bloque, index) in horariosEditando" :key="bloque.dia">
                        <div class="p-4 rounded-lg border bg-gray-50 dark:bg-neutral-900/50 transition"
                             :class="bloqueInvalido(bloque) ? 'border-red-400 dark:border-red-700' : 'border-gray-200 dark:border-neutral-700'">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-sm font-bold text-gray-900 dark:text-white" x-text="bloque.dia"></span>
                                <span class="text-xs font-semibold"
                                      :class="bloqueInvalido(bloque) ? 'text-red-500' : 'text-indigo-600 dark:text-indigo-400'"
                                      x-text="bloqueInvalido(bloque) ? 'La hora de término debe ser mayor' : (horasBloque(bloque) > 0 ? horasBloque(bloque) + ' hrs' : 'Sin horario')"></span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Horario de inicio</label>
                                    <select x-model="bloque.inicio" class="block w-full text-sm rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Select...</option>
                                        <template x-for="hora in opcionesHora" :key="hora">
                                            <option :value="hora" x-text="hora"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Horario de término</label>
                                    <select x-model="bloque.fin" class="block w-full text-sm rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="">Select...</option>
                                        <template x-for="hora in opcionesHora" :key="hora">
                                            <option :value="hora" x-text="hora"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- 3. Barra de validación de horas exactas -->
                <div x-show="materiaActiva" class="p-4 rounded-lg border flex items-center justify-between"
                     :class="{
                         'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-800 dark:text-green-300': esValido(),
                         'bg-amber-50 dark:bg-amber-900/20 border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-300': !esValido() && totalHoras() < (materiaActiva?.horasRequeridas || 0),
                         'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-800 dark:text-red-300': totalHoras() > (materiaActiva?.horasRequeridas || 0)
                     }">
                    <div class="text-sm font-medium">
                        <span x-show="esValido()">Total completo. Cumple exactamente con las horas de la materia.</span>
                        <span x-show="!esValido() && totalHoras() < (materiaActiva?.horasRequeridas || 0)"
                              x-text="`Faltan ${(materiaActiva?.horasRequeridas || 0) - totalHoras()} hrs por asignar.`"></span>
                        <span x-show="totalHoras() > (materiaActiva?.horasRequeridas || 0)"
                              x-text="`Te pasaste por ${totalHoras() - (materiaActiva?.horasRequeridas || 0)} hrs. Ajusta los bloques.`"></span>
                    </div>
                    <div class="text-sm font-bold shrink-0 ml-4"
                         x-text="`${totalHoras()} / ${materiaActiva?.horasRequeridas || 0} hrs`"></div>
                </div>

                <!-- Botones del modal -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-neutral-700">
                    <button type="button" @click="cerrarEditor()"
                            class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">
                        Cancelar
                    </button>
                    <button type="button" @click="guardarCambios()" :disabled="!esValido()"
                            class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md shadow-sm hover:bg-indigo-700 disabled:opacity-40 disabled:cursor-not-allowed transition">
                        Guardar y enviar modificación
                    </button>
                </div>

            </div>
        </div>
    </div>

        <!-- Pestaña 2: Extraordinarios -->
        <div x-show="tab === 'extraordinarios'" style="display: none;">
            @include('propuestas.partials.extraordinarios')
        </div>

    </div>

          

    <script>
        function misPropuestas() {
            const horas = [];
            for (let h = 7; h <= 22; h++) {
                const hh = String(h).padStart(2, '0');
                horas.push(`${hh}:00`);
                if (h < 22) horas.push(`${hh}:30`);
            }

            return {
                diasSemana: ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                diasCortos: {
                    'Lunes': 'Lun',
                    'Martes': 'Mar',
                    'Miércoles': 'Mié',
                    'Jueves': 'Jue',
                    'Viernes': 'Vie',
                    'Sábado': 'Sáb'
                },
                opcionesHora: horas,
                mensaje: '',
                modalAbierto: false,
                materiaActiva: null,
                horariosEditando: [],
                materias: [
                    {
                        id: 1,
                        nombre: 'Psicología I',
                        grupo: '1101',
                        aula: 'A301',
                        horasRequeridas: 4,
                        estado: 'Pendiente',
                        horarios: [
                            { dia: 'Lunes', inicio: '10:00', fin: '12:00' },
                            { dia: 'Miércoles', inicio: '10:00', fin: '12:00' }
                        ]
                    },
                    {
                        id: 2,
                        nombre: 'Metodología II',
                        grupo: '1204',
                        aula: 'B102',
                        horasRequeridas: 3,
                        estado: 'Pendiente',
                        horarios: [
                            { dia: 'Martes', inicio: '08:00', fin: '09:30' },
                            { dia: 'Jueves', inicio: '11:00', fin: '12:30' }
                        ]
                    }
                ],

                abrirEditor(materia) {
                    this.materiaActiva = materia;
                    this.horariosEditando = materia.horarios.map(h => ({ ...h }));
                    this.modalAbierto = true;
                },
                cerrarEditor() {
                    this.modalAbierto = false;
                    this.materiaActiva = null;
                    this.horariosEditando = [];
                },
                estaSeleccionado(dia) {
                    return this.horariosEditando.some(b => b.dia === dia);
                },
                toggleDia(dia) {
                    if (this.estaSeleccionado(dia)) {
                        this.horariosEditando = this.horariosEditando.filter(b => b.dia !== dia);
                    } else {
                        this.horariosEditando.push({ dia, inicio: '', fin: '' });
                        this.horariosEditando.sort((a, b) => this.diasSemana.indexOf(a.dia) - this.diasSemana.indexOf(b.dia));
                    }
                },
                horasBloque(bloque) {
                    if (!bloque.inicio || !bloque.fin) return 0;
                    const [h1, m1] = bloque.inicio.split(':').map(Number);
                    const [h2, m2] = bloque.fin.split(':').map(Number);
                    const diff = (h2 * 60 + m2) - (h1 * 60 + m1);
                    return diff > 0 ? diff / 60 : 0;
                },
                bloqueInvalido(bloque) {
                    if (!bloque.inicio || !bloque.fin) return false;
                    return this.horasBloque(bloque) === 0;
                },
                totalHoras() {
                    return this.horariosEditando.reduce((acc, b) => acc + this.horasBloque(b), 0);
                },
                esValido() {
                    if (!this.materiaActiva || this.horariosEditando.length === 0) return false;
                    const todosCompletos = this.horariosEditando.every(b => b.inicio && b.fin && !this.bloqueInvalido(b));
                    return todosCompletos && this.totalHoras() === this.materiaActiva.horasRequeridas;
                },
                guardarCambios() {
                    if (!this.esValido()) return;
                    this.materiaActiva.horarios = this.horariosEditando.map(b => ({ ...b }));
                    this.materiaActiva.estado = 'En espera de validación';
                    this.mensaje = `Se envió la solicitud de modificación para ${this.materiaActiva.nombre} (${this.totalHoras()} hrs exactas).`;
                    this.cerrarEditor();
                },
                aceptar(materia) {
                    materia.estado = 'Aceptada';
                    this.mensaje = `Has aceptado la propuesta de ${materia.nombre}.`;
                },
                solicitarCancelacion(materia) {
                    materia.estado = 'Cancelación solicitada';
                    this.mensaje = `Se envió la solicitud de cancelación para ${materia.nombre}.`;
                }
            };
        }
    </script>
</x-layouts.app>