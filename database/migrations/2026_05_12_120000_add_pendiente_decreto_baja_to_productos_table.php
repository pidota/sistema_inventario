<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Estado patrimonial intermedio: baja operativa/inventario sin decreto de baja.
     * Tras vincular decreto tipo baja, pasa a {@see dado_de_baja}.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM(
            'pendiente_decreto_alta','disponible','asignado','pendiente_decreto_baja','dado_de_baja','donado','rematado'
        ) DEFAULT 'pendiente_decreto_alta'");

        DB::statement("
            UPDATE productos p
            SET p.estado = 'pendiente_decreto_baja'
            WHERE p.estado = 'dado_de_baja'
            AND NOT EXISTS (
                SELECT 1 FROM decreto_producto dp
                INNER JOIN decretos d ON d.id = dp.decreto_id
                WHERE dp.producto_id = p.id AND d.tipo = 'baja'
            )
        ");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("UPDATE productos SET estado = 'dado_de_baja' WHERE estado = 'pendiente_decreto_baja'");

        DB::statement("ALTER TABLE productos MODIFY COLUMN estado ENUM(
            'pendiente_decreto_alta','disponible','asignado','dado_de_baja','donado','rematado'
        ) DEFAULT 'pendiente_decreto_alta'");
    }
};
