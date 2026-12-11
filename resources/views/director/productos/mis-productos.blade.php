@extends('layouts.director')

@section('title', 'Mis productos')

@section('content')
@php
    $totalCantidad = (int) $productosAsignados->sum('cantidad_asignada');
    $totalLineas = $productosAsignados->count();
    $totalOficinas = $productosAsignados->pluck('oficina_id')->unique()->filter()->count();
@endphp

<div class="min-w-0 space-y-4 pb-2">
    {{-- Encabezado --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                    <i class="fas fa-boxes mr-1.5 text-slate-500 text-[10px]"></i>
                    Inventario personal
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Mis productos</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">
                    Bienes activos en las oficinas donde eres encargado como director.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('director.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
                <a href="{{ route('director.productos.productos-oficina') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-building text-[10px]"></i>
                    Por oficina
                </a>
            </div>
        </div>
    </div>

    @if($productosAsignados->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 p-10 text-center text-slate-600">
            <i class="fas fa-box-open text-3xl text-slate-400 mb-3"></i>
            <p class="font-medium text-slate-800">No tienes productos asignados</p>
            <p class="mt-1 text-sm">Los bienes activos en tus oficinas aparecerán aquí.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 flex items-center justify-between gap-3 shadow-sm">
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500 font-semibold">Total unidades</p>
                    <p class="text-xl font-semibold text-slate-900 tabular-nums">{{ $totalCantidad }}</p>
                </div>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                    <i class="fas fa-hashtag text-sm"></i>
                </span>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 flex items-center justify-between gap-3 shadow-sm">
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500 font-semibold">Líneas de asignación</p>
                    <p class="text-xl font-semibold text-slate-900 tabular-nums">{{ $totalLineas }}</p>
                </div>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                    <i class="fas fa-layer-group text-sm"></i>
                </span>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 flex items-center justify-between gap-3 shadow-sm">
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500 font-semibold">Oficinas</p>
                    <p class="text-xl font-semibold text-slate-900 tabular-nums">{{ $totalOficinas }}</p>
                </div>
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                    <i class="fas fa-building text-sm"></i>
                </span>
            </div>
        </div>

        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
            <div class="border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:px-5 flex flex-wrap items-center justify-between gap-2">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                        <i class="fas fa-list text-sm"></i>
                    </span>
                    <div>
                        <h2 class="text-sm sm:text-base font-semibold text-slate-900">Productos asignados</h2>
                        <p class="text-xs text-slate-500">Listado consolidado de todas tus oficinas</p>
                    </div>
                </div>
                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700 border border-slate-200 tabular-nums">
                    {{ $totalLineas }} registros
                </span>
            </div>

            <div class="p-4 sm:p-5">
                <div class="overflow-hidden rounded-xl border border-slate-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-[1180px] w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th class="px-3 py-2.5 text-left min-w-[9rem]">Producto</th>
                                    <th class="px-3 py-2.5 text-left min-w-[6rem]">Oficina</th>
                                    <th class="px-3 py-2.5 text-left min-w-[6rem]">Categoría</th>
                                    <th class="px-3 py-2.5 text-left min-w-[5.5rem]">Identificador</th>
                                    <th class="px-3 py-2.5 text-left min-w-[5.5rem]">Nro serie</th>
                                    <th class="px-3 py-2.5 text-left min-w-[4.5rem]">Marca</th>
                                    <th class="px-3 py-2.5 text-center min-w-[3rem]">Cant.</th>
                                    <th class="px-3 py-2.5 text-right min-w-[5rem]">Precio</th>
                                    <th class="px-3 py-2.5 text-center min-w-[5.5rem]">Vencimiento</th>
                                    <th class="px-3 py-2.5 text-left min-w-[5rem] hidden md:table-cell">N.º orden</th>
                                    <th class="px-3 py-2.5 text-center min-w-[4rem]">Est. físico</th>
                                    <th class="px-3 py-2.5 text-center min-w-[3rem]">Ver</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($productosAsignados as $asignacion)
                                    @php
                                        $p = $asignacion->producto;
                                    @endphp
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <td class="px-3 py-2.5 align-top">
                                            <p class="font-semibold text-slate-900 text-xs leading-snug">{{ $p->nombre }}</p>
                                        </td>
                                        <td class="px-3 py-2.5 align-top">
                                            <span class="inline-flex rounded-md bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-800">
                                                {{ $asignacion->oficina->nombre ?? '—' }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2.5 align-top">
                                            <span class="inline-flex rounded-md bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-800">
                                                {{ $p->categoria->nombre ?? 'Sin categoría' }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2.5 align-top">
                                            @if($p->codigo_barras)
                                                <code class="block rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $p->codigo_barras }}</code>
                                            @else
                                                <span class="text-slate-400 text-xs">—</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2.5 align-top">
                                            @if($p->numero_serie)
                                                <code class="block rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $p->numero_serie }}</code>
                                            @else
                                                <span class="text-slate-400 text-xs">—</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2.5 align-top text-xs text-slate-800">{{ $p->marca ?? '—' }}</td>
                                        <td class="px-3 py-2.5 text-center align-top">
                                            <span class="inline-flex min-w-[1.5rem] h-6 items-center justify-center rounded-full bg-slate-100 text-[11px] font-semibold text-slate-800 tabular-nums">
                                                {{ $asignacion->cantidad_asignada }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2.5 text-right align-top tabular-nums text-xs text-slate-800">
                                            @if($p->precio_compra)
                                                ${{ number_format($p->precio_compra, 0, ',', '.') }}
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2.5 text-center align-top">
                                            @if($p->fecha_vencimiento)
                                                @php
                                                    $diasRestantes = now()->diffInDays($p->fecha_vencimiento, false);
                                                    $badgeClass = match (true) {
                                                        $diasRestantes < 0 => 'border-red-200 bg-red-50 text-red-800',
                                                        $diasRestantes <= 7 => 'border-orange-200 bg-orange-50 text-orange-800',
                                                        $diasRestantes <= 30 => 'border-amber-200 bg-amber-50 text-amber-900',
                                                        default => 'border-slate-200 bg-slate-100 text-slate-700',
                                                    };
                                                    $textoRevision = match (true) {
                                                        $diasRestantes < 0 => 'Vencido',
                                                        $diasRestantes <= 30 => round($diasRestantes) . ' d',
                                                        default => $p->fecha_vencimiento->format('d/m/Y'),
                                                    };
                                                @endphp
                                                <span class="inline-flex rounded-full border px-1.5 py-0.5 text-[10px] font-medium {{ $badgeClass }}" title="{{ $p->fecha_vencimiento->format('d/m/Y') }}">
                                                    {{ $textoRevision }}
                                                </span>
                                            @else
                                                <span class="text-slate-400 text-xs">—</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2.5 align-top hidden md:table-cell">
                                            @if($p->ordenCompra)
                                                <a href="{{ route('orden-compra-id.ver-documento', $p->ordenCompra->id) }}"
                                                   class="text-[11px] font-mono text-slate-700 hover:underline whitespace-nowrap" target="_blank" rel="noopener">
                                                    {{ $p->ordenCompra->numero_orden }}
                                                </a>
                                            @else
                                                <span class="text-slate-400 text-xs">—</span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2.5 text-center align-top">
                                            @php
                                                $estadoClass = match ($p->estado_fisico ?? 'bueno') {
                                                    'bueno' => 'bg-slate-100 text-slate-800',
                                                    'regular' => 'bg-amber-100 text-amber-900',
                                                    'malo' => 'bg-red-100 text-red-800',
                                                    default => 'bg-slate-100 text-slate-700',
                                                };
                                            @endphp
                                            <span class="inline-flex px-1.5 py-0.5 rounded-full text-[10px] font-medium {{ $estadoClass }}">
                                                {{ ucfirst($p->estado_fisico ?? 'bueno') }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2.5 text-center align-top">
                                            <button type="button"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-1 text-[10px] font-semibold text-slate-700 hover:bg-slate-50"
                                                    onclick="openProductModal({{ $asignacion->id }})">
                                                <i class="fas fa-eye text-[10px]"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </article>

        <p class="text-[11px] text-slate-500 flex items-center gap-1.5 px-1">
            <i class="fas fa-info-circle text-slate-400"></i>
            Mostrando asignaciones activas en {{ $totalOficinas }} oficina(s) bajo tu cargo.
        </p>
    @endif
</div>

@foreach($productosAsignados as $asignacion)
<div id="productModal{{ $asignacion->id }}"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
     onclick="if (event.target === this) closeProductModal({{ $asignacion->id }})">
    <div class="bg-white rounded-xl shadow-xl border border-slate-200 max-w-4xl w-full max-h-[88vh] overflow-hidden flex flex-col transform transition-all duration-300 scale-95 opacity-0"
         id="modalContent{{ $asignacion->id }}"
         onclick="event.stopPropagation()">
        <div class="border-b border-slate-200 bg-slate-900 px-4 py-2.5 text-white shrink-0">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/15">
                        <i class="fas fa-box text-xs"></i>
                    </span>
                    <div class="min-w-0">
                        <h5 class="text-sm font-semibold truncate">Detalle del producto</h5>
                        <p class="text-[11px] text-slate-300 truncate">{{ $asignacion->producto->nombre }}</p>
                    </div>
                </div>
                <button type="button" class="rounded-lg p-1.5 hover:bg-white/10 text-white" onclick="closeProductModal({{ $asignacion->id }})" aria-label="Cerrar">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
        </div>

        <div class="flex-1 min-h-0 overflow-y-auto p-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                <div class="space-y-3">
                    <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                        <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                            <i class="fas fa-box text-slate-500 text-[10px]"></i>
                            Información del producto
                        </h6>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Nombre</span>
                                <span class="text-xs font-semibold text-slate-900 text-right">{{ $asignacion->producto->nombre }}</span>
                            </div>
                            @if($asignacion->producto->marca)
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Marca</span>
                                    <span class="text-xs font-semibold text-slate-900 text-right">{{ $asignacion->producto->marca }}</span>
                                </div>
                            @endif
                            <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Categoría</span>
                                <span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-800">
                                    {{ $asignacion->producto->categoria->nombre ?? 'Sin categoría' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Cantidad</span>
                                <span class="inline-flex rounded-md bg-slate-900 px-2 py-0.5 text-[11px] font-semibold text-white tabular-nums">
                                    {{ $asignacion->cantidad_asignada }}
                                </span>
                            </div>
                            @if($asignacion->producto->precio_compra)
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Precio</span>
                                    <span class="text-xs font-semibold text-slate-900 tabular-nums">${{ number_format($asignacion->producto->precio_compra, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($asignacion->producto->codigo_barras || $asignacion->producto->numero_serie)
                        <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                            <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                <i class="fas fa-barcode text-slate-500 text-[10px]"></i>
                                Identificadores
                            </h6>
                            <div class="space-y-1.5">
                                @if($asignacion->producto->codigo_barras)
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium text-slate-500">Código de barras</span>
                                        <code class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $asignacion->producto->codigo_barras }}</code>
                                    </div>
                                @endif
                                @if($asignacion->producto->numero_serie)
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium text-slate-500">Número de serie</span>
                                        <code class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $asignacion->producto->numero_serie }}</code>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <div class="space-y-3">
                    <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                        <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                            <i class="fas fa-building text-slate-500 text-[10px]"></i>
                            Información de asignación
                        </h6>
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Oficina</span>
                                <span class="text-xs font-semibold text-slate-900 text-right">{{ $asignacion->oficina->nombre ?? '—' }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Encargado</span>
                                <span class="text-xs font-semibold text-slate-900 text-right">{{ auth()->user()->name }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Cargo</span>
                                <span class="text-xs font-semibold text-slate-900 text-right">{{ auth()->user()->cargo ?? '—' }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Fecha asignación</span>
                                <span class="text-xs font-semibold text-slate-900 tabular-nums">{{ $asignacion->fecha_asignacion ? $asignacion->fecha_asignacion->format('d/m/Y') : '—' }}</span>
                            </div>
                        </div>
                    </div>

                    @if($asignacion->producto->fecha_vencimiento)
                        <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                            <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                <i class="fas fa-clock text-slate-500 text-[10px]"></i>
                                Vencimiento
                            </h6>
                            <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Fecha</span>
                                <span class="text-xs font-semibold text-slate-900 tabular-nums">{{ $asignacion->producto->fecha_vencimiento->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    @endif

                    @if($asignacion->observaciones)
                        <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                            <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                <i class="fas fa-comment text-slate-500 text-[10px]"></i>
                                Observaciones
                            </h6>
                            <div class="rounded-md border border-slate-200 bg-white px-2.5 py-2">
                                <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $asignacion->observaciones }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="border-t border-slate-200 bg-slate-50 px-4 py-2 flex justify-end shrink-0">
            <button type="button"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 inline-flex items-center gap-1.5"
                    onclick="closeProductModal({{ $asignacion->id }})">
                <i class="fas fa-times text-[10px]"></i>
                Cerrar
            </button>
        </div>
    </div>
</div>
@endforeach

@endsection

@section('scripts')
<script>
    function animarModalAbrir(modal, modalContent) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => {
            modalContent.style.transform = 'scale(1)';
            modalContent.style.opacity = '1';
        });
    }

    function animarModalCerrar(modal, modalContent) {
        modalContent.style.transform = 'scale(0.95)';
        modalContent.style.opacity = '0';
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }, 200);
    }

    function openProductModal(id) {
        const modal = document.getElementById('productModal' + id);
        const modalContent = document.getElementById('modalContent' + id);
        if (!modal || !modalContent) return;
        animarModalAbrir(modal, modalContent);
    }

    function closeProductModal(id) {
        const modal = document.getElementById('productModal' + id);
        const modalContent = document.getElementById('modalContent' + id);
        if (!modal || !modalContent) return;
        animarModalCerrar(modal, modalContent);
    }

    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('[id^="productModal"]:not(.hidden)').forEach((modal) => {
            closeProductModal(modal.id.replace('productModal', ''));
        });
    });
</script>
@endsection
