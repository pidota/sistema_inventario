<?php

namespace App\Services;

use App\Models\Producto;

class InventarioDashboardStatsService
{
    public function diasAvisoVencimiento(): int
    {
        return max(1, (int) config('vida_util.dias_aviso_vencimiento', 30));
    }

    public function productosPorVencerDisponibles(int $dias): int
    {
        return Producto::query()
            ->where('estado', 'disponible')
            ->whereNotNull('fecha_vencimiento')
            ->where('fecha_vencimiento', '<=', now()->addDays($dias))
            ->where('fecha_vencimiento', '>', now())
            ->count();
    }
}

