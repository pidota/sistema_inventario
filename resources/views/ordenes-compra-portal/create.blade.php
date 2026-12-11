@extends('layouts.revisor-bajas')

@push('styles')
    @include('ordenes-compra-portal.partials.page-styles')
@endpush

@section('title', 'Nueva orden de compra')
@section('revisor-brand-title', $portalConfig['titulo'])
@section('revisor-brand-subtitle', $portalConfig['subtitulo'])
@section('page-heading', 'Nueva orden de compra')

@section('revisor-sidebar-nav')
    @include('ordenes-compra-portal.partials.sidebar-nav')
@endsection

@section('content')
<div class="oc-portal min-w-0 space-y-4 pb-2">
    <div class="mx-auto max-w-3xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="p-4 sm:p-5">
            @include('ordenes-compra-portal.partials.form-create')
        </div>
    </div>
</div>
@include('ordenes-compra-portal.partials.modal-proveedor')
@endsection
