<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table): void {
            if (! Schema::hasColumn('productos', 'origen_ingreso')) {
                $table->string('origen_ingreso', 40)
                    ->default('recepcion_municipal')
                    ->after('orden_compra_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table): void {
            if (Schema::hasColumn('productos', 'origen_ingreso')) {
                $table->dropColumn('origen_ingreso');
            }
        });
    }
};
