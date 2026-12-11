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
        Schema::table('historial_compras', function (Blueprint $table) {
            // Hacer orden_compra_id nullable
            $table->foreignId('orden_compra_id')->nullable()->change();
            
            // Agregar campo tipo_compra
            $table->string('tipo_compra', 50)->default('orden_compra')->after('usuario_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historial_compras', function (Blueprint $table) {
            // Revertir orden_compra_id a not null
            $table->foreignId('orden_compra_id')->nullable(false)->change();
            
            // Eliminar campo tipo_compra
            $table->dropColumn('tipo_compra');
        });
    }
};