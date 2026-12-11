<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes_traspaso_productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_usuario_id')
                ->constrained('producto_usuario')
                ->cascadeOnDelete();
            $table->foreignId('usuario_origen_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('usuario_destino_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('producto_id')
                ->constrained('productos')
                ->cascadeOnDelete();
            $table->string('estado', 32)->default('pendiente');
            $table->text('motivo')->nullable();
            $table->foreignId('autorizado_por_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->text('observacion_rechazo')->nullable();
            $table->timestamp('procesada_at')->nullable();
            $table->timestamps();

            $table->index(['estado', 'created_at']);
            $table->index(['usuario_origen_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_traspaso_productos');
    }
};
