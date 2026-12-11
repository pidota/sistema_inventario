<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Sistema de Inventario</title>
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        /* Custom styles for inventario layout */
        body {
            overflow-x: hidden;
        }
        
        .inventario-layout .main-content {
            margin-left: 16rem !important; /* 256px = w-64 */
            background-color: #ffffff;
            min-height: 100vh;
            width: calc(100% - 16rem) !important;
            position: relative;
        }

        /* Responsive para dispositivos móviles */
        @media (max-width: 768px) {
            .inventario-layout .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }
            
            /* Sidebar móvil - se oculta por defecto en móviles */
            .inventario-layout #sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .inventario-layout #sidebar.show {
                transform: translateX(0);
            }
        }

        /* Scrollbar personalizado para la sidebar */
        #sidebar::-webkit-scrollbar {
            width: 6px;
        }

        #sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        #sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        #sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
    </style>
    
    @stack('styles')
</head>
<body class="inventario-layout">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 w-64 bg-gradient-to-br from-blue-600 to-indigo-700 z-50 transform transition-transform duration-300 ease-in-out overflow-y-auto overflow-x-hidden" id="sidebar">
        <div class="p-4 sm:p-6">
            <div class="text-center mb-8">
                <h4 class="text-white text-xl font-bold">
                    <i class="fas fa-boxes mr-2"></i>
                    Sistema
                </h4>
                <p class="text-blue-200 text-sm">Panel de Inventario</p>
        </div>
        
            @php
                $sidebarOpenCompras = request()->routeIs(
                    'inventario.ordenes-compra.*',
                    'inventario.proveedores.*',
                );
                $sidebarOpenSolicitudes = request()->routeIs(
                    'inventario.traspaso-productos.*',
                    'inventario.solicitudes-baja.*',
                    'inventario.salidas-temporales.*',
                    'inventario.solicitud-adquisicion.*',
                );
                $sidebarOpenConfig = request()->routeIs(
                    'inventario.categorias.*',
                    'inventario.reportes',
                    'inventario.reportes.pdf',
                    'inventario.reportes.excel',
                    'inventario.reportes.excel.vista',
                );
                $sidebarOpenControlInventario = request()->routeIs(
                    'inventario.tomas.*',
                    'inventario.incidencias.*',
                );
                $pendientesBajasInventario = 0;
                if (auth()->user()->hasRole('encargado_inventario')) {
                    $pendientesBajasInventario = \App\Models\SolicitudBajaProducto::query()
                        ->where('estado', 'pendiente')
                        ->where(function ($query): void {
                            $query->where('etapa_actual', 'inventario')
                                ->orWhereNull('etapa_actual');
                        })
                        ->where(function ($query): void {
                            $query->whereNotNull('control_interno_revisor_id')
                                ->orWhereNotNull('director_revisor_id');
                        })
                        ->count();
                }
                $salidasTemporalesVencidas = 0;
                $solicitudesProductoRecibidas = 0;
                $solicitudesProductoSinVer = 0;
                if (auth()->user()->hasRole('encargado_inventario')) {
                    $salidasTemporalesVencidas = \App\Models\SalidaTemporalProducto::query()
                        ->where('estado', 'vencida')
                        ->count();
                    $solicitudesProductoRecibidas = \App\Models\SolicitudAdquisicion::query()
                        ->pendientesIngresoInventario()
                        ->count();
                    $solicitudesProductoSinVer = \App\Models\SolicitudAdquisicion::query()
                        ->sinVerInventario()
                        ->count();
                }
                $mostrarPendienteBadgeInventarioBajas = $pendientesBajasInventario > 0
                    && ! request()->routeIs('inventario.solicitudes-baja.*');
                $mostrarBadgeSolicitudesProducto = $solicitudesProductoSinVer > 0
                    && ! request()->routeIs('inventario.solicitud-adquisicion.*');
            @endphp
            <nav class="space-y-2" x-data="{ openCompras: @json($sidebarOpenCompras), openSolicitudes: @json($sidebarOpenSolicitudes), openConfig: @json($sidebarOpenConfig), openControlInventario: @json($sidebarOpenControlInventario) }">
                <a class="w-full flex items-center gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ request()->routeIs('inventario.dashboard') ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}"
                   href="{{ route('inventario.dashboard') }}">
                    <span class="font-bold uppercase tracking-wider text-xs flex items-center">
                        <i class="fas fa-tachometer-alt mr-2 text-white" aria-hidden="true"></i>
                        Dashboard
                    </span>
                </a>

                <!-- Gestión de productos (enlace directo) -->
                <div class="mt-5">
                    <a class="w-full flex items-center gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ request()->routeIs('inventario.productos.index') ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}"
                       href="{{ route('inventario.productos.index') }}">
                        <span class="font-bold uppercase tracking-wider text-xs flex items-center">
                            <i class="fas fa-cube mr-2 text-white" aria-hidden="true"></i>
                            Gestión de productos
                        </span>
                    </a>
                    <div class="mt-3">
                        <button type="button"
                                class="w-full flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ request()->routeIs('inventario.traspaso-productos.*', 'inventario.solicitudes-baja.*', 'inventario.salidas-temporales.*', 'inventario.solicitud-adquisicion.*') ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}"
                                @click="openSolicitudes = !openSolicitudes"
                                :aria-expanded="openSolicitudes"
                                aria-controls="sidebar-submenu-solicitudes">
                            <span class="font-bold uppercase tracking-wider text-xs flex items-center">
                                <i class="fas fa-list-check mr-2 text-white" aria-hidden="true"></i>
                                Solicitudes
                            </span>
                            <i class="fas fa-chevron-down text-white text-opacity-80 text-xs transition-transform duration-200 shrink-0" :class="openSolicitudes ? 'rotate-180' : ''" aria-hidden="true"></i>
                        </button>
                        <div id="sidebar-submenu-solicitudes"
                             x-show="openSolicitudes"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             class="space-y-1 mt-2 pl-1">
                            <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('inventario.traspaso-productos.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('inventario.traspaso-productos.index') }}">
                                <i class="fas fa-right-left mr-3 w-4 text-center"></i>
                                Consulta de traspasos
                            </a>
                            @if(auth()->user()->hasRole('encargado_inventario'))
                            <a class="relative flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('inventario.solicitud-adquisicion.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('inventario.solicitud-adquisicion.index') }}"
                               title="{{ $solicitudesProductoRecibidas > 0 ? 'Hay '.$solicitudesProductoRecibidas.' producto(s) recibido(s) pendientes de ingreso' : ($solicitudesProductoSinVer > 0 ? 'Hay solicitudes de producto sin revisar' : '') }}">
                                <i class="fas fa-cart-shopping mr-3 w-4 text-center shrink-0" aria-hidden="true"></i>
                                <span class="truncate pr-4">Solicitudes de producto</span>
                                @if($solicitudesProductoRecibidas > 0)
                                    <span class="ml-auto inline-flex items-center justify-center rounded-full bg-emerald-500 px-2 py-0.5 text-[10px] font-bold text-white">
                                        {{ $solicitudesProductoRecibidas > 99 ? '99+' : $solicitudesProductoRecibidas }}
                                    </span>
                                @elseif($mostrarBadgeSolicitudesProducto)
                                    <span class="absolute top-2 right-2 inline-flex h-2.5 w-2.5 rounded-full bg-sky-400 ring-2 ring-white/40" aria-hidden="true"></span>
                                @endif
                            </a>
                            <a class="relative flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('inventario.solicitudes-baja.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('inventario.solicitudes-baja.index') }}"
                               title="{{ $mostrarPendienteBadgeInventarioBajas ? 'Hay ' . $pendientesBajasInventario . ' solicitud(es) listas para registro operativo en inventario' : '' }}">
                                <i class="fas fa-clipboard-list mr-3 w-4 text-center shrink-0" aria-hidden="true"></i>
                                <span class="truncate pr-4">Solicitudes de baja</span>
                                @if($mostrarPendienteBadgeInventarioBajas)
                                    <span class="absolute top-2 right-2 inline-flex h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white/40" aria-hidden="true"></span>
                                    <span class="sr-only">
                                        Hay solicitudes de baja listas para registro operativo en inventario
                                    </span>
                                @endif
                            </a>
                            <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('inventario.salidas-temporales.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('inventario.salidas-temporales.index') }}">
                                <i class="fas fa-route mr-3 w-4 text-center"></i>
                                <span class="min-w-0 flex-1">Salidas temporales</span>
                                @if($salidasTemporalesVencidas > 0)
                                    <span class="inline-flex items-center justify-center rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-bold text-white">
                                        {{ $salidasTemporalesVencidas > 99 ? '99+' : $salidasTemporalesVencidas }}
                                    </span>
                                @endif
                            </a>
                            @endif
                        </div>
                    </div>
                    @if(auth()->user()->hasRole('encargado_inventario'))
                    <a class="mt-2 w-full flex items-center gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ request()->routeIs('inventario.decreto') ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}"
                       href="{{ route('inventario.decreto') }}">
                        <span class="font-bold uppercase tracking-wider text-xs flex items-center">
                            <i class="fas fa-file-contract mr-2 text-white" aria-hidden="true"></i>
                            Decreto
                        </span>
                    </a>
                    <div class="mt-3">
                        <button type="button"
                                class="w-full flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ request()->routeIs('inventario.tomas.*', 'inventario.incidencias.*') ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}"
                                @click="openControlInventario = !openControlInventario"
                                :aria-expanded="openControlInventario"
                                aria-controls="sidebar-submenu-control-inventario">
                            <span class="font-bold uppercase tracking-wider text-xs flex items-center">
                                <i class="fas fa-clipboard-check mr-2 text-white" aria-hidden="true"></i>
                                Control inventario
                            </span>
                            <i class="fas fa-chevron-down text-white text-opacity-80 text-xs transition-transform duration-200 shrink-0" :class="openControlInventario ? 'rotate-180' : ''" aria-hidden="true"></i>
                        </button>
                        <div id="sidebar-submenu-control-inventario"
                             x-show="openControlInventario"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             class="space-y-1 mt-2 pl-1">
                            <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('inventario.tomas.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('inventario.tomas.index') }}">
                                <i class="fas fa-clipboard-check mr-3 w-4 text-center"></i>
                                Toma inventario
                            </a>
                            <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('inventario.incidencias.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('inventario.incidencias.index') }}">
                                <i class="fas fa-triangle-exclamation mr-3 w-4 text-center"></i>
                                Incidencias
                            </a>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Compras (acordeón) -->
                <div class="mt-3">
                    <button type="button"
                            class="w-full flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg bg-gray-800 bg-opacity-70 border-l-4 border-gray-300 shadow-lg text-left hover:bg-opacity-90 transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40"
                            @click="openCompras = !openCompras"
                            :aria-expanded="openCompras"
                            aria-controls="sidebar-submenu-compras">
                        <span class="text-white font-bold uppercase tracking-wider text-xs flex items-center">
                            <i class="fas fa-shopping-cart mr-2 text-white" aria-hidden="true"></i>
                            Compras
                        </span>
                        <i class="fas fa-chevron-down text-white text-opacity-80 text-xs transition-transform duration-200 shrink-0" :class="openCompras ? 'rotate-180' : ''" aria-hidden="true"></i>
                    </button>
                    <div id="sidebar-submenu-compras"
                         x-show="openCompras"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="space-y-1 mt-2 pl-1">
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('inventario.ordenes-compra.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('inventario.ordenes-compra.index') }}">
                            <i class="fas fa-shopping-cart mr-3 w-4 text-center"></i>
                            Órdenes de compra
                        </a>
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('inventario.proveedores.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('inventario.proveedores.index') }}">
                            <i class="fas fa-truck mr-3 w-4 text-center"></i>
                            Proveedores
                        </a>
                    </div>
                </div>

                <!-- Configuración (acordeón) -->
                <div class="mt-3">
                    <button type="button"
                            class="w-full flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg bg-gray-800 bg-opacity-70 border-l-4 border-gray-300 shadow-lg text-left hover:bg-opacity-90 transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40"
                            @click="openConfig = !openConfig"
                            :aria-expanded="openConfig"
                            aria-controls="sidebar-submenu-config">
                        <span class="text-white font-bold uppercase tracking-wider text-xs flex items-center">
                            <i class="fas fa-cog mr-2 text-white" aria-hidden="true"></i>
                            Configuración
                        </span>
                        <i class="fas fa-chevron-down text-white text-opacity-80 text-xs transition-transform duration-200 shrink-0" :class="openConfig ? 'rotate-180' : ''" aria-hidden="true"></i>
                    </button>
                    <div id="sidebar-submenu-config"
                         x-show="openConfig"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         class="space-y-1 mt-2 pl-1">
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('inventario.categorias.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('inventario.categorias.index') }}">
                            <i class="fas fa-tags mr-3 w-4 text-center"></i>
                            Categorías
                        </a>
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('inventario.reportes*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('inventario.reportes') }}">
                            <i class="fas fa-chart-bar mr-3 w-4 text-center"></i>
                            Reportes
                        </a>
                    </div>
                </div>
            </nav>
            
            <hr class="border-blue-400 my-6">
            
            <div class="text-center">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-transparent border border-blue-300 text-blue-200 px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 text-sm">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="bg-white shadow-sm border-b border-gray-200 px-3 py-3 sm:px-6 sm:py-4 sticky top-0 z-[9999]">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center min-w-0 flex-1 sm:flex-initial pr-2">
                    <button type="button" class="md:hidden shrink-0 text-gray-600 hover:text-gray-900 mr-3 p-1 rounded-lg hover:bg-gray-100" onclick="toggleSidebar()" aria-label="Menú">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div class="flex items-center gap-3 flex-wrap min-w-0">
                        <h1 class="text-base sm:text-xl font-semibold text-gray-900 truncate min-w-0">@yield('title', 'Dashboard')</h1>
                        @stack('navbar-title-extra')
                    </div>
                </div>
                
                <div class="flex items-center flex-wrap gap-2 sm:gap-3 min-w-0 w-full sm:w-auto justify-end">
                    @if(auth()->user()->hasRole('encargado_inventario'))
                    <div class="relative" x-data="inventarioNavAlertas()" x-init="init()">
                        <button type="button"
                                @click="toggle()"
                                class="relative p-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                aria-label="Alertas de inventario"
                                :aria-expanded="open">
                            <i class="fas fa-bell text-lg" aria-hidden="true"></i>
                            <span x-show="(data.total || 0) > 0"
                                  x-cloak
                                  x-text="(data.total || 0) > 99 ? '99+' : String(data.total)"
                                  class="absolute -top-0.5 -right-0.5 min-w-[1.125rem] h-5 px-1 flex items-center justify-center rounded-full bg-red-600 text-[10px] font-bold text-white leading-none"></span>
                        </button>
                        <div x-show="open"
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             x-cloak
                             class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] bg-white rounded-lg shadow-lg border border-gray-200 z-[9998] overflow-hidden">
                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                                <p class="text-sm font-semibold text-gray-900">Alertas</p>
                                <p class="text-xs text-gray-500 mt-0.5">Stock, vencimientos, órdenes de compra y más</p>
                            </div>
                            <div class="p-2">
                                <p x-show="open && loadingInitial" class="px-2 py-2 text-xs text-gray-500 text-center">Cargando…</p>
                                <p x-show="error" class="px-2 py-2 text-xs text-red-600" x-text="error"></p>
                                <a :href="data.stock_bajo?.url || '#'"
                                   class="flex gap-3 rounded-lg px-3 py-3 hover:bg-gray-50 border border-transparent hover:border-gray-100 transition-colors">
                                    <span class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center"
                                          :class="(data.stock_bajo?.count || 0) > 0 ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-400'">
                                        <i class="fas fa-boxes-stacked text-sm" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-medium text-gray-900" x-text="data.stock_bajo?.titulo || 'Alertas de stock'"></span>
                                            <span class="text-xs font-semibold tabular-nums px-2 py-0.5 rounded-full"
                                                  :class="(data.stock_bajo?.count || 0) > 0 ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-600'"
                                                  x-text="data.stock_bajo?.count ?? 0"></span>
                                        </span>
                                        <span class="text-xs text-gray-500 mt-0.5 block leading-snug" x-text="data.stock_bajo?.mensaje"></span>
                                    </span>
                                </a>
                                <a :href="data.vencidos?.url || '#'"
                                   class="flex gap-3 rounded-lg px-3 py-3 hover:bg-gray-50 border border-transparent hover:border-gray-100 transition-colors">
                                    <span class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center"
                                          :class="(data.vencidos?.count || 0) > 0 ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-400'">
                                        <i class="fas fa-clock text-sm" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-medium text-gray-900" x-text="data.vencidos?.titulo || 'Productos vencidos'"></span>
                                            <span class="text-xs font-semibold tabular-nums px-2 py-0.5 rounded-full"
                                                  :class="(data.vencidos?.count || 0) > 0 ? 'bg-amber-100 text-amber-900' : 'bg-gray-100 text-gray-600'"
                                                  x-text="data.vencidos?.count ?? 0"></span>
                                        </span>
                                        <span class="text-xs text-gray-500 mt-0.5 block leading-snug" x-text="data.vencidos?.mensaje"></span>
                                    </span>
                                </a>
                                <a :href="data.salidas_temporales_vencidas?.url || '#'"
                                   class="flex gap-3 rounded-lg px-3 py-3 hover:bg-gray-50 border border-transparent hover:border-gray-100 transition-colors">
                                    <span class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center"
                                          :class="(data.salidas_temporales_vencidas?.count || 0) > 0 ? 'bg-rose-100 text-rose-800' : 'bg-gray-100 text-gray-400'">
                                        <i class="fas fa-route text-sm" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-medium text-gray-900" x-text="data.salidas_temporales_vencidas?.titulo || 'Salidas temporales vencidas'"></span>
                                            <span class="text-xs font-semibold tabular-nums px-2 py-0.5 rounded-full"
                                                  :class="(data.salidas_temporales_vencidas?.count || 0) > 0 ? 'bg-rose-100 text-rose-900' : 'bg-gray-100 text-gray-600'"
                                                  x-text="data.salidas_temporales_vencidas?.count ?? 0"></span>
                                        </span>
                                        <span class="text-xs text-gray-500 mt-0.5 block leading-snug" x-text="data.salidas_temporales_vencidas?.mensaje"></span>
                                    </span>
                                </a>
                                <a :href="data.siniestros_pendientes?.url || '#'"
                                   class="flex gap-3 rounded-lg px-3 py-3 hover:bg-gray-50 border border-transparent hover:border-gray-100 transition-colors">
                                    <span class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center"
                                          :class="(data.siniestros_pendientes?.count || 0) > 0 ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-400'">
                                        <i class="fas fa-triangle-exclamation text-sm" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-medium text-gray-900" x-text="data.siniestros_pendientes?.titulo || 'Siniestros reportados'"></span>
                                            <span class="text-xs font-semibold tabular-nums px-2 py-0.5 rounded-full"
                                                  :class="(data.siniestros_pendientes?.count || 0) > 0 ? 'bg-orange-100 text-orange-900' : 'bg-gray-100 text-gray-600'"
                                                  x-text="data.siniestros_pendientes?.count ?? 0"></span>
                                        </span>
                                        <span class="text-xs text-gray-500 mt-0.5 block leading-snug" x-text="data.siniestros_pendientes?.mensaje"></span>
                                    </span>
                                </a>
                                <a :href="data.ordenes_compra_externas?.url || '#'"
                                   class="flex gap-3 rounded-lg px-3 py-3 hover:bg-gray-50 border border-transparent hover:border-gray-100 transition-colors">
                                    <span class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center"
                                          :class="(data.ordenes_compra_externas?.count || 0) > 0 ? 'bg-violet-100 text-violet-800' : 'bg-gray-100 text-gray-400'">
                                        <i class="fas fa-file-invoice text-sm" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-medium text-gray-900" x-text="data.ordenes_compra_externas?.titulo || 'Órdenes de compra'"></span>
                                            <span class="text-xs font-semibold tabular-nums px-2 py-0.5 rounded-full"
                                                  :class="(data.ordenes_compra_externas?.count || 0) > 0 ? 'bg-violet-100 text-violet-900' : 'bg-gray-100 text-gray-600'"
                                                  x-text="data.ordenes_compra_externas?.count ?? 0"></span>
                                        </span>
                                        <span class="text-xs text-gray-500 mt-0.5 block leading-snug" x-text="data.ordenes_compra_externas?.mensaje"></span>
                                    </span>
                                </a>
                                <a :href="data.solicitudes_producto?.url || '#'"
                                   class="flex gap-3 rounded-lg px-3 py-3 hover:bg-gray-50 border border-transparent hover:border-gray-100 transition-colors">
                                    <span class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center"
                                          :class="(data.solicitudes_producto?.count || 0) > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-400'">
                                        <i class="fas fa-cart-shopping text-sm" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-medium text-gray-900" x-text="data.solicitudes_producto?.titulo || 'Solicitudes de producto'"></span>
                                            <span class="text-xs font-semibold tabular-nums px-2 py-0.5 rounded-full"
                                                  :class="(data.solicitudes_producto?.count || 0) > 0 ? 'bg-emerald-100 text-emerald-900' : 'bg-gray-100 text-gray-600'"
                                                  x-text="data.solicitudes_producto?.count ?? 0"></span>
                                        </span>
                                        <span class="text-xs text-gray-500 mt-0.5 block leading-snug" x-text="data.solicitudes_producto?.mensaje"></span>
                                    </span>
                                </a>
                                <p x-show="ready && !error && (data.total || 0) === 0" class="px-3 py-4 text-sm text-gray-500 text-center">
                                    No hay alertas en este momento.
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="relative" x-data="inventarioNavUsuario()" x-init="init()">
                        <button type="button"
                                @click="alternarMenu()"
                                :aria-expanded="menuAbierto"
                                class="flex items-center space-x-2 sm:space-x-3 px-2 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 max-w-full">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                {{ session('selected_role_name', 'Encargado de Inventario') }}
                    </span>
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <span class="ml-1 sm:ml-2 text-sm font-medium text-gray-900 truncate max-w-[8rem] sm:max-w-[14rem] md:max-w-none">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 ml-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </button>
                        
                        <div x-show="menuAbierto"
                             x-cloak
                             @click.away="cerrarMenu()"
                             @keydown.escape.window="cerrarMenu()"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 z-[9999]">
                            <div class="py-1">
                                <button type="button" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" onclick="openProfileModal()">
                                    <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Mi Perfil
                                </button>
                                @if(auth()->user()->roles()->wherePivot('estado', 'activo')->count() > 1)
                                <a href="{{ route('role.change') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                    </svg>
                                    Cambiar Rol
                                </a>
                                @endif
                                <hr class="my-1">
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <svg class="w-4 h-4 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Cerrar Sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Content -->
        <div class="p-3 sm:p-6 max-w-[100vw] overflow-x-auto">
            @if(session('success'))
                @php
                    $registroDetalleUrl = session('registro_exitoso_url');
                @endphp
                <div id="success-alert" class="relative bg-green-50 border-l-4 border-green-400 mb-6 rounded-r-lg {{ $registroDetalleUrl ? 'p-0 overflow-hidden' : 'p-4' }}">
                    @if($registroDetalleUrl)
                        <a href="{{ $registroDetalleUrl }}" class="flex items-start gap-3 pl-4 py-4 pr-14 text-left no-underline text-inherit hover:bg-green-100/70 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-green-500 focus-visible:ring-inset rounded-r-lg">
                            <div class="flex-shrink-0 pt-0.5">
                                <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-green-800 font-medium">{{ session('success') }}</p>
                                <p class="text-xs text-green-700 mt-1.5 font-semibold underline decoration-green-600/60">
                                    @if(str_contains($registroDetalleUrl, '/ver-lote/'))
                                        Clic aquí para ver la recepción agrupada (lote)
                                    @else
                                        Clic aquí para ver el producto en inventario
                                    @endif
                                </p>
                            </div>
                        </a>
                    @else
                        <div class="flex items-center gap-3 pr-2">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-green-800 leading-snug">{{ session('success') }}</p>
                            </div>
                            <button type="button" onclick="closeAlert('success-alert')" class="flex-shrink-0 inline-flex items-center justify-center text-green-500 hover:text-green-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-500 focus-visible:ring-offset-1 rounded-md p-1.5 hover:bg-green-100/80 transition-colors" aria-label="Cerrar aviso">
                                <svg class="h-5 w-5 block" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    @endif
                    @if($registroDetalleUrl)
                    <div class="absolute inset-y-0 right-0 flex items-center pr-2 sm:pr-3">
                        <button type="button" onclick="closeAlert('success-alert')" class="inline-flex items-center justify-center text-green-500 hover:text-green-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-500 focus-visible:ring-offset-1 rounded-md p-1.5 hover:bg-green-100/80 transition-colors" aria-label="Cerrar aviso">
                            <svg class="h-5 w-5 block" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    @endif
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-800">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif
            
            @if(session('info'))
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-800">{{ session('info') }}</p>
                        </div>
                    </div>
                </div>
            @endif
            
            @yield('content')
        </div>
    </div>
    
    <!-- Modal de Perfil -->
    @include('components.profile-modal')

    @stack('modals')
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
        }
        
        function openProfileModal() {
            window.dispatchEvent(new CustomEvent('cerrar-menu-usuario'));
            const modal = document.getElementById('modalPerfil');
            modal.classList.remove('hidden');
        }
        
        function closeProfileModal() {
            const modal = document.getElementById('modalPerfil');
            modal.classList.add('hidden');
        }
        
        function closeAlert(alertId) {
            const alert = document.getElementById(alertId);
            if (alert) {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.remove();
                }, 500);
            }
        }
        
        // Auto-close success alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                setTimeout(() => {
                    closeAlert('success-alert');
                }, 5000);
            }
        });
    </script>

    <script>
        function inventarioNavUsuario() {
            return {
                menuAbierto: false,
                init() {
                    this.cerrarMenu();
                    window.addEventListener('pageshow', () => {
                        this.cerrarMenu();
                    });
                    window.addEventListener('cerrar-menu-usuario', () => {
                        this.cerrarMenu();
                    });
                },
                alternarMenu() {
                    this.menuAbierto = !this.menuAbierto;
                    if (this.menuAbierto) {
                        window.dispatchEvent(new CustomEvent('cerrar-menu-alertas'));
                    }
                },
                cerrarMenu() {
                    this.menuAbierto = false;
                },
            };
        }
    </script>

    @stack('scripts')

    @if(auth()->user()->hasRole('encargado_inventario'))
    <script>
        function inventarioNavAlertas() {
            return {
                open: false,
                /** Solo el primer fetch: evita parpadeo al cambiar de pestaña. */
                loadingInitial: false,
                ready: false,
                error: null,
                previousTotal: 0,
                pollMs: 60000,
                intervalId: null,
                data: {
                    stock_bajo: { count: 0, url: '#', titulo: 'Alertas de stock', mensaje: '' },
                    vencidos: { count: 0, url: '#', titulo: 'Productos vencidos', mensaje: '' },
                    salidas_temporales_vencidas: { count: 0, url: '#', titulo: 'Salidas temporales vencidas', mensaje: '' },
                    siniestros_pendientes: { count: 0, url: '#', titulo: 'Siniestros reportados', mensaje: '' },
                    ordenes_compra_externas: { count: 0, url: '#', titulo: 'Órdenes de compra', mensaje: '' },
                    solicitudes_producto: { count: 0, url: '#', titulo: 'Solicitudes de producto', mensaje: '' },
                    total: 0,
                },
                url: @json(route('inventario.api.alertas-navbar')),
                init() {
                    this.open = false;
                    window.addEventListener('cerrar-menu-alertas', () => {
                        this.open = false;
                    });
                    this.fetchAlertas(false);
                    this.intervalId = window.setInterval(() => {
                        this.fetchAlertas(true);
                    }, this.pollMs);
                    document.addEventListener('visibilitychange', () => {
                        if (document.visibilityState === 'visible') {
                            this.fetchAlertas(true);
                        }
                    });
                },
                /**
                 * @param {boolean} silent Si true, actualiza datos en segundo plano sin estados que oculten el badge o el texto.
                 */
                async fetchAlertas(silent) {
                    if (!silent) {
                        this.loadingInitial = true;
                    }
                    this.error = null;
                    try {
                        const response = await fetch(this.url, {
                            headers: {
                                Accept: 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            credentials: 'same-origin',
                        });
                        if (!response.ok) {
                            throw new Error('No se pudieron cargar las alertas.');
                        }
                        const nextData = await response.json();
                        const previousTotal = Number(this.data?.total || 0);
                        const nextTotal = Number(nextData?.total || 0);
                        this.data = nextData;

                        if (this.ready && nextTotal > previousTotal) {
                            this.playNotificationSound();
                        }
                        this.previousTotal = nextTotal;
                    } catch (e) {
                        if (!silent) {
                            this.error = e.message || 'Error de red';
                        }
                    } finally {
                        if (!silent) {
                            this.loadingInitial = false;
                            this.ready = true;
                        } else if (!this.ready) {
                            this.ready = true;
                        }
                    }
                },
                toggle() {
                    this.open = !this.open;
                    if (this.open) {
                        window.dispatchEvent(new CustomEvent('cerrar-menu-usuario'));
                        this.fetchAlertas(true);
                    }
                },
                playNotificationSound() {
                    try {
                        const AudioCtx = window.AudioContext || window.webkitAudioContext;
                        if (!AudioCtx) {
                            return;
                        }
                        const context = new AudioCtx();
                        const oscillator = context.createOscillator();
                        const gainNode = context.createGain();

                        oscillator.type = 'sine';
                        oscillator.frequency.setValueAtTime(880, context.currentTime);
                        gainNode.gain.setValueAtTime(0.0001, context.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.08, context.currentTime + 0.02);
                        gainNode.gain.exponentialRampToValueAtTime(0.0001, context.currentTime + 0.22);

                        oscillator.connect(gainNode);
                        gainNode.connect(context.destination);
                        oscillator.start();
                        oscillator.stop(context.currentTime + 0.24);
                    } catch (_) {
                        // Evitar romper UX si el navegador bloquea audio automático.
                    }
                },
            };
        }
    </script>
    @endif
</body>
</html>
