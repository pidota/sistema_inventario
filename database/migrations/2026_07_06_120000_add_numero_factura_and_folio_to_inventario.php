<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes_compra', function (Blueprint $table): void {
            if (! Schema::hasColumn('ordenes_compra', 'numero_factura')) {
                $table->string('numero_factura', 50)->nullable()->after('documento_factura');
            }
        });

        Schema::table('productos', function (Blueprint $table): void {
            if (! Schema::hasColumn('productos', 'folio')) {
                $table->string('folio', 50)->nullable()->after('orden_compra_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table): void {
            if (Schema::hasColumn('productos', 'folio')) {
                $table->dropColumn('folio');
            }
        });

        Schema::table('ordenes_compra', function (Blueprint $table): void {
            if (Schema::hasColumn('ordenes_compra', 'numero_factura')) {
                $table->dropColumn('numero_factura');
            }
        });
    }
};
