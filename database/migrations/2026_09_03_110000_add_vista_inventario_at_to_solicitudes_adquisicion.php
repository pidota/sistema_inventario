<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitudes_adquisicion', function (Blueprint $table): void {
            $table->timestamp('vista_inventario_at')->nullable()->after('observaciones_inventario');
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_adquisicion', function (Blueprint $table): void {
            $table->dropColumn('vista_inventario_at');
        });
    }
};
