@php
    $solicitudesDisponibles = $solicitudesDisponibles ?? collect();
    $tipoVinculo = old('tipo_vinculo_solicitud', 'sin_solicitud');
    $idsSeleccionados = array_map('intval', (array) old('solicitud_ids', []));
@endphp
<section class="mb-6" x-data="{ modo: @js($tipoVinculo) }">
    <div class="mb-4 flex items-center gap-3">
        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-600 text-white">
            <i class="fas fa-link text-sm" aria-hidden="true"></i>
        </span>
        <div>
            <h3 class="text-sm font-semibold text-slate-900">¿Esta orden responde a una solicitud?</h3>
            <p class="text-xs text-slate-500">Puedes asociarla a productos pedidos por usuarios, o registrar una compra sin solicitud.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm has-[:checked]:border-slate-900 has-[:checked]:ring-1 has-[:checked]:ring-slate-900">
            <input type="radio" name="tipo_vinculo_solicitud" value="sin_solicitud" class="mt-1"
                   x-model="modo" {{ $tipoVinculo === 'sin_solicitud' ? 'checked' : '' }}>
            <span>
                <span class="block font-semibold text-slate-900">Compra sin solicitud</span>
                <span class="mt-0.5 block text-[11px] text-slate-500">Orden independiente, no viene de un pedido de usuario.</span>
            </span>
        </label>
        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm has-[:checked]:border-slate-900 has-[:checked]:ring-1 has-[:checked]:ring-slate-900">
            <input type="radio" name="tipo_vinculo_solicitud" value="con_solicitud" class="mt-1"
                   x-model="modo" {{ $tipoVinculo === 'con_solicitud' ? 'checked' : '' }}>
            <span>
                <span class="block font-semibold text-slate-900">Asociar a solicitud(es)</span>
                <span class="mt-0.5 block text-[11px] text-slate-500">La solicitud quedará marcada en verde (ya se pidió / tiene OC).</span>
            </span>
        </label>
    </div>
    @error('tipo_vinculo_solicitud')
        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
    @enderror

    <div class="mt-3" x-show="modo === 'con_solicitud'" x-cloak>
        @if($solicitudesDisponibles->isEmpty())
            <p class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">
                No hay solicitudes pendientes de orden en esta bandeja.
            </p>
        @else
            <p class="mb-2 text-xs text-slate-600">Selecciona una o más solicitudes de esta área:</p>
            <div class="max-h-56 space-y-1 overflow-y-auto rounded-xl border border-slate-200 bg-slate-50 p-2">
                @foreach($solicitudesDisponibles as $solicitud)
                    <label class="flex cursor-pointer items-start gap-3 rounded-lg bg-white px-3 py-2 text-sm hover:bg-slate-50">
                        <input type="checkbox" name="solicitud_ids[]" value="{{ $solicitud->id }}" class="mt-1"
                               {{ in_array((int) $solicitud->id, $idsSeleccionados, true) ? 'checked' : '' }}>
                        <span class="min-w-0">
                            <span class="block font-mono text-[11px] text-slate-500">{{ $solicitud->numero }}</span>
                            <span class="block font-semibold text-slate-900">{{ $solicitud->descripcion_producto }}</span>
                            <span class="block text-[11px] text-slate-500">
                                {{ $solicitud->cantidadEtiqueta() }}
                                · {{ $solicitud->usuarioSolicitante->name ?? '—' }}
                                · {{ $solicitud->oficina?->nombre ?? 'Sin oficina' }}
                            </span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('solicitud_ids')
                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
            @enderror
        @endif
    </div>
</section>
<hr class="mb-6 border-slate-100">
