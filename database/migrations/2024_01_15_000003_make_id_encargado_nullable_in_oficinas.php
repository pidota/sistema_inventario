<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oficinas', function (Blueprint $table) {
            // Eliminar la restricción de clave foránea existente
            $table->dropForeign(['id_encargado']);
            
            // Modificar la columna para que sea nullable
            $table->foreignId('id_encargado')->nullable()->change();
            
            // Recrear la restricción de clave foránea con set null
            $table->foreign('id_encargado')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('oficinas', function (Blueprint $table) {
            $table->dropForeign(['id_encargado']);
            $table->foreignId('id_encargado')->nullable(false)->change();
            $table->foreign('id_encargado')->references('id')->on('users')->onDelete('restrict');
        });
    }
};









