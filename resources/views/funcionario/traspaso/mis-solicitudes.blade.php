@extends('layouts.funcionario')

@section('title', 'Mis solicitudes de traspaso')

@section('content')
<div class="min-w-0 -mx-6 px-6 py-4 sm:py-6">
    <div class="w-full max-w-none">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-bold text-slate-900">Mis solicitudes de traspaso</h1>
            <a href="{{ route('funcionario.traspaso-productos.solicitar') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-rose-200 bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-700"
               style="background-color:#be123c;color:#fff;">
                <i class="fas fa-plus" aria-hidden="true"></i>
                Nueva solicitud
            </a>
        </div>

        @include('traspaso-productos._mis-solicitudes-tabla')
    </div>
</div>
@endsection
