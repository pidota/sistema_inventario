@extends('layouts.inventario')

@section('title', 'Gestión de Productos')
@section('page-title', 'Gestión de Productos')
@section('page-description', 'Administra todos los productos del inventario')

@section('content')
@push('styles')
    <style>
        /* Compactar cards para que el contenido entre en pantalla sin scrollear tanto */
        .productos-compact-grid {
            gap: 1rem;
        }
        .productos-compact-desc {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            overflow: hidden;
        }
    </style>
@endpush

@php
    $accentStyles = [
        'slate' => ['icon' => 'bg-slate-100 text-slate-600', 'line' => 'bg-slate-300'],
        'blue' => ['icon' => 'bg-blue-50 text-blue-700', 'line' => 'bg-blue-300'],
        'amber' => ['icon' => 'bg-amber-50 text-amber-700', 'line' => 'bg-amber-300'],
        'emerald' => ['icon' => 'bg-emerald-50 text-emerald-700', 'line' => 'bg-emerald-300'],
        'indigo' => ['icon' => 'bg-indigo-50 text-indigo-700', 'line' => 'bg-indigo-300'],
        'purple' => ['icon' => 'bg-purple-50 text-purple-700', 'line' => 'bg-purple-300'],
        'pink' => ['icon' => 'bg-pink-50 text-pink-700', 'line' => 'bg-pink-300'],
        'teal' => ['icon' => 'bg-teal-50 text-teal-700', 'line' => 'bg-teal-300'],
        'violet' => ['icon' => 'bg-violet-50 text-violet-700', 'line' => 'bg-violet-300'],
    ];

    $cards = [
        [
            'title' => 'Productos por categoría',
            'description' => 'Explora el inventario organizado por categoría, con búsqueda y filtros avanzados.',
            'icon' => 'fa-boxes',
            'accent' => 'amber',
            'actions' => [
                ['label' => 'Abrir categorías', 'route' => route('inventario.productos.individuales'), 'type' => 'primary', 'icon' => 'fa-list']
            ]
        ],
        [
            'title' => 'Identificadores de catálogo',
            'description' => 'Lista de códigos y licencias con su nombre genérico. Edita la ficha del identificador sin cambiar las unidades ya creadas.',
            'icon' => 'fa-barcode',
            'accent' => 'violet',
            'actions' => [
                ['label' => 'Gestionar identificadores', 'route' => route('inventario.productos.identificadores.index'), 'type' => 'primary', 'icon' => 'fa-pen-to-square'],
            ]
        ],
        [
            'title' => 'Catálogo completo',
            'description' => 'Todas las unidades en una sola lista: recepción por lote y alta individual. Búsqueda y filtros para encontrar rápido cualquier bien.',
            'icon' => 'fa-table-list',
            'accent' => 'teal',
            'actions' => [
                ['label' => 'Abrir catálogo', 'route' => route('inventario.productos.catalogo'), 'type' => 'primary', 'icon' => 'fa-table-list']
            ]
        ],
        [
            'title' => 'Lotes',
            'description' => 'Administra productos agrupados por lotes y códigos de barras.',
            'icon' => 'fa-box-archive',
            'accent' => 'blue',
            'actions' => [
                ['label' => 'Ver lotes', 'route' => route('inventario.productos.lotes'), 'type' => 'primary', 'icon' => 'fa-th-large']
            ]
        ],
        [
            'title' => 'Asignaciones',
            'description' => 'Asigna bienes a oficinas y revisa el estado de las asignaciones patrimoniales.',
            'icon' => 'fa-user-check',
            'accent' => 'emerald',
            'actions' => [
                ['label' => 'Crear asignación', 'route' => route('inventario.asignaciones.asignar'), 'type' => 'primary', 'icon' => 'fa-user-plus'],
                ['label' => 'Ver asignaciones', 'route' => route('inventario.asignaciones.index'), 'type' => 'secondary', 'icon' => 'fa-clipboard-list']
            ]
        ],
        [
            'title' => 'Productos en oficinas',
            'description' => 'Listado de oficinas (como por categoría); al elegir una verás los bienes asignados, encargado y fechas de vencimiento o vigencia.',
            'icon' => 'fa-building',
            'accent' => 'slate',
            'actions' => [
                ['label' => 'Ver por oficina', 'route' => route('inventario.productos.en-oficinas'), 'type' => 'primary', 'icon' => 'fa-door-open'],
            ]
        ],
        [
            'title' => 'Vida útil de productos',
            'description' => 'Monitorea el tiempo restante de vida útil y los próximos vencimientos.',
            'icon' => 'fa-hourglass-half',
            'accent' => 'indigo',
            'actions' => [
                ['label' => 'Ver vida útil', 'route' => route('inventario.vida-util'), 'type' => 'primary', 'icon' => 'fa-clock'],
            ]
        ],
        [
            'title' => 'Donaciones',
            'description' => 'Registra entregas de productos a instituciones externas y consulta su historial.',
            'icon' => 'fa-hand-holding-heart',
            'accent' => 'pink',
            'actions' => [
                ['label' => '+ Nueva donación', 'route' => route('inventario.donaciones.create'), 'type' => 'primary', 'icon' => 'fa-plus'],
                ['label' => 'Ver donaciones', 'route' => route('inventario.donaciones.index'), 'type' => 'secondary', 'icon' => 'fa-folder-open']
            ]
        ],
        [
            'title' => 'Remates',
            'description' => 'Registra remates de bienes dados de baja con decreto y marca los productos como rematados.',
            'icon' => 'fa-gavel',
            'accent' => 'purple',
            'actions' => [
                ['label' => '+ Nuevo remate', 'route' => route('inventario.remates.create'), 'type' => 'primary', 'icon' => 'fa-plus'],
                ['label' => 'Ver remates', 'route' => route('inventario.remates.index'), 'type' => 'secondary', 'icon' => 'fa-folder-open'],
            ],
        ],
    ];
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 productos-compact-grid">
        @foreach($cards as $card)
            @php
                $styles = $accentStyles[$card['accent']] ?? $accentStyles['slate'];
            @endphp
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden hover:shadow-md hover:border-slate-300 transition-all duration-200 flex flex-col">
                <div class="h-1 w-full {{ $styles['line'] }}"></div>
                <div class="px-4 py-4 border-b border-slate-100">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="text-base font-semibold text-slate-900 mb-1">{{ $card['title'] }}</h3>
                        </div>
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center {{ $styles['icon'] }} flex-shrink-0">
                            <i class="fas {{ $card['icon'] }} text-sm"></i>
                        </div>
                    </div>
                </div>
                
                <div class="px-4 py-4 flex-1 flex flex-col">
                    @if (! empty($card['description']))
                        <p class="text-sm text-slate-600 leading-relaxed mb-4 productos-compact-desc">{{ $card['description'] }}</p>
                    @endif

                    @if (empty($card['actions']))
                        <div class="mt-auto flex min-h-[110px] flex-1 flex-col justify-center">
                            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/80 px-4 py-8 text-center text-sm font-medium text-slate-500">
                                {{ $card['empty_message'] ?? 'Contenido pendiente.' }}
                            </div>
                        </div>
                    @else
                        <div class="mt-auto space-y-2">
                            @foreach($card['actions'] as $action)
                                @php
                                    $isPrimary = $action['type'] === 'primary';
                                    $btnClasses = $isPrimary
                                        ? 'bg-slate-900 text-white hover:bg-slate-800 border border-slate-900'
                                        : 'bg-white text-slate-700 hover:bg-slate-50 border border-slate-200';
                                @endphp
                                <a href="{{ $action['route'] }}" class="w-full {{ $btnClasses }} rounded-xl px-4 py-2.5 text-sm font-medium transition-colors duration-200 flex items-center justify-center gap-2">
                                    <i class="fas {{ $action['icon'] }} text-xs"></i>
                                    {{ $action['label'] }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
</div>
@endsection