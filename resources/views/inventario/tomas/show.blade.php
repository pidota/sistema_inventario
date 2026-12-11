@extends('layouts.inventario')

@section('title', 'Toma '.$toma->codigo_periodo)
@section('page-title', 'Toma de inventario')
@section('page-description', 'Snapshot de oficinas y asignaciones para revisión semestral.')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Periodo {{ $toma->codigo_periodo }}</h2>
            <p class="mt-1 text-sm text-slate-600">
                {{ $toma->fecha_inicio?->format('d/m/Y') }} - {{ $toma->fecha_cierre_programada?->format('d/m/Y') }}
                · Estado: {{ str_replace('_', ' ', $toma->estado) }}
                @if($toma->fecha_cierre_real)
                    · Cierre real: {{ $toma->fecha_cierre_real->format('d/m/Y') }}
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('inventario.tomas.pdf', $toma) }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                <i class="fas fa-file-pdf text-xs"></i>
                Descargar PDF
            </a>
            @if($toma->estado !== 'cerrada')
                <form method="POST" action="{{ route('inventario.tomas.close', $toma) }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                        <i class="fas fa-check-circle text-xs"></i>
                        Cerrar toma
                    </button>
                </form>
            @else
                <span class="inline-flex items-center gap-2 rounded-lg bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-800">
                    <i class="fas fa-lock text-xs"></i>
                    Toma cerrada
                </span>
            @endif
            <a href="{{ route('inventario.tomas.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                <i class="fas fa-arrow-left text-xs"></i>
                Volver
            </a>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h3 class="text-sm font-semibold text-slate-900">Resumen inicial del snapshot</h3>
        <p class="mt-1 text-xs text-slate-500">
            Creador: {{ $toma->creador->name ?? '—' }} · Oficinas incluidas: {{ $toma->oficinas->count() }}
        </p>
        @if($toma->observaciones)
            <p class="mt-3 rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-700">{{ $toma->observaciones }}</p>
        @endif
    </div>

    <div class="grid gap-3" style="grid-template-columns: repeat(6, minmax(0, 1fr));">
        <div class="rounded-xl border border-amber-100 bg-amber-50/80 p-3 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-amber-700">Pendientes</p>
            <p class="mt-1 text-xl font-bold text-amber-900">{{ $totalesGlobales['pendiente'] }}</p>
        </div>
        <div class="rounded-xl border border-emerald-100 bg-emerald-50/80 p-3 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-emerald-700">OK</p>
            <p class="mt-1 text-xl font-bold text-emerald-900">{{ $totalesGlobales['ok'] }}</p>
        </div>
        <div class="rounded-xl border border-sky-100 bg-sky-50/80 p-3 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-sky-700">Requiere ajuste</p>
            <p class="mt-1 text-xl font-bold text-sky-900">{{ $totalesGlobales['requiere_ajuste'] }}</p>
        </div>
        <div class="rounded-xl border border-red-100 bg-red-50/80 p-3 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-red-700">Mal estado</p>
            <p class="mt-1 text-xl font-bold text-red-900">{{ $totalesGlobales['mal_estado'] }}</p>
        </div>
        <div class="rounded-xl border border-rose-100 bg-rose-50/80 p-3 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-rose-700">No encontrado</p>
            <p class="mt-1 text-xl font-bold text-rose-900">{{ $totalesGlobales['no_encontrado'] }}</p>
        </div>
        <div class="rounded-xl border border-violet-100 bg-violet-50/80 p-3 shadow-sm">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-violet-700">Sobrante</p>
            <p class="mt-1 text-xl font-bold text-violet-900">{{ $totalesGlobales['sobrante_no_registrado'] }}</p>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-3">
            <h3 class="text-sm font-semibold text-slate-900">Oficinas y estado de revisión</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Oficina</th>
                        <th class="px-4 py-3 text-left">Departamento</th>
                        <th class="px-4 py-3 text-left">Estado oficina</th>
                        <th class="px-4 py-3 text-left">Items snapshot</th>
                        <th class="px-4 py-3 text-left">Pendientes</th>
                        <th class="px-4 py-3 text-left">Con resultado</th>
                        <th class="px-4 py-3 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($toma->oficinas as $fila)
                        @php
                            $resumen = $fila->detalles_resumen;
                            $pendientes = (int) ($resumen['pendiente'] ?? 0);
                            $total = (int) collect($resumen)->sum();
                        @endphp
                        <tr class="{{ $fila->estado === 'cerrada' ? 'bg-emerald-50/80' : '' }}">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $fila->oficina->nombre ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $fila->oficina->departamento->nombre ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $fila->estado === 'cerrada' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                    {{ str_replace('_', ' ', $fila->estado) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $total }}</td>
                            <td class="px-4 py-3 text-amber-700 font-semibold">{{ $pendientes }}</td>
                            <td class="px-4 py-3 text-emerald-700 font-semibold">{{ max(0, $total - $pendientes) }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('inventario.tomas.oficinas.show', [$toma, $fila]) }}"
                                   class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    <i class="fas fa-list-check"></i>
                                    Revisar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">No se encontraron oficinas para este periodo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
