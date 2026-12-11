<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitudes_baja_productos', function (Blueprint $table): void {
            if (! Schema::hasColumn('solicitudes_baja_productos', 'adjunto_informe')) {
                $table->string('adjunto_informe')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_baja_productos', function (Blueprint $table): void {
            if (Schema::hasColumn('solicitudes_baja_productos', 'adjunto_informe')) {
                $table->dropColumn('adjunto_informe');
            }
        });
    }
};

