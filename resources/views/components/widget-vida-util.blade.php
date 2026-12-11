@if(isset($estadisticasVidaUtil))
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-clock me-2"></i>Vida Útil de Productos
        </h6>
        <a href="{{ route('inventario.vida-util') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-eye me-1"></i>Ver Detalles
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <div class="text-center">
                    <div class="mb-2">
                        <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                    </div>
                    <h4 class="text-danger">{{ $estadisticasVidaUtil['vencidos'] }}</h4>
                    <p class="mb-0 small">Vencidos</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div class="mb-2">
                        <i class="fas fa-search fa-2x text-warning"></i>
                    </div>
                    <h4 class="text-warning">{{ $estadisticasVidaUtil['para_revision'] }}</h4>
                    <p class="mb-0 small">Para Revisión</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div class="mb-2">
                        <i class="fas fa-clock fa-2x text-info"></i>
                    </div>
                    <h4 class="text-info">{{ $estadisticasVidaUtil['por_vencer'] }}</h4>
                    <p class="mb-0 small">Por Vencer</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-center">
                    <div class="mb-2">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                    <h4 class="text-success">{{ $estadisticasVidaUtil['buen_estado'] }}</h4>
                    <p class="mb-0 small">Buen Estado</p>
                </div>
            </div>
        </div>
        
        @if($estadisticasVidaUtil['vencidos'] > 0 || $estadisticasVidaUtil['para_revision'] > 0)
            <div class="mt-3">
                <div class="alert alert-warning alert-sm mb-0">
                    <i class="fas fa-info-circle me-1"></i>
                    <strong>Atención:</strong> 
                    @if($estadisticasVidaUtil['vencidos'] > 0)
                        {{ $estadisticasVidaUtil['vencidos'] }} productos vencidos
                    @endif
                    @if($estadisticasVidaUtil['vencidos'] > 0 && $estadisticasVidaUtil['para_revision'] > 0)
                        y 
                    @endif
                    @if($estadisticasVidaUtil['para_revision'] > 0)
                        {{ $estadisticasVidaUtil['para_revision'] }} productos para revisión
                    @endif
                    requieren tu atención.
                </div>
            </div>
        @endif
    </div>
</div>
@endif









