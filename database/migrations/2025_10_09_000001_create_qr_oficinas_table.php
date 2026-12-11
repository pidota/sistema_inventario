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
        Schema::create('qr_oficinas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 32)->unique();
            $table->foreignId('oficina_id')
                ->constrained('oficinas')
                ->cascadeOnDelete();
            $table->foreignId('generado_por')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->json('datos_qr')->nullable();
            $table->boolean('activo')->default(true);
            $table->dateTime('fecha_generacion');
            $table->dateTime('ultimo_acceso')->nullable();
            $table->integer('veces_accedido')->default(0);
            $table->timestamps();

            // Índices
            $table->index('codigo');
            $table->index('oficina_id');
            $table->index('activo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qr_oficinas');
    }
};


