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
        Schema::create('donaciones', function (Blueprint $table) {
            $table->id();
            $table->string('numero_donacion')->unique(); // DON-2024-001
            $table->string('institucion_destino'); // Bomberos, Carabineros, etc.
            $table->string('rut_institucion')->nullable();
            $table->string('contacto_nombre')->nullable();
            $table->string('contacto_telefono')->nullable();
            $table->string('contacto_email')->nullable();
            $table->text('motivo_donacion')->nullable(); // Por qué se dona
            $table->date('fecha_donacion');
            $table->string('documento_acta')->nullable(); // PDF del acta de donación
            $table->enum('estado', ['pendiente', 'entregada', 'cancelada'])->default('pendiente');
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade'); // Quien registró
            $table->foreignId('usuario_entrega_id')->nullable()->constrained('users')->onDelete('set null'); // Quien entregó
            $table->timestamp('fecha_entrega')->nullable();
            $table->timestamps();
        });

        // Tabla intermedia para productos donados
        Schema::create('productos_donacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donacion_id')->constrained('donaciones')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->integer('cantidad')->default(1);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos_donacion');
        Schema::dropIfExists('donaciones');
    }
};
