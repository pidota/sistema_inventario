<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Actualizar todos los productos existentes para que sean tangibles
        DB::table('productos')
            ->whereNull('tipo')
            ->orWhere('tipo', '')
            ->update(['tipo' => 'tangible']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir: establecer tipo como NULL para productos que eran tangibles
        DB::table('productos')
            ->where('tipo', 'tangible')
            ->update(['tipo' => null]);
    }
};
