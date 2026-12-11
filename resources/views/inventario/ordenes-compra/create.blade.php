@extends('layouts.inventario')

@section('title', 'Nueva orden de compra')
@section('page-title', 'Nueva orden de compra')
@section('page-description', 'Registra un proceso de compra con factura y documentación')

@push('styles')
    @include('ordenes-compra-portal.partials.page-styles')
@endpush

@section('content')
<div class="oc-portal min-w-0 space-y-4 pb-2">
    <div class="flex flex-wrap items-center justify-end gap-2">
        <a href="{{ route('inventario.ordenes-compra.index') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            <i class="fas fa-arrow-left text-[10px]"></i>
            Volver al listado
        </a>
    </div>

    <div class="mx-auto max-w-3xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="p-4 sm:p-5">
            @include('ordenes-compra.partials.form-create', [
                'storeRoute' => route('inventario.ordenes-compra.store'),
                'cancelRoute' => route('inventario.ordenes-compra.index'),
                'submitLabel' => 'Registrar orden de compra',
                'mostrarNotaLote' => true,
            ])
        </div>
    </div>
</div>

@include('ordenes-compra.partials.modal-proveedor', [
    'proveedorStoreRoute' => 'inventario.proveedores.store',
])
@endsection
