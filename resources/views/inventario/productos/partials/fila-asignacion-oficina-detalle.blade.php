@props([
    'asignacion',
    'vistaAction',
    'esSubfila' => false,
    'grupoDetalleId' => null,
    'esBodega' => false,
])

@php
    $p = $asignacion->producto;
    $fvBien = $vistaAction->vencimientoDelProducto($p);
    $filaVencida = $vistaAction->asignacionEstaVencida($asignacion);
    $esIntangible = ($p->tipo ?? 'tangible') === 'intangible';
    $identificador = $esIntangible
        ? ($p->nro_licencia ?: null)
        : ($p->codigo_barras ?: null);
    $qrImpreso = filled($p->etiqueta_qr_impresa_at);
    $clasesFila = 'hover:bg-slate-50/80';
    if ($filaVencida) {
        $clasesFila .= ' bg-red-50/70 ring-1 ring-inset ring-red-100';
    } elseif ($qrImpreso) {
        $clasesFila .= ' bg-emerald-50/80 ring-1 ring-inset ring-emerald-100 border-l-4 border-l-emerald-500';
    }
    if ($esSubfila) {
        $clasesFila .= ' bg-slate-50/60 grupo-oficina-detalle hidden';
    }
@endphp

<tr class="{{ $clasesFila }}"
    data-producto-row="{{ $p->id }}"
    data-qr-impreso="{{ $qrImpreso ? '1' : '0' }}"
    @if($esSubfila) data-grupo-detalle-fila="1" @endif
    @if($grupoDetalleId !== null) data-grupo-detalle="{{ $grupoDetalleId }}" @endif
    @if($esSubfila && $grupoDetalleId !== null) id="grupo-oficina-detalle-{{ $grupoDetalleId }}-{{ $asignacion->id }}" @endif>
    <td class="px-3 py-3 align-top">
        <input type="checkbox"
               class="qr-item-bulk rounded border-slate-300 text-slate-700 focus:ring-slate-500"
               value="{{ $p->id }}"
               aria-label="Seleccionar {{ $p->nombre }}">
    </td>
    <td class="px-4 py-3 align-top {{ $esSubfila ? 'border-l-2 border-violet-200 pl-6' : '' }}">
        <a href="{{ route('inventario.productos.show-individual', $p) }}"
           class="font-semibold text-blue-700 hover:text-blue-900 hover:underline">
            {{ $p->nombre }}
        </a>
        <div class="mt-0.5 text-xs font-mono text-slate-500">ID {{ $p->id }}</div>
        @if ($p->categoria)
            <div class="mt-0.5 text-xs text-slate-500">{{ $p->categoria->nombre }}</div>
        @endif
        <div class="mt-1 lg:hidden text-xs text-slate-600">
            {{ $esIntangible ? 'Intangible' : 'Tangible' }}
            ·
            <span class="font-mono">{{ $identificador ?: '—' }}</span>
        </div>
    </td>
    <td class="px-4 py-3 align-top hidden lg:table-cell">
        <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-800">
            {{ $esIntangible ? 'Intangible' : 'Tangible' }}
        </span>
    </td>
    <td class="px-4 py-3 align-top font-mono text-xs text-slate-800 hidden md:table-cell">
        {{ $identificador ?: '—' }}
    </td>
    <td class="px-4 py-3 align-top font-mono text-xs text-slate-600 hidden xl:table-cell">
        {{ $p->numeroSerieParaMostrar('—') }}
    </td>
    <td class="px-4 py-3 align-top text-xs text-slate-700">
        @if ($esBodega)
            <span class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-2 py-1 font-semibold text-amber-900 ring-1 ring-amber-200">
                <i class="fas fa-warehouse text-[10px]"></i>
                En bodega
            </span>
            <div class="mt-1 text-slate-500">1 unidad</div>
        @else
            @if ($asignacion->fecha_asignacion)
                <div>{{ $asignacion->fecha_asignacion->format('d/m/Y') }}</div>
                @if ($asignacion->fecha_vencimiento)
                    <div class="text-slate-500">hasta {{ $asignacion->fecha_vencimiento->format('d/m/Y') }}</div>
                @endif
            @else
                <span class="text-slate-400">—</span>
            @endif
            <div class="text-slate-500">Cant.: {{ $asignacion->cantidad_asignada }}</div>
            <div class="mt-2">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Placa patrimonial</p>
                <span class="mt-1 inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 {{ $asignacion->estado_placa_badge }}">
                    {{ $asignacion->estado_placa_texto }}
                </span>
            </div>
        @endif
    </td>
    <td class="px-4 py-3 align-top">
        <div class="space-y-2.5 text-xs">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Vencimiento del bien</p>
                @if ($fvBien)
                    <p class="mt-0.5 font-mono font-medium text-slate-900">{{ $fvBien->format('d/m/Y') }}</p>
                    <span class="mt-1 inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-bold ring-1 {{ $vistaAction->claseBadgeVencimiento($fvBien) }}">
                        {{ $vistaAction->etiquetaVencimiento($fvBien) }}
                    </span>
                @else
                    <p class="mt-0.5 text-slate-500">Sin fecha en el producto</p>
                @endif
            </div>
        </div>
        @if ($filaVencida)
            <p class="mt-2 rounded-lg border border-red-200 bg-red-50 px-2 py-1.5 text-[11px] font-medium leading-snug text-red-900">
                <i class="fas fa-info-circle mr-1"></i>
                Esta fila aporta al contador de <strong>vencidos</strong>{{ $esBodega ? ' en bodega' : ' de la oficina' }} por el vencimiento del bien (fecha registrada en el producto).
            </p>
        @endif
    </td>
    <td class="px-4 py-3 align-top">
        <x-etiqueta-qr-producto-acciones
            :producto="$p"
            :imprimir-route="route('inventario.productos.etiquetas-qr.imprimir')"
            formato="1"
        />
    </td>
</tr>
