@extends('layouts.inventario')

@section('title', 'Nueva Donación')
@section('page-title', 'Nueva Donación')
@section('page-description', 'Registrar donación de productos a instituciones')

@push('styles')
    <style>
        .donacion-create-page .donacion-tabla-scroll {
            max-height: min(36vh, 17.5rem);
            overflow: auto;
            border-radius: 0.75rem;
            scrollbar-width: thin;
            scrollbar-color: rgb(203 213 225) transparent;
        }
        .donacion-create-page .donacion-tabla-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        .donacion-create-page .donacion-tabla-scroll::-webkit-scrollbar-thumb {
            background-color: rgb(203 213 225);
            border-radius: 9999px;
        }
        /* Con border-separate el fondo del <thead> no pinta cada <th>: hay que dar fondo explícito */
        .donacion-create-page table.donacion-tabla thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            box-shadow: 0 1px 0 0 rgb(226 232 240);
            color: #fff;
            background: linear-gradient(to bottom, rgb(30 41 59), rgb(15 23 42));
        }
        /* Cuerpo: color base oscuro (las utilidades text-* en hijos siguen predominando por especificidad) */
        .donacion-create-page table.donacion-tabla tbody td {
            color: rgb(15 23 42);
        }
    </style>
@endpush

@section('content')
<div class="donacion-create-page min-w-0 w-full max-w-none space-y-4 pb-6">
    {{-- Cabecera compacta --}}
    <div class="relative overflow-hidden rounded-2xl border border-rose-100/90 bg-gradient-to-br from-rose-50/90 via-white to-indigo-50/60 shadow-sm ring-1 ring-slate-100">
        <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-rose-200/20 blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="relative flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0 flex-1 space-y-1.5 lg:max-w-none">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-rose-800 ring-1 ring-rose-200/70">
                    <i class="fas fa-hand-holding-heart text-rose-600 text-[11px]" aria-hidden="true"></i>
                    Donaciones
                </span>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900">Nueva donación</h1>
                <p class="text-xs sm:text-sm text-slate-600 leading-snug max-w-3xl">
                    Entrega a una institución y selecciona abajo los bienes dados de baja con decreto de baja.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('inventario.donaciones.index') }}"
                   class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 sm:text-sm">
                    <i class="fas fa-list text-slate-500 text-[11px]" aria-hidden="true"></i>
                    Ver donaciones
                </a>
                <button type="button" onclick="history.back()"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-slate-800 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-1">
                    <i class="fas fa-arrow-left text-[10px]" aria-hidden="true"></i>
                    Volver
                </button>
            </div>
        </div>
    </div>

    {{-- Formulario --}}
    <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-md ring-1 ring-slate-100">
        <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-rose-50/30 px-4 py-2.5 sm:px-5">
            <div class="flex items-center gap-2.5">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-100 text-rose-700 ring-1 ring-rose-200/60">
                    <i class="fas fa-file-signature text-sm" aria-hidden="true"></i>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Datos de la donación</h2>
                    <p class="text-[11px] text-slate-500"><span class="text-rose-600 font-semibold">*</span> obligatorio</p>
                </div>
            </div>
        </div>

        <div class="min-w-0 p-4 sm:p-5">
            <form action="{{ route('inventario.donaciones.store') }}" method="POST" id="formDonacion" class="min-w-0 space-y-4">
                @csrf

                <section class="space-y-2" aria-labelledby="donacion-sec-institucion">
                    <h3 id="donacion-sec-institucion" class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Institución</h3>
                    <div class="grid grid-cols-1 gap-2 md:grid-cols-12 md:gap-3">
                        <div class="md:col-span-8">
                            <label for="institucion_destino" class="mb-0.5 block text-xs font-semibold text-slate-800">
                                Institución destino <span class="text-rose-600">*</span>
                            </label>
                            <input type="text" id="institucion_destino" name="institucion_destino" required
                                   value="{{ old('institucion_destino') }}"
                                   placeholder="Ej. Bomberos, Cruz Roja, Municipalidad…"
                                   @class([
                                       'w-full rounded-lg border bg-white px-3 py-1.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/35',
                                       'border-slate-200' => ! $errors->has('institucion_destino'),
                                       'border-rose-500' => $errors->has('institucion_destino'),
                                   ])>
                            @error('institucion_destino')
                                <p class="mt-0.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="md:col-span-4">
                            <label for="rut_institucion" class="mb-0.5 block text-xs font-semibold text-slate-800">RUT</label>
                            <input type="text" id="rut_institucion" name="rut_institucion"
                                   value="{{ old('rut_institucion') }}" placeholder="12.345.678-9"
                                   @class([
                                       'w-full rounded-lg border bg-white px-3 py-1.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/35',
                                       'border-slate-200' => ! $errors->has('rut_institucion'),
                                       'border-rose-500' => $errors->has('rut_institucion'),
                                   ])>
                            @error('rut_institucion')
                                <p class="mt-0.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <section class="space-y-2 rounded-xl border border-slate-100 bg-slate-50/50 p-3" aria-labelledby="donacion-sec-contacto">
                    <h3 id="donacion-sec-contacto" class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Contacto (opcional)</h3>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-3">
                        <div>
                            <label for="contacto_nombre" class="mb-0.5 block text-xs font-semibold text-slate-800">Nombre</label>
                            <input type="text" id="contacto_nombre" name="contacto_nombre" value="{{ old('contacto_nombre') }}"
                                   placeholder="Responsable"
                                   @class([
                                       'w-full rounded-lg border bg-white px-3 py-1.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/35',
                                       'border-slate-200' => ! $errors->has('contacto_nombre'),
                                       'border-rose-400' => $errors->has('contacto_nombre'),
                                   ])>
                            @error('contacto_nombre')
                                <p class="mt-0.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="contacto_telefono" class="mb-0.5 block text-xs font-semibold text-slate-800">Teléfono</label>
                            <input type="text" id="contacto_telefono" name="contacto_telefono" value="{{ old('contacto_telefono') }}"
                                   placeholder="+56 9 …"
                                   @class([
                                       'w-full rounded-lg border bg-white px-3 py-1.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/35',
                                       'border-slate-200' => ! $errors->has('contacto_telefono'),
                                       'border-rose-400' => $errors->has('contacto_telefono'),
                                   ])>
                            @error('contacto_telefono')
                                <p class="mt-0.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="contacto_email" class="mb-0.5 block text-xs font-semibold text-slate-800">Correo</label>
                            <input type="email" id="contacto_email" name="contacto_email" value="{{ old('contacto_email') }}"
                                   placeholder="correo@…"
                                   @class([
                                       'w-full rounded-lg border bg-white px-3 py-1.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/35',
                                       'border-slate-200' => ! $errors->has('contacto_email'),
                                       'border-rose-400' => $errors->has('contacto_email'),
                                   ])>
                            @error('contacto_email')
                                <p class="mt-0.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <section class="space-y-2" aria-labelledby="donacion-sec-detalle">
                    <h3 id="donacion-sec-detalle" class="sr-only">Fecha y motivo</h3>
                    {{-- Grid: 2ª columna minmax(0,1fr) evita que el textarea fuerce ancho mínimo y desborde a la derecha --}}
                    <div class="grid min-w-0 w-full grid-cols-1 gap-2 md:grid-cols-[13rem_minmax(0,1fr)] md:items-end md:gap-3">
                        <div class="min-w-0 w-full">
                            <label for="fecha_donacion" class="mb-0.5 block text-xs font-semibold text-slate-800">Fecha <span class="text-rose-600">*</span></label>
                            <input type="date" id="fecha_donacion" name="fecha_donacion" required
                                   value="{{ old('fecha_donacion', date('Y-m-d')) }}"
                                   @class([
                                       'w-full max-w-full rounded-lg border bg-white px-2 py-1.5 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-rose-500/35',
                                       'border-slate-200' => ! $errors->has('fecha_donacion'),
                                       'border-rose-400' => $errors->has('fecha_donacion'),
                                   ])>
                            @error('fecha_donacion')
                                <p class="mt-0.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="min-w-0 w-full">
                            <label for="motivo_donacion" class="mb-0.5 block text-xs font-semibold text-slate-800">Motivo</label>
                            <textarea id="motivo_donacion" name="motivo_donacion" rows="2" cols="1"
                                      placeholder="Opcional: convenio, campaña, acto público…"
                                      @class([
                                          'box-border max-h-28 min-h-[2.75rem] min-w-0 max-w-full w-full resize-y rounded-lg border bg-white px-3 py-2 text-sm leading-snug text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/35',
                                          'border-slate-200' => ! $errors->has('motivo_donacion'),
                                          'border-rose-400' => $errors->has('motivo_donacion'),
                                      ])>{{ old('motivo_donacion') }}</textarea>
                            @error('motivo_donacion')
                                <p class="mt-0.5 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <section class="space-y-1" aria-labelledby="donacion-sec-obs">
                    <label for="observaciones" id="donacion-sec-obs" class="block text-xs font-semibold text-slate-800">Observaciones</label>
                    <textarea id="observaciones" name="observaciones" rows="2" cols="1"
                              placeholder="Opcional…"
                              @class([
                                  'box-border max-h-20 min-w-0 max-w-full w-full resize-y rounded-lg border bg-white px-3 py-1.5 text-sm leading-snug text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rose-500/35',
                                  'border-slate-200' => ! $errors->has('observaciones'),
                                  'border-rose-400' => $errors->has('observaciones'),
                              ])>{{ old('observaciones') }}</textarea>
                    @error('observaciones')
                        <p class="mt-0.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </section>

                <hr class="my-0 border-slate-200">

                {{-- Productos --}}
                <section class="space-y-2" aria-labelledby="donacion-sec-productos">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 id="donacion-sec-productos" class="text-sm font-semibold text-slate-900">Productos <span class="text-rose-600">*</span></h3>
                            <p class="text-[11px] leading-snug text-slate-500">Solo bienes <strong>dados de baja</strong> con <strong>decreto de baja</strong> registrado. Marca y cantidad (máx. stock).</p>
                        </div>
                        <button type="button" onclick="seleccionarProductosVisibles(true)"
                                class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-700 shadow-sm transition hover:border-rose-200 hover:bg-rose-50/50">
                            <i class="fas fa-check-double text-[10px]" aria-hidden="true"></i>
                            Seleccionar visibles
                        </button>
                    </div>

                    <div class="flex flex-col gap-1.5 sm:flex-row sm:items-center sm:gap-2">
                        <div class="relative min-w-0 flex-1">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex w-10 items-center justify-center text-slate-400" aria-hidden="true">
                                <i class="fas fa-magnifying-glass text-[13px]"></i>
                            </span>
                            <input type="text" id="buscadorProducto"
                                   placeholder="Nombre, categoría, código o decreto"
                                   autocomplete="off"
                                   class="w-full rounded-lg border border-slate-200 bg-slate-50/50 py-2 pl-10 pr-3 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500/35">
                        </div>
                        <button type="button" onclick="limpiarBuscador()" title="Limpiar búsqueda"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">
                            <i class="fas fa-times text-xs" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="donacion-tabla-scroll border border-slate-200/90 ring-1 ring-slate-100">
                        <table class="donacion-tabla min-w-full border-separate border-spacing-0 bg-white text-xs text-slate-900">
                            <thead class="text-left">
                                <tr>
                                    <th class="px-2 py-2 text-center text-[10px] font-bold uppercase tracking-wide text-white" style="width:2.5rem">
                                        <input type="checkbox" id="seleccionarTodos" class="h-3.5 w-3.5 cursor-pointer rounded border-slate-400 text-rose-600 focus:ring-rose-500" title="Seleccionar todos los visibles" onchange="seleccionarProductosVisibles(this.checked)">
                                    </th>
                                    <th class="px-2 py-2 text-left text-[10px] font-bold uppercase tracking-wide text-white">Producto</th>
                                    <th class="px-2 py-2 text-left text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:7rem">Decreto baja</th>
                                    <th class="hidden px-2 py-2 text-left text-[10px] font-bold uppercase tracking-wide text-white sm:table-cell" style="min-width:8rem">Categoría</th>
                                    <th class="px-2 py-2 text-center text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:6rem">Código</th>
                                    <th class="px-2 py-2 text-center text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:4.5rem">Stock</th>
                                    <th class="px-2 py-2 text-center text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:5.75rem">Cantidad</th>
                                </tr>
                            </thead>
                            <tbody id="listaProductos" class="divide-y divide-slate-100 bg-white text-slate-900">
                                @forelse($productos as $index => $grupo)
                                    <tr class="fila-producto transition-colors hover:bg-rose-50/30"
                                        data-nombre="{{ strtolower($grupo['nombre']) }}"
                                        data-categoria="{{ strtolower($grupo['categoria']->nombre ?? '') }}"
                                        data-codigo="{{ strtolower($grupo['codigo']) }}"
                                        data-decreto="{{ strtolower($grupo['decreto_numero'] ?? '') }}"
                                        data-productos-ids="{{ json_encode($grupo['productos_ids']) }}">
                                        <td class="px-2 py-1.5 text-center align-middle">
                                            <input type="checkbox" class="checkbox-producto h-3.5 w-3.5 cursor-pointer rounded border-slate-300 text-rose-600 focus:ring-rose-500"
                                                   value="{{ $index }}"
                                                   data-index="{{ $index }}"
                                                   onchange="toggleProducto({{ $index }})">
                                        </td>
                                        <td class="px-2 py-1.5 align-middle text-left text-slate-900">
                                            <div class="flex min-w-0 items-start gap-1.5">
                                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-rose-50 text-rose-600 ring-1 ring-rose-100">
                                                    <i class="fas fa-box text-[10px]" aria-hidden="true"></i>
                                                </span>
                                                <div class="min-w-0 flex-1">
                                                    <div class="js-donacion-nombre-producto text-xs font-semibold leading-tight text-slate-900">{{ $grupo['nombre'] }}</div>
                                                    <div class="mt-0.5 text-[10px] text-slate-600">
                                                        <span class="font-mono tabular-nums">{{ $grupo['codigo'] }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-2 py-1.5 align-middle">
                                            @if($grupo['decreto_numero'] ?? null)
                                                <span class="font-mono text-[10px] font-semibold text-red-800">{{ $grupo['decreto_numero'] }}</span>
                                                @if($grupo['decreto_fecha'] ?? null)
                                                    <span class="block text-[10px] text-slate-500">{{ $grupo['decreto_fecha'] }}</span>
                                                @endif
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                        </td>
                                        <td class="hidden px-2 py-1.5 align-middle sm:table-cell">
                                            <span class="inline-flex max-w-full truncate rounded-full bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-700 ring-1 ring-slate-200/80">
                                                {{ $grupo['categoria']->nombre ?? 'Sin categoría' }}
                                            </span>
                                        </td>
                                        <td class="px-2 py-1.5 text-center align-middle">
                                            <code class="rounded bg-slate-100 px-1 py-0.5 text-[10px] font-mono text-slate-700 ring-1 ring-slate-200/60">{{ $grupo['codigo'] }}</code>
                                        </td>
                                        <td class="px-2 py-1.5 text-center align-middle">
                                            <span class="inline-flex items-center gap-0.5 rounded-full bg-emerald-50 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-800 ring-1 ring-emerald-100">
                                                <i class="fas fa-cubes text-[9px]" aria-hidden="true"></i>{{ $grupo['cantidad_disponible'] }}
                                            </span>
                                        </td>
                                        <td class="px-2 py-1.5 text-center align-middle">
                                            <input type="number" id="cantidad_{{ $index }}" name="productos_temp[{{ $index }}][cantidad]"
                                                   class="cantidad-producto w-16 rounded-md border border-slate-200 bg-slate-50 px-1 py-1 text-center text-xs font-semibold tabular-nums text-slate-900 shadow-sm transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500/35 disabled:cursor-not-allowed disabled:opacity-60"
                                                   min="1" max="{{ $grupo['cantidad_disponible'] }}" value="1" disabled
                                                   data-max="{{ $grupo['cantidad_disponible'] }}">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-4 py-8 text-center">
                                            <div class="mx-auto mb-2 flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-400 ring-1 ring-slate-200">
                                                <i class="fas fa-box-open text-lg" aria-hidden="true"></i>
                                            </div>
                                            <p class="text-xs font-semibold text-slate-700">No hay productos disponibles</p>
                                            <p class="mx-auto mt-1 max-w-md text-[11px] leading-snug text-slate-500">Solo aparecen bienes dados de baja con decreto de baja registrado.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div id="productosSeleccionados" class="hidden rounded-xl border border-rose-200/80 bg-gradient-to-br from-rose-50/90 to-white p-3 shadow-sm ring-1 ring-rose-100/60">
                        <div class="mb-2 flex items-center justify-between gap-2">
                            <h4 class="flex items-center gap-1.5 text-xs font-semibold text-rose-900">
                                <i class="fas fa-circle-check text-rose-600 text-[11px]" aria-hidden="true"></i>
                                Seleccionados
                            </h4>
                            <span id="contadorSeleccionados" class="inline-flex min-w-[1.5rem] items-center justify-center rounded-full bg-rose-600 px-1.5 py-0.5 text-[10px] font-bold text-white">0</span>
                        </div>
                        <div id="listaSeleccionados" class="text-xs text-slate-600"></div>
                    </div>

                    @error('productos')
                        <p class="text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </section>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-3 sm:flex-row sm:justify-end">
                    <button type="button" onclick="history.back()"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 sm:text-sm">
                        <i class="fas fa-times text-[10px]" aria-hidden="true"></i>
                        Cancelar
                    </button>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-rose-700 bg-rose-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-rose-700 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-1">
                        <i class="fas fa-save text-[10px]" aria-hidden="true"></i>
                        Guardar donación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let productosSeleccionados = new Map();

function nombreProductoDesdeFila(fila) {
    const el = fila.querySelector('.js-donacion-nombre-producto');
    return el ? el.textContent.trim() : '';
}

function toggleProducto(index) {
    const key = String(index);
    const checkbox = document.querySelector(`.checkbox-producto[value="${key}"]`);
    const cantidadInput = document.getElementById(`cantidad_${key}`);
    if (!checkbox || !cantidadInput) {
        return;
    }
    const fila = checkbox.closest('tr');
    const productosIds = JSON.parse(fila?.dataset.productosIds || '[]');

    if (checkbox.checked) {
        productosSeleccionados.set(key, { productosIds });
        cantidadInput.disabled = false;
        cantidadInput.required = true;
        cantidadInput.classList.remove('bg-slate-50');
        cantidadInput.classList.add('bg-white');
    } else {
        productosSeleccionados.delete(key);
        cantidadInput.disabled = true;
        cantidadInput.required = false;
        cantidadInput.classList.add('bg-slate-50');
        cantidadInput.classList.remove('bg-white');
    }

    actualizarResumen();
}

function filaProductoVisible(fila) {
    if (!fila) {
        return false;
    }
    return fila.style.display !== 'none' && !fila.hidden;
}

function seleccionarProductosVisibles(debeMarcar) {
    document.querySelectorAll('.checkbox-producto').forEach(checkbox => {
        const fila = checkbox.closest('.fila-producto');
        if (!filaProductoVisible(fila)) {
            return;
        }
        if (checkbox.checked !== debeMarcar) {
            checkbox.checked = debeMarcar;
            toggleProducto(checkbox.value);
        }
    });

    const header = document.getElementById('seleccionarTodos');
    if (header) {
        header.checked = debeMarcar;
    }
}

function actualizarResumen() {
    const contenedor = document.getElementById('productosSeleccionados');
    const contador = document.getElementById('contadorSeleccionados');
    const lista = document.getElementById('listaSeleccionados');

    if (productosSeleccionados.size > 0) {
        contenedor.classList.remove('hidden');
        contador.textContent = productosSeleccionados.size;

        let html = '<div class="flex flex-wrap gap-2">';
        productosSeleccionados.forEach((data, index) => {
            const fila = document.querySelector(`.checkbox-producto[value="${index}"]`).closest('tr');
            const nombre = nombreProductoDesdeFila(fila);
            const cantidad = document.getElementById(`cantidad_${index}`).value;
            const maxCantidad = document.getElementById(`cantidad_${index}`).dataset.max;

            html += `
                <div class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2 py-1 shadow-sm ring-1 ring-slate-100">
                    <i class="fas fa-box text-rose-500 text-[11px]" aria-hidden="true"></i>
                    <strong class="max-w-[9rem] truncate text-xs font-semibold text-slate-900 sm:max-w-[12rem]">${nombre}</strong>
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold tabular-nums text-slate-700">${cantidad}/${maxCantidad}</span>
                    <button type="button" class="text-slate-400 transition hover:text-rose-600" onclick="removerProducto('${index}')" title="Quitar">
                        <i class="fas fa-times-circle text-xs" aria-hidden="true"></i>
                    </button>
                </div>
            `;
        });
        html += '</div>';
        lista.innerHTML = html;
    } else {
        contenedor.classList.add('hidden');
    }
}

function removerProducto(index) {
    const checkbox = document.querySelector(`.checkbox-producto[value="${index}"]`);
    checkbox.checked = false;
    toggleProducto(index);
}

document.getElementById('buscadorProducto').addEventListener('input', function(e) {
    const busqueda = e.target.value.toLowerCase();
    const filas = document.querySelectorAll('.fila-producto');

    filas.forEach(fila => {
        const nombre = fila.dataset.nombre || '';
        const categoria = fila.dataset.categoria || '';
        const codigo = fila.dataset.codigo || '';
        const decreto = fila.dataset.decreto || '';

        const coincide = nombre.includes(busqueda) ||
                       categoria.includes(busqueda) ||
                       codigo.includes(busqueda) ||
                       decreto.includes(busqueda);

        fila.style.display = coincide ? '' : 'none';
    });
});

function limpiarBuscador() {
    document.getElementById('buscadorProducto').value = '';
    document.querySelectorAll('.fila-producto').forEach(fila => {
        fila.style.display = '';
    });
}

function validarCantidad(input) {
    const maxCantidad = parseInt(input.dataset.max) || 0;
    let cantidad = parseInt(input.value) || 0;
    const contenedor = input.parentElement;

    const errorAnterior = contenedor.querySelector('.error-cantidad');
    if (errorAnterior) {
        errorAnterior.remove();
    }

    if (isNaN(cantidad) || cantidad < 1) {
        cantidad = 1;
        input.value = 1;
    }

    if (cantidad > maxCantidad) {
        cantidad = maxCantidad;
        input.value = maxCantidad;

        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-cantidad mt-1 text-center text-xs whitespace-nowrap text-rose-600';
        errorDiv.innerHTML = `<i class="fas fa-exclamation-circle mr-1"></i>Máx. ${maxCantidad}`;
        contenedor.appendChild(errorDiv);

        input.classList.remove('border-slate-200');
        input.classList.add('border-rose-500');

        setTimeout(() => {
            if (errorDiv.parentElement) {
                errorDiv.remove();
            }
            input.classList.remove('border-rose-500');
            input.classList.add('border-slate-200');
        }, 3000);
    } else {
        input.classList.remove('border-rose-500');
        input.classList.add('border-slate-200');
    }

    return cantidad;
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.cantidad-producto').forEach(input => {
        input.addEventListener('input', function() {
            validarCantidad(this);
            actualizarResumen();
        });
        input.addEventListener('change', function() {
            validarCantidad(this);
            actualizarResumen();
        });
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                validarCantidad(this);
                actualizarResumen();
            }
        });
    });
});

