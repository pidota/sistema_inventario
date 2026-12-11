<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Funcionario') - Sistema de Inventario</title>
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        /* Custom styles for funcionario layout */
        body {
            overflow-x: hidden;
        }

        .funcionario-layout .main-content {
            margin-left: 16rem !important; /* 256px = w-64 */
            background-color: #ffffff;
            /* Sin min-height: el área principal crece solo con el contenido (evita hueco vacío bajo páginas cortas) */
            width: calc(100% - 16rem) !important;
            position: relative;
        }

        /* Responsive para dispositivos móviles */
        @media (max-width: 768px) {
            .funcionario-layout .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }
            
            /* Sidebar móvil - se oculta por defecto en móviles */
            .funcionario-layout #funcionario-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .funcionario-layout #funcionario-sidebar.show {
                transform: translateX(0);
            }
        }

        /* Scrollbar personalizado para la sidebar */
        #funcionario-sidebar::-webkit-scrollbar {
            width: 6px;
        }

        #funcionario-sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        #funcionario-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        #funcionario-sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /*
         * Sidebar a altura de viewport: height en CSS (no solo utilidades Tailwind) para que
         * el gradiente llegue al borde inferior en todos los navegadores; overflow-y para scroll interno.
         */
        .funcionario-layout .funcionario-sidebar {
            top: 0;
            height: 100vh;
            height: 100dvh;
            min-height: 100vh;
            min-height: 100dvh;
            -webkit-overflow-scrolling: touch;
            overscroll-behavior-y: contain;
        }
    </style>
    
    @yield('styles')
    @stack('styles')
