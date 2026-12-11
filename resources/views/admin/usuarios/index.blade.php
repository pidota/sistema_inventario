@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
@php
    $totalUsuarios = $usuarios->count();
@endphp

<div class="space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-users mr-1.5 text-slate-500 text-[10px]"></i>
                    Administración
                </div>
                <h1 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Usuarios</h1>
                <p class="mt-1 max-w-2xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Cuentas del sistema, roles activos y asignación a departamentos y oficinas.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-user text-[10px] opacity-80"></i>
                    {{ number_format($totalUsuarios, 0, ',', '.') }} en total
                </span>
                <a href="{{ route('users.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                    <i class="fas fa-plus text-[10px]"></i>
                    Nuevo usuario
                </a>
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-3 sm:p-4 shadow-sm">
        <form method="GET" action="{{ route('users.index') }}" id="users-filter-form" class="grid grid-cols-1 gap-3 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <label for="q" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600">Buscar</label>
                <input
                    id="q"
                    name="q"
                    type="text"
                    value="{{ request('q') }}"
                    placeholder="Nombre o RUT"
                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                >
            </div>
            <div class="lg:col-span-2">
                <label for="rol" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600">Rol</label>
                <select id="rol" name="rol" class="js-live-filter block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                    <option value="">Todos</option>
                    @foreach($filtrosRoles as $rol)
                        <option value="{{ $rol->nombre }}" @selected(request('rol') === $rol->nombre)>
                            {{ $rol->etiqueta() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-3">
                <label for="departamento_id" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600">Departamento</label>
                <select id="departamento_id" name="departamento_id" class="js-live-filter block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                    <option value="">Todos</option>
                    @foreach($filtrosDepartamentos as $departamento)
                        <option value="{{ $departamento->id }}" @selected((string) request('departamento_id') === (string) $departamento->id)>
                            {{ $departamento->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-3">
                <label for="tipo_contrato" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600">Contrato</label>
                <div class="flex items-center gap-2">
                    <select id="tipo_contrato" name="tipo_contrato" class="js-live-filter block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                        <option value="">Todos</option>
                        <option value="planta" @selected(request('tipo_contrato') === 'planta')>Planta</option>
                        <option value="contrata" @selected(request('tipo_contrato') === 'contrata')>Contrata</option>
                        <option value="honorarios" @selected(request('tipo_contrato') === 'honorarios')>Honorarios</option>
                        <option value="practica" @selected(request('tipo_contrato') === 'practica')>Práctica</option>
                    </select>
                    <a href="{{ route('users.index') }}"
                       class="inline-flex h-[38px] shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Limpiar
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Tabla --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-3 py-2.5 text-left font-semibold w-12">ID</th>
                        <th class="px-3 py-2.5 text-left font-semibold min-w-[8rem]">Nombre</th>
                        <th class="px-3 py-2.5 text-left font-semibold min-w-[6rem]">RUT</th>
                        <th class="px-3 py-2.5 text-left font-semibold">Contrato</th>
                        <th class="px-3 py-2.5 text-left font-semibold min-w-[7rem]">Roles</th>
                        <th class="px-3 py-2.5 text-left font-semibold min-w-[7rem]">Departamento</th>
                        <th class="px-3 py-2.5 text-left font-semibold min-w-[7rem]">Oficina</th>
                        <th class="px-3 py-2.5 text-right font-semibold w-28">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($usuarios as $usuario)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-3 py-3 align-top tabular-nums text-slate-500">{{ $usuario->id }}</td>
                            <td class="px-3 py-3 align-top font-semibold text-slate-900 break-words">{{ $usuario->name }}</td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-800">
                                    {{ $usuario->rut }}
                                </span>
                            </td>
                            <td class="px-3 py-3 align-top whitespace-nowrap">
                                @switch($usuario->tipo_contrato)
                                    @case('planta')
                                        <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-800">Planta</span>
                                        @break
                                    @case('contrata')
                                        <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-800">Contrata</span>
                                        @break
                                    @case('honorarios')
                                        <span class="inline-flex items-center rounded-full border border-sky-200 bg-sky-50 px-2 py-0.5 text-[11px] font-semibold text-sky-800">Honorarios</span>
                                        @break
                                    @case('practica')
                                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700">Práctica</span>
                                        @break
                                    @default
                                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">{{ $usuario->tipo_contrato ?? '—' }}</span>
                                @endswitch
                            </td>
                            <td class="px-3 py-3 align-top">
                                <div class="flex flex-wrap gap-1">
                                    @if($usuario->roles && $usuario->roles->count() > 0)
                                        @foreach($usuario->roles as $role)
                                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold text-white ring-1 ring-black/5"
                                                  style="background-color: {{ $role->color }};">
                                                {{ $role->etiqueta() }}
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">Sin roles</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-3 py-3 align-top">
                                <span class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-2 py-0.5 text-[11px] font-semibold text-indigo-800">
                                    {{ $usuario->departamento->nombre ?? 'Sin departamento' }}
                                </span>
                            </td>
                            <td class="px-3 py-3 align-top">
                                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-800">
                                    {{ $usuario->oficina->nombre ?? 'Sin oficina' }}
                                </span>
                            </td>
                            <td class="px-3 py-3 align-top text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('users.show', $usuario->id) }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900"
                                       title="Ver detalles">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('users.edit', $usuario->id) }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100"
                                       title="Editar">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>
                                    <button type="button"
                                            class="btn-eliminar-usuario inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100"
                                            title="Eliminar"
                                            data-destroy-url="{{ route('users.destroy', $usuario) }}">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center text-slate-500">
                                    <span class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <i class="fas fa-users text-lg"></i>
                                    </span>
                                    <h3 class="text-sm font-semibold text-slate-800">No hay usuarios</h3>
                                    <p class="mt-1 text-xs text-slate-500">Comienza creando tu primer usuario.</p>
                                    <a href="{{ route('users.create') }}"
                                       class="mt-4 inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                                        <i class="fas fa-plus text-[10px]"></i> Nuevo usuario
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal eliminar --}}
<div id="modalEliminar" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-modal="true" role="dialog">
    <div class="flex min-h-full items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px]" data-dismiss-modal></div>
        <div class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-5 shadow-xl">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-50 text-amber-600 ring-1 ring-amber-200">
                    <i class="fas fa-triangle-exclamation"></i>
                </span>
                <div class="min-w-0">
                    <h3 class="text-base font-semibold text-slate-900">Confirmar eliminación</h3>
                    <p class="mt-1 text-sm text-slate-600">¿Eliminar este usuario del sistema?</p>
                    <p class="mt-1 text-xs text-slate-500">Esta acción no se puede deshacer.</p>
                </div>
            </div>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" id="cancelarEliminar"
                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancelar
                </button>
                <form id="formEliminar" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('users-filter-form');
    const liveSearchInput = document.getElementById('q');
    const liveSelects = document.querySelectorAll('.js-live-filter');
    const modal = document.getElementById('modalEliminar');
    const cancelarBtn = document.getElementById('cancelarEliminar');
    const form = document.getElementById('formEliminar');

    let debounceTimer = null;
    const submitFiltersDebounced = () => {
        if (!filterForm) return;
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => filterForm.submit(), 350);
    };

    liveSearchInput?.addEventListener('input', submitFiltersDebounced);

    liveSelects.forEach((el) => {
        el.addEventListener('change', () => filterForm?.submit());
    });

    const openModal = () => modal?.classList.remove('hidden');
    const closeModal = () => modal?.classList.add('hidden');

    document.querySelectorAll('.btn-eliminar-usuario').forEach((button) => {
        button.addEventListener('click', function () {
            const destroyUrl = this.getAttribute('data-destroy-url');
            if (form && destroyUrl) {
                form.action = destroyUrl;
            }
            openModal();
        });
    });

    cancelarBtn?.addEventListener('click', closeModal);
    modal?.querySelector('[data-dismiss-modal]')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});
</script>
@endsection
