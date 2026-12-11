<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table): void {
            if (! Schema::hasColumn('productos', 'es_vehiculo')) {
                $table->boolean('es_vehiculo')->default(false)->after('tipo');
            }
            if (! Schema::hasColumn('productos', 'tipo_vehiculo')) {
                $table->string('tipo_vehiculo', 60)->nullable()->after('es_vehiculo');
            }
            if (! Schema::hasColumn('productos', 'anio_fabricacion')) {
                $table->unsignedSmallInteger('anio_fabricacion')->nullable()->after('tipo_vehiculo');
            }
            if (! Schema::hasColumn('productos', 'patente')) {
                $table->string('patente', 20)->nullable()->after('anio_fabricacion');
            }
            if (! Schema::hasColumn('productos', 'numero_motor')) {
                $table->string('numero_motor', 100)->nullable()->after('patente');
            }
            if (! Schema::hasColumn('productos', 'numero_chasis')) {
                $table->string('numero_chasis', 100)->nullable()->after('numero_motor');
            }
            if (! Schema::hasColumn('productos', 'tipo_combustible')) {
                $table->string('tipo_combustible', 30)->nullable()->after('numero_chasis');
            }
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table): void {
            foreach (['tipo_combustible', 'numero_chasis', 'numero_motor', 'patente', 'anio_fabricacion', 'tipo_vehiculo', 'es_vehiculo'] as $column) {
                if (Schema::hasColumn('productos', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

