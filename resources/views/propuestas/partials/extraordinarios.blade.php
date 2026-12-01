<div x-data="propuestasExtraordinarios()">

    <!-- Banner con la ventana configurada por el Secretario Técnico -->
    <div class="mb-6 p-4 rounded-lg bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 flex items-center justify-between flex-wrap gap-2">
        <div class="flex items-center gap-3 text-indigo-800 dark:text-indigo-300">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <span class="text-sm font-medium">
                Días habilitados para aplicación de extraordinarios: <strong>07/12/2026 al 18/12/2026</strong>
            </span>
        </div>
    </div>

    <!-- Mensaje de confirmación -->
    <div x-show="mensaje" style="display: none;" class="mb-6 p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 flex items-center justify-between text-green-800 dark:text-green-300">
        <div class="flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="text-sm font-medium" x-text="mensaje"></span>
        </div>
        <button @click="mensaje = ''" class="text-xs underline">Cerrar</button>
    </div>

    <!-- Lista de exámenes extraordinarios asignados -->
    <div class="space-y-4">
        <template x-for="examen in examenes" :key="examen.id">
            <div class="p-6 rounded-xl border border-gray-200 dark:border-neutral-700 flex flex-col md:flex-row md:items-center justify-between gap-4 transition-all"
                 :class="examen.estado !== 'Pendiente' ? 'bg-gray-100/70 dark:bg-neutral-900/30 opacity-75' : 'bg-gray-50 dark:bg-neutral-900/60'">
                
                <div class="space-y-2">
                    <div class="flex items-center gap-3 flex-wrap">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="examen.nombre"></h3>
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300"
                              x-text="'Clave: ' + examen.clave"></span>
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-neutral-200 text-neutral-700 dark:bg-neutral-700 dark:text-neutral-200"
                              x-text="examen.modalidad"></span>
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full"
                              :class="{
                                  'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300': examen.estado === 'Pendiente',
                                  'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300': examen.estado === 'En espera de validación'
                              }"
                              x-text="examen.estado"></span>
                    </div>

                    <!-- Fechas programadas -->
                    <div class="flex flex-wrap gap-2 text-xs text-gray-600 dark:text-gray-400">
                        <template x-if="examen.fechas.length === 0">
                            <span class="italic text-gray-500">Sin fechas programadas aún</span>
                        </template>
                        <template x-for="f in examen.fechas" :key="f.fechaISO">
                            <span class="px-2.5 py-1 rounded-md bg-white dark:bg-neutral-800 border border-gray-200 dark:border-neutral-700"
                                  x-text="`${f.fechaTexto} | ${f.inicio} - ${f.fin}`"></span>
                        </template>
                    </div>
                </div>

                <!-- Botón de acción -->
                <div x-show="examen.estado === 'Pendiente'" class="shrink-0">
                    <button @click="abrirCalendario(examen)" type="button"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-md transition shadow-sm">
                        Programar fecha y horario
                    </button>
                </div>

                <!-- Estado bloqueado -->
                <div x-show="examen.estado !== 'Pendiente'" style="display: none;"
                     class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-900/20 dark:text-blue-300 dark:border-blue-800 text-xs font-medium shrink-0">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>En espera de validación del Secretario Técnico</span>
                </div>
            </div>
        </template>
    </div>

    <!-- MODAL: CALENDARIO MENSUAL (Estilo Yahir) -->
    <div x-show="modalAbierto" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-black/60 backdrop-blur-xs p-4">
        <div @click.away="cerrarCalendario()" class="bg-white dark:bg-neutral-800 rounded-xl shadow-xl border border-gray-200 dark:border-neutral-700 max-w-2xl w-full p-6 space-y-6 my-8">

            <!-- Título -->
            <div class="flex justify-between items-start border-b border-gray-200 dark:border-neutral-700 pb-4">
                <div>
                    <div class="flex items-center gap-2 text-indigo-600 dark:text-indigo-400 text-sm font-semibold">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Programación de Examen Extraordinario
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mt-1"
                        x-text="examenActivo ? `${examenActivo.nombre} (${examenActivo.clave})` : ''"></h3>
                </div>
                <button @click="cerrarCalendario()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-xl leading-none">&times;</button>
            </div>

            <!-- Modalidad -->
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                    Modalidad *
                </label>
                <div class="flex items-center gap-6 text-sm text-gray-700 dark:text-gray-300">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="radio" value="Presencial" x-model="modalidadEditando" class="text-indigo-600 focus:ring-indigo-500">
                        <span>Presencial</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="radio" value="Virtual" x-model="modalidadEditando" class="text-indigo-600 focus:ring-indigo-500">
                        <span>Virtual</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="radio" value="Híbrida" x-model="modalidadEditando" class="text-indigo-600 focus:ring-indigo-500">
                        <span>Híbrida</span>
                    </label>
                </div>
            </div>

            <!-- Calendario mensual -->
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">
                    Fecha del examen * <span class="normal-case font-normal">(Solo días habilitados: 07 al 18 de diciembre)</span>
                </label>

                <div class="bg-gray-50 dark:bg-neutral-900/60 p-5 rounded-xl border border-gray-200 dark:border-neutral-700">
                    <!-- Navegación del mes -->
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm font-bold text-gray-900 dark:text-white" x-text="nombreMesAnio()"></span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="cambiarMes(-1)" class="p-1.5 rounded-md hover:bg-gray-200 dark:hover:bg-neutral-800 text-gray-600 dark:text-gray-400">&lsaquo;</button>
                            <button type="button" @click="cambiarMes(1)" class="p-1.5 rounded-md hover:bg-gray-200 dark:hover:bg-neutral-800 text-gray-600 dark:text-gray-400">&rsaquo;</button>
                        </div>
                    </div>

                    <!-- Encabezados Dom-Sáb -->
                    <div class="grid grid-cols-7 text-center text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">
                        <span>Dom</span><span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span><span>Sáb</span>
                    </div>

                    <!-- Días del mes -->
                    <div class="grid grid-cols-7 gap-y-2 text-center">
                        <template x-for="(celda, idx) in celdasCalendario()" :key="idx">
                            <div class="flex justify-center">
                                <template x-if="celda !== null">
                                    <button type="button"
                                            @click="celda.permitido && toggleFecha(celda)"
                                            :disabled="!celda.permitido"
                                            :class="{
                                                'bg-indigo-600 text-white font-bold shadow-md': estaSeleccionada(celda.fechaISO),
                                                'text-gray-800 dark:text-gray-200 hover:bg-indigo-100 dark:hover:bg-indigo-900/40': celda.permitido && !estaSeleccionada(celda.fechaISO),
                                                'text-gray-300 dark:text-neutral-600 cursor-not-allowed': !celda.permitido
                                            }"
                                            class="w-9 h-9 rounded-full text-xs flex items-center justify-center transition-all"
                                            x-text="celda.dia">
                                    </button>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Chips de días seleccionados -->
                <div class="mt-3 flex flex-wrap items-center gap-2" x-show="fechasEditando.length > 0">
                    <span class="text-xs text-gray-500 dark:text-gray-400">Días seleccionados:</span>
                    <template x-for="f in fechasEditando" :key="f.fechaISO">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                            <span x-text="f.fechaTexto"></span>
                            <button type="button" @click="quitarFecha(f.fechaISO)" class="hover:text-indigo-900 dark:hover:text-white font-bold">&times;</button>
                        </span>
                    </template>
                </div>
            </div>

            <!-- Horario independiente por fecha -->
            <div class="space-y-3">
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Horario por fecha seleccionada *
                </label>

                <div x-show="fechasEditando.length === 0" class="text-sm text-gray-500 dark:text-gray-400 italic py-4 text-center border border-dashed border-gray-300 dark:border-neutral-700 rounded-lg">
                    Haz clic en uno o más días habilitados del calendario para asignar su horario.
                </div>

                <template x-for="f in fechasEditando" :key="f.fechaISO">
                    <div class="p-4 rounded-lg border bg-gray-50 dark:bg-neutral-900/50"
                         :class="horarioInvalido(f) ? 'border-red-400 dark:border-red-700' : 'border-gray-200 dark:border-neutral-700'">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold text-gray-900 dark:text-white" x-text="f.fechaTexto"></span>
                            <span x-show="horarioInvalido(f)" class="text-xs font-semibold text-red-500">
                                El horario de término debe ser posterior al de inicio
                            </span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Horario de inicio</label>
                                <select x-model="f.inicio" class="block w-full text-sm rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Select...</option>
                                    <template x-for="hora in opcionesHora" :key="hora">
                                        <option :value="hora" x-text="hora"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Horario de término</label>
                                <select x-model="f.fin" class="block w-full text-sm rounded-md border-gray-300 dark:border-neutral-700 dark:bg-neutral-800 dark:text-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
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

            <!-- Botones del modal -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-neutral-700">
                <button type="button" @click="cerrarCalendario()"
                        class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">
                    Cancelar
                </button>
                <button type="button" @click="guardarProgramacion()" :disabled="!esValido()"
                        class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md shadow-sm hover:bg-indigo-700 disabled:opacity-40 disabled:cursor-not-allowed transition">
                    Confirmar programación
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    function propuestasExtraordinarios() {
        const horas = [];
        for (let h = 7; h <= 21; h++) {
            const hh = String(h).padStart(2, '0');
            horas.push(`${hh}:00`);
            if (h < 21) horas.push(`${hh}:30`);
        }

        const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

        return {
            // Rango habilitado por el Secretario Técnico
            rangoInicio: '2026-12-07',
            rangoFin: '2026-12-18',
            anioActual: 2026,
            mesActual: 11, // 11 = Diciembre (0-indexado)
            opcionesHora: horas,
            mensaje: '',
            modalAbierto: false,
            examenActivo: null,
            modalidadEditando: 'Presencial',
            fechasEditando: [],
            examenes: [
                {
                    id: 101,
                    nombre: 'Psicología General (Extraordinario)',
                    clave: 'EA-1101',
                    modalidad: 'Presencial',
                    estado: 'Pendiente',
                    fechas: []
                },
                {
                    id: 102,
                    nombre: 'Bases Biológicas de la Conducta',
                    clave: 'EA-1205',
                    modalidad: 'Presencial',
                    estado: 'Pendiente',
                    fechas: []
                }
            ],

            nombreMesAnio() {
                return `${meses[this.mesActual]} ${this.anioActual}`;
            },
            cambiarMes(delta) {
                this.mesActual += delta;
                if (this.mesActual < 0) { this.mesActual = 11; this.anioActual--; }
                if (this.mesActual > 11) { this.mesActual = 0; this.anioActual++; }
            },
            celdasCalendario() {
                const primerDia = new Date(this.anioActual, this.mesActual, 1).getDay();
                const diasEnMes = new Date(this.anioActual, this.mesActual + 1, 0).getDate();
                const celdas = [];

                for (let i = 0; i < primerDia; i++) celdas.push(null);

                for (let d = 1; d <= diasEnMes; d++) {
                    const mm = String(this.mesActual + 1).padStart(2, '0');
                    const dd = String(d).padStart(2, '0');
                    const fechaISO = `${this.anioActual}-${mm}-${dd}`;
                    const fechaTexto = `${dd}/${mm}/${this.anioActual}`;
                    const permitido = fechaISO >= this.rangoInicio && fechaISO <= this.rangoFin;
                    celdas.push({ dia: d, fechaISO, fechaTexto, permitido });
                }
                return celdas;
            },
            abrirCalendario(examen) {
                this.examenActivo = examen;
                this.modalidadEditando = examen.modalidad;
                this.fechasEditando = examen.fechas.map(f => ({ ...f }));
                this.modalAbierto = true;
            },
            cerrarCalendario() {
                this.modalAbierto = false;
                this.examenActivo = null;
                this.fechasEditando = [];
            },
            estaSeleccionada(fechaISO) {
                return this.fechasEditando.some(f => f.fechaISO === fechaISO);
            },
            toggleFecha(celda) {
                if (this.estaSeleccionada(celda.fechaISO)) {
                    this.quitarFecha(celda.fechaISO);
                } else {
                    this.fechasEditando.push({
                        fechaISO: celda.fechaISO,
                        fechaTexto: celda.fechaTexto,
                        inicio: '',
                        fin: ''
                    });
                    this.fechasEditando.sort((a, b) => a.fechaISO.localeCompare(b.fechaISO));
                }
            },
            quitarFecha(fechaISO) {
                this.fechasEditando = this.fechasEditando.filter(f => f.fechaISO !== fechaISO);
            },
            horarioInvalido(f) {
                if (!f.inicio || !f.fin) return false;
                return f.fin <= f.inicio;
            },
            esValido() {
                if (this.fechasEditando.length === 0) return false;
                return this.fechasEditando.every(f => f.inicio && f.fin && !this.horarioInvalido(f));
            },
            guardarProgramacion() {
                if (!this.esValido()) return;
                this.examenActivo.modalidad = this.modalidadEditando;
                this.examenActivo.fechas = this.fechasEditando.map(f => ({ ...f }));
                this.examenActivo.estado = 'En espera de validación';
                this.mensaje = `Se registró la programación del extraordinario de ${this.examenActivo.nombre}.`;
                this.cerrarCalendario();
            }
        };
    }
</script>