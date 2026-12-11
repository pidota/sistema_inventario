<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('toma_inventario_detalles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('toma_inventario_oficina_id')->constrained('toma_inventario_oficinas')->cascadeOnDelete();
            $table->foreignId('producto_oficina_id')->constrained('productos_oficina');
            $table->enum('resultado', ['pendiente', 'ok', 'requiere_ajuste', 'mal_estado', 'no_encontrado', 'sobrante_no_registrado'])->default('pendiente');
            $table->text('observacion')->nullable();
            $table->foreignId('revisado_por')->nullable()->constrained('users');
            $table->timestamp('revisado_en')->nullable();
            $table->timestamps();

            $table->unique(['toma_inventario_oficina_id', 'producto_oficina_id'], 'uniq_toma_oficina_producto_oficina');
            $table->index(['resultado'], 'idx_toma_detalle_resultado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('toma_inventario_detalles');
    }
};
