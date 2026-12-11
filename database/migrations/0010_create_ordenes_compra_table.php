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
        Schema::create('ordenes_compra', function (Blueprint $table) {
            $table->id();
            $table->string('numero_orden')->unique();
            $table->foreignId('proveedor_id')->constrained('proveedores')->onDelete('cascade');
            $table->date('fecha_orden');
            $table->date('fecha_entrega_esperada');
            $table->date('fecha_aprobacion')->nullable();
            $table->string('direccion_despacho');
            $table->string('ciudad_despacho');
            $table->enum('forma_pago', ['transferencia', 'efectivo', 'cheque', 'tarjeta_credito', 'tarjeta_debito']);
            $table->enum('estado', ['pendiente', 'en_proceso', 'recibida', 'completada', 'cancelada'])->default('pendiente');
            $table->decimal('total', 10, 2)->default(0);
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordenes_compra');
    }
};





