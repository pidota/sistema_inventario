<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tomas_inventario', function (Blueprint $table): void {
            $table->id();
            $table->string('codigo_periodo', 20)->unique();
            $table->date('fecha_inicio');
            $table->date('fecha_cierre_programada');
            $table->date('fecha_cierre_real')->nullable();
            $table->enum('estado', ['planificada', 'en_proceso', 'cerrada'])->default('planificada');
            $table->text('observaciones')->nullable();
            $table->foreignId('creado_por')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tomas_inventario');
    }
};