document.getElementById('formDonacion').addEventListener('submit', function(e) {
    if (productosSeleccionados.size === 0) {
        e.preventDefault();
        alert('Debes seleccionar al menos un producto para donar.');
        return false;
    }

    let hayErrores = false;
    productosSeleccionados.forEach((data, index) => {
        const cantidadInput = document.getElementById(`cantidad_${index}`);
        const cantidadTotal = parseInt(cantidadInput.value) || 0;
        const maxCantidad = parseInt(cantidadInput.dataset.max) || 0;
        const productosIds = data.productosIds;

        validarCantidad(cantidadInput);

        if (cantidadTotal > maxCantidad || cantidadTotal > productosIds.length) {
            hayErrores = true;
            const fila = cantidadInput.closest('tr');
            const nombreProducto = nombreProductoDesdeFila(fila);
            alert(`Error en "${nombreProducto}": no puedes donar más de ${maxCantidad} unidad(es). Stock disponible: ${maxCantidad}`);
            cantidadInput.focus();
            cantidadInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    if (hayErrores) {
        e.preventDefault();
        return false;
    }

    document.querySelectorAll('input[name^="productos["]').forEach(input => input.remove());

    let globalIndex = 0;

    productosSeleccionados.forEach((data, index) => {
        const cantidadTotal = parseInt(document.getElementById(`cantidad_${index}`).value);
        const productosIds = data.productosIds;

        for (let i = 0; i < cantidadTotal; i++) {
            if (productosIds[i]) {
                const inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = `productos[${globalIndex}][id]`;
                inputId.value = productosIds[i];
                this.appendChild(inputId);

                const inputCantidad = document.createElement('input');
                inputCantidad.type = 'hidden';
                inputCantidad.name = `productos[${globalIndex}][cantidad]`;
                inputCantidad.value = 1;
                this.appendChild(inputCantidad);

                globalIndex++;
            }
        }
    });
});
</script>
@endpush
@endsection
