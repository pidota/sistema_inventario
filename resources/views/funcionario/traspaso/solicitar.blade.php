@extends('layouts.funcionario')

@section('title', 'Solicitar traspaso de producto')

@section('content')
{{-- -mx-6 px-6: ancho completo de la columna principal (anula el padding horizontal del layout) --}}
<div class="min-w-0 -mx-6 px-6 py-4 sm:py-6">
    <div class="w-full max-w-none">
        <div class="w-full overflow-hidden rounded-2xl border border-rose-100/90 bg-white shadow-sm ring-1 ring-slate-100">
            <div class="border-b border-slate-100 px-4 py-3 sm:px-6 sm:py-4">
                <h1 class="text-xl font-bold text-slate-900">Traspaso de producto</h1>
                <p class="mt-1 text-sm text-slate-600">Solicita mover un bien de tu oficina hacia otra. Tu encargado de oficina revisará la solicitud y luego administración municipal autorizará el traspaso.</p>
            </div>
            <div class="p-4 sm:p-6">
                @include('traspaso-productos._form-fields', [
                    'formAction' => route('funcionario.traspaso-productos.store'),
                    'misSolicitudesRoute' => route('funcionario.traspaso-productos.mis-solicitudes'),
                    'enableSelect2' => true,
                ])
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    @include('traspaso-productos.partials.select2-traspaso-scripts')
@endsection
