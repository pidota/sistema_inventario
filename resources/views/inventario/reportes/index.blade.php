@extends('layouts.inventario')



@section('title', 'Reportes')

@section('page-title', 'Reportes')

@section('page-description', 'Panorama patrimonial y consultas del inventario municipal')



@section('content')

@php

    $tabActiva = $tab ?? 'consulta';

    $totales = $panorama['totales'] ?? [];

    $enOficinas = (int) ($totales['en_oficinas'] ?? 0);

    $enBodega = (int) ($totales['en_bodega'] ?? 0);

    $totalUnidades = (int) ($totales['unidades'] ?? 0);

    $pctOficinas = $totalUnidades > 0 ? round(($enOficinas / $totalUnidades) * 100) : 0;

    $pctBodega = $totalUnidades > 0 ? round(($enBodega / $totalUnidades) * 100) : 0;

@endphp



<div class="mb-6 overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950 px-6 py-6 text-white shadow-lg">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

        <div>

            <p class="text-[10px] font-semibold uppercase tracking-[0.35em] text-slate-400">Inventario municipal</p>

            <h1 class="mt-1 text-2xl font-bold tracking-tight">Reportes</h1>

            <p class="mt-2 max-w-2xl text-sm text-slate-300">

                Consulta el estado del patrimonio y filtra el inventario por producto, oficina, fechas o factura.

            </p>

        </div>

    </div>

</div>



@include('inventario.reportes.partials.tabs-nav')



@if($tabActiva === 'graficos')

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-label="Gráficos del inventario">

        @include('inventario.reportes.partials.tab-graficos')

    </section>

@else

    {{-- Resumen general --}}

    <section class="mb-6" aria-label="Resumen del inventario">

        <div class="mb-3 flex items-center gap-2">

            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-900 text-white text-xs">

                <i class="fas fa-chart-pie"></i>

            </span>

            <div>

                <h2 class="text-sm font-bold text-slate-900">Resumen del inventario</h2>

                <p class="text-xs text-slate-500">Vista rápida de cuánto hay y dónde está</p>

            </div>

        </div>



        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">

                <div class="flex items-start justify-between gap-2">

                    <div>

                        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Unidades activas</p>

                        <p class="mt-1 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($totalUnidades) }}</p>

                    </div>

                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">

                        <i class="fas fa-cubes"></i>

                    </span>

                </div>

                <p class="mt-2 text-[11px] leading-snug text-slate-500">Bienes vigentes en el sistema (sin bajas ni donaciones).</p>

            </div>



            <div class="rounded-xl border border-blue-200 bg-gradient-to-br from-blue-50 to-white p-4 shadow-sm">

                <div class="flex items-start justify-between gap-2">

                    <div>

                        <p class="text-[10px] font-bold uppercase tracking-wide text-blue-700">En oficinas</p>

                        <p class="mt-1 text-3xl font-bold tabular-nums text-blue-900">{{ number_format($enOficinas) }}</p>

                    </div>

                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-100 text-blue-700">

                        <i class="fas fa-building"></i>

                    </span>

                </div>

                <div class="mt-3">

                    <div class="mb-1 flex justify-between text-[10px] font-medium text-blue-800">

                        <span>Del total activo</span><span>{{ $pctOficinas }}%</span>

                    </div>

                    <div class="h-1.5 overflow-hidden rounded-full bg-blue-100">

                        <div class="h-full rounded-full bg-blue-500" style="width: {{ $pctOficinas }}%"></div>

                    </div>

                </div>

            </div>



            <div class="rounded-xl border border-amber-200 bg-gradient-to-br from-amber-50 to-white p-4 shadow-sm">

                <div class="flex items-start justify-between gap-2">

                    <div>

                        <p class="text-[10px] font-bold uppercase tracking-wide text-amber-800">En bodega</p>

                        <p class="mt-1 text-3xl font-bold tabular-nums text-amber-900">{{ number_format($enBodega) }}</p>

                    </div>

                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-100 text-amber-800">

                        <i class="fas fa-warehouse"></i>

                    </span>

                </div>

                <div class="mt-3">

                    <div class="mb-1 flex justify-between text-[10px] font-medium text-amber-900">

                        <span>Sin asignar a oficina</span><span>{{ $pctBodega }}%</span>

                    </div>

                    <div class="h-1.5 overflow-hidden rounded-full bg-amber-100">

                        <div class="h-full rounded-full bg-amber-500" style="width: {{ $pctBodega }}%"></div>

                    </div>

                </div>

            </div>



            <div class="rounded-xl border border-violet-200 bg-gradient-to-br from-violet-50 to-white p-4 shadow-sm">

                <div class="flex items-start justify-between gap-2">

                    <div>

                        <p class="text-[10px] font-bold uppercase tracking-wide text-violet-700">Tipos en catálogo</p>

                        <p class="mt-1 text-3xl font-bold tabular-nums text-violet-900">{{ number_format($totales['tipos_catalogo'] ?? 0) }}</p>

                    </div>

                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-100 text-violet-700">

                        <i class="fas fa-tags"></i>

                    </span>

                </div>

                <p class="mt-2 text-[11px] leading-snug text-violet-700/80">Modelos distintos (por código o licencia), no unidades físicas.</p>

            </div>

        </div>

    </section>



    @if(($panorama['por_departamento'] ?? collect())->isNotEmpty())

        @php $totalUnidadesBarras = max(1, (int) ($totales['unidades'] ?? 0)); @endphp

        <section class="mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm" aria-label="Distribución por departamento">

            <div class="mb-3 flex items-center gap-2">

                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-slate-600 text-xs">

                    <i class="fas fa-sitemap"></i>

                </span>

                <div>

                    <h2 class="text-sm font-bold text-slate-900">Unidades asignadas por departamento</h2>

                    <p class="text-xs text-slate-500">Solo bienes en oficinas · barra = % del inventario activo total ({{ number_format($totalUnidades) }} u.)</p>

                </div>

            </div>

            <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">

                @foreach($panorama['por_departamento'] as $depto)

                    @php $ancho = min(100, round(((int) $depto['cantidad'] / $totalUnidadesBarras) * 100)); @endphp

                    <div class="rounded-lg border border-slate-100 bg-slate-50/80 px-3 py-2">

                        <div class="mb-1 flex items-center justify-between gap-2 text-xs">

                            <span class="truncate font-medium text-slate-800" title="{{ $depto['nombre'] }}">{{ $depto['nombre'] }}</span>

                            <span class="shrink-0 font-bold tabular-nums text-slate-900">{{ $depto['cantidad'] }} <span class="font-medium text-slate-500">({{ $ancho }}%)</span></span>

                        </div>

                        <div class="h-1 overflow-hidden rounded-full bg-slate-200">

                            <div class="h-full rounded-full bg-indigo-500" style="width: {{ $ancho }}%"></div>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

    @endif



    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-label="Consulta por producto">

        @include('inventario.reportes.partials.tab-producto')

    </section>

