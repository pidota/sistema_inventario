@extends('layouts.inventario')

@section('title', 'Mis Asignaciones')
@section('page-title', 'Mis Asignaciones')
@section('page-description', 'Asignaciones realizadas por ti')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 mb-0 text-gray-800">
                <i class="fas fa-list me-2"></i>Mis Asignaciones
            </h2>
            <p class="text-muted mb-0">Asignaciones de productos que has realizado</p>
        </div>
        <div>
            <a href="{{ route('inventario.asignaciones.asignar') }}" class="btn btn-primary me-2">
                <i class="fas fa-plus me-1"></i>Nueva Asignación
            </a>
            <a href="{{ route('inventario.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Dashboard
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filtros de Búsqueda</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ url()->current() }}">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="search" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="{{ request('search') }}" placeholder="Producto u oficina">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-control" id="estado" name="estado">
                            <option value="">Todos los estados</option>
                            <option value="activa" {{ request('estado') == 'activa' ? 'selected' : '' }}>Activa</option>
                            <option value="dado_de_baja" {{ request('estado') == 'dado_de_baja' ? 'selected' : '' }}>Dado de Baja</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                            <a href="{{ url()->current() }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Asignaciones -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Asignaciones Realizadas 
                <span class="badge badge-primary">{{ $asignaciones->total() }}</span>
            </h6>
        </div>
        <div class="card-body">
            @if($asignaciones->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Oficina</th>
                                <th>Cantidad</th>
                                <th>Fecha Asignación</th>
                                <th>Fecha Vencimiento</th>
                                <th>Estado</th>
                                <th>Observaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($asignaciones as $asignacion)
                            <tr>
                                <td>
                                    <strong>{{ $asignacion->producto->nombre }}</strong>
                                    @if($asignacion->producto->codigo_barras)
                                        <br><small class="text-muted">{{ $asignacion->producto->codigo_barras }}</small>
                                    @endif
                                    @if($asignacion->producto->categoria)
                                        <br><span class="badge badge-secondary">{{ $asignacion->producto->categoria->nombre }}</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $asignacion->oficina->nombre ?? 'Oficina' }}</strong>
                                    @if($asignacion->oficina && $asignacion->oficina->encargado)
                                        <br><small class="text-muted">Enc.: {{ $asignacion->oficina->encargado->name }}</small>
                                    @endif
                                    @if($asignacion->oficina && $asignacion->oficina->departamento)
                                        <br><small class="text-info"><i class="fas fa-building me-1"></i>{{ $asignacion->oficina->departamento->nombre }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $asignacion->cantidad_asignada }}</span>
                                </td>
                                <td>
                                    {{ $asignacion->fecha_asignacion ? $asignacion->fecha_asignacion->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    @if($asignacion->fecha_vencimiento)
                                        {{ $asignacion->fecha_vencimiento->format('d/m/Y') }}
                                        @if($asignacion->fecha_vencimiento->isPast())
                                            <br><small class="text-danger">Vencido</small>
                                        @elseif($asignacion->fecha_vencimiento->diffInDays() <= 7)
                                            <br><small class="text-warning">Por vencer</small>
                                        @endif
                                    @else
                                        <span class="text-muted">Sin vencimiento</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $asignacion->estado_badge }}">
                                        {{ $asignacion->estado_texto }}
                                    </span>
                                </td>
                                <td>
                                    @if($asignacion->observaciones)
                                        <small>{{ Str::limit($asignacion->observaciones, 50) }}</small>
                                    @else
                                        <span class="text-muted">Sin observaciones</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-center">
                    {{ $asignaciones->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-user-check fa-4x text-gray-300 mb-4"></i>
                    <h4 class="text-gray-500">No se encontraron asignaciones</h4>
                    <p class="text-gray-400">
                        @if(request()->hasAny(['search', 'estado']))
                            No hay asignaciones que coincidan con los filtros aplicados.
                        @else
                            Aún no has realizado ninguna asignación de productos.
                        @endif
                    </p>
                    <a href="{{ route('inventario.asignaciones.asignar') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Realizar Primera Asignación
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection





