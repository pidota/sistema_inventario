@extends('layouts.director')

@section('title', 'Solicitar salida temporal')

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
@endphp
<div class="min-w-0 space-y-4 pb-2">
    {{-- Encabezado --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                    <i class="fas fa-truck-fast mr-1.5 text-slate-500 text-[10px]"></i>
                    Salida temporal
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Solicitar salida temporal</h1>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('director.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
                <a href="{{ route('director.salidas-temporales.mis-solicitudes') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-list text-[10px]"></i>
                    Mis solicitudes
                </a>
            </div>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:px-5">
            <h2 class="text-sm sm:text-base font-semibold text-slate-900">Datos de la salida</h2>
            <p class="mt-0.5 text-xs text-slate-500">Selecciona el bien asignado y el periodo fuera de la oficina.</p>
        </div>
        <form method="POST" action="{{ route('director.salidas-temporales.store') }}" class="p-4 sm:p-5">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="producto_oficina_id" class="{{ $labelClass }}">Bien asignado <span class="text-red-500">*</span></label>
                    @if($asignaciones->isEmpty())
                        <div class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-3 text-sm text-amber-900">
                            <p class="font-semibold flex items-center gap-2">
                                <i class="fas fa-info-circle"></i>
                                Sin bienes disponibles
                            </p>
                            <p class="mt-1 text-xs text-amber-800">No hay asignaciones activas para solicitar salida temporal.</p>
                        </div>
                    @else
                        <p class="mb-1.5 text-[11px] text-slate-500">Usa el <span class="font-semibold text-slate-700">ID unidad</span>, catálogo o serie para encontrar el bien con claridad.</p>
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

                <div class="md:col-span-2">
                    <label for="lugar_destino" class="{{ $labelClass }}">Lugar destino <span class="text-red-500">*</span></label>
                    <input id="lugar_destino" type="text" name="lugar_destino" value="{{ old('lugar_destino') }}"
                           placeholder="Ej: Terreno sector norte, actividad municipal…"
                           class="{{ $inputClass('lugar_destino') }}" required>
                    @error('lugar_destino')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="fecha_salida_desde" class="{{ $labelClass }}">Desde <span class="text-red-500">*</span></label>
                    <input id="fecha_salida_desde" type="date" name="fecha_salida_desde" value="{{ old('fecha_salida_desde') }}"
                           class="{{ $inputClass('fecha_salida_desde') }}" required>
                    @error('fecha_salida_desde')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="fecha_salida_hasta" class="{{ $labelClass }}">Hasta <span class="text-red-500">*</span></label>
                    <input id="fecha_salida_hasta" type="date" name="fecha_salida_hasta" value="{{ old('fecha_salida_hasta') }}"
                           class="{{ $inputClass('fecha_salida_hasta') }}" required>
                    @error('fecha_salida_hasta')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="motivo" class="{{ $labelClass }}">Motivo <span class="text-slate-400">(opcional)</span></label>
                    <textarea id="motivo" name="motivo" rows="3" placeholder="Detalle de la necesidad operativa"
                              class="{{ $textareaClass('motivo') }}">{{ old('motivo') }}</textarea>
                    @error('motivo')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-end gap-2">
                <a href="{{ route('director.salidas-temporales.mis-solicitudes') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    Cancelar
                </a>
                <button type="submit"
                        @disabled($asignaciones->isEmpty())
                        class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-50"
                        style="background-color:#0f172a;color:#ffffff;">
                    <i class="fas fa-paper-plane text-[10px]"></i>
                    Enviar solicitud
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
    @include('components.select2-asignacion-producto')
@endsection
