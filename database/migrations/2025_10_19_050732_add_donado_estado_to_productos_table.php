<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modificar el enum para agregar 'donado' y 'desechado'
        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM('disponible', 'asignado', 'dado_de_baja', 'donado', 'desechado') DEFAULT 'disponible'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir al enum original (solo si no hay productos donados o desechados)
        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM('disponible', 'asignado', 'dado_de_baja') DEFAULT 'disponible'");
    }
};
