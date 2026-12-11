<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('toma_inventario_oficinas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('toma_inventario_id')->constrained('tomas_inventario')->cascadeOnDelete();
            $table->foreignId('oficina_id')->constrained('oficinas');
            $table->enum('estado', ['pendiente', 'en_revision', 'cerrada'])->default('pendiente');
            $table->timestamp('fecha_revision_inicio')->nullable();
            $table->timestamp('fecha_revision_fin')->nullable();
            $table->boolean('firmado_encargado_oficina')->default(false);
            $table->boolean('firmado_encargado_inventario')->default(false);
            $table->string('firma_encargado_oficina')->nullable();
            $table->string('firma_encargado_inventario')->nullable();
            $table->text('observaciones_cierre')->nullable();
            $table->timestamps();

            $table->unique(['toma_inventario_id', 'oficina_id'], 'uniq_toma_oficina');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('toma_inventario_oficinas');
    }
};
