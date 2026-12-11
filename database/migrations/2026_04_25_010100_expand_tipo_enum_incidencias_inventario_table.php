<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            "ALTER TABLE incidencias_inventario MODIFY tipo ENUM('no_encontrado','mal_estado','placa_no_instalada','placa_deteriorada') NOT NULL"
        );
    }

    public function down(): void
    {
        DB::statement(
            "ALTER TABLE incidencias_inventario MODIFY tipo ENUM('no_encontrado','mal_estado') NOT NULL"
        );
    }
};
