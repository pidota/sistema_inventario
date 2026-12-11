<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salidas_temporales_productos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('producto_oficina_id')->constrained('productos_oficina');
            $table->foreignId('producto_id')->constrained('productos');
            $table->foreignId('oficina_origen_id')->constrained('oficinas');
            $table->foreignId('solicitado_por_id')->constrained('users');
            $table->foreignId('autorizado_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('estado', ['pendiente', 'autorizada', 'rechazada', 'retornada', 'vencida'])->default('pendiente');
            $table->string('motivo', 1000)->nullable();
            $table->string('lugar_destino', 255);
            $table->date('fecha_salida_desde');
            $table->date('fecha_salida_hasta');
            $table->timestamp('fecha_autorizacion')->nullable();
            $table->timestamp('fecha_retorno')->nullable();
            $table->string('observacion_rechazo', 1000)->nullable();
            $table->string('observacion_retorno', 1000)->nullable();
            $table->string('firma_encargado')->nullable();
            $table->timestamps();

            $table->index(['estado', 'fecha_salida_hasta'], 'idx_salidas_temporales_estado_vencimiento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salidas_temporales_productos');
    }
};
