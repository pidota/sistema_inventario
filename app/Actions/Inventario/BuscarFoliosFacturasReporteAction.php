<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\OrdenCompra;
use App\Models\Producto;
use Illuminate\Support\Collection;

final class BuscarFoliosFacturasReporteAction
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function execute(?string $termino, int $limite = 30): array
    {
        $termino = trim((string) $termino);
        $limite = max(5, min($limite, 50));

        $desdeFolio = Producto::query()
            ->selectRaw('folio as documento, NULL as numero_orden, COUNT(*) as unidades, MAX(productos.id) as ref_id')
            ->whereNotNull('folio')
            ->where('folio', '!=', '')
            ->when($termino !== '', fn ($q) => $q->where('folio', 'like', '%'.$termino.'%'))
            ->groupBy('folio')
            ->orderByDesc('unidades')
            ->limit($limite)
            ->get()
            ->map(fn (object $row): array => $this->mapearFila(
                (string) $row->documento,
                (int) $row->unidades,
                'folio_producto',
                $row->numero_orden ? (string) $row->numero_orden : null,
            ));

        $desdeOc = OrdenCompra::query()
            ->selectRaw('ordenes_compra.numero_factura as documento, ordenes_compra.numero_orden, COUNT(productos.id) as unidades, MAX(ordenes_compra.id) as ref_id')
            ->leftJoin('productos', 'productos.orden_compra_id', '=', 'ordenes_compra.id')
            ->whereNotNull('ordenes_compra.numero_factura')
            ->where('ordenes_compra.numero_factura', '!=', '')
            ->when($termino !== '', fn ($q) => $q->where('ordenes_compra.numero_factura', 'like', '%'.$termino.'%'))
            ->groupBy('ordenes_compra.numero_factura', 'ordenes_compra.numero_orden')
            ->orderByDesc('unidades')
            ->orderByDesc('ordenes_compra.id')
            ->limit($limite)
            ->get()
            ->map(fn (object $row): array => $this->mapearFila(
                (string) $row->documento,
                (int) $row->unidades,
                'factura_oc',
                filled($row->numero_orden) ? (string) $row->numero_orden : null,
            ));

        return $this->fusionarResultados($desdeFolio, $desdeOc)
            ->sortByDesc('unidades')
            ->take($limite)
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $folios
     * @param  Collection<int, array<string, mixed>>  $facturas
     * @return Collection<int, array<string, mixed>>
     */
    private function fusionarResultados(Collection $folios, Collection $facturas): Collection
    {
        $fusionados = collect();

        foreach ($folios->concat($facturas) as $item) {
            $clave = mb_strtolower((string) $item['id']);
            $existente = $fusionados->get($clave);

            if ($existente === null) {
                $fusionados->put($clave, $item);

                continue;
            }

            $existente['unidades'] = (int) $existente['unidades'] + (int) $item['unidades'];
            if ($existente['numero_orden'] === null && $item['numero_orden'] !== null) {
                $existente['numero_orden'] = $item['numero_orden'];
                $existente['origen'] = 'factura_oc';
            }

            $fusionados->put($clave, $existente);
        }

        return $fusionados->values();
    }

    /**
     * @return array<string, mixed>
     */
    private function mapearFila(string $documento, int $unidades, string $origen, ?string $numeroOrden): array
    {
        return [
            'id' => $documento,
            'text' => $documento,
            'folio' => $documento,
            'origen' => $origen,
            'numero_orden' => $numeroOrden,
            'unidades' => $unidades,
        ];
    }
}
