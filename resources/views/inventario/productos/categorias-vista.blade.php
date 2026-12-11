@extends('layouts.inventario')

@section('title', 'Productos por Categoría')
@section('page-title', 'Productos por Categoría')
@section('page-description', 'Selecciona una categoría para ver sus productos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0 text-gray-800">
                <i class="fas fa-boxes me-2"></i>Productos por Categoría
            </h2>
            <p class="text-muted mb-0">Selecciona una categoría para ver todos sus productos</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('inventario.productos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Agregar Producto
            </a>
            <a href="{{ route('inventario.productos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Volver
            </a>
        </div>
    </div>

    <!-- Grid de Categorías -->
    <div class="row">
        @forelse($categorias as $categoria)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <a href="{{ route('inventario.productos.por-categoria', $categoria->id) }}" class="text-decoration-none">
                    <div class="card border-left-primary shadow h-100 categoria-card" style="transition: all 0.3s;">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        {{ $categoria->nombre }}
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $categoria->productos_count }} 
                                        <span class="text-muted" style="font-size: 0.9rem;">
                                            {{ $categoria->productos_count == 1 ? 'producto' : 'productos' }}
                                        </span>
                                    </div>
                                    @if($categoria->descripcion)
                                        <div class="text-muted small mt-2">
                                            {{ Str::limit($categoria->descripcion, 50) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-folder-open fa-3x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-light text-center py-2">
                            <small class="text-primary font-weight-bold">
                                <i class="fas fa-eye me-1"></i>Ver Productos
                            </small>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>No hay categorías creadas aún.
                    <a href="{{ route('inventario.categorias.create', ['return' => request()->getRequestUri()]) }}" class="alert-link">Crear primera categoría</a>
                </div>
            </div>
        @endforelse

        <!-- Categoría: Sin Categoría (productos sin categoría asignada) -->
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
            <a href="{{ route('inventario.productos.por-categoria', 0) }}" class="text-decoration-none">
                <div class="card border-left-secondary shadow h-100 categoria-card" style="transition: all 0.3s;">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                    Sin Categoría
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ \App\Models\Producto::whereNull('categoria_id')->count() }} 
                                    <span class="text-muted" style="font-size: 0.9rem;">productos</span>
                                </div>
                                <div class="text-muted small mt-2">
                                    Productos sin categoría asignada
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-question-circle fa-3x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light text-center py-2">
                        <small class="text-secondary font-weight-bold">
                            <i class="fas fa-eye me-1"></i>Ver Productos
                        </small>
                    </div>
                </div>
            </a>
        </div>
    </div>
@endsection

@push('styles')
<style>
.categoria-card {
    cursor: pointer;
    border-left: 4px solid;
}

.categoria-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.border-left-primary {
    border-left-color: #4e73df !important;
}

.border-left-secondary {
    border-left-color: #858796 !important;
}
</style>
@endpush


