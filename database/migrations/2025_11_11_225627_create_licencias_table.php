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
        Schema::create('licencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->string('numero_licencia')->nullable();
            $table->enum('tipo_licencia', ['named_user', 'concurrente', 'dispositivo'])->nullable();
            $table->unsignedInteger('usuarios_permitidos')->nullable();
            $table->unsignedInteger('usuarios_asignados')->default(0);
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->string('proveedor_contacto')->nullable();
            $table->string('soporte_contacto')->nullable();
            $table->string('clave_activacion')->nullable();
            $table->string('documento_licencia')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('licencias');
    }
};
