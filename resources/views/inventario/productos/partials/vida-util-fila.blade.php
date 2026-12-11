@php
    /** @var \App\Models\Producto $producto */
    $variante = $producto->bandaVidaUtilReporte() ?? 'normal';
    $dias = $producto->diasHastaFinVidaUtilReporte() ?? 0;
    $porcentajeRestante = $producto->porcentajeVidaUtilRestanteVisual() ?? 0;
    $fin = $producto->fechaFinVidaUtilReporte();
    $adquisicionMostrada = $producto->fechaAdquisicionParaListados();
    $adquisicionEsLote = $producto->fechaAdquisicionListadosEsDelLote();
    $tipoEtiqueta = ($producto->tipo ?? 'tangible') === 'intangible' ? 'Intangible' : 'Tangible';
    $etiquetaBanda = match ($variante) {
        'vencido' => 'vencido',
        'por_vencer' => 'por vencer',
        default => 'normal',
    };
    $puedeRev = $producto->puedeRevisionExtender();
    $asignadosLineas = $producto->asignaciones->whereIn('estado', ['activa', 'reingresado', 'para_revision']);
    $bajaCtx = app(\App\Services\InventarioBajaService::class)->contextoSolicitudBajaInventario($producto);
    $vidaMesesRef = $producto->vidaUtilMesesEfectiva();
    $mesesTranscurridos = $producto->mesesDesdeAdquisicion();
    $depreciacion = $producto->porcentajeYValorResidualLineal();
    $precioCompra = is_numeric($producto->precio_compra) ? (float) $producto->precio_compra : null;
    $valorResidual = is_array($depreciacion) ? (float) ($depreciacion['valor_residual'] ?? 0.0) : null;
    $depreciacionAcumulada = ($precioCompra !== null && $valorResidual !== null)
        ? max(0.0, $precioCompra - $valorResidual)
        : null;
    $vuSearch = Str::lower(trim(implode(' ', array_filter(array_merge([
        $producto->nombre,
        $producto->codigo_barras,
        $producto->numero_serie,
        $producto->categoria->nombre ?? null,
        $tipoEtiqueta,
        $etiquetaBanda,
        $variante,
        $producto->estado,
        $adquisicionMostrada ? $adquisicionMostrada->format('d/m/Y') : null,
        $fin ? $fin->format('d/m/Y') : null,
    ], $asignadosLineas->map(fn ($a) => $a->usuario?->name ?? '')->filter()->all())))));

    // Mismo criterio de color que antes, en gradiente CSS (evita fallos con clases Tailwind dinámicas en la barra)
    $barFillGradient = 'linear-gradient(90deg, #059669, #0d9488)';
    if ($variante === 'por_vencer') {
        if ($dias < 0) {
            $barFillGradient = 'linear-gradient(90deg, #dc2626, #b91c1c)';
        } elseif ($dias <= 7) {
            $barFillGradient = 'linear-gradient(90deg, #dc2626, #b91c1c)';
        } elseif ($dias <= 30) {
            $barFillGradient = 'linear-gradient(90deg, #f59e0b, #ea580c)';
        } elseif ($dias <= 90) {
            $barFillGradient = 'linear-gradient(90deg, #fbbf24, #f59e0b)';
        } else {
            $barFillGradient = 'linear-gradient(90deg, #38bdf8, #6366f1)';
        }
    } elseif ($variante === 'normal') {
        $barFillGradient = 'linear-gradient(90deg, #059669, #0d9488)';
    }
    $pctBarra = max(0.0, min(100.0, (float) $porcentajeRestante));
@endphp
<tr
    class="even:bg-slate-50/35"
    data-vu-search="{{ e($vuSearch) }}"
    data-vu-banda="{{ $variante }}"
    x-show="(banda === 'todos' || $el.dataset.vuBanda === banda) && (!busqueda.trim() || ($el.dataset.vuSearch && $el.dataset.vuSearch.includes(busqueda.trim().toLowerCase())))"
