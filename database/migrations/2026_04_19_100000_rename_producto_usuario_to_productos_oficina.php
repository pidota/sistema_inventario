<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('producto_usuario') || Schema::hasTable('productos_oficina')) {
            return;
        }

        if (Schema::hasTable('solicitudes_traspaso_productos')
            && Schema::hasColumn('solicitudes_traspaso_productos', 'producto_usuario_id')) {
            try {
                Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
                    $table->dropForeign(['producto_usuario_id']);
                });
            } catch (\Throwable) {
                // Sin FK o nombre distinto; continuar con rename de tabla/columna
            }
        }

        Schema::rename('producto_usuario', 'productos_oficina');

        if (Schema::hasTable('solicitudes_traspaso_productos')
            && Schema::hasColumn('solicitudes_traspaso_productos', 'producto_usuario_id')) {
            Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
                $table->renameColumn('producto_usuario_id', 'producto_oficina_id');
            });
            Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
                $table->foreign('producto_oficina_id')
                    ->references('id')
                    ->on('productos_oficina')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('productos_oficina') || Schema::hasTable('producto_usuario')) {
            return;
        }

        if (Schema::hasTable('solicitudes_traspaso_productos')
            && Schema::hasColumn('solicitudes_traspaso_productos', 'producto_oficina_id')) {
            try {
                Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
                    $table->dropForeign(['producto_oficina_id']);
                });
            } catch (\Throwable) {
            }
            Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
                $table->renameColumn('producto_oficina_id', 'producto_usuario_id');
            });
            Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
                $table->foreign('producto_usuario_id')
                    ->references('id')
                    ->on('producto_usuario')
                    ->cascadeOnDelete();
            });
        }

        Schema::rename('productos_oficina', 'producto_usuario');
    }
};
