<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * El valor ENUM `remate` se renombra a `rematado` (MySQL no permite renombrar miembros de ENUM).
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM(
            'pendiente_decreto_alta','disponible','asignado','dado_de_baja','donado','remate','rematado'
        ) DEFAULT 'pendiente_decreto_alta'");

        DB::statement("UPDATE productos SET estado = 'rematado' WHERE estado = 'remate'");

        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM(
            'pendiente_decreto_alta','disponible','asignado','dado_de_baja','donado','rematado'
        ) DEFAULT 'pendiente_decreto_alta'");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM(
            'pendiente_decreto_alta','disponible','asignado','dado_de_baja','donado','remate','rematado'
        ) DEFAULT 'pendiente_decreto_alta'");

        DB::statement("UPDATE productos SET estado = 'remate' WHERE estado = 'rematado'");

        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM(
            'pendiente_decreto_alta','disponible','asignado','dado_de_baja','donado','remate'
        ) DEFAULT 'pendiente_decreto_alta'");
    }
};
