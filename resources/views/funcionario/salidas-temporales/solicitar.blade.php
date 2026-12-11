@extends('layouts.funcionario')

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
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-sky-50 text-[10px] font-semibold text-sky-800 uppercase tracking-wide ring-1 ring-sky-200">
                    <i class="fas fa-truck-fast mr-1.5 text-[10px]"></i>
                    Salida temporal
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Solicitar salida temporal</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600 max-w-2xl leading-snug">
                    Art. 13: autorización de bienes fuera de dependencias. El encargado de inventario revisará tu solicitud.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('funcionario.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
                <a href="{{ route('funcionario.salidas-temporales.mis-solicitudes') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-list text-[10px]"></i>
                    Mis solicitudes
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
        <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200 bg-slate-50/80">
            <h2 class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                <i class="fas fa-file-export text-sky-600 text-xs"></i>
                Nueva solicitud
            </h2>
            <p class="text-[10px] uppercase tracking-wide text-slate-500 mt-0.5">Lugar, periodo y motivo de la salida</p>
        </div>
        <form method="POST" action="{{ route('funcionario.salidas-temporales.store') }}" class="p-4 sm:p-5">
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
                            <p class="mt-1 text-xs text-amber-800">
                                No hay bienes activos en tu oficina. Revisa
                                <a href="{{ route('funcionario.productos.productos-oficina') }}" class="font-medium underline hover:text-amber-950">productos de oficina</a>.
                            </p>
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
                <a href="{{ route('funcionario.salidas-temporales.mis-solicitudes') }}"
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
