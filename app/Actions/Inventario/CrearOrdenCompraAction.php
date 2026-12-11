<?php

namespace App\Actions\Inventario;

use App\Models\AnexoOrdenCompra;
use App\Models\OrdenCompra;
use App\Support\OrdenCompraOrigen;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CrearOrdenCompraAction
{
    public function __construct(
        private readonly AsegurarLoteRecepcionDesdeOrdenCompraAction $asegurarLoteRecepcion,
    ) {}

    /**
     * @param  array{
     *     numero_orden: string,
     *     proveedor_id: int,
     *     fecha_orden: string,
     *     fuente_financiamiento?: string|int|float|null,
     *     numero_factura?: string|null,
     *     origen_creador: string,
     * }  $datos
     */
    public function execute(
        array $datos,
        ?UploadedFile $factura = null,
        ?UploadedFile $boleta = null,
    ): OrdenCompra {
        $payload = [
            'numero_orden' => $datos['numero_orden'],
            'proveedor_id' => $datos['proveedor_id'],
            'fecha_orden' => $datos['fecha_orden'],
            'fuente_financiamiento' => $datos['fuente_financiamiento'],
            'numero_factura' => filled($datos['numero_factura'] ?? null)
                ? trim((string) $datos['numero_factura'])
                : null,
            'usuario_id' => Auth::id(),
            'origen_creador' => $datos['origen_creador'] ?? OrdenCompraOrigen::INVENTARIO,
        ];

        if ($factura !== null) {
            $nombreArchivo = 'factura_'.time().'_'.$factura->getClientOriginalName();
            $factura->storeAs('facturas_compra', $nombreArchivo, 'public');
            $payload['documento_factura'] = $nombreArchivo;
        }

        $orden = OrdenCompra::create($payload);

        if ($boleta !== null) {
            $this->guardarBoletaComoAnexo($orden, $boleta);
        }

        $this->asegurarLoteRecepcion->execute($orden);
        $orden = $orden->fresh(['loteRecepcion']);
        if ($orden->loteRecepcion === null) {
            $this->asegurarLoteRecepcion->execute($orden);
        }

        return $orden->fresh(['proveedor', 'usuario', 'anexos', 'loteRecepcion']);
    }

    private function guardarBoletaComoAnexo(OrdenCompra $orden, UploadedFile $boleta): void
    {
        $extension = $boleta->getClientOriginalExtension();
        $nombreOriginal = pathinfo($boleta->getClientOriginalName(), PATHINFO_FILENAME);
        $nombreArchivo = 'anexo_'.$orden->id.'_'.time().'_'.uniqid().'.'.$extension;
        $ruta = $boleta->storeAs('anexos_compra', $nombreArchivo, 'public');

        AnexoOrdenCompra::create([
            'orden_compra_id' => $orden->id,
            'nombre_archivo' => $nombreOriginal.'.'.$extension,
            'ruta_archivo' => $ruta,
            'tipo_documento' => 'boleta',
            'extension' => $extension,
            'tamanio' => $boleta->getSize(),
            'usuario_id' => Auth::id(),
        ]);
    }
}
