<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categorias', function (Blueprint $table): void {
            $table->boolean('es_inventariable')
                ->default(true)
                ->after('descripcion');
        });

        DB::table('categorias')
            ->whereRaw('LOWER(nombre) LIKE ?', ['%vestuario%'])
            ->orWhereRaw('LOWER(nombre) LIKE ?', ['%fungible%'])
            ->update(['es_inventariable' => false]);
    }

    public function down(): void
    {
        Schema::table('categorias', function (Blueprint $table): void {
            $table->dropColumn('es_inventariable');
        });
    }
};
