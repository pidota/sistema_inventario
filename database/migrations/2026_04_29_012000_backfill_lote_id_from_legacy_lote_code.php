<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('productos') || ! Schema::hasTable('lotes')) {
            return;
        }

        if (! Schema::hasColumn('productos', 'lote_id') || ! Schema::hasColumn('productos', 'lote')) {
            return;
        }

        DB::statement("
            UPDATE productos p
            INNER JOIN lotes l ON l.codigo = p.lote
            SET p.lote_id = l.id
            WHERE p.lote_id IS NULL
              AND p.lote IS NOT NULL
              AND p.lote <> ''
        ");
    }

    public function down(): void
    {
        // Backfill irreversible: no-op.
    }
};

