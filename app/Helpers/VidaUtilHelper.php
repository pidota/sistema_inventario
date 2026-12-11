<?php

namespace App\Helpers;

use Carbon\Carbon;
use App\Models\ProductoOficina;

class VidaUtilHelper
{
    /**
     * Obtener el estado de vencimiento de un producto
     */
    public static function getEstadoVencimiento(ProductoOficina $asignacion): string
    {
        if (!$asignacion->fecha_vencimiento) {
            return 'sin_fecha';
        }

        $diasRestantes = self::calcularDiasRestantes($asignacion->fecha_vencimiento);
        $diasCritico = max(0, (int) config('vida_util.dias_critico_vencimiento', 7));
        $diasAviso = max($diasCritico, (int) config('vida_util.dias_aviso_vencimiento', 30));
        
        if ($diasRestantes < 0) {
            return 'vencido';
        } elseif ($diasRestantes <= $diasCritico) {
            return 'critico';
        } elseif ($diasRestantes <= $diasAviso) {
            return 'por_vencer';
        } else {
            return 'buen_estado';
        }
    }

    /**
     * Obtener el badge CSS para el estado
     */
    public static function getBadgeEstado(string $estado): string
    {
        return match($estado) {
            'vencido' => 'bg-danger text-white',
            'critico' => 'bg-danger text-white',
            'por_vencer' => 'bg-warning text-white',
            'buen_estado' => 'bg-success text-white',
            'sin_fecha' => 'bg-secondary text-white',
            default => 'bg-secondary text-white'
        };
    }

    /**
     * Obtener el icono para el estado
     */
    public static function getIconoEstado(string $estado): string
    {
        return match($estado) {
            'vencido' => 'fas fa-times-circle',
            'critico' => 'fas fa-exclamation-triangle',
            'por_vencer' => 'fas fa-clock',
            'buen_estado' => 'fas fa-check-circle',
            'sin_fecha' => 'fas fa-question-circle',
            default => 'fas fa-question-circle'
        };
    }

    /**
     * Obtener el texto del estado
     */
    public static function getTextoEstado(string $estado): string
    {
        return match($estado) {
            'vencido' => 'Vencido',
            'critico' => 'Crítico',
            'por_vencer' => 'Por Vencer',
            'buen_estado' => 'Buen Estado',
            'sin_fecha' => 'Sin Fecha',
            default => 'Desconocido'
        };
    }

    /**
     * Calcular días restantes hasta vencimiento
     */
    public static function calcularDiasRestantes(Carbon $fechaVencimiento): int
    {
        return Carbon::now()->startOfDay()->diffInDays($fechaVencimiento->copy()->startOfDay(), false);
    }

    /**
     * Verificar si un producto necesita atención
     */
    public static function necesitaAtencion(ProductoOficina $asignacion): bool
    {
        if ($asignacion->estado === 'para_revision') {
            return true;
        }

        $estado = self::getEstadoVencimiento($asignacion);
        return in_array($estado, ['vencido', 'critico', 'por_vencer']);
    }

    /**
     * Obtener el nivel de prioridad
     */
    public static function getNivelPrioridad(string $estado): int
    {
        return match($estado) {
            'vencido' => 1, // Máxima prioridad
            'critico' => 2,
            'por_vencer' => 3,
            'buen_estado' => 4,
            'sin_fecha' => 5, // Mínima prioridad
            default => 5
        };
    }

    /**
     * Formatear fecha de vencimiento para mostrar
     */
    public static function formatearFechaVencimiento(Carbon $fecha): string
    {
        $diasRestantes = self::calcularDiasRestantes($fecha);
        
        if ($diasRestantes < 0) {
            return $fecha->format('d/m/Y') . ' (Vencido hace ' . abs($diasRestantes) . ' días)';
        } elseif ($diasRestantes == 0) {
            return $fecha->format('d/m/Y') . ' (Vence hoy)';
        } elseif ($diasRestantes == 1) {
            return $fecha->format('d/m/Y') . ' (Vence mañana)';
        } else {
            return $fecha->format('d/m/Y') . ' (' . $diasRestantes . ' días restantes)';
        }
    }

    /**
     * Obtener el color del texto según el estado
     */
    public static function getColorTexto(string $estado): string
    {
        return match($estado) {
            'vencido' => 'text-danger',
            'critico' => 'text-danger',
            'por_vencer' => 'text-warning',
            'buen_estado' => 'text-success',
            'sin_fecha' => 'text-muted',
            default => 'text-muted'
        };
    }

    /**
     * Verificar si es un producto crítico
     */
    public static function esCritico(ProductoOficina $asignacion): bool
    {
        if (!$asignacion->fecha_vencimiento) {
            return false;
        }

        $diasCritico = max(0, (int) config('vida_util.dias_critico_vencimiento', 7));
        $diasRestantes = self::calcularDiasRestantes($asignacion->fecha_vencimiento);
        return $diasRestantes <= $diasCritico && $diasRestantes >= 0;
    }

    /**
     * Obtener resumen de estado
     */
    public static function getResumenEstado(ProductoOficina $asignacion): array
    {
        $estado = self::getEstadoVencimiento($asignacion);
        
        return [
            'estado' => $estado,
            'texto' => self::getTextoEstado($estado),
            'badge' => self::getBadgeEstado($estado),
            'icono' => self::getIconoEstado($estado),
            'color' => self::getColorTexto($estado),
            'prioridad' => self::getNivelPrioridad($estado),
            'necesita_atencion' => self::necesitaAtencion($asignacion),
            'es_critico' => self::esCritico($asignacion)
        ];
    }
}









