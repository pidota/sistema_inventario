<?php

namespace App\Actions\Inventario;

use App\Http\Requests\Inventario\StoreVehiculoIngresoRequest;
use App\Models\HistorialCompra;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final class RegistrarIngresoVehiculoAction
{
    public function execute(StoreVehiculoIngresoRequest $request): Producto
    {
        return DB::transaction(function () use ($request): Producto {
            $descripcionBase = trim((string) $request->validated('descripcion', ''));
            $modelo = trim((string) $request->validated('modelo', ''));

            $detallesVehiculo = collect([
                $modelo !== '' ? 'Modelo: '.$modelo : null,
                'Tipo vehículo: '.$request->validated('tipo_vehiculo'),
                'Año fabricación: '.$request->validated('anio_fabricacion'),
                'Patente: '.$request->validated('patente'),
                'Motor: '.$request->validated('numero_motor'),
                'Chasis: '.$request->validated('numero_chasis'),
                'Combustible: '.ucfirst($request->validated('tipo_combustible')),
            ])->filter()->implode(' | ');

            $descripcionFinal = $descripcionBase !== ''
                ? $descripcionBase.' | '.$detallesVehiculo
                : $detallesVehiculo;

            $patente = strtoupper((string) $request->validated('patente'));

            $producto = Producto::create([
                'tipo' => 'tangible',
                'es_vehiculo' => true,
                'es_fungible' => false,
                'es_hechizo' => false,
                'tipo_vehiculo' => $request->validated('tipo_vehiculo'),
                'anio_fabricacion' => (int) $request->validated('anio_fabricacion'),
                'patente' => $patente,
                'numero_motor' => $request->validated('numero_motor'),
                'numero_chasis' => $request->validated('numero_chasis'),
                'tipo_combustible' => $request->validated('tipo_combustible'),
                'codigo_barras' => 'VEH-'.$patente,
                'numero_serie' => trim((string) $request->validated('numero_chasis')),
                'nombre' => $request->validated('nombre'),
                'descripcion' => $descripcionFinal,
                'categoria_id' => (int) $request->validated('categoria_id'),
                'proveedor_id' => null,
                'departamento_id' => null,
                'oficina_id' => null,
                'cantidad_agregada' => 1,
                'stock_minimo' => 0,
                'unidad_medida' => 'unidad',
                'precio_compra' => $request->validated('precio_compra'),
                'precio_unitario' => $request->validated('precio_compra'),
                'precio_total_lote' => $request->validated('precio_compra'),
                'estado' => 'pendiente_decreto_alta',
                'estado_fisico' => 'bueno',
                'fecha_adquisicion' => $request->validated('fecha_adquisicion'),
                'fecha_vencimiento' => null,
                'marca' => $request->validated('marca'),
                'usuarios_permitidos' => null,
                'usuarios_asignados' => 0,
                'ubicacion_fisica' => 'bodega',
                'observaciones_individual' => $request->validated('observaciones_individual'),
                'orden_compra_id' => $request->validated('orden_compra_id'),
            ]);

            if ($request->filled('precio_compra') && (float) $request->validated('precio_compra') > 0) {
                HistorialCompra::create([
                    'producto_id' => $producto->id,
                    'cantidad' => 1,
                    'precio_unitario' => (float) $request->validated('precio_compra'),
                    'subtotal' => (float) $request->validated('precio_compra'),
                    'fecha_compra' => now(),
                    'proveedor_id' => null,
                    'usuario_id' => Auth::id(),
                    'orden_compra_id' => $request->validated('orden_compra_id'),
                    'tipo_compra' => 'creacion_directa',
                    'observaciones' => 'Vehículo registrado en sistema (pendiente decreto de alta).',
                ]);
            }

            return $producto;
        });
    }
}

