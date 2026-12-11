<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('producto_usuario', function (Blueprint $table) {
            // Agregar campos necesarios para la funcionalidad de asignación
            $table->integer('cantidad_asignada')->default(1)->after('usuario_id');
            $table->text('observaciones')->nullable()->after('cantidad_asignada');
            $table->enum('estado', ['activa', 'devuelta', 'perdida'])->default('activa')->after('observaciones');
            $table->foreignId('asignado_por')->nullable()->constrained('users')->after('estado');
            $table->date('fecha_vencimiento')->nullable()->after('fecha_devolucion');
        });
    }

    public function down(): void
    {
        Schema::table('producto_usuario', function (Blueprint $table) {
            $table->dropColumn([
                'cantidad_asignada',
                'observaciones', 
                'estado',
                'asignado_por',
                'fecha_vencimiento'
            ]);
        });
    }
};