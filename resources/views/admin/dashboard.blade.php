@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $institutionalKpis = [
        [
            'title' => 'Departamentos',
            'count' => (int) $departamentosCount,
            'description' => 'Unidades organizacionales registradas.',
            'route' => route('departamentos.index'),
            'cta' => 'Gestionar',
            'priority' => 'Media',
            'icon' => 'fa-building',
        ],
        [
            'title' => 'Oficinas',
            'count' => (int) $oficinasCount,
            'description' => 'Oficinas activas en el municipio.',
            'route' => route('oficinas.index'),
            'cta' => 'Ver oficinas',
            'priority' => 'Media',
            'icon' => 'fa-map-marker-alt',
        ],
        [
            'title' => 'Usuarios',
            'count' => (int) $usuariosCount,
            'description' => 'Cuentas habilitadas en el sistema.',
            'route' => route('users.index'),
            'cta' => 'Ver usuarios',
            'priority' => 'Media',
            'icon' => 'fa-users',
        ],
        [
            'title' => 'Solicitudes de baja',
            'count' => (int) ($stats['solicitudes_pendientes'] ?? 0),
            'description' => 'Pendientes de revisión en inventario.',
            'route' => null,
            'cta' => 'Solo lectura',
            'priority' => ((int) ($stats['solicitudes_pendientes'] ?? 0)) > 0 ? 'Alta' : 'Baja',
            'icon' => 'fa-clipboard-list',
        ],
    ];

    $monitoringKpis = [
        [
            'title' => 'Stock bajo',
            'count' => (int) ($stats['productos_bajo_stock'] ?? 0),
            'description' => 'Productos bajo mínimo de reposición.',
            'route' => null,
            'cta' => 'Indicador',
            'priority' => ((int) ($stats['productos_bajo_stock'] ?? 0)) > 0 ? 'Alta' : 'Baja',
            'icon' => 'fa-triangle-exclamation',
        ],
        [
            'title' => 'Por vencer',
            'count' => (int) ($statsMes['productos_por_vencer'] ?? 0),
            'description' => 'Productos próximos a fecha de vencimiento.',
            'route' => null,
            'cta' => 'Indicador',
            'priority' => ((int) ($statsMes['productos_por_vencer'] ?? 0)) > 0 ? 'Alta' : 'Baja',
            'icon' => 'fa-hourglass-half',
        ],
        [
            'title' => 'Órdenes del mes',
            'count' => (int) ($stats['ordenes_compra_mes'] ?? 0),
            'description' => 'Procesos de compra registrados este mes.',
            'route' => null,
            'cta' => 'Indicador',
            'priority' => 'Baja',
            'icon' => 'fa-cart-shopping',
        ],
        [
            'title' => 'Estado del sistema',
            'count' => null,
            'label' => 'Activo',
            'description' => 'Servicios y base de datos operativos.',
            'route' => route('admin.backups.index'),
            'cta' => 'Respaldos',
            'priority' => 'Baja',
            'icon' => 'fa-shield-halved',
        ],
    ];

    $workInbox = collect($institutionalKpis)->merge($monitoringKpis);

    $quickActions = [
        ['label' => 'Nuevo departamento', 'description' => 'Alta organizacional', 'route' => route('departamentos.create'), 'icon' => 'fa-plus'],
        ['label' => 'Nueva oficina', 'description' => 'Estructura territorial', 'route' => route('oficinas.create'), 'icon' => 'fa-map-pin'],
        ['label' => 'Nuevo usuario', 'description' => 'Cuenta y roles', 'route' => route('users.create'), 'icon' => 'fa-user-plus'],
        ['label' => 'Departamentos', 'description' => 'Listado completo', 'route' => route('departamentos.index'), 'icon' => 'fa-building'],
        ['label' => 'Oficinas', 'description' => 'Listado completo', 'route' => route('oficinas.index'), 'icon' => 'fa-map'],
        ['label' => 'Usuarios', 'description' => 'Gestión de accesos', 'route' => route('users.index'), 'icon' => 'fa-users'],
        ['label' => 'Respaldos', 'description' => 'Copias de seguridad', 'route' => route('admin.backups.index'), 'icon' => 'fa-database'],
        ['label' => 'Mi perfil', 'description' => 'Datos personales', 'route' => null, 'icon' => 'fa-user', 'isModal' => true],
    ];

    $priorityMap = ['Alta' => 1, 'Media' => 2, 'Baja' => 3];
    $pendingQueue = $workInbox->sortBy(fn (array $item): int => $priorityMap[$item['priority']] ?? 99)->values();

    $inventarioResumen = [
        ['label' => 'Productos totales', 'value' => (int) ($stats['total_productos'] ?? 0)],
        ['label' => 'Disponibles', 'value' => (int) ($stats['productos_activos'] ?? 0)],
        ['label' => 'Asignados', 'value' => (int) ($stats['productos_asignados'] ?? 0)],
        ['label' => 'Categorías', 'value' => (int) ($stats['total_categorias'] ?? 0)],
        ['label' => 'Proveedores', 'value' => (int) ($stats['total_proveedores'] ?? 0)],
    ];

    $mesResumen = collect($statsMes ?? [])->map(function ($value, $key) {
        return [
            'label' => \Illuminate\Support\Str::of($key)->replace('_', ' ')->title(),
            'value' => is_numeric($value)
                ? (($key === 'valor_inventario')
                    ? '$' . number_format((float) $value, 0, ',', '.')
                    : number_format((int) $value, 0, ',', '.'))
                : $value,
        ];
    })->values();

    $alertColorMap = [
        'text-warning' => 'bg-amber-50 border-amber-200 text-amber-800',
        'text-info' => 'bg-sky-50 border-sky-200 text-sky-800',
        'text-secondary' => 'bg-slate-50 border-slate-200 text-slate-700',
        'text-danger' => 'bg-rose-50 border-rose-200 text-rose-800',
        'text-success' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
        'text-primary' => 'bg-indigo-50 border-indigo-200 text-indigo-800',
    ];

    $actividadItems = collect($actividadReciente ?? [])->take(6);

    $priorityBadge = fn (string $priority): string => match ($priority) {
        'Alta' => 'bg-rose-50 text-rose-700 border-rose-200',
        'Media' => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-slate-100 text-slate-600 border-slate-200',
    };
