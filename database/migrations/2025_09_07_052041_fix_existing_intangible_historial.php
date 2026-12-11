<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Corregir historial de compras para productos intangibles existentes
        $productosIntangibles = DB::table('productos')
            ->where('tipo', 'intangible')
            ->whereNotNull('nro_licencia')
            ->get();

        foreach ($productosIntangibles as $producto) {
            // Contar cuántas licencias hay con el mismo nro_licencia
            $totalLicencias = DB::table('productos')
                ->where('nro_licencia', $producto->nro_licencia)
                ->count();

            if ($totalLicencias > 1) {
                // Obtener el primer producto de este grupo de licencias
                $primerProducto = DB::table('productos')
                    ->where('nro_licencia', $producto->nro_licencia)
                    ->orderBy('id')
                    ->first();

                // Obtener el historial del primer producto
                $historialPrimerProducto = DB::table('historial_compras')
                    ->where('producto_id', $primerProducto->id)
                    ->where('tipo_compra', 'creacion_directa')
                    ->first();

                if ($historialPrimerProducto) {
                    // Calcular el precio unitario correcto
                    $precioUnitarioCorrecto = $historialPrimerProducto->precio_unitario / $totalLicencias;

                    // Actualizar el historial del primer producto
                    DB::table('historial_compras')
                        ->where('id', $historialPrimerProducto->id)
                        ->update([
                            'cantidad' => $totalLicencias,
                            'precio_unitario' => $precioUnitarioCorrecto,
                            'subtotal' => $historialPrimerProducto->precio_unitario, // Mantener el total original
                            'observaciones' => 'Producto intangible creado directamente en el sistema'
                        ]);

                    // Eliminar los historiales de los otros productos del mismo grupo
                    $otrosProductos = DB::table('productos')
                        ->where('nro_licencia', $producto->nro_licencia)
                        ->where('id', '!=', $primerProducto->id)
                        ->pluck('id');

                    if ($otrosProductos->isNotEmpty()) {
                        DB::table('historial_compras')
                            ->whereIn('producto_id', $otrosProductos)
                            ->where('tipo_compra', 'creacion_directa')
                            ->delete();
                    }
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No se puede revertir fácilmente esta migración
        // ya que elimina registros de historial
    }
};