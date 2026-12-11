<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\HistorialCompra;
use App\Models\IncidenciaInventario;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\SalidaTemporalProducto;
use App\Models\SolicitudTraspasoProducto;
use App\Models\TomaInventarioDetalle;
use Illuminate\Support\Facades\DB;

final class FusionarIdentificadoresCatalogoAction
{
    /**
     * Absorbe un catálogo duplicado en el destino: elimina todas las unidades del origen
     * porque son el mismo artículo cargado dos veces por error. Las unidades del destino no cambian.
     *
     * @return array{
     *     unidades_eliminadas: int,
     *     unidades_destino: int,
     *     asignaciones_eliminadas: int,
     *     identificador_destino: string,
     *     tipo: string,
     *     identificador_origen: string
     * }
     */
    public function execute(string $tipoDestino, string $identificadorDestino, int $productoOrigenId): array
    {
        return DB::transaction(function () use ($tipoDestino, $identificadorDestino, $productoOrigenId): array {
            $tipoDestino = (string) $tipoDestino;
            $identificadorDestino = trim($identificadorDestino);

            if (! in_array($tipoDestino, ['tangible', 'intangible'], true) || $identificadorDestino === '') {
                throw new \RuntimeException('El identificador destino no es válido.');
            }

            $referenciaDestino = $tipoDestino === 'intangible'
                ? Producto::referenciaCatalogoPorIdentificador('intangible', null, $identificadorDestino)
                : Producto::referenciaCatalogoPorIdentificador('tangible', $identificadorDestino);

            if ($referenciaDestino === null) {
                throw new \RuntimeException('No se encontró el identificador destino de catálogo.');
            }

            $origen = Producto::query()->find($productoOrigenId);

            if ($origen === null) {
                throw new \RuntimeException('No se encontró la unidad de origen indicada.');
            }

            $identificadorOrigen = $origen->tipo === 'intangible'
                ? trim((string) ($origen->nro_licencia ?? ''))
                : trim((string) ($origen->codigo_barras ?? ''));

            if ($identificadorOrigen === '') {
                throw new \RuntimeException('La unidad de origen no tiene código de barras ni licencia de catálogo.');
            }

            if ($origen->tipo !== $tipoDestino) {
                throw new \RuntimeException(
                    'No se puede fusionar: el tipo del origen ('.$origen->tipo.') no coincide con el destino ('.$tipoDestino.').'
                );
            }

            if ($identificadorOrigen === $identificadorDestino) {
                throw new \RuntimeException('Esa unidad ya pertenece a este identificador de catálogo.');
            }

            $idsDestino = Producto::queryPorIdentificadorCatalogo($tipoDestino, $identificadorDestino)
                ->pluck('id');

            $productosOrigen = Producto::queryPorIdentificadorCatalogo($origen->tipo, $identificadorOrigen)
                ->orderBy('id')
                ->get();

            if ($productosOrigen->isEmpty()) {
                throw new \RuntimeException('No hay unidades en el catálogo de origen.');
            }

            $idsOrigen = $productosOrigen->pluck('id');

            if ($idsOrigen->intersect($idsDestino)->isNotEmpty()) {
                throw new \RuntimeException('El origen y el destino comparten unidades; no se puede fusionar.');
            }

            $asignacionesEliminadas = (int) ProductoOficina::query()
                ->whereIn('producto_id', $idsOrigen)
                ->count();

            $eliminados = 0;

            foreach ($productosOrigen as $productoDuplicado) {
                $this->eliminarUnidadDuplicada($productoDuplicado);
                $eliminados++;
            }

            return [
                'unidades_eliminadas' => $eliminados,
                'unidades_destino' => $idsDestino->count(),
                'asignaciones_eliminadas' => $asignacionesEliminadas,
                'identificador_destino' => $identificadorDestino,
                'tipo' => $tipoDestino,
                'identificador_origen' => $identificadorOrigen,
            ];
        });
    }

    private function eliminarUnidadDuplicada(Producto $producto): void
    {
        $asignacionIds = ProductoOficina::query()
            ->where('producto_id', $producto->id)
            ->pluck('id');

        if ($asignacionIds->isNotEmpty()) {
            SalidaTemporalProducto::query()->whereIn('producto_oficina_id', $asignacionIds)->delete();
            SolicitudTraspasoProducto::query()->whereIn('producto_oficina_id', $asignacionIds)->delete();
            IncidenciaInventario::query()->whereIn('producto_oficina_id', $asignacionIds)->delete();
            TomaInventarioDetalle::query()->whereIn('producto_oficina_id', $asignacionIds)->delete();
        }

        SalidaTemporalProducto::query()->where('producto_id', $producto->id)->delete();
        SolicitudTraspasoProducto::query()->where('producto_id', $producto->id)->delete();
        IncidenciaInventario::query()->where('producto_id', $producto->id)->delete();
        ProductoOficina::query()->where('producto_id', $producto->id)->delete();
        HistorialCompra::query()->where('producto_id', $producto->id)->delete();
        $producto->delete();
    }
}
