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
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 50)->unique(); // Código único para la URL
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->json('datos_qr'); // Datos del QR en formato JSON
            $table->boolean('activo')->default(true);
            $table->timestamp('fecha_generacion');
            $table->timestamp('ultimo_acceso')->nullable();
            $table->integer('veces_accedido')->default(0);
            $table->timestamps();
            
            // Índices para optimizar consultas
            $table->index(['codigo', 'activo']);
            $table->index(['usuario_id', 'activo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qr_codes');
    }
};