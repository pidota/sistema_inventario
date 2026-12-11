@extends('layouts.inventario')

@section('title', 'Vida Útil de Productos')
@section('page-title', 'Vida Útil de Productos')
@section('page-description', 'Listado por fecha de fin de vida útil y extensión de vencimientos cuando corresponda')

@push('styles')
    <style>
        .vida-util-page .vida-util-table-scroll {
            isolation: isolate;
            max-height: min(78vh, 56rem);
            overflow: auto;
            scrollbar-width: thin;
            scrollbar-color: rgb(148 163 184 / 0.7) transparent;
        }
        .vida-util-page .vida-util-table-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        .vida-util-page .vida-util-table-scroll::-webkit-scrollbar-thumb {
            background-color: rgb(148 163 184 / 0.55);
            border-radius: 9999px;
        }
        .vida-util-page table.vida-util-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: linear-gradient(to bottom, rgb(248 250 252), rgb(241 245 249));
            box-shadow: 0 1px 0 0 rgb(226 232 240);
        }
        .vida-util-page table.vida-util-table {
            border-collapse: separate;
            border-spacing: 0;
        }
        .vida-util-page table.vida-util-table tbody td {
            border-bottom: 1px solid rgb(241 245 249);
        }
        .vida-util-page table.vida-util-table tbody tr:last-child td {
            border-bottom: none;
        }
        .vida-util-page table.vida-util-table tbody tr {
            transition: background-color 160ms ease;
        }
        .vida-util-page table.vida-util-table tbody tr:hover {
            background-color: rgb(238 242 255 / 0.45) !important;
        }
    </style>
@endpush

