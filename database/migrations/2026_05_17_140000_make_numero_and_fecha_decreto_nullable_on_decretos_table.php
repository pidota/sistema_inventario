<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('decretos', function (Blueprint $table) {
            $table->string('numero_decreto', 100)->nullable()->change();
            $table->date('fecha_decreto')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('decretos', function (Blueprint $table) {
            $table->string('numero_decreto', 100)->nullable(false)->change();
            $table->date('fecha_decreto')->nullable(false)->change();
        });
    }
};
