<?php

declare(strict_types=1);

namespace App\Support;

final class PanelPorRol
{
    public static function rutaInicio(?string $rol): ?string
    {
        return match ($rol) {
            'admin' => 'dashboard',
            'encargado_inventario' => 'inventario.dashboard',
            'director' => 'director.dashboard',
            'funcionario' => 'funcionario.dashboard',
            'directora_finanzas' => 'finanzas.solicitudes-baja.index',
            'adquisiciones' => 'adquisiciones.ordenes-compra.index',
            'adquisiciones_finanzas' => 'adquisiciones-finanzas.ordenes-compra.index',
            'control_interno' => 'control-interno.solicitudes-baja.index',
            'administrador_municipal' => 'admin-municipal.traspaso-productos.index',
            default => null,
        };
    }
}