@section('content')
<div class="vida-util-page w-full max-w-none space-y-8 pb-10" x-data="{ busqueda: '', banda: 'todos' }">
    {{-- Cabecera --}}
    <div class="relative overflow-hidden rounded-3xl border border-indigo-100 bg-gradient-to-br from-indigo-50/90 via-white to-slate-50 shadow-sm">
        <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-indigo-200/25 blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="relative px-6 py-8 sm:px-8 sm:py-9 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <div class="space-y-3 max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-3 py-1 text-xs font-bold uppercase tracking-wider text-indigo-800 ring-1 ring-indigo-200/60 shadow-sm">
                    <i class="fas fa-hourglass-half text-indigo-600"></i>
                    Seguimiento de vida útil
                </span>
                <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">Vida útil de productos</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('inventario.productos.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-semibold border border-indigo-600 shadow-sm hover:bg-indigo-700 hover:border-indigo-700 transition-all">
                    <i class="fas fa-arrow-left"></i>
                    Volver a gestión
                </a>
            </div>
        </div>
    </div>

    @if($productosVidaUtil->count() > 0)
        @php
            $vuTotal = $productosVidaUtil->count();
            $vuN1 = $productosVidaUtil->filter(fn (\App\Models\Producto $p) => $p->bandaVidaUtilReporte() === 'vencido')->count();
            $vuN2 = $productosVidaUtil->filter(fn (\App\Models\Producto $p) => $p->bandaVidaUtilReporte() === 'por_vencer')->count();
            $vuN3 = $productosVidaUtil->filter(fn (\App\Models\Producto $p) => $p->bandaVidaUtilReporte() === 'normal')->count();
            $hayRevision = $productosVidaUtil->contains(fn (\App\Models\Producto $p) => $p->puedeRevisionExtender());
            $diasPorVencer = (int) config('vida_util.dias_por_vencer_reporte', 365);
        @endphp

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm ring-1 ring-slate-100">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">En seguimiento</p>
                <p class="mt-1 text-2xl font-bold tabular-nums text-slate-900">{{ $vuTotal }}</p>
                <p class="mt-0.5 text-xs text-slate-500">Unidades en la tabla</p>
            </div>
            <div class="rounded-2xl border border-rose-100 bg-rose-50/40 p-4 shadow-sm ring-1 ring-rose-100/80">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-rose-800">Vencidos</p>
                <p class="mt-1 text-2xl font-bold tabular-nums text-rose-900">{{ $vuN1 }}</p>
                <p class="mt-0.5 text-xs text-rose-800/80">Fin ya pasado</p>
            </div>
            <div class="rounded-2xl border border-amber-100 bg-amber-50/40 p-4 shadow-sm ring-1 ring-amber-100/80">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-amber-900">Por vencer</p>
                <p class="mt-1 text-2xl font-bold tabular-nums text-amber-950">{{ $vuN2 }}</p>
                <p class="mt-0.5 text-xs text-amber-900/80">0 a {{ $diasPorVencer }} días</p>
            </div>
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/40 p-4 shadow-sm ring-1 ring-emerald-100/80">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-emerald-900">Normal</p>
                <p class="mt-1 text-2xl font-bold tabular-nums text-emerald-950">{{ $vuN3 }}</p>
                <p class="mt-0.5 text-xs text-emerald-900/80">&gt; 365 días</p>
            </div>
        </div>

        @if($hayRevision)
            <section class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm ring-1 ring-slate-100/80" aria-labelledby="vu-extender-lote-titulo"
                     title="Marque filas en la tabla. Solo unidades con vencimiento del bien vencido (disponible o asignado). La nueva fecha aplica a los seleccionados.">
                <form id="vu-revision-lote-form" class="flex flex-nowrap items-end gap-3 overflow-x-auto border-b border-slate-100/90 bg-gradient-to-b from-white via-slate-50/40 to-slate-50/70 px-3 py-3.5 sm:gap-4 sm:px-5" onsubmit="return false;">
                    @csrf
                    <div class="flex shrink-0 items-center gap-3 border-r border-slate-200 pr-4 sm:pr-5">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/25 ring-1 ring-indigo-500/30">
                            <i class="fas fa-calendar-plus text-[15px]" aria-hidden="true"></i>
                        </div>
                        <h3 id="vu-extender-lote-titulo" class="max-w-[11rem] whitespace-normal text-left text-sm font-semibold leading-snug tracking-tight text-slate-800 sm:max-w-none sm:whitespace-nowrap">
                            Extender vencimiento en lote
                        </h3>
                    </div>
                    <div class="flex min-w-0 flex-1 flex-nowrap items-end gap-3 sm:gap-4">
                        <div class="flex w-[10rem] shrink-0 flex-col gap-1 sm:w-[10.5rem]">
                            <label for="vu-nueva-fecha-masiva" class="pl-0.5 text-[11px] font-semibold uppercase tracking-wide text-slate-600">Nueva fecha</label>
                            <input type="date" id="vu-nueva-fecha-masiva" lang="es"
                                   title="Debe ser hoy o una fecha posterior"
                                   class="h-9 w-full rounded-lg border border-slate-300/90 bg-white px-2 text-sm text-slate-900 shadow-sm transition-colors focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        </div>
                        <div class="flex w-[9.5rem] shrink-0 flex-col gap-1 sm:w-[10rem]">
                            <label for="vu-estado-fisico-masivo" class="pl-0.5 text-[11px] font-semibold uppercase tracking-wide text-slate-600">Estado fís.</label>
                            <select id="vu-estado-fisico-masivo" title="Opcional: todas las filas seleccionadas"
                                    class="h-9 w-full rounded-lg border border-slate-300/90 bg-white px-2 text-sm text-slate-900 shadow-sm transition-colors focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="">Sin cambiar</option>
                                <option value="bueno">Bueno</option>
                                <option value="regular">Regular</option>
                                <option value="malo">Malo</option>
                            </select>
                        </div>
                        <div class="flex min-w-0 flex-1 flex-col gap-1 sm:min-w-[12rem]">
                            <label for="vu-observaciones-masivas" class="pl-0.5 text-[11px] font-semibold uppercase tracking-wide text-slate-600">Observaciones <span class="font-medium normal-case text-slate-400">(opc.)</span></label>
                            <input type="text" id="vu-observaciones-masivas" maxlength="500" autocomplete="off" placeholder="Motivo breve…"
                                   class="h-9 w-full min-w-0 rounded-lg border border-slate-300/90 bg-white px-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 transition-colors focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        </div>
                    </div>
                    <button type="button" id="vu-aplicar-extender-masivo"
                            class="inline-flex h-9 shrink-0 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 text-xs font-semibold text-white shadow-md shadow-indigo-600/20 ring-1 ring-indigo-500/30 transition hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-600/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2">
                        <i class="fas fa-check text-[12px]" aria-hidden="true"></i>
                        Aplicar
                    </button>
                </form>
            </section>
        @endif

        <div class="rounded-3xl border border-slate-200/90 bg-white shadow-md shadow-slate-200/40 ring-1 ring-slate-100 overflow-hidden">
            <div class="border-b border-slate-100 bg-slate-50/80 px-6 py-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-100 text-indigo-800">
                        <i class="fas fa-table-list"></i>
                    </div>
                    <h2 class="text-base font-semibold text-slate-900">Vida útil de productos</h2>
                </div>
                <span class="inline-flex items-center rounded-full bg-white px-3 py-1 text-xs font-bold text-slate-700 ring-1 ring-slate-200">
                    {{ $vuTotal }} filas
                </span>
            </div>
            <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-6">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between lg:gap-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Situación</span>
                        <button type="button" @click="banda = 'todos'"
                                :class="banda === 'todos' ? 'bg-slate-900 text-white border-slate-900 ring-2 ring-indigo-300 ring-offset-1' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                                class="rounded-full border px-3 py-1.5 text-xs font-semibold transition-colors">
                            Todos <span class="tabular-nums opacity-80">({{ $vuTotal }})</span>
                        </button>
                        <button type="button" @click="banda = 'vencido'"
                                :class="banda === 'vencido' ? 'bg-rose-600 text-white border-rose-600 ring-2 ring-rose-300 ring-offset-1' : 'bg-white text-rose-800 border-rose-200 hover:bg-rose-50'"
                                class="rounded-full border px-3 py-1.5 text-xs font-semibold transition-colors">
                            Vencidos <span class="tabular-nums opacity-80">({{ $vuN1 }})</span>
                        </button>
                        <button type="button" @click="banda = 'por_vencer'"
                                :class="banda === 'por_vencer' ? 'bg-amber-600 text-white border-amber-600 ring-2 ring-amber-300 ring-offset-1' : 'bg-white text-amber-900 border-amber-200 hover:bg-amber-50'"
                                class="rounded-full border px-3 py-1.5 text-xs font-semibold transition-colors">
                            Por vencer <span class="tabular-nums opacity-80">({{ $vuN2 }})</span>
                        </button>
                        <button type="button" @click="banda = 'normal'"
                                :class="banda === 'normal' ? 'bg-emerald-600 text-white border-emerald-600 ring-2 ring-emerald-300 ring-offset-1' : 'bg-white text-emerald-900 border-emerald-200 hover:bg-emerald-50'"
                                class="rounded-full border px-3 py-1.5 text-xs font-semibold transition-colors">
                            Normal <span class="tabular-nums opacity-80">({{ $vuN3 }})</span>
                        </button>
                    </div>
                    <div class="relative min-w-0 flex-1 lg:max-w-md">
                        <label for="vu-busqueda" class="sr-only">Buscar en la tabla</label>
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400" aria-hidden="true">
                            <i class="fas fa-magnifying-glass text-sm"></i>
                        </span>
                        <input id="vu-busqueda" type="search" x-model="busqueda" autocomplete="off"
                               placeholder="Buscar nombre, código, categoría, situación…"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                </div>
            </div>
            <div class="vida-util-table-scroll border-b border-slate-100">
                <table class="vida-util-table min-w-full text-sm">
                    @include('inventario.productos.partials.vida-util-thead', ['hayRevision' => $hayRevision])
                    <tbody>
                        @foreach($productosVidaUtil as $producto)
                            @include('inventario.productos.partials.vida-util-fila', ['producto' => $producto])
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @include('inventario.productos.partials.vida-util-revision', ['hayRevision' => $hayRevision])
    @else
        <div class="rounded-3xl border border-slate-200 bg-white px-8 py-12 text-center shadow-sm">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 ring-1 ring-slate-200">
                <i class="fas fa-hourglass-end text-2xl" aria-hidden="true"></i>
            </div>
            <h3 class="text-lg font-semibold text-slate-800">No hay productos con vida útil estimable</h3>
            <p class="mx-auto mt-2 max-w-xl text-sm text-slate-600 leading-relaxed">
                Se necesita fecha de vencimiento del bien, o bien fecha de adquisición y vida útil en la categoría (o en el producto). Los intangibles usan la fecha de vencimiento de la licencia.
            </p>
        </div>
    @endif
</div>
@endsection
