<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes_compra', function (Blueprint $table) {
            if (! Schema::hasColumn('ordenes_compra', 'origen_creador')) {
                $table->string('origen_creador', 40)->default('inventario')->after('usuario_id');
            }
            if (! Schema::hasColumn('ordenes_compra', 'vista_inventario_at')) {
                $table->timestamp('vista_inventario_at')->nullable()->after('origen_creador');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ordenes_compra', function (Blueprint $table) {
            if (Schema::hasColumn('ordenes_compra', 'vista_inventario_at')) {
                $table->dropColumn('vista_inventario_at');
            }
            if (Schema::hasColumn('ordenes_compra', 'origen_creador')) {
                $table->dropColumn('origen_creador');
            }
        });
    }
};
