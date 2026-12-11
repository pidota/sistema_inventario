<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ordenes_compra', function (Blueprint $table) {
            // Primero eliminar la restricción de clave foránea
            $table->dropForeign(['documento_subido_por']);
        });
        
        Schema::table('ordenes_compra', function (Blueprint $table) {
            // Luego eliminar todas las columnas que no se usan en la nueva lógica simplificada
            $table->dropColumn([
                'direccion_despacho',
                'ciudad_despacho', 
                'forma_pago',
                'estado',
                'observaciones',
                'total',
                'fecha_entrega_esperada',
                'fecha_aprobacion',
                'documento_tipo',
                'documento_subido_at',
                'documento_subido_por',
                'boleta_path',
                'factura_path'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ordenes_compra', function (Blueprint $table) {
            // Restaurar columnas eliminadas (para rollback)
            $table->string('direccion_despacho')->nullable();
            $table->string('ciudad_despacho')->nullable();
            $table->string('forma_pago')->nullable();
            $table->string('estado')->default('pendiente');
            $table->text('observaciones')->nullable();
            $table->decimal('total', 10, 2)->nullable();
            $table->date('fecha_entrega_esperada')->nullable();
            $table->date('fecha_aprobacion')->nullable();
            $table->string('documento_tipo')->nullable();
            $table->timestamp('documento_subido_at')->nullable();
            $table->unsignedBigInteger('documento_subido_por')->nullable();
            $table->string('boleta_path')->nullable();
            $table->string('factura_path')->nullable();
        });
    }
};
