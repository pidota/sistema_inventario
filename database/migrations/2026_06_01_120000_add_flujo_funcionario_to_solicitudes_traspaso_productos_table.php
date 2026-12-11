<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
            $table->foreignId('usuario_solicitante_id')
                ->nullable()
                ->after('producto_id')
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('revisado_encargado_id')
                ->nullable()
                ->after('usuario_solicitante_id')
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('fecha_revision_encargado')->nullable()->after('revisado_encargado_id');
            $table->text('comentario_revision_encargado')->nullable()->after('fecha_revision_encargado');
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_traspaso_productos', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('usuario_solicitante_id');
            $table->dropConstrainedForeignId('revisado_encargado_id');
            $table->dropColumn(['fecha_revision_encargado', 'comentario_revision_encargado']);
        });
    }
};