</head>
<body class="funcionario-layout">
    <!-- Sidebar -->
    <div id="funcionario-sidebar" class="funcionario-sidebar fixed left-0 w-64 bg-gradient-to-br from-blue-600 to-indigo-700 overflow-y-auto overflow-x-hidden z-40 shadow-2xl">
        <div class="p-6">
            <!-- Logo y título -->
            <div class="text-center mb-8">
                <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h4 class="text-white text-lg font-semibold">
                    Sistema
                </h4>
                <p class="text-white text-opacity-70 text-sm">Panel de Funcionario</p>
            </div>
        
            <!-- Navegación -->
            @php
                $oficinasEncargadas = \App\Models\Oficina::where('id_encargado', Auth::id())->count();
                $puedeSolicitarTraspaso = $oficinasEncargadas > 0;
                $pendientesTraspasoEncargado = $oficinasEncargadas > 0
                    ? (int) \App\Models\SolicitudTraspasoProducto::pendientesEncargadoOrigen((int) Auth::id())->count()
                    : 0;
                $sidebarOpenGestionPersonal = request()->routeIs(
                    'funcionario.productos.productos-oficina',
                    'funcionario.qr.generar',
                    'funcionario.traspaso-productos.*',
                    'funcionario.salidas-temporales.*',
                    'funcionario.incidencias.siniestro',
                    'funcionario.solicitud-adquisicion.*'
                );
                $sidebarOpenGestionOficina = request()->routeIs(
                    'funcionario.productos.inventario-oficinas',
                    'funcionario.productos.dar-de-baja',
                    'funcionario.qr.generar-qr-oficina',
                    'funcionario.qr.procesar-generar-qr-oficina'
                );
            @endphp
            <nav class="space-y-2" x-data="{ openPersonal: @json($sidebarOpenGestionPersonal), openOficina: @json($sidebarOpenGestionOficina) }">
                <a class="w-full flex items-center gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ request()->routeIs('funcionario.dashboard') ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}"
                   href="{{ route('funcionario.dashboard') }}">
                    <span class="font-bold uppercase tracking-wider text-xs flex items-center">
                        <i class="fas fa-tachometer-alt mr-2 text-white" aria-hidden="true"></i>
                        Dashboard
                    </span>
                </a>

                <div class="mt-3">
                    <button type="button"
                            class="w-full flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg bg-gray-800 bg-opacity-70 border-l-4 border-gray-300 shadow-lg text-left hover:bg-opacity-90 transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40"
                            @click="openPersonal = !openPersonal"
                            :aria-expanded="openPersonal"
                            aria-controls="sidebar-submenu-funcionario-personal">
                        <span class="text-white font-bold uppercase tracking-wider text-xs flex items-center">
                            <i class="fas fa-box mr-2 text-white" aria-hidden="true"></i>
                            Oficina
                        </span>
                        <i class="fas fa-chevron-down text-white text-opacity-80 text-xs transition-transform duration-200 shrink-0" :class="openPersonal ? 'rotate-180' : ''" aria-hidden="true"></i>
                    </button>
                    <div id="sidebar-submenu-funcionario-personal"
                         x-show="openPersonal"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         x-cloak
                         class="space-y-1 mt-2 pl-1">
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('funcionario.productos.productos-oficina') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('funcionario.productos.productos-oficina') }}">
                            <i class="fas fa-boxes mr-3 w-4 text-center"></i>
                            Productos de oficina
                        </a>
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('funcionario.qr.generar') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('funcionario.qr.generar') }}">
                            <i class="fas fa-qrcode mr-3 w-4 text-center"></i>
                            QR de oficina
                        </a>
                        @if($puedeSolicitarTraspaso)
                            <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('funcionario.traspaso-productos.solicitar', 'funcionario.traspaso-productos.store', 'funcionario.traspaso-productos.mis-solicitudes') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('funcionario.traspaso-productos.solicitar') }}">
                                <i class="fas fa-right-left mr-3 w-4 text-center"></i>
                                Traspaso de producto
                            </a>
                        @endif
                        @if($oficinasEncargadas > 0)
                            <a class="flex items-center justify-between gap-2 px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('funcionario.traspaso-productos.revision', 'funcionario.traspaso-productos.aprobar-encargado', 'funcionario.traspaso-productos.rechazar-encargado') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('funcionario.traspaso-productos.revision') }}">
                                <span class="flex items-center min-w-0">
                                    <i class="fas fa-clipboard-check mr-3 w-4 text-center shrink-0"></i>
                                    Revisar traspasos
                                </span>
                                @if($pendientesTraspasoEncargado > 0)
                                    <span class="inline-flex min-w-[1.125rem] items-center justify-center rounded-full bg-violet-400 px-1.5 py-0.5 text-[10px] font-bold text-violet-950 shrink-0">{{ $pendientesTraspasoEncargado }}</span>
                                @endif
                            </a>
                            <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('funcionario.salidas-temporales.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                               href="{{ route('funcionario.salidas-temporales.solicitar') }}">
                                <i class="fas fa-route mr-3 w-4 text-center"></i>
                                Salida temporal
                            </a>
                        @endif
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('funcionario.incidencias.siniestro') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('funcionario.incidencias.siniestro') }}">
                            <i class="fas fa-triangle-exclamation mr-3 w-4 text-center"></i>
                            Reportar siniestro
                        </a>
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('funcionario.solicitud-adquisicion.*') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('funcionario.solicitud-adquisicion.solicitar') }}">
                            <i class="fas fa-cart-plus mr-3 w-4 text-center"></i>
                            Solicitar producto
                        </a>
                    </div>
                </div>

                @if($oficinasEncargadas > 0)
                <div class="mt-3">
                    <button type="button"
                            class="w-full flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg bg-gray-800 bg-opacity-70 border-l-4 border-gray-300 shadow-lg text-left hover:bg-opacity-90 transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40"
                            @click="openOficina = !openOficina"
                            :aria-expanded="openOficina"
                            aria-controls="sidebar-submenu-funcionario-oficina">
                        <span class="text-white font-bold uppercase tracking-wider text-xs flex items-center">
                            <i class="fas fa-building mr-2 text-white" aria-hidden="true"></i>
                            Encargado de oficina
                        </span>
                        <i class="fas fa-chevron-down text-white text-opacity-80 text-xs transition-transform duration-200 shrink-0" :class="openOficina ? 'rotate-180' : ''" aria-hidden="true"></i>
                    </button>
                    <div id="sidebar-submenu-funcionario-oficina"
                         x-show="openOficina"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-1"
                         x-cloak
                         class="space-y-1 mt-2 pl-1">
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('funcionario.productos.inventario-oficinas') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('funcionario.productos.inventario-oficinas') }}">
                            <i class="fas fa-building mr-3 w-4 text-center"></i>
                            Inventario de oficinas
                        </a>
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('funcionario.productos.dar-de-baja') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('funcionario.productos.dar-de-baja') }}">
                            <i class="fas fa-trash mr-3 w-4 text-center"></i>
                            Dar de baja
                        </a>
                        <a class="flex items-center px-4 py-2.5 text-sm text-blue-200 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 {{ request()->routeIs('funcionario.qr.generar-qr-oficina') || request()->routeIs('funcionario.qr.procesar-generar-qr-oficina') ? 'bg-white bg-opacity-20 text-white font-semibold' : '' }}"
                           href="{{ route('funcionario.qr.generar-qr-oficina') }}">
                            <i class="fas fa-qrcode mr-3 w-4 text-center"></i>
                            QR de oficinas (encargado)
                        </a>
                    </div>
                </div>
                @endif
            </nav>
            
            <!-- Separador -->
            <hr class="border-white border-opacity-20 my-6">
            
            <!-- Botón de cerrar sesión -->
            <div class="text-center">
                <form method="POST" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button type="submit" class="flex items-center justify-center w-full bg-transparent border border-blue-300 text-blue-200 px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-10 hover:text-white transition-all duration-200 text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- z-[60] > sidebar z-40: sin z-index en .main-content el menú hamburguesa recibe clics al tener el drawer abierto -->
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
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 sm:space-x-3 px-2 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 max-w-full">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                {{ session('selected_role_name', 'Funcionario') }}
                            </span>
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <span class="ml-1 sm:ml-2 text-sm font-medium text-gray-900 truncate max-w-[8rem] sm:max-w-[14rem] md:max-w-none">{{ Auth::user()->name }}</span>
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

        {{-- Área de página: padding moderado; la altura la marca el contenido inyectado, sin forzar viewport --}}
        <div class="px-4 py-4 sm:px-5 sm:py-5">
            @include('components.session-flash')

            @yield('content')
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('funcionario-sidebar');
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
        }
        
        function openProfileModal() {
            const modal = document.getElementById('modalPerfil');
            modal.classList.remove('hidden');
            modal.style.display = 'block';
        }
        
        function closeProfileModal() {
            const modal = document.getElementById('modalPerfil');
            modal.classList.add('hidden');
            modal.style.display = 'none';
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
    
    <!-- Modal de Perfil -->
    @include('components.profile-modal')
    
    @yield('scripts')
</body>
</html>


