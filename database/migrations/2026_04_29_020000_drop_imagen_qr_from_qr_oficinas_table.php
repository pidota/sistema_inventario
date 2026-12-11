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
        if (Schema::hasColumn('qr_oficinas', 'imagen_qr')) {
            Schema::table('qr_oficinas', function (Blueprint $table) {
                $table->dropColumn('imagen_qr');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('qr_oficinas', 'imagen_qr')) {
            Schema::table('qr_oficinas', function (Blueprint $table) {
                $table->string('imagen_qr', 255)->nullable()->after('datos_qr');
            });
        }
    }
};
