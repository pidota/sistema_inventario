@extends('layouts.inventario')

@section('title', 'Nuevo Remate')
@section('page-title', 'Nuevo Remate')
@section('page-description', 'Registrar remate de bienes dados de baja con decreto')

@push('styles')
<style>
.remate-create-page .remate-tabla-scroll { max-height: min(36vh, 17.5rem); overflow: auto; border-radius: 0.75rem; }
.remate-create-page table.remate-tabla thead th {
    position: sticky; top: 0; z-index: 2; color: #fff;
    background: linear-gradient(to bottom, rgb(30 41 59), rgb(15 23 42));
}
</style>
@endpush

@section('content')
<div class="remate-create-page min-w-0 w-full max-w-none space-y-4 pb-6">
    <div class="relative overflow-hidden rounded-2xl border border-fuchsia-100/90 bg-gradient-to-br from-fuchsia-50/90 via-white to-purple-50/60 shadow-sm ring-1 ring-slate-100">
        <div class="relative flex flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0 flex-1 space-y-1.5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2 py-0.5 text-[10px] font-bold uppercase text-fuchsia-800 ring-1 ring-fuchsia-200/70">
                    <i class="fas fa-gavel text-fuchsia-600 text-[11px]"></i> Remates
                </span>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Nuevo remate</h1>
                <p class="text-xs sm:text-sm text-slate-600 max-w-3xl">Solo aparecen bienes <strong>dados de baja</strong> con <strong>decreto de baja</strong>. Al finalizar el remate pasan a estado rematado.</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('inventario.remates.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-list text-slate-500"></i> Ver remates
                </a>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-md ring-1 ring-slate-100">
        <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-fuchsia-50/30 px-4 py-2.5 sm:px-5">
            <h2 class="text-sm font-semibold text-slate-900">Datos del remate</h2>
        </div>
        <div class="p-4 sm:p-5">
            <form action="{{ route('inventario.remates.store') }}" method="POST" id="formRemate" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <div>
                        <label for="fecha_remate" class="mb-0.5 block text-xs font-semibold text-slate-800">Fecha del remate <span class="text-fuchsia-600">*</span></label>
                        <input type="date" id="fecha_remate" name="fecha_remate" required value="{{ old('fecha_remate', date('Y-m-d')) }}"
                               class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-sm focus:ring-2 focus:ring-fuchsia-500/35">
                        @error('fecha_remate')<p class="mt-0.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="lugar_remate" class="mb-0.5 block text-xs font-semibold text-slate-800">Lugar</label>
                        <input type="text" id="lugar_remate" name="lugar_remate" value="{{ old('lugar_remate') }}" placeholder="Ej. Salón municipal"
                               class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-sm focus:ring-2 focus:ring-fuchsia-500/35">
                    </div>
                    <div>
                        <label for="empresa_adjudicataria" class="mb-0.5 block text-xs font-semibold text-slate-800">Empresa adjudicataria</label>
                        <input type="text" id="empresa_adjudicataria" name="empresa_adjudicataria" value="{{ old('empresa_adjudicataria') }}"
                               class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-sm focus:ring-2 focus:ring-fuchsia-500/35">
                    </div>
                    <div>
                        <label for="rut_adjudicatario" class="mb-0.5 block text-xs font-semibold text-slate-800">RUT adjudicatario</label>
                        <input type="text" id="rut_adjudicatario" name="rut_adjudicatario" value="{{ old('rut_adjudicatario') }}"
                               class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-sm focus:ring-2 focus:ring-fuchsia-500/35">
                    </div>
                </div>

                <div>
                    <label for="descripcion" class="mb-0.5 block text-xs font-semibold text-slate-800">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="2" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ old('descripcion') }}</textarea>
                </div>
                <div>
                    <label for="observaciones" class="mb-0.5 block text-xs font-semibold text-slate-800">Observaciones</label>
                    <textarea id="observaciones" name="observaciones" rows="2" class="w-full rounded-lg border border-slate-200 px-3 py-1.5 text-sm">{{ old('observaciones') }}</textarea>
                </div>

                <hr class="border-slate-200">

                <section class="space-y-2">
                    <h3 class="text-sm font-semibold text-slate-900">Productos a rematar <span class="text-fuchsia-600">*</span></h3>
                    <p class="text-[11px] text-slate-500">Solo bienes dados de baja con decreto de baja registrado.</p>

                    <input type="text" id="buscadorProducto" placeholder="Buscar por nombre, código o decreto…"
                           class="w-full rounded-lg border border-slate-200 bg-slate-50/50 py-2 px-3 text-sm focus:bg-white focus:ring-2 focus:ring-fuchsia-500/35">

                    <div class="remate-tabla-scroll border border-slate-200">
                        <table class="remate-tabla min-w-full border-separate border-spacing-0 text-xs">
                            <thead>
                                <tr>
                                    <th class="px-2 py-2 text-center text-[10px] font-bold uppercase text-white w-8">
                                        <input type="checkbox" id="seleccionarTodos" class="h-3.5 w-3.5 rounded text-fuchsia-600">
                                    </th>
                                    <th class="px-2 py-2 text-left text-[10px] font-bold uppercase text-white">Producto</th>
                                    <th class="px-2 py-2 text-left text-[10px] font-bold uppercase text-white">Decreto baja</th>
                                    <th class="px-2 py-2 text-center text-[10px] font-bold uppercase text-white">Stock</th>
                                    <th class="px-2 py-2 text-center text-[10px] font-bold uppercase text-white">Cant.</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($productos as $index => $grupo)
                                    <tr class="fila-producto hover:bg-fuchsia-50/30"
                                        data-nombre="{{ strtolower($grupo['nombre']) }}"
                                        data-codigo="{{ strtolower($grupo['codigo']) }}"
                                        data-decreto="{{ strtolower($grupo['decreto_numero'] ?? '') }}"
                                        data-productos-ids="{{ json_encode($grupo['productos_ids']) }}">
                                        <td class="px-2 py-1.5 text-center">
                                            <input type="checkbox" class="checkbox-producto h-3.5 w-3.5 rounded text-fuchsia-600"
                                                   value="{{ $index }}" data-index="{{ $index }}"
                                                   onchange="toggleProducto({{ $index }})">
                                        </td>
                                        <td class="px-2 py-1.5">
                                            <div class="js-nombre-producto font-semibold text-slate-900">{{ $grupo['nombre'] }}</div>
                                            <code class="text-[10px] text-slate-600">{{ $grupo['codigo'] }}</code>
                                        </td>
                                        <td class="px-2 py-1.5">
                                            @if($grupo['decreto_numero'])
                                                <span class="font-mono text-[10px] font-semibold text-red-800">{{ $grupo['decreto_numero'] }}</span>
                                                @if($grupo['decreto_fecha'])<span class="block text-[10px] text-slate-500">{{ $grupo['decreto_fecha'] }}</span>@endif
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                        </td>
                                        <td class="px-2 py-1.5 text-center font-semibold text-emerald-800">{{ $grupo['cantidad_disponible'] }}</td>
                                        <td class="px-2 py-1.5 text-center">
                                            <input type="number" id="cantidad_{{ $index }}" class="cantidad-producto w-16 rounded border border-slate-200 px-1 py-1 text-center text-xs disabled:opacity-60"
                                                   min="1" max="{{ $grupo['cantidad_disponible'] }}" value="1" disabled data-max="{{ $grupo['cantidad_disponible'] }}">
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-600">No hay productos dados de baja con decreto disponibles para remate.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @error('productos')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
                </section>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-200 pt-3 sm:flex-row sm:justify-end">
                    <button type="button" onclick="history.back()"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 sm:text-sm">
                        <i class="fas fa-times text-[10px]" aria-hidden="true"></i>
                        Cancelar
                    </button>
                    <button type="submit"
                            style="background-color:#c026d3;color:#fff;border-color:#a21caf;"
                            class="inline-flex items-center justify-center gap-1.5 rounded-lg border px-4 py-2 text-xs font-semibold shadow-sm transition hover:opacity-90 sm:text-sm">
                        <i class="fas fa-save text-[10px]" aria-hidden="true"></i>
                        Guardar remate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
