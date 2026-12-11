<?php

namespace App\Services;

use App\Models\Producto;
use App\Models\ProductoOficina;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class VidaUtilService
{
    /**
     * Obtener productos vencidos
     */
    public function getProductosVencidos(): Collection
    {
        return $this->getProductosVidaUtilBase()
            ->filter(static fn (Producto $producto): bool => $producto->bandaVidaUtilReporte() === 'vencido')
            ->values();
    }

    /**
     * Obtener productos por vencer según ventana de configuración
     */
    public function getProductosPorVencer(?int $dias = null): Collection
    {
        $limite = $dias ?? (int) config('vida_util.dias_por_vencer_reporte', 365);
        $limite = max(0, $limite);

        return $this->getProductosVidaUtilBase()
            ->filter(function (Producto $producto) use ($limite): bool {
                $diasFin = $producto->diasHastaFinVidaUtilReporte();
                if ($diasFin === null) {
                    return false;
                }

                return $diasFin >= 0 && $diasFin <= $limite;
            })
            ->values();
    }

    /**
     * Obtener productos en buen estado (sobre el umbral de por vencer)
     */
    public function getProductosEnBuenEstado(?int $dias = null): Collection
    {
        $limite = $dias ?? (int) config('vida_util.dias_por_vencer_reporte', 365);
        $limite = max(0, $limite);

        return $this->getProductosVidaUtilBase()
            ->filter(function (Producto $producto) use ($limite): bool {
                $diasFin = $producto->diasHastaFinVidaUtilReporte();
                if ($diasFin === null) {
                    return false;
                }

                return $diasFin > $limite;
            })
            ->values();
    }

    /**
     * Obtener productos para revisión
     */
    public function getProductosParaRevision(): Collection
    {
        return ProductoOficina::query()
            ->with(['producto.categoria', 'oficina.departamento', 'oficina.encargado'])
            ->where('estado', 'para_revision')
            ->orderBy('fecha_vencimiento')
            ->get();
    }

    /**
     * Obtener estadísticas de vida útil
     */
    public function getEstadisticas(): array
    {
        $productosVencidos = $this->getProductosVencidos()->count();
        $productosPorVencer = $this->getProductosPorVencer()->count();
        $productosEnBuenEstado = $this->getProductosEnBuenEstado()->count();
        $productosParaRevision = $this->getProductosParaRevision()->count();

        return [
            'vencidos' => $productosVencidos,
            'por_vencer' => $productosPorVencer,
            'buen_estado' => $productosEnBuenEstado,
            'para_revision' => $productosParaRevision,
            'total' => $productosVencidos + $productosPorVencer + $productosEnBuenEstado
        ];
    }

    /**
     * Marcar productos vencidos para revisión
     */
    public function marcarProductosVencidos(): int
    {
        $productosVencidos = $this->getProductosVencidos();
        $contador = 0;

        foreach ($productosVencidos as $producto) {
            $actualizados = ProductoOficina::query()
                ->where('producto_id', $producto->id)
                ->whereIn('estado', ['activa', 'reingresado'])
                ->update(['estado' => 'para_revision']);
            $contador += (int) $actualizados;
        }

        return $contador;
    }

    /**
     * Calcular días restantes hasta vencimiento
     */
    public function calcularDiasRestantes(Carbon $fechaVencimiento): int
    {
        return Carbon::now()->startOfDay()->diffInDays($fechaVencimiento->copy()->startOfDay(), false);
    }

    /**
     * Obtener estado de vencimiento de un producto
     */
    public function getEstadoVencimiento(Carbon $fechaVencimiento): string
    {
        $diasRestantes = $this->calcularDiasRestantes($fechaVencimiento);
        $umbralCritico = max(0, (int) config('vida_util.dias_critico_vencimiento', 7));
        $umbralAviso = max($umbralCritico, (int) config('vida_util.dias_aviso_vencimiento', 30));

        if ($diasRestantes < 0) {
            return 'vencido';
        } elseif ($diasRestantes <= $umbralCritico) {
            return 'critico';
        } elseif ($diasRestantes <= $umbralAviso) {
            return 'por_vencer';
        } else {
            return 'buen_estado';
        }
    }

    /**
     * Obtener badge CSS para el estado
     */
    public function getBadgeEstado(string $estado): string
    {
        return match($estado) {
            'vencido' => 'bg-danger text-white',
            'critico' => 'bg-danger text-white',
            'por_vencer' => 'bg-warning text-white',
            'buen_estado' => 'bg-success text-white',
            'para_revision' => 'bg-warning text-white',
            default => 'bg-secondary text-white'
        };
    }

    /**
     * Obtener texto del estado
     */
    public function getTextoEstado(string $estado): string
    {
        return match($estado) {
            'vencido' => 'Vencido',
            'critico' => 'Crítico',
            'por_vencer' => 'Por Vencer',
            'buen_estado' => 'Buen Estado',
            'para_revision' => 'Para Revisión',
            default => 'Desconocido'
        };
    }

    /**
     * Verificar si un producto necesita atención
     */
    public function necesitaAtencion(Producto $producto): bool
    {
        if ($producto->puedeRevisionExtender()) {
            return true;
        }

        $fin = $producto->fechaFinVidaUtilReporte();
        if (! $fin) {
            return false;
        }

        $umbralAviso = max(0, (int) config('vida_util.dias_aviso_vencimiento', 30));
        $diasRestantes = $this->calcularDiasRestantes($fin);

        return $diasRestantes <= $umbralAviso;
    }

    /**
     * Obtener productos que necesitan atención
     */
    public function getProductosQueNecesitanAtencion(): Collection
    {
        $productosPorVencer = $this->getProductosVidaUtilBase()
            ->filter(fn (Producto $producto): bool => $this->necesitaAtencion($producto))
            ->map(static fn (Producto $producto): string => 'producto-'.$producto->id);
        $productosEnRevision = $this->getProductosParaRevision()
            ->map(static fn (ProductoOficina $asignacion): string => 'asignacion-'.$asignacion->id);

        return $productosPorVencer
            ->merge($productosEnRevision)
            ->unique()
            ->values();
    }

    /**
     * Base unificada para consultas de vida útil.
     */
    private function getProductosVidaUtilBase(): Collection
    {
        return Producto::query()
            ->with(['categoria', 'proveedor', 'loteRecepcion', 'asignaciones.oficina.departamento', 'asignaciones.oficina.encargado'])
            ->whereIn('estado', ['disponible', 'asignado', 'reingresado'])
            ->get()
            ->filter(static fn (Producto $producto): bool => $producto->fechaFinVidaUtilReporte() !== null)
            ->sortBy(static fn (Producto $producto): Carbon => $producto->fechaFinVidaUtilReporte())
            ->values();
    }
}









