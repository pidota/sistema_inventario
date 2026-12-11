<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitudes_baja_productos', function (Blueprint $table) {
            if (!Schema::hasColumn('solicitudes_baja_productos', 'oficina_id')) {
                $table->foreignId('oficina_id')
                    ->nullable()
                    ->after('producto_id')
                    ->constrained('oficinas')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('solicitudes_baja_productos', 'etapa_actual')) {
                $table->enum('etapa_actual', ['director', 'inventario'])
                    ->default('director')
                    ->after('estado');
            }

            if (!Schema::hasColumn('solicitudes_baja_productos', 'director_revisor_id')) {
                $table->foreignId('director_revisor_id')
                    ->nullable()
                    ->after('encargado_revisor_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('solicitudes_baja_productos', 'firma_director')) {
                $table->string('firma_director')
                    ->nullable()
                    ->after('firma_solicitante');
            }

            if (!Schema::hasColumn('solicitudes_baja_productos', 'observaciones_director')) {
                $table->text('observaciones_director')
                    ->nullable()
                    ->after('motivo_solicitud');
            }

            if (!Schema::hasColumn('solicitudes_baja_productos', 'fecha_revision_director')) {
                $table->date('fecha_revision_director')
                    ->nullable()
                    ->after('fecha_solicitud');
            }
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_baja_productos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('oficina_id');
            $table->dropConstrainedForeignId('director_revisor_id');
            $table->dropColumn([
                'etapa_actual',
                'firma_director',
                'observaciones_director',
                'fecha_revision_director',
            ]);
        });
    }
};
