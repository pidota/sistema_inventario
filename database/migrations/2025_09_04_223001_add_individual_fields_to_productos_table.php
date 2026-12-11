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
        Schema::table('productos', function (Blueprint $table) {
            $table->string('numero_serie')->nullable()->after('codigo_barras');
            $table->string('lote')->nullable()->after('numero_serie');
            $table->string('ubicacion_fisica')->nullable()->after('lote');
            $table->text('observaciones_individual')->nullable()->after('ubicacion_fisica');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn(['numero_serie', 'lote', 'ubicacion_fisica', 'observaciones_individual']);
        });
    }
};