@endphp

<div class="space-y-5 pb-2">
    {{-- Encabezado compacto --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 space-y-3">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                        <i class="fas fa-shield-halved mr-1.5 text-slate-500 text-[10px]"></i>
                        Panel de administración
                    </div>
                    <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Centro de control del administrador del sistema</h1>
                    <p class="mt-1 text-xs sm:text-sm text-slate-600 max-w-3xl leading-snug">
                        Estructura institucional, usuarios y vista resumida del inventario sin salir del panel.
                    </p>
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

    {{-- KPIs institucionales --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-4 py-3 sm:px-5 border-b border-slate-200">
            <h2 class="text-sm sm:text-base font-semibold text-slate-900 flex items-center gap-1.5">
                <i class="fas fa-sitemap text-slate-500 text-xs"></i>
                Resumen institucional
            </h2>
            <p class="text-[11px] text-slate-500 leading-snug">Departamentos, oficinas y usuarios del municipio.</p>
        </div>
        <div class="p-3 sm:p-4 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3">
            @foreach($institutionalKpis as $item)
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
                        <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $priorityBadge($item['priority']) }}">{{ $item['priority'] }}</span>
                        <span class="text-lg font-bold tabular-nums text-slate-900">{{ number_format($item['count'], 0, ',', '.') }}</span>
                    </div>
                    @if($item['route'])
                        <a href="{{ $item['route'] }}" class="mt-3 inline-flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800 transition-colors">
                            <i class="fas fa-arrow-right text-[10px]"></i> {{ $item['cta'] }}
                        </a>
                    @else
                        <span class="mt-3 inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-500">
                            {{ $item['cta'] }}
                        </span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Acciones rápidas --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-4 py-3 sm:px-5 border-b border-slate-200">
            <h2 class="text-sm sm:text-base font-semibold text-slate-900 flex items-center gap-1.5">
                <i class="fas fa-bolt text-slate-500 text-xs"></i>
                Acciones rápidas
            </h2>
            <p class="text-[11px] text-slate-500 leading-snug">Altas y listados frecuentes de administración.</p>
        </div>
        <div class="px-3 py-3 sm:px-4 sm:py-4">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
                @foreach($quickActions as $action)
                    @if(!empty($action['isModal']))
                        <button type="button" onclick="openProfileModal()"
                                class="w-full rounded-xl border border-slate-800 bg-slate-900 text-white hover:bg-slate-800 hover:border-slate-700 transition-colors duration-200 flex flex-col items-center text-center px-3 py-3 gap-1.5 shadow-sm">
                            <div class="w-8 h-8 rounded-md bg-white/10 text-white flex items-center justify-center text-sm">
                                <i class="fas {{ $action['icon'] }} text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[9px] uppercase tracking-wide text-white/70 leading-tight line-clamp-2">{{ $action['description'] }}</p>
                                <p class="text-xs sm:text-sm font-semibold text-white leading-tight mt-0.5">{{ $action['label'] }}</p>
                            </div>
                        </button>
                    @else
                        <a href="{{ $action['route'] }}"
                           class="w-full rounded-xl border border-slate-800 bg-slate-900 text-white hover:bg-slate-800 hover:border-slate-700 transition-colors duration-200 flex flex-col items-center text-center px-3 py-3 gap-1.5 shadow-sm">
                            <div class="w-8 h-8 rounded-md bg-white/10 text-white flex items-center justify-center text-sm">
                                <i class="fas {{ $action['icon'] }} text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[9px] uppercase tracking-wide text-white/70 leading-tight line-clamp-2">{{ $action['description'] }}</p>
                                <p class="text-xs sm:text-sm font-semibold text-white leading-tight mt-0.5">{{ $action['label'] }}</p>
                            </div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    {{-- Tabla priorizada + estado inventario --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-3">
        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-4 py-3 sm:px-5 border-b border-slate-200">
                <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                    <i class="fas fa-list-check text-slate-500 text-xs"></i>
                    Indicadores priorizados
                </h2>
                <p class="text-[10px] uppercase tracking-wide text-slate-500">Estructura e inventario (solo lectura)</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-2.5 text-left">Indicador</th>
                            <th class="px-4 py-2.5 text-left">Prioridad</th>
                            <th class="px-4 py-2.5 text-left">Valor</th>
                            <th class="px-4 py-2.5 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pendingQueue as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-900">{{ $item['title'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $item['description'] }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-semibold {{ $priorityBadge($item['priority']) }}">{{ $item['priority'] }}</span>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-800 tabular-nums">
                                    @if(array_key_exists('label', $item))
                                        <span class="text-emerald-700">{{ $item['label'] }}</span>
                                    @else
                                        {{ number_format((int) $item['count'], 0, ',', '.') }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if($item['route'])
                                        <a href="{{ $item['route'] }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                            Abrir <i class="fas fa-arrow-up-right-from-square text-[10px]"></i>
                                        </a>
                                    @else
                                        <span class="text-[10px] font-medium text-slate-400 uppercase tracking-wide">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-3">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-200">
                    <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                        <i class="fas fa-chart-simple text-slate-500 text-xs"></i>
                        Inventario (resumen)
                    </h2>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Vista global</p>
                </div>
                <div class="p-3 space-y-2">
                    @foreach($inventarioResumen as $stat)
                        <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">
                            <p class="text-[11px] text-slate-500">{{ $stat['label'] }}</p>
                            <p class="text-lg font-semibold tabular-nums text-slate-900">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($mesResumen->isNotEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-4 py-3 border-b border-slate-200">
                        <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                            <i class="fas fa-calendar-check text-slate-500 text-xs"></i>
                            Mes actual
                        </h2>
                    </div>
                    <div class="p-3 space-y-1.5">
                        @foreach($mesResumen as $stat)
                            <div class="flex items-center justify-between gap-2 rounded-lg border border-slate-100 bg-slate-50/80 px-3 py-2">
                                <p class="text-[11px] font-medium text-slate-600 leading-tight">{{ $stat['label'] }}</p>
                                <p class="text-sm font-semibold tabular-nums text-slate-900 shrink-0">{{ $stat['value'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Alertas + actividad --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-3">
        <div class="xl:col-span-1 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                    <i class="fas fa-bell text-slate-500 text-xs"></i>
                    Alertas del sistema
                </h2>
                <p class="text-[10px] uppercase tracking-wide text-slate-500">Requieren atención</p>
            </div>
            <div class="p-3 space-y-2 max-h-80 overflow-y-auto">
                @forelse($alertas as $alerta)
                    @php
                        $alertColors = $alertColorMap[$alerta['color'] ?? 'text-warning'] ?? 'bg-amber-50 border-amber-200 text-amber-800';
                    @endphp
                    <div class="border rounded-xl px-3 py-2.5 {{ $alertColors }} flex items-start gap-2">
                        <i class="{{ $alerta['icono'] }} text-xs mt-0.5 shrink-0"></i>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold leading-tight">{{ $alerta['titulo'] }}</p>
                            <p class="text-[11px] opacity-90 leading-snug mt-0.5">{{ $alerta['descripcion'] }}</p>
                            <span class="inline-flex items-center px-1.5 py-0.5 mt-1.5 text-[9px] font-semibold bg-white/50 rounded uppercase tracking-wide">
                                {{ $alerta['prioridad'] ?? 'media' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-xs text-slate-500 py-4">Sin alertas pendientes.</p>
                @endforelse
            </div>
        </div>

        <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                        <i class="fas fa-history text-slate-500 text-xs"></i>
                        Actividad reciente
                    </h2>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Últimos eventos registrados</p>
                </div>
            </div>
            <div class="px-3 py-2 sm:px-4 sm:py-3">
                <div class="divide-y divide-slate-100">
                    @forelse($actividadItems as $actividad)
                        <div class="flex items-start gap-2 py-2 first:pt-0 last:pb-0">
                            <div class="w-8 h-8 shrink-0 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $actividad['icono'] }}" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0 text-xs text-slate-600">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="font-semibold text-slate-800 leading-tight line-clamp-2">{{ $actividad['titulo'] }}</p>
                                    <span class="shrink-0 text-[10px] text-slate-400 uppercase tracking-wide whitespace-nowrap">
                                        {{ optional($actividad['fecha'])->diffForHumans() ?? '—' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 leading-snug mt-0.5 line-clamp-2">{{ $actividad['descripcion'] }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-500 text-xs">
                            Sin actividad reciente.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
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
