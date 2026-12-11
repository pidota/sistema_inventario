<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Sistema de Inventario</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body.admin-layout { overflow-x: hidden; }
        .admin-layout .admin-main {
            margin-left: 16rem !important;
            width: calc(100% - 16rem) !important;
            min-height: 100vh;
            background-color: #ffffff;
            position: relative;
        }
        @media (max-width: 768px) {
            .admin-layout .admin-main {
                margin-left: 0 !important;
                width: 100% !important;
            }
            #adminSidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            #adminSidebar.show {
                transform: translateX(0);
            }
        }
        #adminSidebar::-webkit-scrollbar { width: 6px; }
        #adminSidebar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.1); }
        #adminSidebar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.3); border-radius: 3px; }
        #adminSidebar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.5); }
    </style>
    @stack('styles')
</head>
@php
    $adminNavLink = fn (bool $active): string => $active
        ? 'bg-white bg-opacity-20 border-white text-white shadow-xl'
        : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90';
@endphp
<body class="admin-layout">
    {{-- Sidebar (mismo estilo que encargado de inventario) --}}
    <div id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-64 transform overflow-y-auto overflow-x-hidden bg-gradient-to-br from-blue-600 to-indigo-700 transition-transform duration-300 ease-in-out">
        <div class="p-4 sm:p-6">
            <div class="mb-8 text-center">
                <h4 class="text-xl font-bold text-white">
                    <i class="fas fa-shield-halved mr-2" aria-hidden="true"></i>
                    Sistema
                </h4>
                <p class="text-sm text-blue-200">Panel de Administración</p>
            </div>

            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}"
                   class="flex w-full items-center gap-2 rounded-lg border-l-4 px-4 py-2.5 text-left shadow-lg transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ $adminNavLink(request()->routeIs('dashboard')) }}">
                    <span class="flex items-center text-xs font-bold uppercase tracking-wider">
                        <i class="fas fa-gauge-high mr-2 text-white" aria-hidden="true"></i>
                        Dashboard
                    </span>
                </a>
                <a href="{{ route('departamentos.index') }}"
                   class="flex w-full items-center gap-2 rounded-lg border-l-4 px-4 py-2.5 text-left shadow-lg transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ $adminNavLink(request()->routeIs('departamentos.*')) }}">
                    <span class="flex items-center text-xs font-bold uppercase tracking-wider">
                        <i class="fas fa-building mr-2 text-white" aria-hidden="true"></i>
                        Departamentos
                    </span>
                </a>
                <a href="{{ route('oficinas.index') }}"
                   class="flex w-full items-center gap-2 rounded-lg border-l-4 px-4 py-2.5 text-left shadow-lg transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ $adminNavLink(request()->routeIs('oficinas.*')) }}">
                    <span class="flex items-center text-xs font-bold uppercase tracking-wider">
                        <i class="fas fa-map-marker-alt mr-2 text-white" aria-hidden="true"></i>
                        Oficinas
                    </span>
                </a>
                <a href="{{ route('users.index') }}"
                   class="flex w-full items-center gap-2 rounded-lg border-l-4 px-4 py-2.5 text-left shadow-lg transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ $adminNavLink(request()->routeIs('users.*')) }}">
                    <span class="flex items-center text-xs font-bold uppercase tracking-wider">
                        <i class="fas fa-users mr-2 text-white" aria-hidden="true"></i>
                        Usuarios
                    </span>
                </a>
                <a href="{{ route('admin.backups.index') }}"
                   class="flex w-full items-center gap-2 rounded-lg border-l-4 px-4 py-2.5 text-left shadow-lg transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 {{ $adminNavLink(request()->routeIs('admin.backups.*')) }}">
                    <span class="flex items-center text-xs font-bold uppercase tracking-wider">
                        <i class="fas fa-database mr-2 text-white" aria-hidden="true"></i>
                        Respaldos
                    </span>
                </a>
            </nav>

            <hr class="my-6 border-blue-400">

            <div class="text-center">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-lg border border-blue-300 bg-transparent px-4 py-2 text-sm text-blue-200 transition-all duration-200 hover:bg-white hover:bg-opacity-10 hover:text-white">
                        <i class="fas fa-sign-out-alt mr-2" aria-hidden="true"></i>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="admin-main">
        <header class="sticky top-0 z-[9999] overflow-visible border-b border-slate-200 bg-white/95 px-4 py-3 shadow-sm backdrop-blur-sm sm:px-6 sm:py-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex min-w-0 flex-1 items-center pr-2 sm:flex-initial">
                    <button type="button" class="mr-3 shrink-0 rounded-lg p-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900 md:hidden" onclick="toggleAdminSidebar()" aria-label="Menú">
                        <i class="fas fa-bars text-lg" aria-hidden="true"></i>
                    </button>
                    <h1 class="min-w-0 truncate text-base font-semibold text-slate-900 sm:text-lg">@yield('title')</h1>
                </div>
                <div class="flex w-full shrink-0 items-center justify-end sm:w-auto">
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" type="button"
                                class="flex max-w-full items-center gap-2 rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-xs font-medium text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 sm:gap-3 sm:px-4 sm:text-sm"
                                :aria-expanded="open">
                            @if(session('selected_role_name'))
                                <span class="inline-flex max-w-[8rem] items-center truncate rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-700 ring-1 ring-slate-200 sm:max-w-[11rem]">
                                    {{ session('selected_role_name') }}
                                </span>
                            @endif
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden max-w-[10rem] truncate font-semibold text-slate-900 sm:inline md:max-w-none">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down shrink-0 text-[10px] text-slate-400 transition-transform" :class="open && 'rotate-180'" aria-hidden="true"></i>
                        </button>
                        <div x-show="open"
                             x-cloak
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 z-[10001] mt-2 w-56 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg ring-1 ring-slate-100">
                            <div class="py-1">
                                <button type="button" class="flex w-full items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50" @click="open = false; openProfileModal()">
                                    <i class="fas fa-user w-4 text-center text-slate-400"></i>
                                    Mi perfil
                                </button>
                                @if(auth()->user()->roles()->wherePivot('estado', 'activo')->count() > 1)
                                    <a href="{{ route('role.change') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50" @click="open = false">
                                        <i class="fas fa-repeat w-4 text-center text-slate-400"></i>
                                        Cambiar rol
                                    </a>
                                @endif
                                <hr class="my-1 border-slate-100">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                                        <i class="fas fa-sign-out-alt w-4 text-center text-slate-400"></i>
                                        Cerrar sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <div class="p-4 sm:p-6">
            @include('components.session-flash')
            @yield('content')
        </div>
    </div>

    @include('components.profile-modal')

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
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

        const modalPerfil = document.getElementById('modalPerfil');
        if (modalPerfil) {
            modalPerfil.addEventListener('click', function (e) {
                if (e.target === this) {
                    closeProfileModal();
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeProfileModal();
            }
        });

        window.dismissAppFlash = function (el) {
            if (!el) return;
            el.style.transition = 'opacity 0.35s ease';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 350);
        };
        document.querySelectorAll('[data-flash-auto-dismiss]').forEach((el) => {
            setTimeout(() => window.dismissAppFlash(el), 5000);
        });
    </script>

    @stack('scripts')
    @yield('scripts')
</body>
</html>
