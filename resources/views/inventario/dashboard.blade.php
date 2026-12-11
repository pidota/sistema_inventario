@extends('layouts.inventario')

@section('title', 'Dashboard - Encargado de Inventario')
@section('page-title', '')
@section('page-description', '')

@section('content')
@php
    $workInbox = [
        [
            'title' => 'Productos recibidos',
            'count' => (int) ($stats['solicitudes_producto_recibidas'] ?? 0),
            'description' => 'Solicitudes marcadas como recibidas, pendientes de ingreso.',
            'route' => route('inventario.solicitud-adquisicion.index', ['estado' => 'recibida']),
            'cta' => 'Ver solicitudes',
            'priority' => 'Alta',
            'icon' => 'fa-box-open',
        ],
        [
            'title' => 'Solicitudes en Adquisiciones',
            'count' => (int) ($stats['solicitudes_producto_en_curso'] ?? 0),
            'description' => 'Pedidos de producto en proceso de compra.',
            'route' => route('inventario.solicitud-adquisicion.index', ['estado' => 'en_adquisiciones']),
            'cta' => 'Ver en curso',
            'priority' => 'Media',
            'icon' => 'fa-cart-shopping',
        ],
        [
            'title' => 'Vida útil vencida',
            'count' => (int) ($stats['productos_vencidos'] ?? 0),
            'description' => 'Bienes vencidos que requieren revisión o baja.',
            'route' => route('inventario.vida-util'),
            'cta' => 'Revisar vida útil',
            'priority' => 'Alta',
            'icon' => 'fa-hourglass-end',
        ],
        [
            'title' => 'Stock bajo',
            'count' => (int) ($stats['productos_bajo_stock'] ?? 0),
            'description' => 'Productos bajo mínimo sugerido de reposición.',
            'route' => route('inventario.productos.catalogo', ['stock_bajo' => 1]),
            'cta' => 'Ver alertas de stock',
            'priority' => 'Alta',
            'icon' => 'fa-triangle-exclamation',
        ],
        [
            'title' => 'Pendientes de decreto',
            'count' => (int) ($stats['productos_pendiente_decreto_baja'] ?? 0),
            'description' => 'Solicitudes que siguen en flujo administrativo.',
            'route' => route('inventario.solicitudes-baja.index'),
            'cta' => 'Ir a solicitudes',
            'priority' => 'Media',
            'icon' => 'fa-file-signature',
        ],
        [
            'title' => 'Asignaciones activas',
            'count' => (int) ($stats['productos_asignados'] ?? 0),
            'description' => 'Bienes bajo custodia en oficinas municipales.',
            'route' => route('inventario.asignaciones.index'),
            'cta' => 'Ver asignaciones',
            'priority' => 'Media',
            'icon' => 'fa-user-check',
        ],
    ];

    $quickActions = [
        ['label' => 'Registrar producto', 'description' => 'Alta de inventario', 'route' => route('inventario.productos.create'), 'icon' => 'fa-plus'],
        ['label' => 'Catálogo completo', 'description' => 'Búsqueda global', 'route' => route('inventario.productos.catalogo'), 'icon' => 'fa-table-list'],
        ['label' => 'Asignar bienes', 'description' => 'Custodia por oficina', 'route' => route('inventario.asignaciones.asignar'), 'icon' => 'fa-user-plus'],
        ['label' => 'Por oficina', 'description' => 'Control territorial', 'route' => route('inventario.productos.en-oficinas'), 'icon' => 'fa-building'],
        ['label' => 'Lotes', 'description' => 'Recepción y control', 'route' => route('inventario.productos.lotes'), 'icon' => 'fa-layer-group'],
        ['label' => 'Etiquetas QR', 'description' => 'Impresión por oficina', 'route' => route('inventario.productos.en-oficinas'), 'icon' => 'fa-qrcode'],
        ['label' => 'Solicitudes baja', 'description' => 'Flujo de bajas', 'route' => route('inventario.solicitudes-baja.index'), 'icon' => 'fa-file-circle-minus'],
        ['label' => 'Vida útil', 'description' => 'Vencimientos', 'route' => route('inventario.vida-util'), 'icon' => 'fa-clock'],
    ];

    $priorityMap = ['Alta' => 1, 'Media' => 2, 'Baja' => 3];
    $pendingQueue = collect($workInbox)->sortBy(fn (array $item): int => $priorityMap[$item['priority']] ?? 99)->values();
    $timelineItems = $productos_recientes->take(6);
