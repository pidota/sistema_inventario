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
        Schema::table('ordenes_compra', function (Blueprint $table) {
            $table->string('boleta_path')->nullable()->after('observaciones');
            $table->string('factura_path')->nullable()->after('boleta_path');
            $table->string('documento_tipo')->nullable()->after('factura_path'); // 'boleta' o 'factura'
            $table->timestamp('documento_subido_at')->nullable()->after('documento_tipo');
            $table->foreignId('documento_subido_por')->nullable()->after('documento_subido_at')->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ordenes_compra', function (Blueprint $table) {
            $table->dropForeign(['documento_subido_por']);
            $table->dropColumn(['boleta_path', 'factura_path', 'documento_tipo', 'documento_subido_at', 'documento_subido_por']);
        });
    }
};
