<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('producto_usuario') && Schema::hasColumn('producto_usuario', 'usuario_id')) {
            if (! Schema::hasColumn('producto_usuario', 'oficina_id')) {
                Schema::table('producto_usuario', function (Blueprint $table): void {
                    $table->unsignedBigInteger('oficina_id')->nullable()->after('producto_id');
                });
            }

            DB::statement('
                UPDATE producto_usuario pu
                INNER JOIN users u ON u.id = pu.usuario_id
                SET pu.oficina_id = u.oficina_id
                WHERE pu.oficina_id IS NULL AND u.oficina_id IS NOT NULL
            ');
            DB::statement('
                UPDATE producto_usuario pu
                INNER JOIN productos p ON p.id = pu.producto_id
                SET pu.oficina_id = p.oficina_id
                WHERE pu.oficina_id IS NULL AND p.oficina_id IS NOT NULL
            ');
            DB::table('producto_usuario')->whereNull('oficina_id')->delete();

            Schema::table('producto_usuario', function (Blueprint $table): void {
                $table->dropForeign(['usuario_id']);
                $table->dropColumn('usuario_id');
            });

            DB::statement('ALTER TABLE producto_usuario MODIFY oficina_id BIGINT UNSIGNED NOT NULL');

            Schema::table('producto_usuario', function (Blueprint $table): void {
                $table->foreign('oficina_id')->references('id')->on('oficinas');
            });
        }

        if (Schema::hasTable('solicitudes_traspaso_productos') && Schema::hasColumn('solicitudes_traspaso_productos', 'usuario_origen_id')) {
            if (! Schema::hasColumn('solicitudes_traspaso_productos', 'oficina_origen_id')) {
                Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
                    $table->unsignedBigInteger('oficina_origen_id')->nullable()->after('producto_usuario_id');
                    $table->unsignedBigInteger('oficina_destino_id')->nullable()->after('oficina_origen_id');
                });
            }

            DB::statement('
                UPDATE solicitudes_traspaso_productos st
                INNER JOIN users uo ON uo.id = st.usuario_origen_id
                SET st.oficina_origen_id = uo.oficina_id
                WHERE st.oficina_origen_id IS NULL AND uo.oficina_id IS NOT NULL
            ');
            DB::statement('
                UPDATE solicitudes_traspaso_productos st
                INNER JOIN users ud ON ud.id = st.usuario_destino_id
                SET st.oficina_destino_id = ud.oficina_id
                WHERE st.oficina_destino_id IS NULL AND ud.oficina_id IS NOT NULL
            ');
            DB::statement('
                UPDATE solicitudes_traspaso_productos st
                INNER JOIN producto_usuario pu ON pu.id = st.producto_usuario_id
                SET st.oficina_origen_id = pu.oficina_id
                WHERE st.oficina_origen_id IS NULL AND pu.oficina_id IS NOT NULL
            ');

            DB::table('solicitudes_traspaso_productos')
                ->whereNull('oficina_origen_id')
                ->orWhereNull('oficina_destino_id')
                ->delete();

            Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
                $table->dropForeign(['usuario_origen_id']);
                $table->dropForeign(['usuario_destino_id']);
                $table->dropColumn(['usuario_origen_id', 'usuario_destino_id']);
            });

            DB::statement('ALTER TABLE solicitudes_traspaso_productos MODIFY oficina_origen_id BIGINT UNSIGNED NOT NULL');
            DB::statement('ALTER TABLE solicitudes_traspaso_productos MODIFY oficina_destino_id BIGINT UNSIGNED NOT NULL');

            Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
                $table->foreign('oficina_origen_id')->references('id')->on('oficinas');
                $table->foreign('oficina_destino_id')->references('id')->on('oficinas');
            });
        }
    }

    public function down(): void
    {
        //
    }
};
