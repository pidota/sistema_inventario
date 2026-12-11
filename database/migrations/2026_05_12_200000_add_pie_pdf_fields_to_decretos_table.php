<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('decretos', function (Blueprint $table): void {
            $table->text('pie_cierre')->nullable()->after('filas_bienes');
            $table->text('pie_firma_secretaria')->nullable()->after('pie_cierre');
            $table->text('pie_firma_alcalde')->nullable()->after('pie_firma_secretaria');
            $table->text('pie_distribucion')->nullable()->after('pie_firma_alcalde');
        });
    }

    public function down(): void
    {
        Schema::table('decretos', function (Blueprint $table): void {
            $table->dropColumn([
                'pie_cierre',
                'pie_firma_secretaria',
                'pie_firma_alcalde',
                'pie_distribucion',
            ]);
        });
    }
};
