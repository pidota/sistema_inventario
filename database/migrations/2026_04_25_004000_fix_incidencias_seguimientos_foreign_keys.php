<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('incidencias_inventario_seguimientos')) {
            return;
        }

        $database = DB::getDatabaseName();
        $constraints = collect(DB::select(
            'SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_TYPE = ?',
            [$database, 'incidencias_inventario_seguimientos', 'FOREIGN KEY']
        ))->pluck('CONSTRAINT_NAME')->all();

        Schema::table('incidencias_inventario_seguimientos', function (Blueprint $table) use ($constraints): void {
            if (! in_array('fk_inc_inv_seg_inc', $constraints, true)) {
                $table->foreign('incidencia_inventario_id', 'fk_inc_inv_seg_inc')
                    ->references('id')
                    ->on('incidencias_inventario')
                    ->cascadeOnDelete();
            }

            if (! in_array('fk_inc_inv_seg_user', $constraints, true)) {
                $table->foreign('usuario_id', 'fk_inc_inv_seg_user')
                    ->references('id')
                    ->on('users');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('incidencias_inventario_seguimientos')) {
            return;
        }

        Schema::table('incidencias_inventario_seguimientos', function (Blueprint $table): void {
            try {
                $table->dropForeign('fk_inc_inv_seg_inc');
            } catch (\Throwable $e) {
            }
            try {
                $table->dropForeign('fk_inc_inv_seg_user');
            } catch (\Throwable $e) {
            }
        });
    }
};
