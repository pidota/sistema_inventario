@extends('layouts.director')

@section('title', 'Dashboard')

@section('content')
@php
    $usuario = Auth::user();
    $departamentoNombre = $usuario->departamento->nombre ?? 'Sin departamento';
    $alertasTotal = $productosVencidos->count() + $productosPorVencer->count();

    $summaryCards = [
        [
            'label' => 'Productos en oficina',
            'value' => $productosOficina,
            'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        ],
        [
            'label' => 'En el departamento',
            'value' => $asignacionesDepartamento,
            'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        ],
        [
            'label' => 'Usuarios activos',
            'value' => $usuariosDepartamento,
            'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'label' => 'Oficinas',
            'value' => $oficinasEnDepartamento,
            'icon' => 'M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z',
        ],
        [
            'label' => 'Valor inventario departamento',
            'value' => $valorInventarioDepartamento,
            'isCurrency' => true,
            'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    ];

    $quickActions = [];

    if ($esEncargadoOficina) {
        $quickActions[] = [
            'label' => 'Traspaso',
            'description' => 'Entre oficinas',
            'route' => route('director.traspaso-productos.solicitar'),
            'icon' => 'fa-right-left',
        ];
        $quickActions[] = [
            'label' => 'Productos oficina',
            'description' => $productosOficina . ' asignaciones activas',
            'route' => route('director.productos.productos-oficina'),
            'icon' => 'fa-warehouse',
        ];
        $quickActions[] = [
            'label' => 'QR de oficina',
            'description' => 'Generar o imprimir',
            'route' => route('director.qr.generar-qr-oficina'),
            'icon' => 'fa-qrcode',
        ];
        $quickActions[] = [
            'label' => 'Solicitar baja',
            'description' => 'Bajas de productos',
            'route' => route('director.productos.solicitar-baja'),
            'icon' => 'fa-arrow-down',
        ];
    }
@endphp

<div class="space-y-4 pb-2 min-w-0">
    {{-- Encabezado --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                    <i class="fas fa-user-tie mr-1.5 text-slate-500 text-[10px]"></i>
                    Panel del director
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">
                    {{ $usuario->name }}
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600 max-w-3xl leading-snug">
                    {{ $usuario->cargo ?? 'Director' }} · {{ $departamentoNombre }}
                    @if($usuario->oficina)
                        · {{ $usuario->oficina->nombre }}
                    @endif
                    — Panorama del departamento y accesos directos.
                </p>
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

    {{-- KPIs (5 en una fila en pantallas medianas+) --}}
    <div class="overflow-x-auto -mx-1 px-1 pb-0.5 lg:overflow-visible">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 sm:gap-3 min-w-[40rem] lg:min-w-0">
            @foreach($summaryCards as $card)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 px-3 py-2.5 sm:px-4 sm:py-3 flex items-center justify-between gap-2 min-w-0">
                    <div class="min-w-0">
                        <p class="text-[10px] sm:text-xs uppercase tracking-wide text-slate-500 leading-tight line-clamp-2">{{ $card['label'] }}</p>
                        @if(! empty($card['isCurrency']))
                            <p class="mt-0.5 text-base sm:text-lg font-semibold text-slate-900 tabular-nums leading-tight">
                                ${{ number_format($card['value'], 0, ',', '.') }}
                            </p>
                        @else
                            <p class="mt-0.5 text-xl sm:text-2xl font-semibold text-slate-900 tabular-nums">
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
    </div>

    {{-- Acciones rápidas --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
        <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200">
            <h2 class="text-sm sm:text-base font-semibold text-slate-900 flex items-center gap-1.5">
                <i class="fas fa-bolt text-slate-500 text-xs"></i>
                Acciones rápidas
            </h2>
            <p class="text-[11px] text-slate-500 leading-snug">Traspasos y gestión de oficina.</p>
        </div>
        <div class="px-3 py-3 sm:px-4 sm:py-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 sm:gap-3">
                @foreach($quickActions as $action)
                    <a href="{{ $action['route'] }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-900 text-white hover:bg-slate-800 transition-colors duration-200 flex flex-col items-center text-center px-3 py-3 gap-1.5 min-h-0 no-underline">
                        <div class="w-8 h-8 rounded-md bg-white bg-opacity-10 flex items-center justify-center text-white text-sm">
                            <i class="fas {{ $action['icon'] }} text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[9px] uppercase tracking-wide text-white text-opacity-70 leading-tight line-clamp-2">{{ $action['description'] }}</p>
                            <p class="text-xs sm:text-sm font-semibold text-white leading-tight mt-0.5">{{ $action['label'] }}</p>
                        </div>
                        <span class="inline-flex items-center text-[10px] font-medium text-white text-opacity-80">
                            Ir <i class="fas fa-arrow-right ml-1 text-[9px]"></i>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Alertas --}}
    @if($alertasTotal > 0)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
            <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                        <i class="fas fa-exclamation-triangle text-slate-500 text-xs"></i>
                        Alertas del departamento
                    </h2>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Vencimientos y revisión</p>
                </div>
                <span class="inline-flex shrink-0 items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-100 text-amber-700">
                    {{ $alertasTotal }}
                </span>
            </div>
            <div class="px-3 py-3 sm:px-4 space-y-2">
                @foreach($productosVencidos->take(3) as $asignacion)
                    @php
                        $fin = $asignacion->producto->fecha_vencimiento ?? null;
                        $diasVencido = $fin ? abs((int) round(now()->diffInDays($fin, false))) : 0;
                    @endphp
                    <div class="rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-2 text-xs text-rose-800">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-semibold text-rose-900 leading-tight line-clamp-2">{{ $asignacion->producto->nombre }}</p>
                                <p class="text-[10px] text-rose-700 mt-0.5">{{ $asignacion->oficina->nombre ?? '—' }}</p>
                            </div>
                            <span class="shrink-0 text-[10px] font-medium bg-white/60 text-rose-900 px-1.5 py-0.5 rounded-full">Vencido · {{ $diasVencido }}d</span>
                        </div>
                    </div>
                @endforeach
                @foreach($productosPorVencer->take(3) as $asignacion)
                    @php
                        $fin = $asignacion->producto->fecha_vencimiento ?? null;
                        $diasRestantes = $fin ? (int) round(now()->diffInDays($fin, false)) : 0;
                    @endphp
                    <div class="rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-2 text-xs text-amber-800">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-semibold text-amber-900 leading-tight line-clamp-2">{{ $asignacion->producto->nombre }}</p>
                                <p class="text-[10px] text-amber-700 mt-0.5">{{ $asignacion->oficina->nombre ?? '—' }}</p>
                            </div>
                            <span class="shrink-0 text-[10px] font-medium bg-white/60 text-amber-900 px-1.5 py-0.5 rounded-full whitespace-nowrap">{{ $diasRestantes }} días</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Productos recientes --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
        <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200 flex items-center justify-between gap-2">
            <div class="min-w-0">
                <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                    <i class="fas fa-clock text-slate-500 text-xs"></i>
                    Productos recientes del departamento
                </h2>
                <p class="text-[10px] uppercase tracking-wide text-slate-500">Últimas asignaciones</p>
            </div>
        </div>
        @if($productosRecientes->isEmpty())
            <div class="px-4 py-10 text-center text-slate-500 text-xs">
                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-inbox"></i>
                </div>
                <p class="font-semibold text-slate-700">Sin asignaciones recientes</p>
                <p class="mt-1 text-[11px] max-w-sm mx-auto leading-snug">No hay productos registrados en el departamento en este momento.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        <tr>
                            <th class="px-4 py-3 text-left">Producto</th>
                            <th class="px-4 py-3 text-left hidden sm:table-cell">Categoría</th>
                            <th class="px-4 py-3 text-left hidden md:table-cell">Oficina</th>
                            <th class="px-4 py-3 text-center">Cant.</th>
                            <th class="px-4 py-3 text-left hidden lg:table-cell">Fecha</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($productosRecientes as $asignacion)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3 align-top">
                                    <p class="font-medium text-slate-800 leading-snug line-clamp-2">{{ $asignacion->producto->nombre }}</p>
                                    <p class="text-[10px] text-slate-500 sm:hidden">{{ $asignacion->producto->categoria->nombre ?? '—' }}</p>
                                </td>
                                <td class="px-4 py-3 hidden sm:table-cell align-top">
                                    <span class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-800">
                                        {{ $asignacion->producto->categoria->nombre ?? '—' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 hidden md:table-cell align-top text-slate-700">
                                    {{ $asignacion->oficina->nombre ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-center align-top">
                                    <span class="inline-flex items-center justify-center min-w-[1.75rem] h-7 rounded-full text-xs font-semibold bg-slate-100 text-slate-800 tabular-nums">
                                        {{ $asignacion->cantidad_asignada }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 hidden lg:table-cell align-top text-slate-500 whitespace-nowrap tabular-nums">
                                    {{ $asignacion->created_at->format('d/m/Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const timeElement = document.getElementById('dashboard-time');
        const dateElement = document.getElementById('dashboard-date');

        function updateClock() {
            const now = new Date();
            if (timeElement) {
                timeElement.textContent = [
                    String(now.getHours()).padStart(2, '0'),
                    String(now.getMinutes()).padStart(2, '0'),
                    String(now.getSeconds()).padStart(2, '0'),
                ].join(':');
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
