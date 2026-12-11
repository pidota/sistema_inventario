<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('solicitudes_traspaso_productos')) {
            $colAsignacion = Schema::hasColumn('solicitudes_traspaso_productos', 'producto_oficina_id')
                ? 'producto_oficina_id'
                : (Schema::hasColumn('solicitudes_traspaso_productos', 'producto_usuario_id') ? 'producto_usuario_id' : null);

            if ($colAsignacion !== null && Schema::hasColumn('solicitudes_traspaso_productos', 'producto_id')) {
                DB::statement("
                    UPDATE solicitudes_traspaso_productos stp
                    INNER JOIN productos_oficina po ON po.id = stp.{$colAsignacion}
                    SET stp.producto_id = po.producto_id
                    WHERE stp.producto_id IS NULL OR stp.producto_id <> po.producto_id
                ");
            }
        }

        if (Schema::hasTable('salidas_temporales_productos')
            && Schema::hasColumn('salidas_temporales_productos', 'producto_oficina_id')
            && Schema::hasColumn('salidas_temporales_productos', 'producto_id')) {
            DB::statement("
                UPDATE salidas_temporales_productos st
                INNER JOIN productos_oficina po ON po.id = st.producto_oficina_id
                SET st.producto_id = po.producto_id
                WHERE st.producto_id IS NULL OR st.producto_id <> po.producto_id
            ");
        }

        if (Schema::hasTable('incidencias_inventario')
            && Schema::hasColumn('incidencias_inventario', 'producto_oficina_id')
            && Schema::hasColumn('incidencias_inventario', 'producto_id')) {
            DB::statement("
                UPDATE incidencias_inventario ii
                INNER JOIN productos_oficina po ON po.id = ii.producto_oficina_id
                SET ii.producto_id = po.producto_id
                WHERE ii.producto_id IS NULL OR ii.producto_id <> po.producto_id
            ");
        }
    }

    public function down(): void
    {
        // Backfill irreversible: no-op.
    }
};

