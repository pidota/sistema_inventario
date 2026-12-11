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
            $table->string('destino_compra', 30)
                ->default('adquisiciones')
                ->after('oficina_id');
            $table->index(['estado', 'destino_compra']);
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_adquisicion', function (Blueprint $table): void {
            $table->dropIndex(['estado', 'destino_compra']);
            $table->dropColumn('destino_compra');
        });
    }
};
