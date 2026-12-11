<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE productos_oficina MODIFY estado ENUM('activa', 'reingresado', 'devuelta', 'perdida', 'para_revision', 'pendiente_revision_baja', 'dado_de_baja') DEFAULT 'activa'");
        }
    }

    public function down(): void
    {
        DB::table('productos_oficina')
            ->where('estado', 'reingresado')
            ->update(['estado' => 'activa']);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE productos_oficina MODIFY estado ENUM('activa', 'devuelta', 'perdida', 'para_revision', 'pendiente_revision_baja', 'dado_de_baja') DEFAULT 'activa'");
        }
    }
};

