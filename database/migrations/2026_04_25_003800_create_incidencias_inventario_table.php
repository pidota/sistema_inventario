<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidencias_inventario', function (Blueprint $table): void {
            $table->id();
            $table->string('folio', 30)->unique();
            $table->foreignId('toma_inventario_id')->nullable()->constrained('tomas_inventario')->nullOnDelete();
            $table->foreignId('toma_inventario_oficina_id')->nullable()->constrained('toma_inventario_oficinas')->nullOnDelete();
            $table->foreignId('toma_inventario_detalle_id')->nullable()->constrained('toma_inventario_detalles')->nullOnDelete();
            $table->foreignId('producto_oficina_id')->constrained('productos_oficina');
            $table->foreignId('oficina_id')->constrained('oficinas');
            $table->foreignId('producto_id')->nullable()->constrained('productos')->nullOnDelete();
            $table->enum('tipo', ['no_encontrado', 'mal_estado']);
            $table->enum('estado', ['abierta', 'en_investigacion', 'regularizada', 'escalar_baja', 'cerrada'])->default('abierta');
            $table->enum('prioridad', ['media', 'alta', 'critica'])->default('alta');
            $table->date('fecha_deteccion');
            $table->date('plazo_resolucion')->nullable();
            $table->text('descripcion')->nullable();
            $table->foreignId('creado_por')->constrained('users');
            $table->foreignId('cerrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_cierre')->nullable();
            $table->timestamps();

            $table->index(['estado', 'prioridad'], 'idx_incidencias_estado_prioridad');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidencias_inventario');
    }
};
