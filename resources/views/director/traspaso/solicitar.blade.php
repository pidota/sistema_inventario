@extends('layouts.director')

@section('title', 'Solicitar traspaso de producto')

@section('content')
<div class="min-w-0 space-y-4 pb-2">
    {{-- Encabezado --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                    <i class="fas fa-right-left mr-1.5 text-slate-500 text-[10px]"></i>
                    Traspaso entre oficinas
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Solicitar traspaso de producto</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600 max-w-2xl leading-snug">
                    Solicita traspasar un bien de tu oficina hacia otra dependencia. Si no eres encargado, tu solicitud pasa primero por el encargado de origen y luego por administración municipal.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('director.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
                <a href="{{ route('director.traspaso-productos.mis-solicitudes') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-list text-[10px]"></i>
                    Mis solicitudes
                </a>
            </div>
        </div>
    </div>

    {{-- Formulario --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-200 px-4 py-3 sm:px-5">
            <h2 class="text-sm sm:text-base font-semibold text-slate-900">Datos del traspaso</h2>
            <p class="mt-0.5 text-xs text-slate-500">Selecciona la asignación de origen y la oficina destino.</p>
        </div>
        <div class="p-4 sm:p-5">
            @include('traspaso-productos._form-fields', [
                'formAction' => route('director.traspaso-productos.store'),
                'misSolicitudesRoute' => route('director.traspaso-productos.mis-solicitudes'),
                'variant' => 'slate',
                'hideMisSolicitudesLink' => true,
                'enableSelect2' => true,
            ])
        </div>
    </div>
</div>
@endsection

@section('scripts')
    @include('traspaso-productos.partials.select2-traspaso-scripts')
@endsection
