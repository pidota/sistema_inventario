<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos_oficina', function (Blueprint $table): void {
            $table->enum('estado_placa', ['no_verificada', 'instalada', 'no_instalada', 'deteriorada', 'reemplazada'])
                ->default('no_verificada')
                ->after('estado');
            $table->date('fecha_verificacion_placa')->nullable()->after('estado_placa');
            $table->foreignId('placa_verificada_por')->nullable()->after('fecha_verificacion_placa')->constrained('users')->nullOnDelete();
            $table->string('observacion_placa', 500)->nullable()->after('placa_verificada_por');
        });
    }

    public function down(): void
    {
        Schema::table('productos_oficina', function (Blueprint $table): void {
            $table->dropForeign(['placa_verificada_por']);
            $table->dropColumn([
                'estado_placa',
                'fecha_verificacion_placa',
                'placa_verificada_por',
                'observacion_placa',
            ]);
        });
    }
};
