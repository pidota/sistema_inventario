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
            $table->foreignId('orden_compra_id')
                ->nullable()
                ->after('destino_compra')
                ->constrained('ordenes_compra')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_adquisicion', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('orden_compra_id');
        });
    }
};
