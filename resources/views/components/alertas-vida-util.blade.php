@if(isset($productosQueNecesitanAtencion) && $productosQueNecesitanAtencion->count() > 0)
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
            <div>
                <h6 class="alert-heading mb-1">
                    <i class="fas fa-clock me-1"></i>Productos que Necesitan Atención
                </h6>
                <p class="mb-1">
                    Tienes <strong>{{ $productosQueNecesitanAtencion->count() }}</strong> productos que requieren revisión:
                </p>
                <ul class="mb-0 small">
                    @if(isset($estadisticasVidaUtil))
                        @if($estadisticasVidaUtil['vencidos'] > 0)
                            <li><strong>{{ $estadisticasVidaUtil['vencidos'] }}</strong> productos vencidos</li>
                        @endif
                        @if($estadisticasVidaUtil['para_revision'] > 0)
                            <li><strong>{{ $estadisticasVidaUtil['para_revision'] }}</strong> productos para revisión</li>
                        @endif
                        @if($estadisticasVidaUtil['por_vencer'] > 0)
                            <li><strong>{{ $estadisticasVidaUtil['por_vencer'] }}</strong> productos por vencer (ventana configurada)</li>
                        @endif
                    @endif
                </ul>
            </div>
        </div>
        <div class="mt-2">
            <a href="{{ route('inventario.vida-util') }}" class="btn btn-warning btn-sm me-2">
                <i class="fas fa-clock me-1"></i>Ver vida útil y revisión
            </a>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif









