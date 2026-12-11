@extends('layouts.director')

@section('title', 'Mis solicitudes de traspaso')

@section('content')
<div class="min-w-0 -mx-6 px-6 py-4 sm:py-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Mis solicitudes de traspaso</h1>
        <a href="{{ route('director.traspaso-productos.solicitar') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-indigo-700 bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
            <i class="fas fa-plus" aria-hidden="true"></i>
            Nueva solicitud
        </a>
    </div>

    @include('traspaso-productos._mis-solicitudes-tabla')
</div>
@endsection
