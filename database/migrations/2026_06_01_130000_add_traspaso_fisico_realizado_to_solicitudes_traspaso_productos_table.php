<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
            if (! Schema::hasColumn('solicitudes_traspaso_productos', 'traspaso_fisico_realizado')) {
                $table->boolean('traspaso_fisico_realizado')->default(false)->after('procesada_at');
            }
            if (! Schema::hasColumn('solicitudes_traspaso_productos', 'traspaso_fisico_realizado_at')) {
                $table->timestamp('traspaso_fisico_realizado_at')->nullable()->after('traspaso_fisico_realizado');
            }
            if (! Schema::hasColumn('solicitudes_traspaso_productos', 'traspaso_fisico_realizado_por_id')) {
                $table->unsignedBigInteger('traspaso_fisico_realizado_por_id')->nullable()->after('traspaso_fisico_realizado_at');
            }
        });

        Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
            $table->foreign('traspaso_fisico_realizado_por_id', 'stp_fisico_realizado_por_fk')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
            $table->dropForeign('stp_fisico_realizado_por_fk');
            $table->dropColumn([
                'traspaso_fisico_realizado',
                'traspaso_fisico_realizado_at',
                'traspaso_fisico_realizado_por_id',
            ]);
        });
    }
};
