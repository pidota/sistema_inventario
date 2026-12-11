<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes_baja_productos', function (Blueprint $table) {
            $table->id();
            
            // Relaciones
            $table->foreignId('producto_id')
                ->constrained('productos')
                ->cascadeOnDelete();
                
            $table->foreignId('usuario_solicitante_id')
                ->constrained('users')
                ->cascadeOnDelete();
                
            $table->foreignId('encargado_revisor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            
            // Datos de la solicitud
            $table->text('motivo_solicitud');
            $table->date('fecha_solicitud');
            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada'])->default('pendiente');
            
            // Datos de la revisión
            $table->text('observaciones_encargado')->nullable();
            $table->date('fecha_revision')->nullable();
            
            $table->timestamps();
            
            // Índices
            $table->index(['estado', 'fecha_solicitud']);
            $table->index('usuario_solicitante_id');
            $table->index('encargado_revisor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_baja_productos');
    }
};