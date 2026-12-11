<?php

namespace App\Services;

use App\Models\Oficina;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\User;
use App\Support\ProductoEstado;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InventarioAsignacionService
{
    public function __construct(
        private readonly LoteSyncService $loteSyncService,
        private readonly InventarioQrService $inventarioQrService,
    ) {}

    public function guardarAsignacion(User $usuario, array $data): string
    {
        $oficinaDestino = Oficina::with('departamento')->find((int) $data['oficina_id']);
        if (! $oficinaDestino) {
            throw new \RuntimeException('La oficina seleccionada no existe');
        }

        $producto = Producto::find((int) $data['producto_id']);
        if (! $producto) {
            throw new \RuntimeException('El producto seleccionado no existe.');
        }

        $this->validarProductoAsignable($producto);

        $cantidadAsignada = (int) $data['cantidad_asignada'];
        $stockDisponible = $producto->cantidadDisponibleActual();
        if ($stockDisponible < $cantidadAsignada) {
            $stockDisponible = $producto->cantidadDisponibleCatalogo();
        }
        if ($stockDisponible < $cantidadAsignada) {
            throw new \RuntimeException(
                'No hay suficiente stock disponible. Stock disponible: '.$stockDisponible
            );
        }

        return DB::transaction(function () use ($data, $producto, $oficinaDestino, $usuario, $cantidadAsignada): string {
            $aumentarStock = (bool) ($data['aumentar_stock'] ?? false);
            $asignacionExistenteId = isset($data['asignacion_existente_id']) ? (int) $data['asignacion_existente_id'] : null;

            if ($aumentarStock && $asignacionExistenteId) {
                $mensaje = $this->aumentarAsignacionExistente(
                    $data,
                    $producto,
                    $oficinaDestino,
                    $cantidadAsignada,
                    $asignacionExistenteId
                );
            } else {
                $this->distribuirAsignacion(
                    $usuario,
                    $producto,
                    $oficinaDestino,
                    $cantidadAsignada,
                    $data['observaciones'] ?? null
                );

                $mensaje = 'Producto asignado exitosamente a la oficina '.$oficinaDestino->nombre;
            }

            $this->inventarioQrService->sincronizarEstadoQrOficina(
                (int) $oficinaDestino->id,
                (int) $usuario->id,
            );

            return $mensaje;
        });
    }

    public function guardarAsignacionMasiva(User $usuario, array $data): string
    {
        $oficinaDestino = Oficina::with('departamento')->find((int) $data['oficina_id']);
        if (! $oficinaDestino) {
            throw new \RuntimeException('La oficina seleccionada no existe');
        }

        $items = collect($data['items'] ?? []);
        $cantidadSolicitadaPorProducto = $items
            ->groupBy(fn ($item) => (int) ($item['producto_id'] ?? 0))
            ->map(fn ($lineas) => $lineas->sum(fn ($linea) => (int) ($linea['cantidad_asignada'] ?? 0)));

        DB::transaction(function () use ($cantidadSolicitadaPorProducto, $items, $oficinaDestino, $usuario): void {
            foreach ($cantidadSolicitadaPorProducto as $productoId => $cantidadSolicitadaTotal) {
                $producto = Producto::find($productoId);
                if (! $producto) {
                    throw new \RuntimeException('Producto no encontrado en el carrito.');
                }

                $this->validarProductoAsignable($producto);

                $stockDisponible = $producto->cantidadDisponibleCatalogo();
                if ($stockDisponible < $cantidadSolicitadaTotal) {
                    throw new \RuntimeException(
                        'Stock insuficiente para "'.$producto->nombre.'". Disponible: '.$stockDisponible.', solicitado: '.$cantidadSolicitadaTotal.'.'
                    );
                }
            }

            foreach ($items as $item) {
                $producto = Producto::find($item['producto_id']);
                if (! $producto) {
                    throw new \RuntimeException('Producto no encontrado en el carrito.');
                }

                $this->distribuirAsignacion(
                    $usuario,
                    $producto,
                    $oficinaDestino,
                    (int) ($item['cantidad_asignada'] ?? 0),
                    $item['observaciones'] ?? null
                );
            }

            $this->inventarioQrService->sincronizarEstadoQrOficina(
                (int) $oficinaDestino->id,
                (int) $usuario->id,
            );
        });

        return 'Asignación masiva completada. Se asignaron '.count($data['items'] ?? []).' producto(s) a la oficina '.$oficinaDestino->nombre.'.';
    }

    private function validarProductoAsignable(Producto $producto): void
    {
        if ($producto->estado === 'pendiente_decreto_alta') {
            throw new \RuntimeException('No se puede asignar este producto porque está pendiente de decreto de alta.');
        }

        if ($producto->estado === 'pendiente_decreto_baja') {
            throw new \RuntimeException('No se puede asignar este producto porque está pendiente de decreto de baja.');
        }

        if (in_array($producto->estado, ['dado_de_baja', 'donado', 'rematado'], true)) {
            throw new \RuntimeException('No se puede asignar un producto dado de baja, donado o rematado.');
        }

        if (! ProductoEstado::esOperativoComoDisponible($producto->estado) && $producto->estado !== 'asignado') {
            throw new \RuntimeException('No se puede asignar un producto en el estado actual.');
        }

        $finVida = ($producto->tipo ?? 'tangible') === 'intangible'
            ? ($producto->fecha_vencimiento_licencia ? Carbon::parse($producto->fecha_vencimiento_licencia) : null)
            : $producto->fechaFinVidaUtilReporte();

        if ($finVida && $finVida->lt(now()->startOfDay())) {
            throw new \RuntimeException('No se puede asignar un producto vencido. El producto venció el '.$finVida->format('d/m/Y'));
        }
    }

    private function aumentarAsignacionExistente(
        array $data,
        Producto $producto,
        Oficina $oficinaDestino,
        int $cantidadAsignada,
        int $asignacionExistenteId
    ): string {
        $asignacionExistente = ProductoOficina::find($asignacionExistenteId);
        if (! $asignacionExistente) {
            throw new \RuntimeException('La asignación existente no se encontró');
        }
        if ((int) $asignacionExistente->oficina_id !== (int) $data['oficina_id']) {
            throw new \RuntimeException('La asignación existente no corresponde a la oficina seleccionada');
        }

        $productoActual = Producto::find((int) $data['producto_id']);
        $productoExistente = $asignacionExistente->producto;
        if (! $productoActual || $productoActual->codigo_barras !== $productoExistente->codigo_barras) {
            throw new \RuntimeException('Los productos no tienen el mismo código de barras');
        }

        $asignacionExistente->increment('cantidad_asignada', $cantidadAsignada);

        $datosActualizacion = ['updated_at' => now()];
        if (! empty($data['observaciones'])) {
            $observacionesActuales = $asignacionExistente->observaciones;
            $datosActualizacion['observaciones'] = $observacionesActuales
                ? $observacionesActuales."\n[Actualizado: ".now()->format('d/m/Y H:i').'] '.$data['observaciones']
                : $data['observaciones'];
        }
        $asignacionExistente->update($datosActualizacion);

        $producto->update([
            'departamento_id' => $oficinaDestino->departamento_id,
            'oficina_id' => $oficinaDestino->id,
        ]);
        $this->loteSyncService->sincronizarDesdeProducto($producto);

        return 'Stock aumentado exitosamente. Nueva cantidad total: '.$asignacionExistente->cantidad_asignada.' (actualizado el '.now()->format('d/m/Y H:i').')';
    }

    /**
     * Reparte la cantidad solicitada entre las unidades disponibles del catálogo.
     */
    private function distribuirAsignacion(
        User $usuario,
        Producto $productoReferencia,
        Oficina $oficinaDestino,
        int $cantidadTotal,
        ?string $observaciones
    ): void {
        if ($cantidadTotal <= 0) {
            throw new \RuntimeException('La cantidad a asignar debe ser mayor a 0.');
        }

        $restante = $cantidadTotal;
        $unidades = $productoReferencia->unidadesDisponiblesParaAsignacion();

        foreach ($unidades as $unidad) {
            if ($restante <= 0) {
                break;
            }

            $capacidadUnidad = $unidad->cantidadDisponibleActual();
            if ($capacidadUnidad <= 0) {
                continue;
            }

            $cantidadDeEstaUnidad = min($restante, $capacidadUnidad);
            $estadoAsignacion = $unidad->estado === 'reingresado' ? 'reingresado' : 'activa';

            ProductoOficina::create([
                'producto_id' => $unidad->id,
                'oficina_id' => $oficinaDestino->id,
                'cantidad_asignada' => $cantidadDeEstaUnidad,
                'observaciones' => $observaciones,
                'estado' => $estadoAsignacion,
                'asignado_por' => $usuario->id,
                'fecha_asignacion' => now(),
            ]);

            $unidad->update([
                'departamento_id' => $oficinaDestino->departamento_id,
                'oficina_id' => $oficinaDestino->id,
            ]);
            $this->loteSyncService->sincronizarDesdeProducto($unidad);

            $restante -= $cantidadDeEstaUnidad;
        }

        if ($restante > 0) {
            throw new \RuntimeException(
                'No hay suficiente stock disponible. Faltaron '.$restante.' unidad(es) por asignar.'
            );
        }
    }
}
