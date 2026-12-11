<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE solicitudes_baja_productos MODIFY estado ENUM('pendiente', 'aprobada', 'rechazada', 'hecho') NOT NULL DEFAULT 'pendiente'");
        }
    }

    public function down(): void
    {
        DB::table('solicitudes_baja_productos')
            ->where('estado', 'hecho')
            ->update(['estado' => 'aprobada']);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE solicitudes_baja_productos MODIFY estado ENUM('pendiente', 'aprobada', 'rechazada') NOT NULL DEFAULT 'pendiente'");
        }
    }
};