@endif

@endsection



@if($tabActiva === 'consulta')

    @push('styles')

        @include('inventario.reportes.partials.select2-folio-factura-styles')

    @endpush



    @push('scripts')

        @include('inventario.reportes.partials.select2-folio-factura-scripts')

    @endpush



    @push('scripts')

    <script>

    (function () {

        const catalogo = document.getElementById('catalogo_producto');

        const tipo = document.getElementById('tipo');

        const identificador = document.getElementById('identificador');

        const depto = document.getElementById('departamento_id');

        const oficina = document.getElementById('oficina_id');

        const urlOficinas = @json(url('/inventario/oficinas-por-departamento'));



        if (catalogo) {

            catalogo.addEventListener('change', function () {

                const p = (this.value || '').split('|');

                if (tipo) tipo.value = p[0] || '';

                if (identificador) identificador.value = p[1] || '';

            });

        }



        if (depto && oficina) {

            depto.addEventListener('change', async function () {

                oficina.innerHTML = '<option value="">Todas las oficinas</option>';

                if (!this.value) return;

                try {

                    const res = await fetch(urlOficinas + '/' + this.value);

                    const list = await res.json();

                    list.forEach(function (o) {

                        const opt = document.createElement('option');

                        opt.value = o.id;

                        opt.textContent = o.nombre;

                        oficina.appendChild(opt);

                    });

                } catch (e) { console.error(e); }

            });

        }

    })();

    </script>

    @endpush

@endif

@if($tabActiva === 'graficos')
    @push('styles')
    <style>
        .chart-box { position: relative; width: 100%; min-height: 14rem; }
        .chart-box canvas { display: block; width: 100% !important; max-width: 100%; }
    </style>
    @endpush

    @push('scripts')
        @include('inventario.reportes.partials.tab-graficos-scripts')
    @endpush
@endif


