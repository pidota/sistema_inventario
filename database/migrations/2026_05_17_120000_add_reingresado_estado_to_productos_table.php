<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM(
            'pendiente_decreto_alta','disponible','asignado','reingresado',
            'pendiente_decreto_baja','dado_de_baja','donado','rematado'
        ) DEFAULT 'pendiente_decreto_alta'");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("UPDATE productos SET estado = 'asignado' WHERE estado = 'reingresado'");

        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM(
            'pendiente_decreto_alta','disponible','asignado','pendiente_decreto_baja','dado_de_baja','donado','rematado'
        ) DEFAULT 'pendiente_decreto_alta'");
    }
};
