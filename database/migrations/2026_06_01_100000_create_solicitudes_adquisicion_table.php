<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes_adquisicion', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 30)->unique();
            $table->foreignId('usuario_solicitante_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('departamento_id')->constrained('departamentos')->cascadeOnDelete();
            $table->foreignId('oficina_id')->nullable()->constrained('oficinas')->nullOnDelete();
            $table->string('descripcion_producto', 255);
            $table->unsignedInteger('cantidad')->default(1);
            $table->string('unidad_medida', 50)->default('unidad');
            $table->text('justificacion');
            $table->enum('estado', ['pendiente', 'rechazada', 'en_adquisiciones'])->default('pendiente');
            $table->foreignId('director_revisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('observaciones_director')->nullable();
            $table->string('archivo_memo')->nullable();
            $table->timestamp('fecha_revision_director')->nullable();
            $table->timestamp('fecha_envio_adquisiciones')->nullable();
            $table->timestamps();

            $table->index(['estado', 'departamento_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_adquisicion');
    }
};
