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
        if (Schema::hasColumn('producto_usuario', 'firma_digital')) {
            return;
        }

        $afterColumn = null;

        if (Schema::hasColumn('producto_usuario', 'motivo_baja')) {
            $afterColumn = 'motivo_baja';
        } elseif (Schema::hasColumn('producto_usuario', 'observaciones')) {
            $afterColumn = 'observaciones';
        } elseif (Schema::hasColumn('producto_usuario', 'fecha_devolucion')) {
            $afterColumn = 'fecha_devolucion';
        } else {
            $afterColumn = 'fecha_asignacion';
        }

        Schema::table('producto_usuario', function (Blueprint $table) use ($afterColumn) {
            $table->string('firma_digital')->nullable()->after($afterColumn);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('producto_usuario', 'firma_digital')) {
            return;
        }

        Schema::table('producto_usuario', function (Blueprint $table) {
            $table->dropColumn('firma_digital');
        });
    }
};
