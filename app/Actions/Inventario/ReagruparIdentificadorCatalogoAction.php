<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Producto;
use Illuminate\Support\Facades\DB;

/**
 * Reagrupa unidades existentes bajo un mismo identificador de catálogo
 * (sin eliminar unidades). Útil cuando el mismo tipo de bien se cargó con
 * códigos distintos pero debe compartir catálogo (ej. varias impresoras → código 36).
 */
final class ReagruparIdentificadorCatalogoAction
{
    /**
     * @param  array<int, int>  $productoIds
     * @return array{actualizados: int, identificador_destino: string, nombre_catalogo: string}
     */
    public function execute(
        string $tipo,
        string $identificadorDestino,
        array $productoIds,
        string $nombreCatalogo,
        ?int $categoriaIdReferencia = null,
        ?string $unidadMedidaReferencia = null,
    ): array {
        $identificadorDestino = trim($identificadorDestino);
        $nombreCatalogo = trim($nombreCatalogo);

        if (! in_array($tipo, ['tangible', 'intangible'], true) || $identificadorDestino === '' || $nombreCatalogo === '') {
            throw new \InvalidArgumentException('Tipo, identificador destino y nombre de catálogo son obligatorios.');
        }

        $productoIds = collect($productoIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        if ($productoIds === []) {
            throw new \InvalidArgumentException('Debe indicar al menos un producto a reagrupar.');
        }

        return DB::transaction(function () use (
            $tipo,
            $identificadorDestino,
            $productoIds,
            $nombreCatalogo,
            $categoriaIdReferencia,
            $unidadMedidaReferencia,
        ): array {
            $productos = Producto::query()
                ->whereIn('id', $productoIds)
                ->where('tipo', $tipo)
                ->orderBy('id')
                ->get();

            if ($productos->count() !== count($productoIds)) {
                throw new \RuntimeException('Algunos productos no existen o no coinciden con el tipo indicado.');
            }

            $referenciaDestino = Producto::referenciaCatalogoPorIdentificador(
                $tipo,
                $tipo === 'tangible' ? $identificadorDestino : null,
                $tipo === 'intangible' ? $identificadorDestino : null,
            );

            $categoriaId = $categoriaIdReferencia ?? $referenciaDestino?->categoria_id;
            $unidadMedida = $unidadMedidaReferencia ?? $referenciaDestino?->unidad_medida ?? 'unidad';
            $esFungible = (bool) ($referenciaDestino?->es_fungible ?? false);

            $actualizados = 0;

            foreach ($productos as $producto) {
                $datos = [
                    'nombre' => $nombreCatalogo,
                    'categoria_id' => $categoriaId,
                    'unidad_medida' => $unidadMedida,
                    'es_fungible' => $esFungible,
                ];

                if ($tipo === 'tangible') {
                    $datos['codigo_barras'] = $identificadorDestino;
                    $datos['nro_licencia'] = null;
                } else {
                    $datos['nro_licencia'] = $identificadorDestino;
                    $datos['codigo_barras'] = null;
                }

                // marca y descripcion se conservan por unidad (modelo distinto).
                $producto->update($datos);
                $actualizados++;
            }

            if ($referenciaDestino !== null && $referenciaDestino->stock_minimo !== null) {
                Producto::propagarStockMinimoCatalogo(
                    $tipo,
                    $tipo === 'tangible' ? $identificadorDestino : null,
                    $tipo === 'intangible' ? $identificadorDestino : null,
                    (int) $referenciaDestino->stock_minimo,
                );
            }

            return [
                'actualizados' => $actualizados,
                'identificador_destino' => $identificadorDestino,
                'nombre_catalogo' => $nombreCatalogo,
            ];
        });
    }
}
