<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Oficina;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class ProductosPruebaGrupoOficinaSeeder extends Seeder
{
    private const CODIGO_BARRAS_GRUPO = 'PRUEBA-OFC3-GRP-001';

    public function run(): void
    {
        $oficina = Oficina::query()
            ->where('nombre', 'like', '%Oficina prueba%')
            ->first();

        if ($oficina === null) {
            $this->command?->error('No se encontró la oficina «Oficina prueba».');

            return;
        }

        $categoriaId = Categoria::query()->value('id');
        if ($categoriaId === null) {
            $this->command?->error('No hay categorías en el sistema.');

            return;
        }

        $asignadoPor = User::query()->orderBy('id')->value('id');
        if ($asignadoPor === null) {
            $this->command?->error('No hay usuarios en el sistema.');

            return;
        }

        $unidades = [
            ['serie' => 'SN-PRB-001', 'nombre' => 'Silla ergonómica prueba #1'],
            ['serie' => 'SN-PRB-002', 'nombre' => 'Silla ergonómica prueba #2'],
            ['serie' => 'SN-PRB-003', 'nombre' => 'Silla ergonómica prueba #3'],
        ];

        DB::transaction(function () use ($oficina, $categoriaId, $asignadoPor, $unidades): void {
            foreach ($unidades as $unidad) {
                $existente = Producto::query()
                    ->where('codigo_barras', self::CODIGO_BARRAS_GRUPO)
                    ->where('numero_serie', $unidad['serie'])
                    ->first();

                if ($existente !== null) {
                    $producto = $existente;
                } else {
                    $producto = Producto::create([
                        'tipo' => 'tangible',
                        'es_fungible' => false,
                        'es_hechizo' => false,
                        'codigo_barras' => self::CODIGO_BARRAS_GRUPO,
                        'numero_serie' => $unidad['serie'],
                        'nombre' => $unidad['nombre'],
                        'descripcion' => 'Producto de prueba para agrupación por identificador en Oficina prueba.',
                        'categoria_id' => $categoriaId,
                        'departamento_id' => $oficina->departamento_id,
                        'oficina_id' => $oficina->id,
                        'cantidad_agregada' => 1,
                        'stock_minimo' => 0,
                        'unidad_medida' => 'unidad',
                        'precio_compra' => 45000,
                        'precio_unitario' => 45000,
                        'precio_total_lote' => 45000,
                        'estado' => 'asignado',
                        'estado_fisico' => 'bueno',
                        'fecha_adquisicion' => now()->subMonths(2),
                        'fecha_vencimiento' => now()->addYears(2),
                        'marca' => 'Prueba',
                        'ubicacion_fisica' => 'oficina',
                        'origen_ingreso' => 'creacion_directa',
                    ]);
                }

                $yaAsignado = ProductoOficina::query()
                    ->where('producto_id', $producto->id)
                    ->where('oficina_id', $oficina->id)
                    ->where('estado', 'activa')
                    ->exists();

                if ($yaAsignado) {
                    continue;
                }

                ProductoOficina::create([
                    'producto_id' => $producto->id,
                    'oficina_id' => $oficina->id,
                    'cantidad_asignada' => 1,
                    'observaciones' => 'Asignación de prueba — mismo identificador '.$producto->codigo_barras,
                    'estado' => 'activa',
                    'estado_placa' => 'no_verificada',
                    'asignado_por' => $asignadoPor,
                    'fecha_asignacion' => now(),
                ]);

                $producto->update([
                    'departamento_id' => $oficina->departamento_id,
                    'oficina_id' => $oficina->id,
                    'estado' => 'asignado',
                ]);
            }
        });

        $this->command?->info(sprintf(
            'Listo: %d unidades con identificador %s en «%s» (ID %d).',
            count($unidades),
            self::CODIGO_BARRAS_GRUPO,
            $oficina->nombre,
            $oficina->id
        ));
    }
}
