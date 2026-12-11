<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            // Campo para distinguir entre productos tangibles e intangibles
            $table->enum('tipo', ['tangible', 'intangible'])->default('tangible')->after('estado');
            
            // Campos específicos para productos intangibles
            $table->string('nro_licencia', 100)->nullable()->after('tipo');
            $table->integer('usuarios_permitidos')->nullable()->after('nro_licencia');
            $table->date('fecha_adquisicion')->nullable()->after('usuarios_permitidos');
            $table->integer('vida_util')->nullable()->comment('Duración en meses')->after('fecha_adquisicion');
            $table->date('fecha_vencimiento_licencia')->nullable()->after('vida_util');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn([
                'tipo',
                'nro_licencia', 
                'usuarios_permitidos',
                'fecha_adquisicion',
                'vida_util',
                'fecha_vencimiento_licencia'
            ]);
        });
    }
};
