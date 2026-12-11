<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('productos', 'token_consulta_publica')) {
            Schema::table('productos', function (Blueprint $table): void {
                $table->string('token_consulta_publica', 36)->nullable()->unique()->after('id');
            });
        }

        DB::table('productos')
            ->whereNull('token_consulta_publica')
            ->orderBy('id')
            ->chunkById(500, function ($rows): void {
                foreach ($rows as $row) {
                    DB::table('productos')
                        ->where('id', $row->id)
                        ->update(['token_consulta_publica' => (string) Str::uuid()]);
                }
            });
    }

    public function down(): void
    {
        if (Schema::hasColumn('productos', 'token_consulta_publica')) {
            Schema::table('productos', function (Blueprint $table): void {
                $table->dropUnique(['token_consulta_publica']);
                $table->dropColumn('token_consulta_publica');
            });
        }
    }
};
