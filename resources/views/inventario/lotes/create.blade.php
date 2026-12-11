@extends('layouts.inventario')

@section('title', 'Nuevo lote')
@section('page-title', 'Nuevo lote de recepción')
@section('page-description', 'Define un contenedor de recepción antes de registrar bienes.')

@section('content')
@php
    $fc = 'w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/25';
@endphp
<div class="max-w-6xl w-full mx-auto px-2 sm:px-0">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-teal-600 to-cyan-600 px-4 sm:px-6 py-3">
            <h1 class="text-lg sm:text-xl font-semibold text-white flex items-center gap-2">
                <i class="fas fa-plus-circle"></i> Crear lote
            </h1>
        </div>
        <form method="POST" action="{{ route('inventario.lotes.store') }}" class="p-4 sm:p-5">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6 items-start">
                <div class="space-y-3 min-w-0">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Código <span class="text-red-500">*</span></label>
                        <input type="text" name="codigo" value="{{ old('codigo') }}" required maxlength="100"
                               class="{{ $fc }} font-mono @error('codigo') border-red-500 ring-red-200 focus:border-red-500 focus:ring-red-200 @enderror"
                               placeholder="Ej: LOTE-MANUAL-2026-001">
                        @error('codigo')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Descripción</label>
                        <textarea name="descripcion" rows="2" class="{{ $fc }} min-h-[2.75rem]">{{ old('descripcion') }}</textarea>
                    </div>
                    @include('inventario.lotes.partials.orden_compra_field', [
                        'fc' => $fc,
                        'ordenes_compra' => $ordenes_compra,
                        'ordenes_compra_detalle' => $ordenes_compra_detalle,
                        'selectedId' => old('orden_compra_id'),
                        'theme' => 'teal',
                    ])
                </div>
                <div class="space-y-3 min-w-0">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Fecha de compra</label>
                        <p class="text-[11px] text-gray-500 mb-1.5 leading-snug">Con OC: misma fecha que la orden. Sin OC: indícala aquí.</p>
                        <input type="date" id="campo_fecha_compra" name="fecha_compra" value="{{ old('fecha_compra') }}" class="{{ $fc }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Notas</label>
                        <textarea name="notas" rows="3" class="{{ $fc }} min-h-[4.5rem]">{{ old('notas') }}</textarea>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap gap-3 mt-4 pt-4 border-t border-gray-100">
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700">
                    Guardar lote
                </button>
                <a href="{{ route('inventario.productos.lotes') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-300 text-gray-700 text-sm hover:bg-gray-50">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
