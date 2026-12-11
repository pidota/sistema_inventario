@extends('layouts.inventario')

@section('title', 'Crear Producto')
@section('page-title', 'Crear Producto')
@section('page-description', 'Selecciona el tipo de registro que deseas crear')

@section('content')
    <div class="space-y-10">
        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm px-8 py-10">
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h1 class="text-3xl font-semibold text-slate-900 flex items-center gap-3">
                        <i class="fas fa-plus-circle text-slate-500"></i>
                        Nuevo Registro de Inventario
                    </h1>
                    <a href="{{ route('inventario.productos.catalogo') }}" class="bg-white border-2 border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300 font-medium py-3 px-6 rounded-xl transition-all duration-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Volver
                    </a>
                </div>
                <p class="text-left text-slate-600">Elegí si registrás un bien físico municipal, una licencia intangible o un vehículo.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                <a href="{{ route('inventario.productos.create-bien') }}" class="group">
                    <div class="h-full bg-white border border-slate-200 rounded-2xl px-6 py-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 uppercase tracking-wide">Bien físico municipal</span>
                            <span class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center">
                                <i class="fas fa-boxes-stacked"></i>
                            </span>
                        </div>
                        <h2 class="text-xl font-semibold text-slate-900 mb-3">Registrar equipamiento e insumos</h2>
                        <p class="text-sm text-slate-500 leading-relaxed">Bien municipal (compras nuevas) o patrimonio histórico (sin OC). Cantidad masiva, asignación a oficina y mismas secciones de identificación y clasificación.</p>
                    </div>
                </a>

                <a href="{{ route('inventario.productos.create-licencia') }}" class="group">
                    <div class="h-full bg-white border border-slate-200 rounded-2xl px-6 py-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 uppercase tracking-wide">Licencia / servicio</span>
                            <span class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center">
                                <i class="fas fa-cloud"></i>
                            </span>
                        </div>
                        <h2 class="text-xl font-semibold text-slate-900 mb-3">Registrar licencias intangibles</h2>
                        <p class="text-sm text-slate-500 leading-relaxed">Para software, suscripciones o servicios. Recoge número de licencia, tipo (named, concurrente, por dispositivo), usuarios permitidos y fechas de vigencia.</p>
                    </div>
                </a>

                <a href="{{ route('inventario.productos.create-vehiculo') }}" class="group">
                    <div class="h-full bg-white border border-slate-200 rounded-2xl px-6 py-8 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 uppercase tracking-wide">Vehículo municipal</span>
                            <span class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <i class="fas fa-truck"></i>
                            </span>
                        </div>
                        <h2 class="text-xl font-semibold text-slate-900 mb-3">Registrar vehículo</h2>
                        <p class="text-sm text-slate-500 leading-relaxed">Formulario con campos mínimos de protocolo: patente, tipo de vehículo, año, número de motor, número de chasis y combustible.</p>
                    </div>
                </a>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-3xl shadow-sm px-8 py-6">
            <h3 class="text-lg font-semibold text-slate-900 flex items-center gap-2">
                <i class="fas fa-lightbulb text-amber-500"></i>
                Consejos rápidos
            </h3>
            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-slate-600">
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <strong class="block text-slate-800 mb-1">Lotes y OC</strong>
                    <p>Los lotes municipales se relacionan con la orden de compra. Al dar de alta el producto podés asociarlo a un lote ya existente o dejar el ingreso sin lote cuando corresponda.</p>
                </div>
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <strong class="block text-slate-800 mb-1">Licencias concurrentes</strong>
                    <p>Recuerda registrar usuarios permitidos. El sistema te alertará cuando estés cerca del límite y podrás hacer seguimiento de asignaciones.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
