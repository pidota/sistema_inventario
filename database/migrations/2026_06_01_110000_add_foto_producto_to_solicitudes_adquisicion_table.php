<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitudes_adquisicion', function (Blueprint $table) {
            $table->string('foto_producto')->nullable()->after('justificacion');
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_adquisicion', function (Blueprint $table) {
            $table->dropColumn('foto_producto');
        });
    }
};
