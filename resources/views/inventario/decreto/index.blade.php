@extends('layouts.inventario')

@section('title', 'Decreto')

@section('content')
    @php
        $inputClass = 'w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20';
    @endphp

    <div class="space-y-6" x-data="decretoForm({
        defaults: @js($formDefaults),
        catalogoAlta: @js($catalogoAlta),
        catalogoBaja: @js($catalogoBaja),
    })">
        @if($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
                <p class="font-semibold">Revisa el formulario:</p>
                <ul class="mt-2 list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900">Gestión de Decretos</h2>
                </div>
                <a href="{{ route('inventario.decreto.historial') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-clock-rotate-left mr-2"></i>
                    Ver historial
                </a>
            </div>
        </div>

        <div class="flex w-full flex-nowrap gap-2 sm:gap-4">
            <div class="min-w-0 flex-1 rounded-xl border border-emerald-200 bg-emerald-50 p-3 sm:p-4">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-emerald-800 sm:text-xs">Alta</p>
                <p class="mt-1 text-xl font-bold text-emerald-900 sm:text-2xl">{{ $totalAlta }}</p>
            </div>
            <div class="min-w-0 flex-1 rounded-xl border border-rose-200 bg-rose-50 p-3 sm:p-4">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-rose-800 sm:text-xs">Baja</p>
                <p class="mt-1 text-xl font-bold text-rose-900 sm:text-2xl">{{ $totalBaja }}</p>
            </div>
            <div class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 p-3 sm:p-4">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-700 sm:text-xs">Otro</p>
                <p class="mt-1 text-xl font-bold text-slate-900 sm:text-2xl">{{ $totalOtro }}</p>
            </div>
            <div class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 p-3 sm:p-4">
                <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-700 sm:text-xs">Total</p>
                <p class="mt-1 text-xl font-bold text-slate-900 sm:text-2xl">{{ $decretos->count() }}</p>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900">Registrar decreto</h3>
            <p class="mt-1 text-sm text-slate-600">Completa los campos y la cuadrilla. Al cambiar el tipo se vacía la cuadrilla para evitar mezclar reglas de alta/baja.</p>

            <form method="POST" action="{{ route('inventario.decreto.store') }}" class="mt-6 space-y-5">
                @csrf

                <input type="hidden" name="filas_bienes" :value="JSON.stringify(filasJsonPayload())">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tipo de decreto <span class="text-rose-600">*</span></label>
                    <select name="tipo" x-model="tipo" @change="alCambiarTipo()" class="{{ $inputClass }} max-w-md" required>
                        <option value="alta">Alta</option>
                        <option value="baja">Baja</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
                <div class="rounded-lg border border-blue-100 bg-blue-50/80 p-3 text-xs text-slate-700" x-show="tipo === 'otro'" x-cloak>
                    <strong>Otro:</strong> no se exige cuadrilla ni productos vinculados. Úsalo para resoluciones que no cambian stock; si necesitas anexo, añade filas manualmente.
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">N° decreto <span class="text-slate-400 font-normal">(opcional)</span></label>
                        <input type="text" name="numero_decreto" value="{{ old('numero_decreto') }}" class="{{ $inputClass }}" placeholder="Ej: 123-2026 — puede completarse después">
                        <p class="mt-1 text-[11px] text-slate-500">No es obligatorio al registrar; puedes añadirlo cuando lo tengas.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Fecha decreto <span class="text-slate-400 font-normal">(opcional)</span></label>
                        <input type="date" name="fecha_decreto" value="{{ old('fecha_decreto') }}" class="{{ $inputClass }}">
                        <p class="mt-1 text-[11px] text-slate-500">Puedes dejarla vacía y completarla más adelante.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Considerando <span class="text-rose-600">*</span></label>
                    <textarea name="considerando" x-model="considerando" rows="6" class="{{ $inputClass }}" placeholder="Antecedentes y fundamentos fácticos (numerados si aplica)." required></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Vistos <span class="text-rose-600">*</span></label>
                    <textarea name="vistos" x-model="vistos" rows="8" class="{{ $inputClass }}" placeholder="Marco legal y competencias." required></textarea>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4 space-y-3" x-show="tipo !== 'otro'" x-cloak>
                    <p class="text-sm font-semibold text-slate-800">Productos del inventario</p>
                    <p class="text-xs text-slate-600" x-show="tipo === 'alta'">Solo pendientes de decreto de alta. Marca las filas en el catálogo y pulsa «Agregar a la cuadrilla del decreto».</p>
                    <p class="text-xs text-slate-600" x-show="tipo === 'baja'">Solo en estado <strong>pendiente decreto de baja</strong> (baja en inventario aún sin decreto). Marca las filas y agrégalas a la cuadrilla del decreto.</p>
                    <template x-if="tipo !== 'otro' && catalogoActivo().length === 0 && !todosCatalogoEnCuadrilla()">
                        <p class="text-sm text-amber-800">No hay productos disponibles para este tipo en el catálogo actual.</p>
                    </template>
                    <template x-if="tipo !== 'otro' && todosCatalogoEnCuadrilla()">
                        <p class="text-sm text-emerald-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            Todos los productos del catálogo ya están en la cuadrilla del decreto.
                        </p>
                    </template>
                    <template x-if="tipo !== 'otro' && catalogoActivo().length > 0">
                        <div class="flex flex-col gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" @click="seleccionarTodosCatalogo()"
                                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    Seleccionar todos
                                </button>
                                <button type="button" @click="limpiarSeleccionCatalogo()"
                                        class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    Quitar selección
                                </button>
                            </div>
                            <div class="rounded-lg border border-slate-200 bg-white overflow-hidden w-full min-w-0">
                                <div class="max-h-[min(22rem,55vh)] w-full overflow-auto">
                                        <table class="w-full min-w-0 table-fixed border-collapse text-xs sm:text-sm">
                                        <thead class="sticky top-0 z-10 border-b border-slate-200 bg-slate-100 text-slate-700 shadow-sm">
                                        <tr>
                                            <th class="w-10 px-2 py-2 text-center font-semibold" title="Seleccionar">Sel.</th>
                                            <th class="w-12 px-2 py-2 text-left font-semibold">ID</th>
                                            <th class="w-[32%] min-w-0 px-2 py-2 text-left font-semibold">Bien</th>
                                            <th class="w-[11%] min-w-0 px-2 py-2 text-left font-semibold">Marca</th>
                                            <th class="w-[13%] min-w-0 px-2 py-2 text-left font-semibold">Categoría</th>
                                            <th class="w-[13%] min-w-0 px-2 py-2 text-left font-semibold">Cód. barras</th>
                                            <th class="w-[13%] min-w-0 px-2 py-2 text-left font-semibold">N° serie</th>
                                            <th class="w-[10%] min-w-0 px-2 py-2 text-center font-semibold">Est. físico</th>
                                            <th class="w-14 min-w-0 px-2 py-2 text-center font-semibold">Cant.</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <template x-for="p in catalogoActivo()" :key="p.id">
                                            <tr class="border-t border-slate-100 odd:bg-white even:bg-slate-50/80 hover:bg-blue-50/40">
                                                <td class="px-1 py-1.5 text-center align-middle">
                                                    <input type="checkbox"
                                                           class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                                           :checked="seleccionIds.includes(p.id)"
                                                           @change="toggleSeleccionCatalogo(p.id)">
                                                </td>
                                                <td class="px-2 py-1.5 font-mono text-slate-600 align-top" x-text="p.id"></td>
                                                <td class="min-w-0 px-2 py-1.5 font-medium text-slate-900 align-top break-words" x-text="celdaCatalogo(p.nombre)"></td>
                                                <td class="min-w-0 px-2 py-1.5 text-slate-700 align-top break-words" x-text="celdaCatalogo(p.marca)"></td>
                                                <td class="min-w-0 px-2 py-1.5 text-slate-700 align-top break-words" x-text="celdaCatalogo(p.categoria)"></td>
                                                <td class="min-w-0 px-2 py-1.5 font-mono text-slate-700 align-top break-all" x-text="celdaCatalogo(p.codigo_barras)"></td>
                                                <td class="min-w-0 px-2 py-1.5 font-mono text-slate-700 align-top break-all" x-text="celdaCatalogo(p.numero_serie)"></td>
                                                <td class="min-w-0 px-2 py-1.5 text-center text-slate-700 align-top" x-text="etiquetaEstadoFisico(p.estado_fisico)"></td>
                                                <td class="min-w-0 px-2 py-1.5 text-center text-slate-700 align-top" x-text="celdaCatalogo(p.cantidad_agregada)"></td>
                                            </tr>
                                        </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <button type="button" @click="agregarSeleccionados()"
                                    class="inline-flex w-fit items-center justify-center rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">
                                <i class="fas fa-table mr-2"></i>Agregar seleccionados a la cuadrilla del decreto
                            </button>
                        </div>
                    </template>
                </div>

                <div class="rounded-xl border border-slate-200 p-4 space-y-4 bg-white">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Decreto <span class="text-rose-600">*</span></p>
                        <p class="text-xs text-slate-500 mt-0.5">Texto resolutivo y, debajo, la cuadrilla de bienes que saldrá en el PDF (usa <code class="rounded bg-slate-100 px-1 font-mono text-[11px]">[[DETALLE_BIENES]]</code> en el texto si quieres la tabla entre párrafos).</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1" for="decreto">Cuerpo del decreto</label>
                        <textarea id="decreto" name="decreto" x-ref="decretoTextarea" x-model="decreto" rows="8" class="{{ $inputClass }}" placeholder="Ej.: 1) … luego una línea con [[DETALLE_BIENES]] y después 2) 3) …" required></textarea>
                        <p class="mt-1 text-xs text-slate-600">
                            Si no usas el marcador, el PDF muestra todo este texto y luego la tabla de la cuadrilla.
                        </p>
                        <button type="button" class="mt-1 text-xs font-semibold text-blue-700 hover:text-blue-900 underline"
                                @click="insertarMarcadorTablaDecreto()">
                            Insertar [[DETALLE_BIENES]] en el cursor
                        </button>
                    </div>

                    <div class="border-t border-slate-200 pt-4 space-y-3">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-sm font-semibold text-slate-800">Cuadrilla — detalle bienes</p>
                            <button type="button" @click="agregarFilaVacia()"
                                    class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                <i class="fas fa-plus mr-2"></i>Añadir fila vacía
                            </button>
                        </div>
                        <p class="text-xs text-slate-500">Edita celdas antes de guardar. Para alta/baja debe existir al menos una fila vinculada a producto del inventario.</p>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-xs sm:text-sm border border-slate-200 rounded-lg overflow-hidden">
                                <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-2 py-2 text-left font-semibold">Bienes</th>
                                    <th class="px-2 py-2 text-left font-semibold w-28">Estado</th>
                                    <th class="px-2 py-2 text-center font-semibold w-24">Cantidad</th>
                                    <th class="px-2 py-2 text-left font-semibold">Observación</th>
                                    <th class="px-2 py-2 w-12"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <template x-for="(fila, idx) in filas" :key="idx">
                                    <tr class="border-t border-slate-200 bg-white">
                                        <td class="px-1 py-1 align-top">
                                            <input type="text" x-model="fila.bienes" class="{{ $inputClass }} text-xs" required>
                                        </td>
                                        <td class="px-1 py-1 align-top">
                                            <input type="text" x-model="fila.estado" class="{{ $inputClass }} text-xs" required>
                                        </td>
                                        <td class="px-1 py-1 align-top">
                                            <input type="text" x-model="fila.cantidad" class="{{ $inputClass }} text-xs text-center" required>
                                        </td>
                                        <td class="px-1 py-1 align-top">
                                            <input type="text" x-model="fila.observacion" class="{{ $inputClass }} text-xs">
                                        </td>
                                        <td class="px-1 py-1 align-top text-center">
                                            <button type="button" @click="quitarFila(idx)" class="text-rose-600 hover:text-rose-800 p-1" title="Quitar fila">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                </tbody>
                            </table>
                            <p class="mt-2 text-xs text-slate-500" x-show="filas.length === 0">Sin filas. Usa el catálogo de arriba o «Añadir fila vacía».</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4 space-y-3">
                    <p class="text-sm font-semibold text-slate-800">Pie del documento (PDF)</p>
                    <p class="text-xs text-slate-600">Texto de cierre, firmas y distribución que saldrán al final del PDF. Puedes dejar los valores por defecto o editarlos.</p>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1" for="pie_cierre">Cierre (ANÓTESE…)</label>
                        <textarea id="pie_cierre" name="pie_cierre" rows="2" x-model="pie_cierre" class="{{ $inputClass }} text-sm"></textarea>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1" for="pie_firma_secretaria">Columna secretaría / ministro de fe</label>
                            <textarea id="pie_firma_secretaria" name="pie_firma_secretaria" rows="4" x-model="pie_firma_secretaria" class="{{ $inputClass }} text-sm font-mono"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1" for="pie_firma_alcalde">Columna alcalde</label>
                            <textarea id="pie_firma_alcalde" name="pie_firma_alcalde" rows="4" x-model="pie_firma_alcalde" class="{{ $inputClass }} text-sm font-mono"></textarea>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1" for="pie_distribucion">Distribución (líneas bajo el título)</label>
                        <textarea id="pie_distribucion" name="pie_distribucion" rows="4" x-model="pie_distribucion" class="{{ $inputClass }} text-sm font-mono"></textarea>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 pt-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                        <i class="fas fa-save mr-2"></i>Guardar decreto
                    </button>
                    <a href="{{ route('inventario.decreto.historial') }}" class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 text-sm font-semibold">
                        Historial / PDF
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function decretoForm(config) {
            const d = config.defaults || {};

            function normFila(f) {
                const pid = f.producto_id;
                return {
                    producto_id: (pid !== undefined && pid !== null && pid !== '') ? parseInt(pid, 10) : null,
                    bienes: f.bienes || '',
                    estado: f.estado || '',
                    cantidad: f.cantidad || '1',
                    observacion: f.observacion || '',
                };
            }

            return {
                tipo: d.tipo || 'alta',
                considerando: d.considerando || '',
                vistos: d.vistos || '',
                decreto: d.decreto || '',
                pie_cierre: d.pie_cierre ?? '',
                pie_firma_secretaria: d.pie_firma_secretaria ?? '',
                pie_firma_alcalde: d.pie_firma_alcalde ?? '',
                pie_distribucion: d.pie_distribucion ?? '',
                filas: (Array.isArray(d.filas) ? d.filas : []).map(normFila),
                catalogoAlta: config.catalogoAlta || [],
                catalogoBaja: config.catalogoBaja || [],
                seleccionIds: [],
                celdaCatalogo(val) {
                    if (val === null || val === undefined || val === '') {
                        return '—';
                    }
                    return String(val);
                },
                etiquetaEstadoFisico(ef) {
                    const map = { bueno: 'Bueno', regular: 'Regular', malo: 'Malo' };
                    if (!ef) {
                        return '—';
                    }
                    return map[ef] || (String(ef).charAt(0).toUpperCase() + String(ef).slice(1));
                },
                toggleSeleccionCatalogo(id) {
                    const idn = parseInt(id, 10);
                    const i = this.seleccionIds.indexOf(idn);
                    if (i === -1) {
                        this.seleccionIds.push(idn);
                    } else {
                        this.seleccionIds.splice(i, 1);
                    }
                },
                seleccionarTodosCatalogo() {
                    this.seleccionIds = this.catalogoActivo().map((p) => p.id);
                },
                limpiarSeleccionCatalogo() {
                    this.seleccionIds = [];
                },
                insertarMarcadorTablaDecreto() {
                    const marcador = '[[DETALLE_BIENES]]';
                    const ta = this.$refs.decretoTextarea;
                    const val = this.decreto || '';
                    if (!ta) {
                        this.decreto = val + (val && !val.endsWith('\n') ? '\n' : '') + marcador + '\n';
                        return;
                    }
                    const start = ta.selectionStart ?? 0;
                    const end = ta.selectionEnd ?? 0;
                    const before = val.slice(0, start);
                    const after = val.slice(end);
                    const pref = (before.length > 0 && !before.endsWith('\n')) ? '\n' : '';
                    const ins = pref + marcador + '\n';
                    this.decreto = before + ins + after;
                    this.$nextTick(() => {
                        ta.focus();
                        const pos = start + ins.length;
                        ta.setSelectionRange(pos, pos);
                    });
                },
                alCambiarTipo() {
                    this.filas = [];
                    this.seleccionIds = [];
                },
                idsEnCuadrilla() {
                    return new Set(
                        this.filas
                            .map((f) => f.producto_id)
                            .filter((id) => id !== null && id !== undefined && id !== '')
                            .map((id) => parseInt(id, 10))
                    );
                },
                catalogoActivo() {
                    let base = [];
                    if (this.tipo === 'alta') {
                        base = this.catalogoAlta;
                    } else if (this.tipo === 'baja') {
                        base = this.catalogoBaja;
                    }
                    const enCuadrilla = this.idsEnCuadrilla();
                    return base.filter((p) => !enCuadrilla.has(p.id));
                },
                todosCatalogoEnCuadrilla() {
                    if (this.tipo === 'alta') {
                        return this.catalogoAlta.length > 0 && this.catalogoActivo().length === 0;
                    }
                    if (this.tipo === 'baja') {
                        return this.catalogoBaja.length > 0 && this.catalogoActivo().length === 0;
                    }
                    return false;
                },
                filaDesdeProducto(p) {
                    const map = { bueno: 'Bueno', regular: 'Regular', malo: 'Malo' };
                    const ef = p.estado_fisico || '';
                    const obsPartes = [];
                    if (p.numero_serie) {
                        obsPartes.push('N° de serie ' + p.numero_serie);
                    }
                    return {
                        producto_id: p.id,
                        bienes: p.nombre || '',
                        estado: map[ef] || (ef ? (String(ef).charAt(0).toUpperCase() + String(ef).slice(1)) : '—'),
                        cantidad: String(Math.max(1, parseInt(String(p.cantidad_agregada), 10) || 1)),
                        observacion: obsPartes.length ? obsPartes.join(' · ') : '',
                    };
                },
                agregarSeleccionados() {
                    const cat = this.catalogoActivo();
                    const ids = [...this.seleccionIds];
                    for (const idn of ids) {
                        const p = cat.find((x) => x.id === idn);
                        if (!p) {
                            continue;
                        }
                        if (this.filas.some((r) => r.producto_id === p.id)) {
                            continue;
                        }
                        this.filas.push(this.filaDesdeProducto(p));
                    }
                    this.seleccionIds = [];
                },
                agregarFilaVacia() {
                    this.filas.push({ producto_id: null, bienes: '', estado: '', cantidad: '1', observacion: '' });
                },
                quitarFila(i) {
                    this.filas.splice(i, 1);
                    const visibles = new Set(this.catalogoActivo().map((p) => p.id));
                    this.seleccionIds = this.seleccionIds.filter((id) => visibles.has(id));
                },
                filasJsonPayload() {
                    return this.filas.map((f) => ({
                        producto_id: (f.producto_id !== null && f.producto_id !== undefined && f.producto_id !== '')
                            ? parseInt(f.producto_id, 10)
                            : null,
                        bienes: f.bienes,
                        estado: f.estado,
                        cantidad: f.cantidad || '1',
                        observacion: f.observacion || '',
                    }));
                },
            };
        }
    </script>
@endpush
