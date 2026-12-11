<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('remates', function (Blueprint $table) {
            $table->id();
            $table->string('numero_remate')->unique();
            $table->date('fecha_remate');
            $table->string('lugar_remate')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('empresa_adjudicataria')->nullable();
            $table->string('rut_adjudicatario')->nullable();
            $table->enum('estado', ['pendiente', 'finalizado', 'cancelada'])->default('pendiente');
            $table->text('observaciones')->nullable();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('usuario_finaliza_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_finalizacion')->nullable();
            $table->timestamps();
        });

        Schema::create('productos_remate', function (Blueprint $table) {
            $table->id();
            $table->foreignId('remate_id')->constrained('remates')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->unsignedInteger('cantidad')->default(1);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos_remate');
        Schema::dropIfExists('remates');
    }
};
