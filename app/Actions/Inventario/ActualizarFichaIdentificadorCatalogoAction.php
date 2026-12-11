<?php



declare(strict_types=1);



namespace App\Actions\Inventario;



use App\Models\Producto;

use Illuminate\Support\Facades\DB;



final class ActualizarFichaIdentificadorCatalogoAction

{

    /**

     * Actualiza la ficha de referencia del identificador y, si cambian tipo o código/licencia,

     * reagrupa todas las unidades del catálogo con el nuevo identificador.

     *

     * @param  array{

     *     tipo_original: string,

     *     identificador_original: string,

     *     tipo: string,

     *     identificador: string,

     *     nombre: string,

     *     marca?: string|null,

     *     descripcion?: string|null,

     *     categoria_id?: int|null,

     *     es_fungible?: bool,

     *     unidad_medida?: string|null,

     *     stock_minimo?: int|null

     * }  $datos

     */

    public function execute(array $datos): Producto

    {

        return DB::transaction(function () use ($datos): Producto {

            $tipoOriginal = (string) $datos['tipo_original'];

            $identificadorOriginal = trim((string) $datos['identificador_original']);

            $tipoNuevo = (string) $datos['tipo'];

            $identificadorNuevo = trim((string) $datos['identificador']);



            $idsGrupo = Producto::queryPorIdentificadorCatalogo($tipoOriginal, $identificadorOriginal)

                ->pluck('id');



            if ($idsGrupo->isEmpty()) {

                throw new \RuntimeException('No se encontró el identificador de catálogo indicado.');

            }



            $cambioIdentificador = $tipoNuevo !== $tipoOriginal || $identificadorNuevo !== $identificadorOriginal;



            if ($cambioIdentificador) {

                $conflicto = Producto::queryPorIdentificadorCatalogo($tipoNuevo, $identificadorNuevo)

                    ->whereNotIn('id', $idsGrupo)

                    ->exists();



                if ($conflicto) {

                    throw new \RuntimeException('Ya existe otro grupo de catálogo con ese tipo e identificador.');

                }



                $actualizacionGrupo = $tipoNuevo === 'intangible'

                    ? [

                        'tipo' => 'intangible',

                        'nro_licencia' => $identificadorNuevo,

                        'codigo_barras' => null,

                    ]

                    : [

                        'tipo' => 'tangible',

                        'codigo_barras' => $identificadorNuevo,

                        'nro_licencia' => null,

                    ];



                Producto::query()

                    ->whereIn('id', $idsGrupo)

                    ->update($actualizacionGrupo);

            }



            $referenciaId = (int) $idsGrupo->min();

            $referencia = Producto::query()->find($referenciaId);



            if ($referencia === null) {

                throw new \RuntimeException('No se pudo cargar la unidad de referencia del catálogo.');

            }



            $stockMinimo = array_key_exists('stock_minimo', $datos) && $datos['stock_minimo'] !== null

                ? max(0, (int) $datos['stock_minimo'])

                : null;



            $referencia->update([

                'nombre' => (string) $datos['nombre'],

                'marca' => $datos['marca'] ?? null,

                'descripcion' => $datos['descripcion'] ?? null,

                'categoria_id' => $datos['categoria_id'] ?? null,

                'es_fungible' => (bool) ($datos['es_fungible'] ?? false),

                'unidad_medida' => filled($datos['unidad_medida'] ?? null)

                    ? (string) $datos['unidad_medida']

                    : $referencia->unidad_medida,

            ]);



            if ($stockMinimo !== null) {

                $referencia->update(['stock_minimo' => $stockMinimo]);



                if ($tipoNuevo === 'intangible') {

                    Producto::propagarStockMinimoCatalogo('intangible', null, $identificadorNuevo, $stockMinimo);

                } else {

                    Producto::propagarStockMinimoCatalogo('tangible', $identificadorNuevo, null, $stockMinimo);

                }

            }



            return $referencia->fresh(['categoria']);

        });

    }

}

