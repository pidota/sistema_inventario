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
        Schema::create('anexos_orden_compra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_compra_id')->constrained('ordenes_compra')->onDelete('cascade');
            $table->string('nombre_archivo'); // Nombre original del archivo
            $table->string('ruta_archivo'); // Ruta donde se guardó
            $table->string('tipo_documento')->default('anexo'); // factura, anexo, cotización, etc.
            $table->string('extension', 10); // pdf, jpg, png, etc.
            $table->integer('tamanio')->nullable(); // Tamaño en bytes
            $table->foreignId('usuario_id')->nullable()->constrained('users')->onDelete('set null'); // Quien subió
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anexos_orden_compra');
    }
};
