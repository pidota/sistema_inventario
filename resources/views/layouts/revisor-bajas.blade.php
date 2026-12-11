<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Solicitudes de baja') - Sistema de Inventario</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body.revisor-bajas-layout { overflow-x: hidden; }
        .revisor-bajas-main {
            margin-left: 16rem;
            width: calc(100% - 16rem);
            min-height: 100vh;
            background-color: #f8fafc;
        }
        @media (max-width: 768px) {
            .revisor-bajas-main {
                margin-left: 0;
                width: 100%;
            }
            #sidebar-revisor {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            #sidebar-revisor.show {
                transform: translateX(0);
            }
        }
        #sidebar-revisor::-webkit-scrollbar { width: 6px; }
        #sidebar-revisor::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.1); }
        #sidebar-revisor::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.3); border-radius: 3px; }
        #sidebar-revisor::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.5); }
    </style>
    @stack('styles')
</head>
<body class="revisor-bajas-layout bg-slate-50">
    <div class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col overflow-y-auto overflow-x-hidden bg-gradient-to-br from-blue-600 to-indigo-700 shadow-2xl" id="sidebar-revisor">
        <div class="px-4 py-6 sm:px-6">
            <div class="text-center mb-6">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-lg bg-white bg-opacity-20">
                    <i class="fas fa-boxes text-xl text-white" aria-hidden="true"></i>
                </div>
                <h2 class="text-lg font-bold text-white">@yield('revisor-brand-title', 'Panel')</h2>
                @hasSection('revisor-brand-subtitle')
                    <p class="mt-1 text-sm text-blue-200 text-opacity-90 leading-snug">@yield('revisor-brand-subtitle')</p>
                @else
                    <p class="mt-1 text-sm text-blue-200 text-opacity-80">Sistema de Inventario</p>
                @endif
            </div>
            <nav class="space-y-2">
                @yield('revisor-sidebar-nav')
            </nav>
        </div>
        <div class="mt-auto px-4 pb-6 sm:px-6">
            <hr class="border-blue-400 mb-6">
            <form method="POST" action="{{ route('logout') }}" class="block">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center rounded-lg border border-blue-300 bg-transparent px-4 py-2 text-sm text-blue-200 transition-all duration-200 hover:bg-white hover:bg-opacity-10 hover:text-white">
                    <i class="fas fa-sign-out-alt mr-2" aria-hidden="true"></i>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>

    <div class="revisor-bajas-main">
        <header class="sticky top-0 z-[9999] overflow-visible border-b border-slate-200 bg-white/95 px-4 py-3 shadow-sm backdrop-blur-sm sm:px-6 sm:py-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex min-w-0 flex-1 items-center pr-2 sm:flex-initial">
                    <button type="button" class="mr-3 shrink-0 rounded-lg p-1.5 text-slate-600 hover:bg-slate-100 hover:text-slate-900 md:hidden" onclick="toggleSidebarRevisor()" aria-label="Menú">
                        <i class="fas fa-bars text-lg" aria-hidden="true"></i>
                    </button>
                    <h1 class="min-w-0 truncate text-base font-semibold text-slate-900 sm:text-lg">@yield('page-heading', 'Panel')</h1>
                </div>
                <div class="flex w-full shrink-0 items-center justify-end sm:w-auto">
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" type="button"
                                class="flex max-w-full items-center gap-2 rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-xs font-medium text-slate-700 shadow-sm hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400 sm:gap-3 sm:px-4 sm:text-sm"
                                :aria-expanded="open">
                            <span class="inline-flex max-w-[8rem] items-center truncate rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-700 ring-1 ring-slate-200 sm:max-w-[11rem]">
                                {{ session('selected_role_name', 'Revisor') }}
                            </span>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-900 text-xs font-bold text-white">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden max-w-[10rem] truncate font-semibold text-slate-900 sm:inline md:max-w-none">{{ Auth::user()->name }}</span>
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
    @stack('modals')

    <script>
        function toggleSidebarRevisor() {
            const sidebar = document.getElementById('sidebar-revisor');
            if (sidebar) sidebar.classList.toggle('show');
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
    @stack('scripts')
</body>
</html>
