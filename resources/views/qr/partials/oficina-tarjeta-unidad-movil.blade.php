@php
    /** @var array<string, mixed> $item */
@endphp
<article class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-md ring-1 ring-slate-900/[0.04] {{ $extraClass ?? '' }}">
    <header class="bg-slate-800 px-4 py-3.5 sm:px-5 sm:py-4">
        <div class="flex items-start gap-3">
            <div class="shrink-0">
                @include('qr.partials.producto-imagen-inline', [
                    'imagenUrl' => $item['imagen_url'] ?? null,
                    'nombre' => $item['producto'],
                ])
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Producto</p>
                <div class="mt-1.5 flex flex-wrap items-start justify-between gap-x-3 gap-y-1">
                    <div class="min-w-0 flex-1">
                        @include('qr.partials.producto-nombre-descripcion', [
                            'nombre' => $item['producto'],
                            'descripcion' => $item['descripcion'] ?? null,
                            'variante' => 'movil',
                        ])
                    </div>
                    <span class="inline-flex shrink-0 items-center rounded-lg border border-white/25 bg-white/10 px-2.5 py-1 text-sm font-bold tabular-nums text-white backdrop-blur-sm">
                        ×{{ $item['cantidad'] }}
                    </span>
                </div>
            </div>
        </div>
    </header>

    <div class="grid grid-cols-2 gap-2 p-3 sm:gap-3 sm:p-4">
        <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-2.5 sm:p-3">
            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Categoría</p>
            <p class="mt-1.5">
                <span class="inline-flex max-w-full rounded-lg border border-violet-200 bg-violet-50 px-2 py-1 text-xs font-semibold text-violet-950">{{ $item['categoria'] }}</span>
            </p>
        </div>
        <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-2.5 sm:p-3">
            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">N° Folio / ID</p>
            <p class="mt-1.5 text-sm font-semibold {{ $item['_qr_folio_sin_factura'] ? 'italic text-slate-400' : 'font-mono tabular-nums text-slate-800' }}">{{ $item['_qr_folio_mostrar'] }}</p>
            <p class="mt-1 font-mono text-xs font-semibold tabular-nums text-slate-900">{{ $item['_qr_id_mostrar'] }}</p>
        </div>
        <div class="col-span-2 rounded-xl border border-slate-100 bg-stone-50 p-2.5 sm:p-3">
            <p class="text-[10px] font-bold uppercase tracking-wide text-stone-500">Nro serie</p>
            <p class="mt-1.5 break-all font-mono text-xs font-medium leading-relaxed text-stone-900 sm:text-sm">{{ $item['codigo'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-2.5 sm:p-3">
            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">N.º orden</p>
            <p class="mt-1.5">
                @if($item['_qr_numero_orden'] !== '-' && $item['_qr_numero_orden'] !== 'N/A' && $item['_qr_orden_id'])
                    <a href="{{ route('orden-compra-id.ver-documento', $item['_qr_orden_id']) }}"
                       class="inline-flex max-w-full items-center gap-1 rounded-lg border border-sky-300 bg-sky-50 px-2 py-1 text-xs font-mono font-semibold text-sky-950 underline-offset-2 hover:border-sky-400 hover:bg-sky-100"
                       target="_blank" rel="noopener noreferrer">
                        <span class="truncate">{{ $item['_qr_numero_orden'] }}</span>
                        <svg class="h-3 w-3 shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                @else
                    <span class="text-xs font-medium italic text-slate-400">No asignada</span>
                @endif
            </p>
        </div>
        <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-2.5 sm:p-3">
            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Estado</p>
            <p class="mt-1.5">
                @php
                    $est = strtolower((string) ($item['estado'] ?? ''));
                    $estadoMovilClass = match (true) {
                        str_contains($est, 'bueno') => 'border-emerald-200 bg-emerald-50 text-emerald-900',
                        str_contains($est, 'malo') || str_contains($est, 'dañ') => 'border-rose-200 bg-rose-50 text-rose-900',
                        str_contains($est, 'regular') || str_contains($est, 'medi') => 'border-amber-200 bg-amber-50 text-amber-950',
                        default => 'border-slate-200 bg-white text-slate-800',
                    };
                @endphp
                <span class="inline-flex rounded-lg border px-2 py-1 text-xs font-semibold {{ $estadoMovilClass }}">{{ $item['estado'] }}</span>
            </p>
        </div>
        <div class="col-span-2 rounded-xl border border-slate-200 bg-white p-2.5 sm:p-3">
            <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Revisión</p>
            <p class="mt-1.5">
                <span class="inline-flex max-w-full flex-wrap items-center gap-1.5 rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-semibold leading-snug {{ $item['_qr_revision_class'] }}">
                    @if($item['_qr_revision_vencido'])
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    @endif
                    <span class="break-words">{{ $item['_qr_revision_texto'] }}</span>
                </span>
            </p>
        </div>
        @if(!empty($item['fecha_asignacion']) && $item['fecha_asignacion'] !== 'No disponible')
            <div class="col-span-2 flex items-center gap-2 rounded-xl border border-dashed border-slate-200 bg-slate-50/80 px-3 py-2.5">
                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Asignación</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $item['fecha_asignacion'] }}</p>
                </div>
            </div>
        @endif
    </div>
</article>
