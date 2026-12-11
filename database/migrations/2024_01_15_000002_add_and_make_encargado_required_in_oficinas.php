<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Primero verificamos si la columna ya existe
        if (!Schema::hasColumn('oficinas', 'id_encargado')) {
            Schema::table('oficinas', function (Blueprint $table) {
                $table->foreignId('id_encargado')->nullable()->constrained('users')->onDelete('set null');
            });
        }
        
        // Si ya hay oficinas sin encargado, asignamos el primer usuario como encargado por defecto
        $firstUser = DB::table('users')->first();
        if ($firstUser) {
            DB::table('oficinas')->whereNull('id_encargado')->update(['id_encargado' => $firstUser->id]);
        }
        
        // Ahora modificamos la columna para que sea NOT NULL
        Schema::table('oficinas', function (Blueprint $table) {
            $table->dropForeign(['id_encargado']);
            $table->foreignId('id_encargado')->nullable(false)->change();
            $table->foreign('id_encargado')->references('id')->on('users')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('oficinas', function (Blueprint $table) {
            $table->dropForeign(['id_encargado']);
            $table->foreignId('id_encargado')->nullable()->change();
            $table->foreign('id_encargado')->references('id')->on('users')->onDelete('set null');
        });
    }
};









