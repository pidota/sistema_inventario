<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            $table->unsignedSmallInteger('vida_util_meses')
                ->nullable()
                ->after('descripcion')
                ->comment('Vida útil de referencia del tipo de bien (meses), para informes y control municipal');
        });
    }

    public function down(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            $table->dropColumn('vida_util_meses');
        });
    }
};
