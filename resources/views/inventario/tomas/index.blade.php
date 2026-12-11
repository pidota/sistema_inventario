@extends('layouts.inventario')

@section('title', 'Toma de inventario')
@section('page-title', 'Toma de inventario semestral')
@section('page-description', 'Crea y administra periodos de toma con snapshot por producto_oficina.')

@section('content')
<div class="space-y-6">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-base font-semibold text-slate-900">Nueva toma semestral</h2>
        <p class="mt-1 text-xs text-slate-500">Este paso crea el periodo y congela las asignaciones activas por oficina.</p>

        <form method="POST" action="{{ route('inventario.tomas.store') }}" class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-4">
            @csrf
            <div>
                <label for="codigo_periodo" class="mb-1 block text-xs font-semibold text-slate-700">Código periodo</label>
                <input id="codigo_periodo" name="codigo_periodo" type="text" required
                       value="{{ old('codigo_periodo') }}"
                       placeholder="2026-1"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>
            <div>
                <label for="fecha_inicio" class="mb-1 block text-xs font-semibold text-slate-700">Fecha inicio</label>
                <input id="fecha_inicio" name="fecha_inicio" type="date" required
                       value="{{ old('fecha_inicio', now()->toDateString()) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>
            <div>
                <label for="fecha_cierre_programada" class="mb-1 block text-xs font-semibold text-slate-700">Cierre programado</label>
                <input id="fecha_cierre_programada" name="fecha_cierre_programada" type="date" required
                       value="{{ old('fecha_cierre_programada') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>
            <div class="md:col-span-4">
                <label for="observaciones" class="mb-1 block text-xs font-semibold text-slate-700">Observaciones</label>
                <textarea id="observaciones" name="observaciones" rows="2"
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200"
                          placeholder="Opcional">{{ old('observaciones') }}</textarea>
            </div>
            <div class="md:col-span-4">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                    <i class="fas fa-plus-circle"></i>
                    Crear toma
                </button>
            </div>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-3">
            <h3 class="text-sm font-semibold text-slate-900">Periodos registrados</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Código</th>
                        <th class="px-4 py-3 text-left">Fechas</th>
                        <th class="px-4 py-3 text-left">Estado</th>
                        <th class="px-4 py-3 text-left">Oficinas</th>
                        <th class="px-4 py-3 text-left">Creado por</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($tomas as $toma)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $toma->codigo_periodo }}</td>
                            <td class="px-4 py-3 text-slate-700">
                                {{ $toma->fecha_inicio?->format('d/m/Y') }} - {{ $toma->fecha_cierre_programada?->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ str_replace('_', ' ', $toma->estado) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $toma->oficinas_count }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $toma->creador->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('inventario.tomas.show', $toma) }}"
                                   class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    <i class="fas fa-eye"></i>
                                    Ver
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Aún no hay tomas de inventario creadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $tomas->links() }}
        </div>
    </div>
</div>
@endsection
