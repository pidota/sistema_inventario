@extends('layouts.inventario')

@section('title', 'Incidencias')
@section('page-title', 'Incidencias de inventario')
@section('page-description', 'Seguimiento de no encontrados y mal estado detectados en tomas.')

@section('content')
<div class="space-y-5">
    <div class="rounded-2xl border border-rose-200 bg-rose-50/60 p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-rose-900">Registrar siniestro (Art. 25)</h3>
        <p class="mt-1 text-xs text-rose-700">Incendio, robo, inundación u otro evento con aviso inmediato.</p>
        <form method="POST" action="{{ route('inventario.incidencias.siniestro.store') }}" class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-3">
            @csrf
            <div class="md:col-span-3">
                <label class="mb-1 block text-xs font-semibold text-slate-700">Bien afectado</label>
                <select name="producto_oficina_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
                    <option value="">Seleccionar</option>
                    @foreach($asignaciones as $a)
                        <option value="{{ $a->id }}" @selected(old('producto_oficina_id') == $a->id)>
                            {{ $a->producto?->nombre ?? 'Bien' }} · {{ $a->oficina?->nombre ?? 'Oficina' }} · {{ $a->producto?->codigoSerieEtiquetaCartola() ?? 'Sin código' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Tipo siniestro</label>
                <select name="tipo_siniestro" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
                    @foreach(['siniestro_incendio' => 'Incendio', 'siniestro_robo' => 'Robo', 'siniestro_inundacion' => 'Inundación', 'siniestro_otro' => 'Otro'] as $v => $label)
                        <option value="{{ $v }}" @selected(old('tipo_siniestro') === $v)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Fecha evento</label>
                <input type="datetime-local" name="fecha_evento" value="{{ old('fecha_evento') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">Fecha reporte</label>
                <input type="datetime-local" name="fecha_reporte" value="{{ old('fecha_reporte', now()->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" required>
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-xs font-semibold text-slate-700">Ubicación evento</label>
                <input name="ubicacion_evento" value="{{ old('ubicacion_evento') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Ej: Bodega municipal, oficina X, terreno..." required>
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold text-slate-700">N.º parte (opcional)</label>
                <input name="numero_parte" value="{{ old('numero_parte') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Parte policial/acta">
            </div>
            <div class="md:col-span-3">
                <label class="mb-1 block text-xs font-semibold text-slate-700">Descripción (opcional)</label>
                <textarea name="descripcion" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Detalles del evento">{{ old('descripcion') }}</textarea>
            </div>
            <div class="md:col-span-3">
                <button class="rounded-lg bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800">
                    Registrar siniestro
                </button>
            </div>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="estado" class="mb-1 block text-xs font-semibold text-slate-700">Estado</label>
                <select id="estado" name="estado" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Todos</option>
                    @foreach(['abierta','en_investigacion','regularizada','escalar_baja','cerrada'] as $estado)
                        <option value="{{ $estado }}" @selected(request('estado') === $estado)>{{ str_replace('_', ' ', $estado) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tipo" class="mb-1 block text-xs font-semibold text-slate-700">Tipo</label>
                <select id="tipo" name="tipo" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Todos</option>
                    @foreach(['no_encontrado','mal_estado','placa_no_instalada','placa_deteriorada','siniestro_incendio','siniestro_robo','siniestro_inundacion','siniestro_otro'] as $tipo)
                        <option value="{{ $tipo }}" @selected(request('tipo') === $tipo)>{{ str_replace('_', ' ', $tipo) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Filtrar
            </button>
        </form>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Folio</th>
                        <th class="px-4 py-3 text-left">Tipo</th>
                        <th class="px-4 py-3 text-left">Oficina</th>
                        <th class="px-4 py-3 text-left">Bien</th>
                        <th class="px-4 py-3 text-left">Estado</th>
                        <th class="px-4 py-3 text-left">Prioridad</th>
                        <th class="px-4 py-3 text-left">Plazo</th>
                        <th class="px-4 py-3 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($incidencias as $incidencia)
                        <tr>
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-900">{{ $incidencia->folio }}</td>
                            <td class="px-4 py-3">{{ str_replace('_', ' ', $incidencia->tipo) }}</td>
                            <td class="px-4 py-3">
                                {{ $incidencia->oficina->nombre ?? '—' }}
                                <div class="text-xs text-slate-500">{{ $incidencia->oficina->departamento->nombre ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                {{ $incidencia->producto->nombre ?? '—' }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ str_replace('_', ' ', $incidencia->estado) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $incidencia->prioridad }}</td>
                            <td class="px-4 py-3">
                                {{ $incidencia->plazo_resolucion?->format('d/m/Y') ?? '—' }}
                                @if(str_starts_with((string) $incidencia->tipo, 'siniestro_'))
                                    <div class="mt-1">
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $incidencia->es_aviso_inmediato ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                            {{ $incidencia->es_aviso_inmediato ? 'Aviso inmediato' : 'Reporte tardío' }}
                                        </span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('inventario.incidencias.estado', $incidencia) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    <select name="estado" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        @foreach(['abierta','en_investigacion','regularizada','escalar_baja','cerrada'] as $estado)
                                            <option value="{{ $estado }}" @selected($incidencia->estado === $estado)>{{ str_replace('_', ' ', $estado) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        Guardar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">No hay incidencias.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $incidencias->links() }}
        </div>
    </div>
</div>
@endsection
