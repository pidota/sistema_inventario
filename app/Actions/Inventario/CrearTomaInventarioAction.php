<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\ProductoOficina;
use App\Models\TomaInventario;
use App\Models\TomaInventarioDetalle;
use App\Models\TomaInventarioOficina;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class CrearTomaInventarioAction
{
    /**
     * @param array{codigo_periodo:string,fecha_inicio:string,fecha_cierre_programada:string,observaciones:?string} $data
     */
    public function execute(array $data, User $creador): TomaInventario
    {
        return DB::transaction(function () use ($data, $creador): TomaInventario {
            $toma = TomaInventario::create([
                'codigo_periodo' => $data['codigo_periodo'],
                'fecha_inicio' => $data['fecha_inicio'],
                'fecha_cierre_programada' => $data['fecha_cierre_programada'],
                'estado' => 'en_proceso',
                'observaciones' => $data['observaciones'] ?: null,
                'creado_por' => $creador->id,
            ]);

            $asignacionesActivas = ProductoOficina::query()
                ->where('estado', 'activa')
                ->where('cantidad_asignada', '>', 0)
                ->whereNotNull('oficina_id')
                ->with(['producto', 'oficina'])
                ->orderBy('oficina_id')
                ->get()
                ->groupBy('oficina_id');

            foreach ($asignacionesActivas as $oficinaId => $asignaciones) {
                $tomaOficina = TomaInventarioOficina::create([
                    'toma_inventario_id' => $toma->id,
                    'oficina_id' => (int) $oficinaId,
                    'estado' => 'pendiente',
                ]);

                $detalles = $asignaciones->map(function (ProductoOficina $asignacion) use ($tomaOficina): array {
                    return [
                        'toma_inventario_oficina_id' => $tomaOficina->id,
                        'producto_oficina_id' => $asignacion->id,
                        'resultado' => 'pendiente',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                })->all();

                TomaInventarioDetalle::insert($detalles);
            }

            return $toma;
        });
    }
}
