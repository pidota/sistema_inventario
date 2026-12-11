<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitudes_baja_productos', function (Blueprint $table): void {
            if (! Schema::hasColumn('solicitudes_baja_productos', 'finanzas_revisor_id')) {
                $table->foreignId('finanzas_revisor_id')
                    ->nullable()
                    ->after('director_revisor_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('solicitudes_baja_productos', 'firma_finanzas')) {
                $table->string('firma_finanzas')->nullable()->after('firma_director');
            }
            if (! Schema::hasColumn('solicitudes_baja_productos', 'observaciones_finanzas')) {
                $table->text('observaciones_finanzas')->nullable()->after('observaciones_director');
            }
            if (! Schema::hasColumn('solicitudes_baja_productos', 'fecha_revision_finanzas')) {
                $table->date('fecha_revision_finanzas')->nullable()->after('fecha_revision_director');
            }

            if (! Schema::hasColumn('solicitudes_baja_productos', 'control_interno_revisor_id')) {
                $table->foreignId('control_interno_revisor_id')
                    ->nullable()
                    ->after('finanzas_revisor_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('solicitudes_baja_productos', 'firma_control_interno')) {
                $table->string('firma_control_interno')->nullable()->after('firma_finanzas');
            }
            if (! Schema::hasColumn('solicitudes_baja_productos', 'observaciones_control_interno')) {
                $table->text('observaciones_control_interno')->nullable()->after('observaciones_finanzas');
            }
            if (! Schema::hasColumn('solicitudes_baja_productos', 'fecha_revision_control_interno')) {
                $table->date('fecha_revision_control_interno')->nullable()->after('fecha_revision_finanzas');
            }
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE solicitudes_baja_productos MODIFY etapa_actual ENUM('director','finanzas','control_interno','inventario') NOT NULL DEFAULT 'finanzas'");
        }

        // Antiguas pendientes en etapa "director" pasan a Finanzas (nuevo primer escalón).
        DB::table('solicitudes_baja_productos')
            ->where('estado', 'pendiente')
            ->where('etapa_actual', 'director')
            ->update(['etapa_actual' => 'finanzas']);
    }

    public function down(): void
    {
        DB::table('solicitudes_baja_productos')
            ->where('estado', 'pendiente')
            ->whereIn('etapa_actual', ['finanzas', 'control_interno'])
            ->update(['etapa_actual' => 'director']);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE solicitudes_baja_productos MODIFY etapa_actual ENUM('director','inventario') NOT NULL DEFAULT 'director'");
        }

        Schema::table('solicitudes_baja_productos', function (Blueprint $table): void {
            $cols = [
                'control_interno_revisor_id',
                'firma_control_interno',
                'observaciones_control_interno',
                'fecha_revision_control_interno',
                'finanzas_revisor_id',
                'firma_finanzas',
                'observaciones_finanzas',
                'fecha_revision_finanzas',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('solicitudes_baja_productos', $col)) {
                    if (str_ends_with($col, '_id')) {
                        $table->dropConstrainedForeignId($col);
                    } else {
                        $table->dropColumn($col);
                    }
                }
            }
        });
    }
};
