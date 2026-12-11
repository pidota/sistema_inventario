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
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('descripcion')->nullable();
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->nullOnDelete();
            $table->foreignId('orden_compra_id')->nullable()->constrained('ordenes_compra')->nullOnDelete();
            $table->date('fecha_compra')->nullable();
            $table->date('fecha_recepcion')->nullable();
            $table->unsignedInteger('cantidad_total')->default(0);
            $table->unsignedInteger('cantidad_disponible')->default(0);
            $table->unsignedInteger('cantidad_asignada')->default(0);
            $table->unsignedInteger('cantidad_donada')->default(0);
            $table->unsignedInteger('cantidad_dada_de_baja')->default(0);
            $table->unsignedBigInteger('valor_total')->default(0);
            $table->unsignedInteger('stock_minimo')->nullable();
            $table->string('ubicacion')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
