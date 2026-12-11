<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED
            $table->string('codigo_barras', 50)->unique();     // Código de barras
            $table->string('nombre', 150);                     // Nombre del producto
            $table->text('descripcion')->nullable();           // Detalle adicional

            // Relaciones
            $table->foreignId('categoria_id')
                  ->nullable()
                  ->constrained('categorias')
                  ->nullOnDelete();

            $table->foreignId('proveedor_id')
                  ->nullable()
                  ->constrained('proveedores')
                  ->nullOnDelete();

            $table->foreignId('departamento_id')
                  ->nullable()
                  ->constrained('departamentos')
                  ->nullOnDelete();

            $table->foreignId('oficina_id')
                  ->nullable()
                  ->constrained('oficinas')
                  ->nullOnDelete();

            // Stock y control
            $table->integer('stock_actual')->default(0);
            $table->integer('stock_minimo')->nullable();       // Para alertas

            // Información adicional
            $table->string('unidad_medida', 20)->default('unidad'); // Ej: unidad, caja, kg
            $table->decimal('precio_compra', 10, 2)->nullable();    // Valor de compra

            $table->enum('estado', ['disponible', 'asignado', 'dado_de_baja'])
                  ->default('disponible');

            $table->date('fecha_vencimiento')->nullable();     // Para insumos perecibles
            $table->string('marca', 50)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
