<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidencias_inventario', function (Blueprint $table): void {
            $table->dateTime('fecha_evento')->nullable()->after('fecha_deteccion');
            $table->dateTime('fecha_reporte')->nullable()->after('fecha_evento');
            $table->boolean('es_aviso_inmediato')->default(true)->after('fecha_reporte');
            $table->string('ubicacion_evento', 255)->nullable()->after('es_aviso_inmediato');
            $table->string('numero_parte', 120)->nullable()->after('ubicacion_evento');
        });
    }

    public function down(): void
    {
        Schema::table('incidencias_inventario', function (Blueprint $table): void {
            $table->dropColumn([
                'fecha_evento',
                'fecha_reporte',
                'es_aviso_inmediato',
                'ubicacion_evento',
                'numero_parte',
            ]);
        });
    }
};
