@extends('layouts.funcionario')

@section('title', 'Dashboard')

@section('content')
@php
    $alertasTotal = $productosVencidos->count() + $productosPorVencer->count() + ($enParaRevision ?? 0);
    $categoriaMax = $productosPorCategoria->max() ?: 1;

    $summaryCards = [
        [
            'label' => 'Unidades en oficina',
            'value' => $totalUnidades,
            'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        ],
        [
            'label' => 'Tipos de producto',
            'value' => $totalTipos,
            'icon' => 'M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
        ],
        [
            'label' => 'Alertas',
            'value' => $alertasTotal,
            'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
        ],
        [
            'label' => 'Código QR',
            'value' => $qrOficina ? 1 : 0,
            'valueLabel' => $qrOficina ? 'Activo' : 'Sin generar',
            'isQr' => true,
            'icon' => 'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z',
        ],
    ];

    $quickActions = [
        [
            'label' => 'Ver inventario',
            'description' => 'Productos de la oficina',
            'route' => route('funcionario.productos.productos-oficina'),
            'icon' => 'fa-boxes',
        ],
        [
            'label' => 'QR de oficina',
            'description' => 'Ver o generar código',
            'route' => route('funcionario.qr.generar'),
            'icon' => 'fa-qrcode',
        ],
        [
            'label' => 'Reportar siniestro',
            'description' => 'Reportar daño o pérdida',
            'route' => route('funcionario.incidencias.siniestro'),
            'icon' => 'fa-triangle-exclamation',
        ],
    ];
@endphp

<div class="space-y-4 pb-2">
    {{-- Encabezado --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                    <i class="fas fa-building mr-1.5 text-slate-500 text-[10px]"></i>
                    Panel del funcionario
                </div>
                @if($oficina)
                    <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">
                        {{ $oficina->nombre }}
                    </h1>
                    <p class="mt-1 text-xs sm:text-sm text-slate-600 max-w-3xl leading-snug">
                        {{ $oficina->departamento->nombre ?? 'Sin departamento' }}
                        @if($oficina->encargado)
                            · Encargado: {{ $oficina->encargado->name }}
                        @endif
                        — Inventario asignado a tu oficina.
                    </p>
                @else
                    <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Dashboard del funcionario</h1>
                    <p class="mt-1 text-xs sm:text-sm text-slate-600">Sin oficina vinculada. Contacta al administrador.</p>
                @endif
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <div class="bg-slate-50 border border-slate-200 px-2.5 py-1.5 rounded-lg text-center min-w-[7rem]">
                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Fecha</p>
                    <p id="dashboard-date" class="text-sm font-semibold text-slate-800 tabular-nums">{{ now()->locale('es')->translatedFormat('d \d\e F, Y') }}</p>
                </div>
                <div class="bg-slate-50 border border-slate-200 px-2.5 py-1.5 rounded-lg text-center min-w-[5.5rem]">
                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Hora</p>
                    <p id="dashboard-time" class="text-sm font-semibold text-slate-800 tabular-nums">{{ now()->format('H:i:s') }}</p>
                </div>
            </div>
        </div>
    </div>

    @if(! $oficina)
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
            <p class="font-semibold flex items-center gap-2">
                <i class="fas fa-info-circle"></i>
                Sin oficina asignada
            </p>
            <p class="mt-1 text-amber-800">No podrás ver productos ni generar QR hasta que te vinculen a una oficina.</p>
        </div>
    @endif

    {{-- Resumen --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
        @foreach($summaryCards as $card)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 px-3 py-2.5 sm:px-4 sm:py-3 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs uppercase tracking-wide text-slate-500 leading-tight">{{ $card['label'] }}</p>
                    @if(! empty($card['isQr']))
                        <p class="mt-0.5 text-lg sm:text-xl font-semibold tabular-nums {{ $qrOficina ? 'text-emerald-700' : 'text-slate-400' }}">
                            {{ $card['valueLabel'] }}
                        </p>
                        @if($qrOficina)
                            <a href="{{ route('funcionario.qr.generar') }}" class="text-[10px] font-medium text-slate-600 hover:text-slate-900">Ver / imprimir</a>
                        @else
                            <a href="{{ route('funcionario.qr.generar') }}" class="text-[10px] font-medium text-slate-600 hover:text-slate-900">Generar</a>
                        @endif
                    @else
                        <p class="mt-0.5 text-xl sm:text-2xl font-semibold text-slate-900 tabular-nums {{ ($card['label'] === 'Alertas' && $alertasTotal > 0) ? 'text-amber-700' : '' }}">
                            {{ number_format($card['value'], 0, ',', '.') }}
                        </p>
                    @endif
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                    </svg>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Acciones rápidas --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200">
            <h2 class="text-sm sm:text-base font-semibold text-slate-900 flex items-center gap-1.5">
                <i class="fas fa-bolt text-slate-500 text-xs"></i>
                Acciones rápidas
            </h2>
            <p class="text-[11px] text-slate-500 leading-snug">Consulta el inventario, el QR o reporta un siniestro.</p>
        </div>
        <div class="px-3 py-3 sm:px-4 sm:py-3">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-3">
                @foreach($quickActions as $action)
                    <a href="{{ $action['route'] }}" class="w-full rounded-xl border border-slate-200 bg-slate-900 text-white hover:bg-slate-800 transition-colors duration-200 flex flex-col items-center text-center px-3 py-3 gap-1.5 min-h-0">
                        <div class="w-8 h-8 rounded-md bg-white bg-opacity-10 flex items-center justify-center text-white text-sm">
                            <i class="fas {{ $action['icon'] }} text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[9px] uppercase tracking-wide text-white text-opacity-70 leading-tight line-clamp-2">{{ $action['description'] }}</p>
                            <p class="text-xs sm:text-sm font-semibold text-white leading-tight mt-0.5">{{ $action['label'] }}</p>
                        </div>
                        <span class="inline-flex items-center text-[10px] font-medium text-white text-opacity-80">Ir <i class="fas fa-arrow-right ml-1 text-[9px]"></i></span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Alertas --}}
    @if($enParaRevision > 0 || $productosVencidos->count() > 0 || $productosPorVencer->count() > 0)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                        <i class="fas fa-exclamation-triangle text-slate-500 text-xs"></i>
                        Alertas de inventario
                    </h2>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Revisión y vencimientos</p>
                </div>
                <span class="inline-flex shrink-0 items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-100 text-amber-700">
                    {{ $alertasTotal }}
                </span>
            </div>
            <div class="px-3 py-3 sm:px-4 space-y-2">
                @if($enParaRevision > 0)
                    <div class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-2 text-xs text-amber-800">
                        <p class="font-semibold text-amber-900">{{ $enParaRevision }} producto(s) en revisión</p>
                        <p class="text-[10px] text-amber-700 mt-0.5">Pendientes de verificación en tu oficina.</p>
                    </div>
                @endif
                @foreach($productosVencidos->take(3) as $asignacion)
                    <div class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-2 text-xs text-rose-800">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-semibold text-rose-900 leading-tight line-clamp-2">{{ $asignacion->producto->nombre }}</p>
                            <span class="shrink-0 text-[10px] font-medium bg-white bg-opacity-60 text-rose-900 px-1.5 py-0.5 rounded-full">Vencido</span>
                        </div>
                    </div>
                @endforeach
                @foreach($productosPorVencer->take(3) as $asignacion)
                    @php $dias = (int) floor(now()->startOfDay()->diffInDays($asignacion->producto->fechaFinVidaUtilReporte(), false)); @endphp
                    <div class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-2 text-xs text-amber-800">
                        <div class="flex items-start justify-between gap-2">
                            <p class="font-semibold text-amber-900 leading-tight line-clamp-2">{{ $asignacion->producto->nombre }}</p>
                            <span class="shrink-0 text-[10px] font-medium bg-white bg-opacity-60 text-amber-900 px-1.5 py-0.5 rounded-full whitespace-nowrap">{{ $dias }} días</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Inventario y categorías --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-3">
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                        <i class="fas fa-boxes text-slate-500 text-xs"></i>
                        Productos en tu oficina
                    </h2>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Últimos registrados</p>
                </div>
                @if($totalTipos > 0)
                    <a href="{{ route('funcionario.productos.productos-oficina') }}" class="shrink-0 text-[10px] font-medium text-slate-500 hover:text-slate-700 uppercase tracking-wide">
                        Ver todos ({{ $totalTipos }})
                    </a>
                @endif
            </div>
            @if($productosRecientes->isEmpty())
                <div class="px-4 py-10 text-center text-slate-500 text-xs">
                    <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <p class="font-semibold text-slate-700">Sin productos registrados</p>
                    <p class="mt-1 text-[11px] max-w-sm mx-auto leading-snug">
                        Cuando el encargado de inventario asigne bienes a {{ $oficina->nombre ?? 'tu oficina' }}, aparecerán aquí.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wide">
                            <tr>
                                <th class="px-4 py-2.5 text-left font-medium">Producto</th>
                                <th class="px-4 py-2.5 text-left font-medium hidden sm:table-cell">Categoría</th>
                                <th class="px-4 py-2.5 text-center font-medium">Cant.</th>
                                <th class="px-4 py-2.5 text-center font-medium">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-100">
                            @foreach($productosRecientes as $asignacion)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-4 py-3">
                                        <p class="font-medium text-slate-800 leading-snug line-clamp-2">{{ $asignacion->producto->nombre }}</p>
                                        <p class="text-[10px] text-slate-500 sm:hidden truncate">{{ $asignacion->producto->categoria->nombre ?? '—' }}</p>
                                    </td>
                                    <td class="px-4 py-3 hidden sm:table-cell text-slate-500">
                                        {{ $asignacion->producto->categoria->nombre ?? 'Sin categoría' }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 tabular-nums">
                                            {{ $asignacion->cantidad_asignada }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-medium {{ $asignacion->estado_badge }}">
                                            {{ $asignacion->estado_texto }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200">
                <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                    <i class="fas fa-chart-pie text-slate-500 text-xs"></i>
                    Por categoría
                </h2>
                <p class="text-[10px] uppercase tracking-wide text-slate-500">Distribución</p>
            </div>
            <div class="px-3 py-3 sm:px-4">
                @if($productosPorCategoria->isEmpty())
                    <div class="text-center py-8 text-slate-500 text-xs">Sin datos de categorías</div>
                @else
                    <ul class="space-y-3">
                        @foreach($productosPorCategoria->take(6) as $nombre => $cantidad)
                            <li>
                                <div class="flex justify-between text-xs mb-1 gap-2">
                                    <span class="font-medium text-slate-700 truncate">{{ $nombre }}</span>
                                    <span class="text-slate-900 font-semibold tabular-nums shrink-0">{{ $cantidad }}</span>
                                </div>
                                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-slate-700 rounded-full"
                                         style="width: {{ min(100, round(($cantidad / $categoriaMax) * 100)) }}%"></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    @if($esEncargadoOficina)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                        <i class="fas fa-user-tie text-slate-500 text-xs"></i>
                        Encargado de oficina
                    </h2>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Solicitudes pendientes</p>
                </div>
                <a href="{{ route('funcionario.productos.inventario-oficinas') }}" class="text-[10px] font-medium text-slate-500 hover:text-slate-700 uppercase tracking-wide">
                    Inventario multi-oficina →
                </a>
            </div>
            <div class="px-3 py-3 sm:px-4 grid grid-cols-1 sm:grid-cols-3 gap-2">
                <div class="bg-slate-50 border border-slate-100 rounded-lg px-3 py-2.5">
                    <p class="text-[11px] font-medium text-slate-500 leading-snug">Traspasos pendientes</p>
                    <p class="mt-0.5 text-lg sm:text-xl font-semibold text-slate-900 tabular-nums">{{ $pendientesFuncionario['traspasos'] ?? 0 }}</p>
                </div>
                <div class="bg-slate-50 border border-slate-100 rounded-lg px-3 py-2.5">
                    <p class="text-[11px] font-medium text-slate-500 leading-snug">Salidas temporales</p>
                    <p class="mt-0.5 text-lg sm:text-xl font-semibold text-slate-900 tabular-nums">{{ $pendientesFuncionario['salidas_temporales'] ?? 0 }}</p>
                </div>
                <div class="bg-slate-50 border border-slate-100 rounded-lg px-3 py-2.5">
                    <p class="text-[11px] font-medium text-slate-500 leading-snug">Bajas pendientes</p>
                    <p class="mt-0.5 text-lg sm:text-xl font-semibold text-slate-900 tabular-nums">{{ $pendientesFuncionario['bajas'] ?? 0 }}</p>
                </div>
            </div>
            <div class="px-4 pb-3 sm:pb-4 flex flex-wrap gap-x-3 gap-y-1 text-[11px] font-medium text-slate-600 border-t border-slate-100 mx-3 sm:mx-4 pt-3">
                <a href="{{ route('funcionario.traspaso-productos.solicitar') }}" class="hover:text-slate-900">Traspaso de producto</a>
                <span class="text-slate-300 hidden sm:inline">·</span>
                <a href="{{ route('funcionario.salidas-temporales.solicitar') }}" class="hover:text-slate-900">Salida temporal</a>
                <span class="text-slate-300 hidden sm:inline">·</span>
                <a href="{{ route('funcionario.productos.dar-de-baja') }}" class="hover:text-slate-900">Dar de baja</a>
            </div>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const timeElement = document.getElementById('dashboard-time');
        const dateElement = document.getElementById('dashboard-date');

        function updateClock() {
            const now = new Date();
            if (timeElement) {
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                timeElement.textContent = `${hours}:${minutes}:${seconds}`;
            }
            if (dateElement) {
                const formatter = new Intl.DateTimeFormat('es-CL', {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric',
                });
                const formatted = formatter.format(now);
                dateElement.textContent = formatted.charAt(0).toUpperCase() + formatted.slice(1);
            }
        }

        updateClock();
        setInterval(updateClock, 1000);
    });
</script>
@endsection
