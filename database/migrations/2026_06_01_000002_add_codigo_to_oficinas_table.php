<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oficinas', function (Blueprint $table) {
            $table->string('codigo', 20)->nullable()->after('nombre');
        });

        DB::table('oficinas')
            ->orderBy('id')
            ->get(['id'])
            ->each(function (object $oficina): void {
                DB::table('oficinas')
                    ->where('id', $oficina->id)
                    ->update(['codigo' => 'OF-'.str_pad((string) $oficina->id, 3, '0', STR_PAD_LEFT)]);
            });

        Schema::table('oficinas', function (Blueprint $table) {
            $table->string('codigo', 20)->nullable(false)->unique()->change();
        });
    }

    public function down(): void
    {
        Schema::table('oficinas', function (Blueprint $table) {
            $table->dropUnique(['codigo']);
            $table->dropColumn('codigo');
        });
    }
};
