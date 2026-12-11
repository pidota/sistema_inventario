<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rolEliminado = DB::table('roles')->where('nombre', 'director_administracion_municipal')->first();
        if ($rolEliminado === null) {
            return;
        }

        $rolMunicipal = DB::table('roles')->where('nombre', 'administrador_municipal')->first();
        if ($rolMunicipal !== null) {
            $asignaciones = DB::table('user_roles')
                ->where('role_id', $rolEliminado->id)
                ->get();

            foreach ($asignaciones as $asignacion) {
                $yaTieneMunicipal = DB::table('user_roles')
                    ->where('user_id', $asignacion->user_id)
                    ->where('role_id', $rolMunicipal->id)
                    ->exists();

                if (! $yaTieneMunicipal) {
                    DB::table('user_roles')->insert([
                        'user_id' => $asignacion->user_id,
                        'role_id' => $rolMunicipal->id,
                        'fecha_asignacion' => $asignacion->fecha_asignacion ?? now()->toDateString(),
                        'fecha_remocion' => $asignacion->fecha_remocion,
                        'estado' => $asignacion->estado ?? 'activo',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        DB::table('user_roles')->where('role_id', $rolEliminado->id)->delete();
        DB::table('roles')->where('id', $rolEliminado->id)->delete();
    }

    public function down(): void
    {
        DB::table('roles')->updateOrInsert(
            ['nombre' => 'director_administracion_municipal'],
            [
                'descripcion' => 'Director(a) de administración municipal — autorización con firma de traspasos entre oficinas',
                'color' => '#0d9488',
                'icono' => 'fas fa-city',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
};
