@extends('layouts.inventario')

@push('styles')
<style>
    /* Refuerza visibilidad del botón por encima de estilos globales de enlaces/tablas */
    .inventario-layout .main-content .en-oficinas-btn-accion,
    .inventario-layout .main-content .en-oficinas-btn-accion:visited {
        background-color: #7c3aed !important;
        color: #ffffff !important;
        text-decoration: none !important;
    }
    .inventario-layout .main-content .en-oficinas-btn-accion span,
    .inventario-layout .main-content .en-oficinas-btn-accion svg {
        color: #ffffff !important;
    }
</style>
@endpush

@section('title', 'Productos en oficinas')
@section('page-title', 'Productos en oficinas')
@section('page-description', 'Elige una oficina para ver los bienes asignados, encargado y vencimientos.')

@section('content')
    @php
        /** @var \Illuminate\Support\Collection $filas */
        $totalOficinas = $filas->count();
        $oficinasConBienes = $filas->filter(fn (array $f) => ($f['totales']['activas'] ?? 0) > 0)->count();
        $totalAsignaciones = $filas->sum(fn (array $f) => (int) ($f['totales']['activas'] ?? 0));
        $totalVencidos = $filas->sum(fn (array $f) => (int) ($f['totales']['vencidos'] ?? 0));
    @endphp

    <div class="mb-6 flex justify-end">
        <a href="{{ route('inventario.productos.index') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            <i class="fas fa-arrow-left text-xs"></i>
            Volver a productos
        </a>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Oficinas</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $totalOficinas }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Con bienes asignados</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $oficinasConBienes }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Asignaciones activas</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $totalAsignaciones }}</p>
        </div>
        <div class="rounded-2xl border border-red-100 bg-red-50/60 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-red-700">Vencidos / vigencia vencida</p>
            <p class="mt-1 text-2xl font-bold text-red-900">{{ $totalVencidos }}</p>
        </div>
    </div>

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="relative max-w-md flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 z-10 flex w-10 items-center justify-center text-slate-400" aria-hidden="true">
                <i class="fas fa-search block text-sm leading-none"></i>
            </span>
            <input type="search" id="filtro-oficinas" autocomplete="off" placeholder="Buscar por oficina, departamento o encargado…"
                   class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-3 text-sm leading-normal text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-200">
        </div>
        <p id="oficinas-filtro-contador" class="text-xs font-medium text-slate-500"></p>
    </div>

    @if ($filas->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 p-10 text-center text-slate-600">
            <i class="fas fa-building text-3xl text-slate-400 mb-3"></i>
            <p class="font-medium text-slate-800">No hay oficinas registradas</p>
            <p class="mt-1 text-sm">Crea oficinas y departamentos para comenzar a asignar bienes.</p>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-[960px] w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        <tr>
                            <th class="px-4 py-3 min-w-[180px]">Oficina</th>
                            <th class="px-4 py-3 min-w-[140px] hidden sm:table-cell">Departamento</th>
                            <th class="px-4 py-3 min-w-[200px]">Encargado</th>
                            <th class="px-4 py-3 text-center min-w-[100px]">
                                <span class="inline-flex flex-col items-center gap-0.5 normal-case">
                                    <span>Total bienes</span>
                                    <span class="text-[10px] font-normal text-slate-500 tracking-normal">en custodia</span>
                                </span>
                            </th>
                            <th class="px-4 py-3 text-center min-w-[88px]">
                                <span class="inline-flex flex-col items-center gap-0.5 normal-case">
                                    <span>Vigentes</span>
                                    <span class="text-[10px] font-normal text-slate-500 tracking-normal">sin alerta</span>
                                </span>
                            </th>
                            <th class="px-4 py-3 text-center min-w-[88px]">
                                <span class="inline-flex flex-col items-center gap-0.5 normal-case">
                                    <span>Próx.</span>
                                    <span class="text-[10px] font-normal text-amber-700 tracking-normal">≤ 30 días</span>
                                </span>
                            </th>
                            <th class="px-4 py-3 text-center min-w-[88px]">
                                <span class="inline-flex flex-col items-center gap-0.5 normal-case">
                                    <span>Vencidos</span>
                                    <span class="text-[10px] font-normal text-red-600 tracking-normal">vigencia</span>
                                </span>
                            </th>
                            <th class="px-4 py-3 text-center w-28">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tabla-oficinas-body" class="divide-y divide-slate-100 bg-white">
                        @foreach ($filas as $fila)
                            @php
                                $oficina = $fila['oficina'];
                                $totales = $fila['totales'];
                                $esBodega = (bool) ($fila['es_bodega'] ?? false);
                                $vigentes = (int) ($totales['vigentes'] ?? 0);
                                $urlDetalle = $esBodega
                                    ? route('inventario.productos.en-oficinas.bodega')
                                    : route('inventario.productos.en-oficinas.detalle', $oficina);
                                $buscar = \Illuminate\Support\Str::lower(trim(
                                    ($oficina->codigo ?? '')
                                    . ' ' . ($oficina->nombre ?? '')
                                    . ' ' . ($esBodega ? 'bodega inventario sin oficina' : '')
                                    . ' ' . ($oficina->departamento->nombre ?? '')
                                    . ' ' . ($oficina->encargado->name ?? '')
                                    . ' ' . ($oficina->encargado->email ?? '')
                                    . ' ' . ($oficina->encargado->cargo ?? '')
                                ));
                            @endphp
                            <tr class="fila-oficina hover:bg-slate-50/80 transition-colors {{ $esBodega ? 'bg-amber-50/40' : '' }}" data-buscar="{{ e($buscar) }}">
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-start gap-2">
                                        <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $esBodega ? 'bg-amber-800' : 'bg-slate-900' }} text-white">
                                            <i class="fas {{ $esBodega ? 'fa-warehouse' : 'fa-building' }} text-sm"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <a href="{{ $urlDetalle }}"
                                               class="text-base font-semibold text-violet-800 hover:text-violet-950 hover:underline">
                                                {{ $oficina->nombre }}
                                            </a>
                                            @if($oficina->codigo)
                                                <div class="mt-0.5 font-mono text-[11px] font-semibold text-slate-500">{{ $oficina->codigo }}</div>
                                            @endif
                                            <div class="mt-1 text-xs text-slate-500 sm:hidden">
                                                <i class="fas fa-sitemap mr-1 opacity-70"></i>{{ $esBodega ? 'Sin asignación a oficina' : ($oficina->departamento->nombre ?? 'Sin departamento') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-top text-slate-800 hidden sm:table-cell">
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-slate-800">
                                        <i class="fas {{ $esBodega ? 'fa-box' : 'fa-folder-tree' }} text-slate-500"></i>
                                        {{ $esBodega ? 'Sin asignación a oficina' : ($oficina->departamento->nombre ?? '—') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    @if ($esBodega)
                                        <span class="inline-flex items-center gap-2 rounded-lg border border-amber-200 bg-amber-50 px-2 py-2 text-xs font-medium text-amber-900">
                                            <i class="fas fa-warehouse"></i>
                                            Custodia municipal en bodega
                                        </span>
                                    @elseif ($oficina->encargado)
                                        <div class="flex items-start gap-2">
                                            <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-700">
                                                <i class="fas fa-user-tie text-xs"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <div class="font-semibold text-slate-900">{{ $oficina->encargado->name }}</div>
                                                @if ($oficina->encargado->cargo)
                                                    <div class="mt-0.5 text-xs text-slate-600">{{ $oficina->encargado->cargo }}</div>
                                                @endif
                                                @if ($oficina->encargado->email)
                                                    <div class="mt-1 truncate max-w-[220px] text-xs text-slate-500" title="{{ $oficina->encargado->email }}">
                                                        <i class="fas fa-envelope mr-1 text-slate-400"></i>{{ $oficina->encargado->email }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-lg border border-dashed border-slate-200 bg-slate-50 px-2 py-2 text-xs italic text-slate-500">
                                            <i class="fas fa-user-slash"></i>
                                            Sin encargado
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center align-middle">
                                    <span class="inline-flex min-h-[2.5rem] min-w-[2.5rem] flex-col items-center justify-center rounded-xl bg-slate-900 px-3 py-1.5 text-lg font-bold text-white shadow-sm" title="Asignaciones activas en esta oficina">
                                        {{ $totales['activas'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center align-middle">
                                    @if ($vigentes > 0)
                                        <span class="inline-flex min-w-[2rem] flex-col items-center justify-center rounded-lg bg-emerald-100 px-2 py-1 text-sm font-bold text-emerald-900 ring-1 ring-emerald-200">
                                            {{ $vigentes }}
                                        </span>
                                    @else
                                        <span class="text-sm text-slate-400">0</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center align-middle">
                                    @if ($totales['proximos_30'] > 0)
                                        <span class="inline-flex min-w-[2rem] items-center justify-center rounded-lg bg-amber-100 px-2 py-1 text-sm font-bold text-amber-900 ring-1 ring-amber-200">
                                            {{ $totales['proximos_30'] }}
                                        </span>
                                    @else
                                        <span class="text-sm text-slate-400">0</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center align-middle">
                                    @if ($totales['vencidos'] > 0)
                                        <span class="inline-flex min-w-[2rem] items-center justify-center rounded-lg bg-red-100 px-2 py-1 text-sm font-bold text-red-800 ring-1 ring-red-200">
                                            {{ $totales['vencidos'] }}
                                        </span>
                                    @else
                                        <span class="text-sm text-slate-400">0</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center align-middle whitespace-nowrap">
                                    <a href="{{ $urlDetalle }}"
                                       class="en-oficinas-btn-accion inline-flex items-center justify-center gap-2 rounded-lg px-3 py-2 text-xs font-bold shadow-sm no-underline transition-opacity hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-violet-400 focus:ring-offset-1"
                                       style="background-color:#7c3aed;color:#ffffff;"
                                       title="{{ $esBodega ? 'Ver bienes en bodega e imprimir etiquetas QR' : 'Ver listado de bienes en esta oficina' }}">
                                        <svg class="h-4 w-4 shrink-0 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h16v2H4v-2z"/>
                                        </svg>
                                        <span class="text-white">Ver bienes</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div id="oficinas-empty-filtro" class="hidden border-t border-slate-100 px-4 py-6 text-center text-sm text-slate-500">
                Ninguna oficina coincide con la búsqueda.
            </div>
            <div class="border-t border-slate-100 bg-slate-50/80 px-4 py-3 text-xs leading-relaxed text-slate-600">
                <strong class="text-slate-800">Total bienes:</strong> unidades con asignación <strong>activa</strong> a la oficina.
                <strong class="text-slate-800 ml-2">Vigentes:</strong> sin vencimiento vencido ni en ventana de alerta (30 días).
                <strong class="text-slate-800 ml-2">Próx. / Vencidos:</strong> según la fecha de vencimiento del bien (producto).
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('filtro-oficinas');
    const tbody = document.getElementById('tabla-oficinas-body');
    const empty = document.getElementById('oficinas-empty-filtro');
    const contador = document.getElementById('oficinas-filtro-contador');
    if (!input || !tbody) return;

    function aplicarFiltro() {
        const q = (input.value || '').trim().toLowerCase();
        const filas = tbody.querySelectorAll('tr.fila-oficina');
        let visibles = 0;
        filas.forEach(function (tr) {
            const hay = !q || (tr.getAttribute('data-buscar') || '').includes(q);
            tr.classList.toggle('hidden', !hay);
            if (hay) visibles++;
        });
        if (empty) {
            empty.classList.toggle('hidden', visibles !== 0 || filas.length === 0);
        }
        if (contador) {
            contador.textContent = filas.length
                ? 'Mostrando ' + visibles + ' de ' + filas.length + ' oficinas'
                : '';
        }
    }

    input.addEventListener('input', aplicarFiltro);
    aplicarFiltro();
});
</script>
@endpush
