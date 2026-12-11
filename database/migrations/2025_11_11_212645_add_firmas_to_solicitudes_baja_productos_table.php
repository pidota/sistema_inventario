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
        Schema::table('solicitudes_baja_productos', function (Blueprint $table) {
            $table->string('firma_encargado')->nullable()->after('encargado_revisor_id');
            $table->string('firma_solicitante')->nullable()->after('fecha_solicitud');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('solicitudes_baja_productos', function (Blueprint $table) {
            $table->dropColumn([
                'firma_encargado',
                'firma_solicitante',
            ]);
        });
    }
};
