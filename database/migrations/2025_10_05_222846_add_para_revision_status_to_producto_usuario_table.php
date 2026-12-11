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
        Schema::table('producto_usuario', function (Blueprint $table) {
            // Actualizar el enum del estado para incluir 'para_revision'
            $table->enum('estado', ['activa', 'devuelta', 'perdida', 'para_revision'])->default('activa')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('producto_usuario', function (Blueprint $table) {
            // Revertir el enum del estado a su estado original
            $table->enum('estado', ['activa', 'devuelta', 'perdida'])->default('activa')->change();
        });
    }
};