let productosSeleccionados = new Map();

function toggleProducto(index) {
    const checkbox = document.querySelector(`.checkbox-producto[value="${index}"]`);
    const cantidadInput = document.getElementById(`cantidad_${index}`);
    const fila = checkbox.closest('tr');
    const productosIds = JSON.parse(fila.dataset.productosIds || '[]');

    if (checkbox.checked) {
        productosSeleccionados.set(String(index), { productosIds });
        cantidadInput.disabled = false;
        cantidadInput.required = true;
    } else {
        productosSeleccionados.delete(String(index));
        cantidadInput.disabled = true;
        cantidadInput.required = false;
    }
}

document.getElementById('seleccionarTodos')?.addEventListener('change', function() {
    document.querySelectorAll('.checkbox-producto').forEach(cb => {
        const fila = cb.closest('.fila-producto');
        if (fila && fila.style.display !== 'none') {
            cb.checked = this.checked;
            toggleProducto(cb.value);
        }
    });
});

document.getElementById('buscadorProducto')?.addEventListener('input', function(e) {
    const q = e.target.value.toLowerCase();
    document.querySelectorAll('.fila-producto').forEach(fila => {
        const ok = (fila.dataset.nombre || '').includes(q) || (fila.dataset.codigo || '').includes(q) || (fila.dataset.decreto || '').includes(q);
        fila.style.display = ok ? '' : 'none';
    });
});

document.getElementById('formRemate').addEventListener('submit', function(e) {
    if (productosSeleccionados.size === 0) {
        e.preventDefault();
        alert('Debes seleccionar al menos un producto para el remate.');
        return;
    }
    document.querySelectorAll('input[name^="productos["]').forEach(i => i.remove());
    let globalIndex = 0;
    productosSeleccionados.forEach((data, index) => {
        const cantidadTotal = parseInt(document.getElementById(`cantidad_${index}`).value) || 0;
        const productosIds = data.productosIds;
        for (let i = 0; i < cantidadTotal && productosIds[i]; i++) {
            ['id','cantidad'].forEach((field, fi) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `productos[${globalIndex}][${field === 'id' ? 'id' : 'cantidad'}]`;
                input.value = field === 'id' ? productosIds[i] : 1;
                this.appendChild(input);
            });
            globalIndex++;
        }
    });
});
</script>
@endpush
@endsection
