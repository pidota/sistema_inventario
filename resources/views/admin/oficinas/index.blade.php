@extends('layouts.admin')

@section('title', 'Oficinas')

@section('content')
@php
    $totalOficinas = $oficinas->count();
@endphp

<div class="space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-map-marker-alt mr-1.5 text-slate-500 text-[10px]"></i>
                    Administración
                </div>
                <h1 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Oficinas</h1>
                <p class="mt-1 max-w-2xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Oficinas municipales vinculadas a departamentos, encargados y usuarios.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-building text-[10px] opacity-80"></i>
                    {{ number_format($totalOficinas, 0, ',', '.') }} en total
                </span>
                <a href="{{ route('oficinas.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                    <i class="fas fa-plus text-[10px]"></i>
                    Nueva oficina
                </a>
            </div>
        </div>
    </div>

    {{-- Filtros --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-3 sm:p-4 shadow-sm">
        <form id="oficinasFiltersForm" method="GET" action="{{ route('oficinas.index') }}" class="grid grid-cols-1 gap-3 md:grid-cols-4">
            <div class="md:col-span-2">
                <label for="filter_q" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600">Buscar</label>
                <input
                    id="filter_q"
                    name="q"
                    type="text"
                    value="{{ request('q') }}"
                    placeholder="Código o nombre de oficina"
                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                >
            </div>

            <div>
                <label for="filter_departamento" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600">Departamento</label>
                <select
                    id="filter_departamento"
                    name="departamento_id"
                    class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                >
                    <option value="">Todos</option>
                    @foreach(($filtrosDepartamentos ?? collect()) as $departamento)
                        <option value="{{ $departamento->id }}" @selected((string) request('departamento_id') === (string) $departamento->id)>
                            {{ $departamento->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter_encargado" class="mb-1 block text-[11px] font-semibold uppercase tracking-wide text-slate-600">Encargado</label>
                <div class="flex items-center gap-2">
                    <select
                        id="filter_encargado"
                        name="encargado"
                        class="block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                    >
                        <option value="">Todos</option>
                        <option value="si" @selected(request('encargado') === 'si')>Con encargado</option>
                        <option value="no" @selected(request('encargado') === 'no')>Sin encargado</option>
                    </select>
                    <a href="{{ route('oficinas.index') }}"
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
                        <th class="px-4 py-2.5 text-left font-semibold">Código</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Nombre</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Departamento</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Encargado</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Usuarios</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($oficinas as $oficina)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 font-mono text-xs font-semibold text-slate-800">
                                    {{ $oficina->codigo }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $oficina->nombre }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-800">
                                    {{ $oficina->departamento->nombre ?? 'Sin departamento' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($oficina->encargado)
                                    <div class="flex flex-col gap-1">
                                        <span class="inline-flex w-fit items-center gap-1 rounded-full border border-indigo-200 bg-indigo-50 px-2 py-0.5 text-[11px] font-semibold text-indigo-800">
                                            <i class="fas fa-user text-[10px]"></i>
                                            {{ $oficina->encargado->name }}
                                        </span>
                                        @if($oficina->encargado->oficina_id && (int) $oficina->encargado->oficina_id !== (int) $oficina->id)
                                            <span class="inline-flex w-fit items-center gap-1 text-[10px] font-medium text-amber-700">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                Usuario de otra oficina
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                                        Sin encargado
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold tabular-nums text-emerald-800">
                                    {{ $oficina->users_count ?? 0 }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <a href="{{ route('oficinas.show', $oficina->id) }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 hover:text-slate-900"
                                       title="Ver detalles">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <a href="{{ route('oficinas.edit', $oficina->id) }}"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100"
                                       title="Editar">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>
                                    <button type="button"
                                            class="btn-eliminar-oficina inline-flex h-8 w-8 items-center justify-center rounded-lg border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100"
                                            title="Eliminar"
                                            data-destroy-url="{{ route('oficinas.destroy', $oficina) }}">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center text-slate-500">
                                    <span class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <i class="fas fa-map-marker-alt text-lg"></i>
                                    </span>
                                    <h3 class="text-sm font-semibold text-slate-800">No hay oficinas</h3>
                                    <p class="mt-1 text-xs text-slate-500">Comienza creando tu primera oficina.</p>
                                    <a href="{{ route('oficinas.create') }}"
                                       class="mt-4 inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                                        <i class="fas fa-plus text-[10px]"></i> Nueva oficina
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
                    <p class="mt-1 text-sm text-slate-600">¿Eliminar esta oficina y sus registros asociados?</p>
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
    const filtersForm = document.getElementById('oficinasFiltersForm');
    const searchInput = document.getElementById('filter_q');
    const filterDepartamento = document.getElementById('filter_departamento');
    const filterEncargado = document.getElementById('filter_encargado');
    const modal = document.getElementById('modalEliminar');
    const cancelarBtn = document.getElementById('cancelarEliminar');
    const form = document.getElementById('formEliminar');

    const submitFilters = () => filtersForm?.submit();

    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(submitFilters, 300);
        });
    }

    [filterDepartamento, filterEncargado].forEach((element) => {
        element?.addEventListener('change', submitFilters);
    });

    const openModal = () => modal?.classList.remove('hidden');
    const closeModal = () => modal?.classList.add('hidden');

    document.querySelectorAll('.btn-eliminar-oficina').forEach((button) => {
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
