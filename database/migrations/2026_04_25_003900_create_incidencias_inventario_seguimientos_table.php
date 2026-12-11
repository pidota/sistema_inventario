<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('incidencias_inventario_seguimientos')) {
            return;
        }

        Schema::create('incidencias_inventario_seguimientos', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('incidencia_inventario_id');
            $table->string('estado_anterior', 30)->nullable();
            $table->string('estado_nuevo', 30)->nullable();
            $table->text('comentario')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamps();

            $table->foreign('incidencia_inventario_id', 'fk_inc_inv_seg_inc')
                ->references('id')
                ->on('incidencias_inventario')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidencias_inventario_seguimientos');
    }
};
