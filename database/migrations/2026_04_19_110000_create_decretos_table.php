<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decretos', function (Blueprint $table): void {
            $table->id();
            $table->enum('tipo', ['alta', 'baja']);
            $table->string('numero_decreto', 100);
            $table->date('fecha_decreto');
            $table->text('detalle')->nullable();
            $table->string('documento_path')->nullable();
            $table->foreignId('creado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tipo', 'fecha_decreto']);
            $table->unique(['tipo', 'numero_decreto']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decretos');
    }
};

