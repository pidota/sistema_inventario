<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\VidaUtilService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class VerificarProductosProximosVencer
{
    protected $vidaUtilService;

    public function __construct(VidaUtilService $vidaUtilService)
    {
        $this->vidaUtilService = $vidaUtilService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Solo aplicar para usuarios autenticados con rol de encargado de inventario
        if (Auth::check() && Auth::user()->hasRole('encargado_inventario')) {
            $productosQueNecesitanAtencion = $this->vidaUtilService->getProductosQueNecesitanAtencion();
            $estadisticas = $this->vidaUtilService->getEstadisticas();
            
            // Compartir datos con todas las vistas
            View::share('productosQueNecesitanAtencion', $productosQueNecesitanAtencion);
            View::share('estadisticasVidaUtil', $estadisticas);
        }

        return $next($request);
    }
}
