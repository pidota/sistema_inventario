@extends('layouts.director')

@section('title', 'Reportar siniestro')

@section('content')
@php
    $inputClass = function (string $field) use ($errors): string {
        $base = 'h-10 w-full rounded-xl border bg-white px-3 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-1';

        return $base . ($errors->has($field)
            ? ' border-red-300 focus:border-red-400 focus:ring-red-200'
            : ' border-slate-200 focus:border-slate-400 focus:ring-slate-200');
    };
    $textareaClass = function (string $field) use ($errors): string {
        $base = 'w-full min-h-[5rem] rounded-xl border bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-offset-1';

        return $base . ($errors->has($field)
            ? ' border-red-300 focus:border-red-400 focus:ring-red-200'
            : ' border-slate-200 focus:border-slate-400 focus:ring-slate-200');
    };
    $labelClass = 'mb-1 block text-[11px] font-medium text-slate-600';
    $tiposSiniestro = [
        'siniestro_incendio' => 'Incendio',
        'siniestro_robo' => 'Robo',
        'siniestro_inundacion' => 'Inundación',
        'siniestro_otro' => 'Otro',
    ];
@endphp

<div class="min-w-0 space-y-4 pb-2">
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
            <p class="font-semibold mb-1 flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                Revisa los siguientes campos:
            </p>
            <ul class="list-disc list-inside space-y-0.5 text-red-800">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Encabezado --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-rose-50 text-[10px] font-semibold text-rose-800 uppercase tracking-wide ring-1 ring-rose-200">
                    <i class="fas fa-triangle-exclamation mr-1.5 text-[10px]"></i>
                    Incidencias
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Reportar siniestro</h1>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('director.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
                <a href="{{ route('director.productos.productos-oficina') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-building text-[10px]"></i>
                    Productos oficina
                </a>
            </div>
        </div>
    </div>

    {{-- Formulario --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:px-5">
            <h2 class="text-sm sm:text-base font-semibold text-slate-900 flex items-center gap-1.5">
                <i class="fas fa-file-circle-exclamation text-rose-600 text-xs"></i>
                Nuevo reporte
            </h2>
            <p class="mt-0.5 text-xs text-slate-500">Completa los datos del evento para enviar al encargado de inventario.</p>
        </div>

        <form method="POST" action="{{ route('director.incidencias.siniestro.store') }}" class="p-4 sm:p-5">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="producto_oficina_id" class="{{ $labelClass }}">Bien afectado <span class="text-rose-600">*</span></label>
                    @if($asignaciones->isEmpty())
                        <div class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-3 text-sm text-amber-900">
                            <p class="font-semibold flex items-center gap-2">
                                <i class="fas fa-info-circle"></i>
                                Sin bienes disponibles
                            </p>
                            <p class="mt-1 text-xs text-amber-800">
                                No hay bienes activos en tus oficinas para reportar. Revisa el inventario en
                                <a href="{{ route('director.productos.productos-oficina') }}" class="font-medium underline hover:text-amber-950">productos de oficina</a>.
                            </p>
                        </div>
                    @else
                        <p class="mb-1.5 text-[11px] text-slate-500">Usa el <span class="font-semibold text-slate-700">ID unidad</span>, catálogo o serie para encontrar el bien. Puedes ampliar la foto haciendo clic en ella.</p>
                        <select id="producto_oficina_id" name="producto_oficina_id" class="w-full" required>
                            <option value="">Seleccionar bien</option>
                            @foreach($asignaciones as $a)
                                @include('components.option-asignacion-producto', ['a' => $a])
                            @endforeach
                        </select>
                        @error('producto_oficina_id')
                            <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                        @enderror
                    @endif
                </div>

                <div>
                    <label for="tipo_siniestro" class="{{ $labelClass }}">Tipo de siniestro <span class="text-rose-600">*</span></label>
                    <select id="tipo_siniestro" name="tipo_siniestro" class="{{ $inputClass('tipo_siniestro') }}" required>
                        @foreach($tiposSiniestro as $valor => $etiqueta)
                            <option value="{{ $valor }}" @selected(old('tipo_siniestro') === $valor)>{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                    @error('tipo_siniestro')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="ubicacion_evento" class="{{ $labelClass }}">Ubicación del evento <span class="text-rose-600">*</span></label>
                    <input id="ubicacion_evento" type="text" name="ubicacion_evento" value="{{ old('ubicacion_evento') }}"
                           placeholder="Ej: Oficina OMIL, bodega municipal…"
                           class="{{ $inputClass('ubicacion_evento') }}" required>
                    @error('ubicacion_evento')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="fecha_evento" class="{{ $labelClass }}">Fecha y hora del evento <span class="text-rose-600">*</span></label>
                    <input id="fecha_evento" type="datetime-local" name="fecha_evento" value="{{ old('fecha_evento') }}"
                           class="{{ $inputClass('fecha_evento') }}" required>
                    @error('fecha_evento')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="fecha_reporte" class="{{ $labelClass }}">Fecha y hora del reporte <span class="text-rose-600">*</span></label>
                    <input id="fecha_reporte" type="datetime-local" name="fecha_reporte" value="{{ old('fecha_reporte', now()->format('Y-m-d\TH:i')) }}"
                           class="{{ $inputClass('fecha_reporte') }}" required>
                    @error('fecha_reporte')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="numero_parte" class="{{ $labelClass }}">N.º parte <span class="text-slate-400">(opcional)</span></label>
                    <input id="numero_parte" type="text" name="numero_parte" value="{{ old('numero_parte') }}"
                           placeholder="Parte policial, acta u otro documento"
                           class="{{ $inputClass('numero_parte') }}">
                    @error('numero_parte')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="descripcion" class="{{ $labelClass }}">Descripción <span class="text-slate-400">(opcional)</span></label>
                    <textarea id="descripcion" name="descripcion" rows="3"
                              placeholder="Detalles adicionales del hecho…"
                              class="{{ $textareaClass('descripcion') }}">{{ old('descripcion') }}</textarea>
                    @error('descripcion')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                <a href="{{ route('director.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    Cancelar
                </a>
                <button type="submit"
                        @disabled($asignaciones->isEmpty())
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold shadow-sm disabled:cursor-not-allowed disabled:opacity-50"
                        style="background-color:#be123c;color:#fff;border:1px solid #9f1239;">
                    <i class="fas fa-paper-plane text-[10px]" style="color:#fff;" aria-hidden="true"></i>
                    <span style="color:#fff;">Enviar reporte</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
    @include('components.select2-asignacion-producto')
@endsection
