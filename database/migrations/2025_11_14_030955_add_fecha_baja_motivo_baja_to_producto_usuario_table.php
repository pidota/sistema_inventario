<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('producto_usuario', function (Blueprint $table) {
            if (!Schema::hasColumn('producto_usuario', 'fecha_baja')) {
                $table->date('fecha_baja')->nullable()->after('fecha_vencimiento');
            }
            if (!Schema::hasColumn('producto_usuario', 'motivo_baja')) {
                $table->text('motivo_baja')->nullable()->after('fecha_baja');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('producto_usuario', function (Blueprint $table) {
            if (Schema::hasColumn('producto_usuario', 'motivo_baja')) {
                $table->dropColumn('motivo_baja');
            }
            if (Schema::hasColumn('producto_usuario', 'fecha_baja')) {
                $table->dropColumn('fecha_baja');
            }
        });
    }
};
