<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('decretos', function (Blueprint $table): void {
            $table->longText('considerando')->nullable();
            $table->longText('vistos')->nullable();
            $table->longText('decreto')->nullable();
            $table->text('establecimiento_texto')->nullable();
            $table->json('filas_bienes')->nullable();
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE decretos MODIFY COLUMN tipo ENUM('alta', 'baja', 'otro') NOT NULL");
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::table('decretos')->where('tipo', 'otro')->update(['tipo' => 'baja']);
            DB::statement("ALTER TABLE decretos MODIFY COLUMN tipo ENUM('alta', 'baja') NOT NULL");
        }

        Schema::table('decretos', function (Blueprint $table): void {
            $table->dropColumn([
                'considerando',
                'vistos',
                'decreto',
                'establecimiento_texto',
                'filas_bienes',
            ]);
        });
    }
};
