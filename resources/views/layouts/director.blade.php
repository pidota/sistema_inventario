<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Director') - Sistema de Inventario</title>
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        /* Misma lógica que layouts/funcionario: ancho explícito junto al sidebar fijo (evita 100% + margin). */
        body.director-layout {
            overflow-x: hidden;
        }
        .director-layout .director-main {
            margin-left: 16rem !important;
            width: calc(100% - 16rem) !important;
            min-width: 0;
            position: relative;
        }
        @media (max-width: 768px) {
            .director-layout .director-main {
                margin-left: 0 !important;
                width: 100% !important;
            }
            .director-layout #sidebar {
                transform: translateX(-100%);
            }
            .director-layout #sidebar.show {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="director-layout bg-gray-50">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 w-64 bg-gradient-to-br from-blue-600 to-indigo-700 z-50 transform overflow-y-auto overflow-x-hidden" id="sidebar">
        <div class="p-4 sm:p-6">
            <div class="text-center mb-8">
                <h4 class="text-white text-xl font-bold">
                    <i class="fas fa-user-tie mr-2"></i>
                    Sistema
                </h4>
                <p class="text-blue-200 text-sm">Panel de Director</p>
            </div>
            
            @php
                /** @var \App\Models\User $director */
                $director = Auth::user();
                $oficinasEncargadas = \App\Models\Oficina::where('id_encargado', Auth::id())->count();
                $pendientesSolicitudAdquisicion = $director->departamento_id
                    ? \App\Models\SolicitudAdquisicion::pendientesDirector((int) $director->departamento_id)->count()
                    : 0;
                // Las bajas ya no se aprueban en dirección de departamento (Finanzas → Control interno).
                $pendientesBajasDirector = 0;
                $puedeSolicitarTraspasoDirector = $oficinasEncargadas > 0;
                $pendientesTraspasoEncargadoDirector = $oficinasEncargadas > 0
                    ? (int) \App\Models\SolicitudTraspasoProducto::pendientesEncargadoOrigen((int) $director->id)->count()
                    : 0;
                $sidebarOpenSolicitudes = request()->routeIs(
                    'director.solicitud-adquisicion.solicitar',
                    'director.solicitud-adquisicion.store',
                    'director.productos.solicitar-baja',
                    'director.productos.procesar-solicitud-baja',
                    'director.traspaso-productos.solicitar',
                    'director.traspaso-productos.store',
                    'director.traspaso-productos.mis-solicitudes',
                );
                $sidebarOpenRevision = $pendientesSolicitudAdquisicion > 0 || $pendientesTraspasoEncargadoDirector > 0 || request()->routeIs(
                    'director.solicitud-adquisicion.index',
                    'director.solicitud-adquisicion.historial',
                    'director.solicitud-adquisicion.memo',
                    'director.solicitud-adquisicion.aprobar',
                    'director.solicitud-adquisicion.rechazar',
                    'director.traspaso-productos.revision',
                    'director.traspaso-productos.aprobar-encargado',
                    'director.traspaso-productos.rechazar-encargado',
                );
                $pendientesRevisionDirector = $pendientesSolicitudAdquisicion + $pendientesTraspasoEncargadoDirector;
                $sidebarOpenGestionOficina = request()->routeIs(
                    'director.productos.productos-oficina',
                    'director.productos.mis-productos',
                    'director.qr.generar',
                    'director.qr.generar-qr-oficina',
                    'director.qr.procesar-generar-qr-oficina',
                    'director.salidas-temporales.*',
                    'director.incidencias.siniestro'
                );
            @endphp
            <nav class="space-y-2" x-data="{ openSolicitudes: @json($sidebarOpenSolicitudes), openRevision: @json($sidebarOpenRevision), openOficina: @json($sidebarOpenGestionOficina) }">
                <a class="w-full flex items-center gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ request()->routeIs('director.dashboard') ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}"
                   href="{{ route('director.dashboard') }}">
                    <span class="font-bold uppercase tracking-wider text-xs flex items-center">
                        <i class="fas fa-tachometer-alt mr-2 text-white" aria-hidden="true"></i>
                        Dashboard
                    </span>
                </a>

                <div class="mt-3">
                    <button type="button"
                            class="w-full flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ $sidebarOpenSolicitudes ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}"
                            @click="openSolicitudes = !openSolicitudes"
                            :aria-expanded="openSolicitudes"
                            aria-controls="sidebar-submenu-director-solicitudes">
                        <span class="font-bold uppercase tracking-wider text-xs flex items-center min-w-0">
                            <i class="fas fa-file-signature mr-2 text-white shrink-0" aria-hidden="true"></i>
                            Solicitudes
                        </span>
                        <span class="flex items-center gap-1.5 shrink-0">
                            <i class="fas fa-chevron-down text-white text-opacity-80 text-xs transition-transform duration-200" :class="openSolicitudes ? 'rotate-180' : ''" aria-hidden="true"></i>
                        </span>
                    </button>
                    <div id="sidebar-submenu-director-solicitudes"
                         x-show="openSolicitudes"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         x-cloak
                         class="space-y-1 mt-2 pl-1">
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('director.solicitud-adquisicion.solicitar', 'director.solicitud-adquisicion.store') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('director.solicitud-adquisicion.solicitar') }}">
                            <i class="fas fa-cart-plus mr-3 w-4 text-center"></i>
                            Solicitar producto
                        </a>
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('director.productos.solicitar-baja', 'director.productos.procesar-solicitud-baja') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('director.productos.solicitar-baja') }}">
                            <i class="fas fa-arrow-down mr-3 w-4 text-center"></i>
                            Solicitar baja
                        </a>
                        @if($puedeSolicitarTraspasoDirector)
                            <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('director.traspaso-productos.solicitar', 'director.traspaso-productos.store', 'director.traspaso-productos.mis-solicitudes') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('director.traspaso-productos.solicitar') }}">
                                <i class="fas fa-right-left mr-3 w-4 text-center"></i>
                                Solicitud de traspaso
                            </a>
                        @endif
                    </div>
                </div>

                <div class="mt-3">
                    <button type="button"
                            class="w-full flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ $sidebarOpenRevision ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}"
                            @click="openRevision = !openRevision"
                            :aria-expanded="openRevision"
                            aria-controls="sidebar-submenu-director-revision">
                        <span class="font-bold uppercase tracking-wider text-xs flex items-center min-w-0">
                            <i class="fas fa-clipboard-check mr-2 text-white shrink-0" aria-hidden="true"></i>
                            Revisión
                        </span>
                        <span class="flex items-center gap-1.5 shrink-0">
                            @if($pendientesRevisionDirector > 0)
                                <span class="inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-amber-400 px-1.5 py-0.5 text-[10px] font-bold text-amber-950 ring-2 ring-amber-500/30"
                                      title="Pendientes de revisión"
                                      aria-label="{{ $pendientesRevisionDirector }} pendiente{{ $pendientesRevisionDirector === 1 ? '' : 's' }} de revisión">
                                    {{ $pendientesRevisionDirector }}
                                </span>
                            @endif
                            <i class="fas fa-chevron-down text-white text-opacity-80 text-xs transition-transform duration-200" :class="openRevision ? 'rotate-180' : ''" aria-hidden="true"></i>
                        </span>
                    </button>
                    <div id="sidebar-submenu-director-revision"
                         x-show="openRevision"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         x-cloak
                         class="space-y-1 mt-2 pl-1">
                        <a class="flex items-center justify-between gap-2 px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('director.solicitud-adquisicion.index', 'director.solicitud-adquisicion.historial', 'director.solicitud-adquisicion.memo', 'director.solicitud-adquisicion.aprobar', 'director.solicitud-adquisicion.rechazar') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('director.solicitud-adquisicion.index') }}"
                           @if($pendientesSolicitudAdquisicion > 0) title="{{ $pendientesSolicitudAdquisicion }} solicitud{{ $pendientesSolicitudAdquisicion === 1 ? '' : 'es' }} pendiente{{ $pendientesSolicitudAdquisicion === 1 ? '' : 's' }} de revisión" @endif>
                            <span class="flex items-center min-w-0">
                                <i class="fas fa-clipboard-list mr-3 w-4 text-center shrink-0"></i>
                                <span>Revisar solicitudes</span>
                            </span>
                            @if($pendientesSolicitudAdquisicion > 0)
                                <span class="inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-amber-400 px-1.5 py-0.5 text-[10px] font-bold text-amber-950 ring-2 ring-amber-500/30 shrink-0"
                                      aria-label="{{ $pendientesSolicitudAdquisicion }} pendiente{{ $pendientesSolicitudAdquisicion === 1 ? '' : 's' }}">
                                    {{ $pendientesSolicitudAdquisicion }}
                                </span>
                            @endif
                        </a>
                        @if($oficinasEncargadas > 0)
                            <a class="flex items-center justify-between gap-2 px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('director.traspaso-productos.revision', 'director.traspaso-productos.aprobar-encargado', 'director.traspaso-productos.rechazar-encargado') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('director.traspaso-productos.revision') }}">
                                <span class="flex items-center min-w-0">
                                    <i class="fas fa-right-left mr-3 w-4 text-center shrink-0"></i>
                                    Revisar traspasos
                                </span>
                                @if($pendientesTraspasoEncargadoDirector > 0)
                                    <span class="inline-flex min-w-[1.125rem] items-center justify-center rounded-full bg-violet-400 px-1.5 py-0.5 text-[10px] font-bold text-violet-950 shrink-0">{{ $pendientesTraspasoEncargadoDirector }}</span>
                                @endif
                            </a>
                        @endif
                    </div>
                </div>

                @if($oficinasEncargadas > 0)
                <div class="mt-3">
                    <button type="button"
                            class="w-full flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg bg-gray-800 bg-opacity-70 border-l-4 border-gray-300 shadow-lg text-left hover:bg-opacity-90 transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40"
                            @click="openOficina = !openOficina"
                            :aria-expanded="openOficina"
                            aria-controls="sidebar-submenu-director-oficina">
                        <span class="text-white font-bold uppercase tracking-wider text-xs flex items-center">
                            <i class="fas fa-star mr-2 text-white" aria-hidden="true"></i>
                            Encargado de oficina
                        </span>
                        <i class="fas fa-chevron-down text-white text-opacity-80 text-xs transition-transform duration-200 shrink-0" :class="openOficina ? 'rotate-180' : ''" aria-hidden="true"></i>
                    </button>
                    <div id="sidebar-submenu-director-oficina"
                         x-show="openOficina"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         x-cloak
                         class="space-y-1 mt-2 pl-1">
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('director.productos.productos-oficina') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('director.productos.productos-oficina') }}">
                            <i class="fas fa-building mr-3 w-4 text-center"></i>
                            Productos de oficina
                        </a>
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('director.salidas-temporales.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('director.salidas-temporales.solicitar') }}">
                            <i class="fas fa-route mr-3 w-4 text-center"></i>
                            Salida temporal
                        </a>
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('director.incidencias.siniestro') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('director.incidencias.siniestro') }}">
                            <i class="fas fa-triangle-exclamation mr-3 w-4 text-center"></i>
                            Reportar siniestro
                        </a>
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('director.qr.generar-qr-oficina') || request()->routeIs('director.qr.procesar-generar-qr-oficina') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('director.qr.generar-qr-oficina') }}">
                            <i class="fas fa-qrcode mr-3 w-4 text-center"></i>
                            QR de oficina
                        </a>
                    </div>
                </div>
                @endif
            </nav>
            
            <hr class="border-blue-400 my-6">
            
            <div class="text-center">
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit" class="flex items-center justify-center w-full bg-transparent border border-blue-300 text-blue-200 px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 text-sm">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="director-main min-h-screen bg-gray-50">
        <!-- Barra superior por encima del drawer móvil (sidebar z-50) -->
        <nav class="bg-white shadow-sm border-b border-gray-200 px-3 py-3 sm:px-6 sm:py-4 sticky top-0 z-[60]">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center min-w-0 flex-1 sm:flex-initial pr-2">
                    <button type="button" class="md:hidden shrink-0 text-gray-600 hover:text-gray-900 mr-3 p-1 rounded-lg hover:bg-gray-100" onclick="toggleSidebar()" aria-label="Menú">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-xl font-semibold text-gray-900 truncate min-w-0">@yield('title', 'Dashboard')</h1>
                </div>
                
                <div class="flex items-center gap-2 sm:space-x-4 min-w-0 w-full sm:w-auto justify-end">
                    <div class="relative" x-data="directorNavAlertasBaja(@json((int) ($pendientesBajasDirector ?? 0)))" x-init="init()">
                        <button type="button"
                                @click="toggle()"
                                class="relative p-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                aria-label="Información sobre el flujo de solicitudes de baja"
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
                                <p class="text-sm font-semibold text-gray-900">Orientación institucional</p>
                                <p class="text-xs text-gray-500 mt-0.5">Circuito institucional (Finanzas y Control interno)</p>
                            </div>
                            <div class="p-2">
                                <p x-show="open && loadingInitial" class="px-2 py-2 text-xs text-gray-500 text-center">Cargando…</p>
                                <p x-show="error" class="px-2 py-2 text-xs text-red-600" x-text="error"></p>
                                <a :href="data.solicitudes_baja?.url || '#'"
                                   class="flex gap-3 rounded-lg px-3 py-3 hover:bg-gray-50 border border-transparent hover:border-gray-100 transition-colors">
                                    <span class="flex-shrink-0 w-9 h-9 rounded-full flex items-center justify-center"
                                          :class="(data.solicitudes_baja?.count || 0) > 0 ? 'bg-amber-100 text-amber-800' : 'bg-gray-100 text-gray-400'">
                                        <i class="fas fa-clipboard-check text-sm" aria-hidden="true"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-medium text-gray-900" x-text="data.solicitudes_baja?.titulo || 'Solicitudes de baja'"></span>
                                            <span class="text-xs font-semibold tabular-nums px-2 py-0.5 rounded-full"
                                                  :class="(data.solicitudes_baja?.count || 0) > 0 ? 'bg-amber-100 text-amber-900' : 'bg-gray-100 text-gray-600'"
                                                  x-text="data.solicitudes_baja?.count ?? 0"></span>
                                        </span>
                                        <span class="text-xs text-gray-500 mt-0.5 block leading-snug" x-text="data.solicitudes_baja?.mensaje"></span>
                                    </span>
                                </a>
                                <p x-show="ready && !error && (data.total || 0) === 0" class="px-3 py-4 text-sm text-gray-500 text-center">
                                    Como director puede solicitar una baja como encargado de oficina; la revisión formal la llevan las áreas correspondientes antes de inventario.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 sm:space-x-3 px-2 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 max-w-full">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                {{ session('selected_role_name', 'Director') }}
                            </span>
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <span class="ml-1 sm:ml-2 text-sm font-medium text-gray-900 truncate max-w-[9rem] sm:max-w-[14rem] md:max-w-none">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 ml-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 z-[9999]">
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

        <!-- Page Content -->
        <div class="px-4 py-4 sm:px-5 sm:py-5 max-w-full min-w-0">
            @include('components.session-flash')

            @yield('content')
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
        }
        
        function openProfileModal() {
            const modal = document.getElementById('modalPerfil');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }
        
        function closeProfileModal() {
            const modal = document.getElementById('modalPerfil');
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }
        
        window.dismissAppFlash = function (el) {
            if (!el) return;
            el.style.transition = 'opacity 0.5s ease-out';
            el.style.opacity = '0';
            setTimeout(function () {
                el.remove();
            }, 500);
        };

        function setupAppFlashAutoDismiss() {
            document.querySelectorAll('[data-flash-auto-dismiss]').forEach(function (el) {
                setTimeout(function () {
                    if (el.isConnected) {
                        window.dismissAppFlash(el);
                    }
                }, 5000);
            });
        }

        document.addEventListener('DOMContentLoaded', setupAppFlashAutoDismiss);
    </script>
    <script>
        function directorNavAlertasBaja(initialCount) {
            const safeInitialCount = Number(initialCount || 0);
            return {
                open: false,
                loadingInitial: false,
                ready: false,
                error: null,
                data: {
                    solicitudes_baja: {
                        count: safeInitialCount,
                        url: @json(route('director.dashboard')),
                        titulo: 'Flujo de solicitudes de baja',
                        mensaje: 'La revisión autorizadora la realizan Finanzas y Control interno antes del registro en inventario.',
                    },
                    total: safeInitialCount,
                },
                previousTotal: safeInitialCount,
                pollerId: null,
                url: @json(route('director.api.alertas-navbar')),
                init() {
                    this.fetchAlertas(false);
                    this.pollerId = window.setInterval(() => {
                        this.fetchAlertas(true);
                    }, 30000);
                    document.addEventListener('visibilitychange', () => {
                        if (document.visibilityState === 'visible') {
                            this.fetchAlertas(true);
                        }
                    });
                },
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
                        const incoming = await response.json();
                        const nextTotal = Number(incoming.total || 0);
                        if (this.previousTotal !== null && nextTotal > this.previousTotal) {
                            this.playNotificationTone();
                        }
                        this.data = incoming;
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
                playNotificationTone() {
                    try {
                        const AudioContextCtor = window.AudioContext || window.webkitAudioContext;
                        if (!AudioContextCtor) {
                            return;
                        }
                        const ctx = new AudioContextCtor();
                        const oscillator = ctx.createOscillator();
                        const gain = ctx.createGain();
                        oscillator.type = 'sine';
                        oscillator.frequency.setValueAtTime(880, ctx.currentTime);
                        gain.gain.setValueAtTime(0.001, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.08, ctx.currentTime + 0.02);
                        gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 0.25);
                        oscillator.connect(gain);
                        gain.connect(ctx.destination);
                        oscillator.start(ctx.currentTime);
                        oscillator.stop(ctx.currentTime + 0.25);
                        window.setTimeout(() => {
                            if (typeof ctx.close === 'function') {
                                ctx.close();
                            }
                        }, 300);
                    } catch (_e) {
                        // Ignora fallas de audio (navegador o políticas de autoplay).
                    }
                },
                toggle() {
                    this.open = !this.open;
                    if (this.open) {
                        this.fetchAlertas(true);
                    }
                },
            };
        }
    </script>
    
    <!-- Modal de Perfil -->
    @include('components.profile-modal')
    
    @yield('scripts')
</body>
</html>
