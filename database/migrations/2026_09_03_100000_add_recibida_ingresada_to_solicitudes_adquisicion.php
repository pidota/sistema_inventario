<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE solicitudes_adquisicion MODIFY COLUMN estado ENUM('pendiente', 'rechazada', 'en_adquisiciones', 'recibida', 'ingresada') DEFAULT 'pendiente'");

        Schema::table('solicitudes_adquisicion', function (Blueprint $table): void {
            $table->timestamp('fecha_recepcion_usuario')->nullable()->after('fecha_envio_adquisiciones');
            $table->foreignId('recibido_por_id')->nullable()->after('fecha_recepcion_usuario')->constrained('users')->nullOnDelete();
            $table->timestamp('fecha_ingreso_inventario')->nullable()->after('recibido_por_id');
            $table->foreignId('ingresado_por_id')->nullable()->after('fecha_ingreso_inventario')->constrained('users')->nullOnDelete();
            $table->text('observaciones_inventario')->nullable()->after('ingresado_por_id');
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_adquisicion', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('recibido_por_id');
            $table->dropConstrainedForeignId('ingresado_por_id');
            $table->dropColumn([
                'fecha_recepcion_usuario',
                'fecha_ingreso_inventario',
                'observaciones_inventario',
            ]);
        });

        DB::statement("ALTER TABLE solicitudes_adquisicion MODIFY COLUMN estado ENUM('pendiente', 'rechazada', 'en_adquisiciones') DEFAULT 'pendiente'");
    }
};
