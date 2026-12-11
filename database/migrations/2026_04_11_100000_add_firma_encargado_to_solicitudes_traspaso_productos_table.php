<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
            $table->string('firma_encargado', 255)->nullable()->after('observacion_rechazo');
            $table->text('comentario_encargado')->nullable()->after('firma_encargado');
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
            $table->dropColumn(['firma_encargado', 'comentario_encargado']);
        });
    }
};
