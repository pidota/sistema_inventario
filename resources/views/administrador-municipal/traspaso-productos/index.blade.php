@extends('layouts.administrador-municipal')

@section('title', 'Traspasos entre oficinas')
@section('municipal-brand-subtitle', 'Autorización con firma digital de traspasos patrimoniales')
@section('page-heading', 'Traspasos entre oficinas')

@section('content')
@php
    $pendientes = $solicitudes->total();
    $filtroActivo = $filtro ?? 'pendiente';
@endphp
<div class="min-w-0 space-y-4 pb-2">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-building-columns mr-1.5 text-slate-500 text-[10px]"></i>
                    Administración municipal
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Solicitudes de traspaso</h2>
                <p class="mt-1 max-w-2xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Aprueba o rechaza el traslado de bienes entre oficinas del mismo departamento. Se requiere firma digital registrada.
                </p>
            </div>
            @if($filtroActivo === 'pendiente')
                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-inbox text-[10px] opacity-80"></i>
                    {{ $pendientes }} en esta página
                </span>
            @endif
        </div>
    </div>

    @include('traspaso-productos._revision-municipal-table', ['routeGroup' => 'admin-municipal'])
</div>
@endsection
