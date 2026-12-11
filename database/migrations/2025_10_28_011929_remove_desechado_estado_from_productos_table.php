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
        // Primero cambiar todos los productos 'desechado' a 'dado_de_baja'
        DB::statement("UPDATE productos SET estado = 'dado_de_baja' WHERE estado = 'desechado'");
        
        // Luego modificar el enum para eliminar 'desechado'
        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM('disponible', 'asignado', 'dado_de_baja', 'donado') DEFAULT 'disponible'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir el enum para incluir 'desechado' nuevamente
        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM('disponible', 'asignado', 'dado_de_baja', 'donado', 'desechado') DEFAULT 'disponible'");
    }
};