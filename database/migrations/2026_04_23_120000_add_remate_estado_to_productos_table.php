<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM('pendiente_decreto_alta', 'disponible', 'asignado', 'dado_de_baja', 'donado', 'remate') DEFAULT 'pendiente_decreto_alta'");
    }

    public function down(): void
    {
        DB::statement("UPDATE productos SET estado = 'dado_de_baja' WHERE estado = 'remate'");
        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM('pendiente_decreto_alta', 'disponible', 'asignado', 'dado_de_baja', 'donado') DEFAULT 'pendiente_decreto_alta'");
    }
};