>
    <td class="px-4 py-3.5 align-middle whitespace-nowrap border-l-4 {{ $variante === 'vencido' ? 'border-l-rose-500 bg-rose-50/20' : ($variante === 'por_vencer' ? 'border-l-amber-500 bg-amber-50/15' : 'border-l-emerald-500 bg-emerald-50/10') }}">
        @if($variante === 'vencido')
            <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2 py-0.5 text-[11px] font-semibold text-rose-800 ring-1 ring-rose-200">
                <i class="fas fa-exclamation-circle text-[10px]"></i>Vencido
            </span>
        @elseif($variante === 'por_vencer')
            <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-900 ring-1 ring-amber-200">
                <i class="fas fa-clock text-[10px]"></i>Por vencer
            </span>
        @else
            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-900 ring-1 ring-emerald-200">
                <i class="fas fa-circle-check text-[10px]"></i>Normal
            </span>
        @endif
    </td>
    <td class="px-2 py-3.5 text-center align-middle">
        @if($puedeRev)
            <input type="checkbox" class="vu-revision-checkbox h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" value="{{ $producto->id }}" aria-label="Seleccionar para extender vencimiento en lote">
        @else
            <span class="inline-block text-slate-300 select-none cursor-help" title="Extender solo si el bien tiene fecha de vencimiento vencida y la unidad está disponible o asignada.">—</span>
        @endif
    </td>
    <td class="px-5 py-3.5 align-top">
        <div class="font-semibold text-slate-900">{{ Str::limit($producto->nombre, 36) }}</div>
        <div class="mt-1 text-xs text-slate-500">
            <span class="inline-block rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-[11px] text-slate-700 ring-1 ring-slate-200/80">{{ Str::limit($producto->codigo_barras ?? $producto->numero_serie ?? 'Sin código', 22) }}</span>
        </div>
    </td>
    <td class="px-5 py-3.5 align-top text-xs text-slate-700">
        @if($producto->estado === 'asignado')
            <span class="mb-1 inline-flex rounded-full bg-violet-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-violet-900 ring-1 ring-violet-200">Asignado</span>
        @else
            <span class="mb-1 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-slate-700 ring-1 ring-slate-200">Disponible</span>
        @endif
        @if($asignadosLineas->isNotEmpty())
            <div class="mt-1 space-y-1.5">
                @foreach($asignadosLineas as $asignacion)
                    <div>
                        <div class="font-semibold text-slate-900">{{ Str::limit($asignacion->oficina->nombre ?? '—', 28) }}</div>
                        @if(($asignacion->estado ?? '') === 'reingresado')
                            <span class="inline-flex mt-0.5 rounded-full bg-indigo-100 px-1.5 py-0.5 text-[10px] font-semibold text-indigo-800">Reingresado</span>
                        @elseif(($asignacion->estado ?? '') === 'para_revision')
                            <span class="inline-flex mt-0.5 rounded-full bg-amber-100 px-1.5 py-0.5 text-[10px] font-semibold text-amber-900">Para revisión</span>
                        @endif
                        @if($asignacion->oficina && $asignacion->oficina->departamento)
                            <div class="text-[11px] text-slate-500">{{ Str::limit($asignacion->oficina->departamento->nombre, 24) }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-1 text-[11px] text-slate-500 italic">Sin asignación activa</div>
        @endif
    </td>
    <td class="px-5 py-3.5 align-top whitespace-nowrap">
        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-800 ring-1 ring-slate-200/80">
            {{ Str::limit($producto->categoria->nombre ?? 'Sin categoría', 20) }}
        </span>
    </td>
    <td class="px-5 py-3.5 align-middle text-center whitespace-nowrap">
        <span class="inline-flex rounded-full bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-700 ring-1 ring-slate-200/80">{{ $tipoEtiqueta }}</span>
    </td>
    <td class="px-5 py-3.5 align-middle whitespace-nowrap text-sm text-slate-800">
        @if($adquisicionMostrada)
            <span class="font-semibold tabular-nums">{{ $adquisicionMostrada->format('d/m/Y') }}</span>
            @if($adquisicionEsLote)
                <span class="mt-0.5 block text-[10px] font-medium text-slate-500">Recepción lote</span>
            @endif
        @else
            <span class="text-slate-400 cursor-help" title="Sin fecha de adquisición ni fechas en el lote. Suele ser un alta antigua o incompleta; el fin puede venir solo del vencimiento (o de la licencia en intangibles).">—</span>
        @endif
    </td>
    <td class="px-5 py-3.5 align-middle whitespace-nowrap text-sm text-slate-800">
        @if($fin)
            <span class="font-semibold tabular-nums">{{ $fin->format('d/m/Y') }}</span>
        @else
            <span class="text-slate-400">—</span>
        @endif
    </td>
    <td class="px-5 py-3.5 text-center align-middle">
        @if($variante === 'vencido')
            @php
                $diasVencido = $dias < 0 ? abs($dias) : 0;
            @endphp
            {{-- Vencidos: barra 100% ancho con color inline (evita que h-full + h-2 quede invisible en algunos navegadores / builds) --}}
            <div class="inline-flex flex-col items-center gap-1.5">
                <div class="h-2.5 w-28 shrink-0 rounded-full border border-rose-800/25 shadow-sm"
                     style="background: linear-gradient(90deg, #dc2626, #b91c1c);"
                     role="img"
                     aria-label="Plazo de vida útil agotado"></div>
                <span class="text-[10px] font-bold uppercase tracking-wide text-rose-800">Plazo agotado</span>
                <span class="text-xs font-semibold text-rose-700">{{ $diasVencido }} días vencido</span>
            </div>
        @else
            {{-- Misma geometría que vencidos: h-2.5 w-28, carril gris, relleno con gradiente inline + % centrado --}}
            <div class="inline-flex flex-col items-center gap-1.5">
                <div class="relative h-2.5 w-28 shrink-0 overflow-hidden rounded-full bg-slate-200/95 shadow-sm ring-1 ring-slate-300/70">
                    <div class="absolute left-0 top-0 h-full rounded-full"
                         style="width: {{ number_format($pctBarra, 1, '.', '') }}%; min-width: {{ $pctBarra > 0 ? '3px' : '0' }}; background: {{ $barFillGradient }};"></div>
                    <span class="relative z-10 flex h-2.5 w-full min-h-[0.625rem] items-center justify-center text-[10px] font-bold tabular-nums text-slate-800 drop-shadow-[0_1px_0_rgba(255,255,255,0.9)]">{{ number_format($pctBarra, 0) }}%</span>
                </div>
                <span class="text-xs font-semibold text-slate-600">{{ $dias }} días restantes</span>
            </div>
        @endif
    </td>
    <td class="px-5 py-3.5 align-middle text-right whitespace-nowrap">
        @if($depreciacion && $precioCompra !== null)
            <div class="text-xs text-slate-600">
                <div class="font-semibold text-slate-900">${{ number_format($valorResidual ?? 0, 0, ',', '.') }}</div>
                <div>Residual</div>
            </div>
            <div class="mt-1 text-[11px] text-slate-500">
                Deprec. acum.: ${{ number_format($depreciacionAcumulada ?? 0, 0, ',', '.') }}
            </div>
            <div class="text-[11px] text-slate-500">
                {{ $mesesTranscurridos ?? 0 }}/{{ $vidaMesesRef ?? 0 }} meses
            </div>
        @else
            <span class="text-slate-400 text-xs" title="Requiere tangible, precio de compra, vida útil en meses (categoría o producto) y fecha de adquisición o de recepción del lote.">N/A</span>
        @endif
    </td>
    <td class="px-5 py-3.5 text-right align-middle">
        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
            <a href="{{ route('inventario.productos.show-individual', $producto) }}"
               class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                <i class="fas fa-eye text-[11px]"></i>Ver
            </a>
            @if($puedeRev)
                <button type="button"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm transition-colors hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2"
                        data-vu-extender
                        data-producto-id="{{ $producto->id }}"
                        data-precio-actual="{{ $precioCompra !== null ? $precioCompra : '' }}"
                        data-estado-fisico="{{ $producto->estado_fisico ?? 'bueno' }}"
                        title="Extender fecha de vencimiento del bien">
                    <i class="fas fa-calendar-plus text-[11px]" aria-hidden="true"></i>
                </button>
            @endif
            @if($bajaCtx['puede'])
                <button type="button"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2"
                        data-vu-solicitar-baja
                        data-producto-id="{{ $producto->id }}"
                        data-oficina-id="{{ $bajaCtx['oficina_id'] ?? '' }}"
                        data-producto-nombre="{{ e($bajaCtx['producto_nombre']) }}"
                        data-categoria-nombre="{{ e($bajaCtx['categoria_nombre']) }}"
                        data-oficina-nombre="{{ e($bajaCtx['oficina_nombre'] ?? '') }}"
                        title="Solicitar baja del bien">
                    <i class="fas fa-file-circle-minus text-[11px]" aria-hidden="true"></i>
                    Dar de baja
                </button>
            @else
                <button type="button"
                        disabled
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-400 cursor-not-allowed"
                        title="{{ e($bajaCtx['bloqueo'] ?? 'No disponible para baja') }}">
                    <i class="fas fa-file-circle-minus text-[11px]" aria-hidden="true"></i>
                    Dar de baja
                </button>
            @endif
        </div>
    </td>
</tr>