@endphp

<div class="space-y-5 pb-2">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 space-y-3">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                        <i class="fas fa-warehouse mr-1.5 text-slate-500 text-[10px]"></i>
                        Centro operativo
                    </div>
                    <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Panel de trabajo del encargado de inventario</h1>
                    <p class="mt-1 text-xs sm:text-sm text-slate-600 max-w-3xl leading-snug">Priorización de pendientes y accesos directos para operar sin navegar por múltiples módulos.</p>
                </div>
                <div class="flex flex-wrap shrink-0 items-center gap-2 lg:self-start">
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
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-4 py-3 sm:px-5 border-b border-slate-200">
            <h2 class="text-sm sm:text-base font-semibold text-slate-900 flex items-center gap-1.5">
                <i class="fas fa-inbox text-slate-500 text-xs"></i>
                Bandeja de pendientes
            </h2>
            <p class="text-[11px] text-slate-500 leading-snug">Tareas críticas para ejecutar hoy.</p>
        </div>
        <div class="p-3 sm:p-4 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3">
            @foreach($workInbox as $item)
                @php
                    $priorityClass = $item['priority'] === 'Alta'
                        ? 'bg-rose-50 text-rose-700 border-rose-200'
                        : 'bg-amber-50 text-amber-700 border-amber-200';
                @endphp
                <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-3 flex flex-col">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-slate-900 leading-tight">{{ $item['title'] }}</p>
                            <p class="mt-1 text-[11px] text-slate-500 leading-snug line-clamp-2">{{ $item['description'] }}</p>
                        </div>
                        <span class="inline-flex items-center justify-center rounded-lg bg-white border border-slate-200 w-8 h-8 text-slate-600 shrink-0">
                            <i class="fas {{ $item['icon'] }} text-xs"></i>
                        </span>
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $priorityClass }}">{{ $item['priority'] }}</span>
                        <span class="text-lg font-bold tabular-nums text-slate-900">{{ number_format((int) $item['count'], 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ $item['route'] }}" class="mt-3 inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800 transition-colors">
                        <i class="fas fa-arrow-right text-[10px]"></i> {{ $item['cta'] }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-4 py-3 sm:px-5 border-b border-slate-200">
            <h2 class="text-sm sm:text-base font-semibold text-slate-900 flex items-center gap-1.5">
                <i class="fas fa-bolt text-slate-500 text-xs"></i>
                Operaciones rápidas
            </h2>
            <p class="text-[11px] text-slate-500 leading-snug">Accesos directos a flujos frecuentes.</p>
        </div>
        <div class="px-3 py-3 sm:px-4 sm:py-4">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
                @foreach($quickActions as $action)
                    <a href="{{ $action['route'] }}" class="w-full rounded-xl border border-slate-800 bg-slate-900 text-white hover:bg-slate-800 hover:border-slate-700 transition-colors duration-200 flex flex-col items-center text-center px-3 py-3 gap-1.5 shadow-sm">
                        <div class="w-8 h-8 rounded-md bg-white/10 text-white flex items-center justify-center text-sm">
                            <i class="fas {{ $action['icon'] }} text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[9px] uppercase tracking-wide text-white/70 leading-tight line-clamp-2">{{ $action['description'] }}</p>
                            <p class="text-xs sm:text-sm font-semibold text-white leading-tight mt-0.5">{{ $action['label'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-3">
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-4 py-3 sm:px-5 border-b border-slate-200">
                <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                    <i class="fas fa-list-check text-slate-500 text-xs"></i>
                    Pendientes priorizados
                </h2>
                <p class="text-[10px] uppercase tracking-wide text-slate-500">Ordenado por prioridad operacional</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Tarea</th>
                            <th class="px-4 py-2.5 text-left">Prioridad</th>
                            <th class="px-4 py-2.5 text-left">Pendientes</th>
                            <th class="px-4 py-2.5 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pendingQueue as $item)
                            @php
                                $priorityBadge = $item['priority'] === 'Alta'
                                    ? 'bg-rose-50 text-rose-700 border-rose-200'
                                    : 'bg-amber-50 text-amber-700 border-amber-200';
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-900">{{ $item['title'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $item['description'] }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $priorityBadge }}">{{ $item['priority'] }}</span>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-800 tabular-nums">{{ number_format((int) $item['count'], 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ $item['route'] }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                        Abrir <i class="fas fa-arrow-up-right-from-square text-[10px]"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                    <i class="fas fa-chart-simple text-slate-500 text-xs"></i>
                    Estado general
                </h2>
                <p class="text-[10px] uppercase tracking-wide text-slate-500">Resumen rápido</p>
            </div>
            <div class="p-3 space-y-2">
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                    <p class="text-[11px] text-slate-500">Productos totales</p>
                    <p class="text-lg font-semibold tabular-nums text-slate-900">{{ number_format((int) ($stats['total_productos'] ?? 0), 0, ',', '.') }}</p>
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                    <p class="text-[11px] text-slate-500">Disponibles</p>
                    <p class="text-lg font-semibold tabular-nums text-slate-900">{{ number_format((int) ($stats['productos_disponibles'] ?? 0), 0, ',', '.') }}</p>
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                    <p class="text-[11px] text-slate-500">Donados</p>
                    <p class="text-lg font-semibold tabular-nums text-slate-900">{{ number_format((int) ($stats['productos_donados'] ?? 0), 0, ',', '.') }}</p>
                </div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                    <p class="text-[11px] text-slate-500">Bajas definitivas</p>
                    <p class="text-lg font-semibold tabular-nums text-slate-900">{{ number_format((int) ($stats['productos_dados_de_baja'] ?? 0), 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200 flex items-center justify-between gap-2">
            <div class="min-w-0">
                <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                    <i class="fas fa-history text-slate-500 text-xs"></i>
                    Últimos movimientos
                </h2>
                <p class="text-[10px] uppercase tracking-wide text-slate-500">Actividad reciente en catálogo</p>
            </div>
            <a href="{{ route('inventario.productos.catalogo') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-[10px] font-semibold text-slate-700 hover:bg-slate-50 uppercase tracking-wide">
                Ver catálogo
            </a>
        </div>
        <div class="px-3 py-2 sm:px-4 sm:py-3">
            <div class="divide-y divide-slate-100">
                @forelse($timelineItems as $producto)
                    <div class="flex items-start gap-2 py-2 first:pt-0 last:pb-0">
                        <div class="w-8 h-8 shrink-0 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="flex-1 min-w-0 text-xs text-slate-600">
                            <div class="flex items-start justify-between gap-2">
                                <p class="font-semibold text-slate-800 leading-tight line-clamp-2">{{ $producto->nombre }}</p>
                                <span class="shrink-0 text-[10px] text-slate-400 uppercase tracking-wide whitespace-nowrap">
                                    {{ optional($producto->fecha_creacion_mas_reciente)->diffForHumans() ?? '—' }}
                                </span>
                            </div>
                            <p class="text-[10px] uppercase tracking-wide text-slate-500 truncate">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</p>
                            <div class="mt-1 flex flex-wrap gap-1 text-[10px]">
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">Disp. {{ $producto->cantidad_disponible }}</span>
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">Asig. {{ $producto->cantidad_asignada }}</span>
                                @if($producto->stock_minimo)
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">Mín {{ $producto->stock_minimo }}</span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('inventario.productos.show-individual', $producto->id) }}" class="shrink-0 text-[10px] font-medium text-slate-500 hover:text-slate-700 pt-0.5">Ver</a>
                    </div>
                @empty
                    <div class="text-center py-6 text-slate-500 text-xs">
                        Sin movimientos recientes.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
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
                    year: 'numeric'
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
