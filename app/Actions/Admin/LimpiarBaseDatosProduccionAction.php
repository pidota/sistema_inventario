<?php

declare(strict_types=1);

namespace App\Actions\Admin;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class LimpiarBaseDatosProduccionAction
{
    /**
     * Tablas operativas a vaciar (hijas primero). No incluye departamentos, users ni roles.
     *
     * @var list<string>
     */
    private const TABLAS_OPERATIVAS = [
        'incidencias_inventario_seguimientos',
        'incidencias_inventario',
        'salidas_temporales_productos',
        'solicitudes_traspaso_productos',
        'solicitudes_baja_productos',
        'toma_inventario_detalles',
        'toma_inventario_oficinas',
        'tomas_inventario',
        'productos_remate',
        'remates',
        'productos_donacion',
        'donaciones',
        'decreto_producto',
        'decretos',
        'licencias',
        'historial_compras',
        'anexos_orden_compra',
        'detalle_orden_compra',
        'ordenes_compra',
        'productos_oficina',
        'producto_usuario',
        'productos',
        'lotes',
        'qr_codes',
        'qr_oficinas',
        'categorias',
        'proveedores',
        'oficinas',
        'sessions',
        'password_reset_tokens',
        'cache',
        'cache_locks',
    ];

    /**
     * @return array{
     *     departamentos: int,
     *     usuarios_admin: int,
     *     usuarios_eliminados: int,
     *     tablas_vaciadas: array<string, int>
     * }
     */
    public function ejecutar(?string $rutAdmin = null): array
    {
        $idsAdmin = $this->resolverIdsUsuariosAdmin($rutAdmin);

        if ($idsAdmin->isEmpty()) {
            throw new RuntimeException(
                'No hay ningún usuario con el rol activo "admin" (Administrador del sistema). '
                .'Asigna el rol con: php artisan user:make-admin {email}'
            );
        }

        $driver = DB::getDriverName();
        $this->desactivarComprobacionFk($driver);

        $tablasVaciadas = [];

        try {
            foreach (self::TABLAS_OPERATIVAS as $tabla) {
                if (! Schema::hasTable($tabla)) {
                    continue;
                }

                $count = (int) DB::table($tabla)->count();
                DB::table($tabla)->truncate();
                $tablasVaciadas[$tabla] = $count;
            }

            DB::table('users')
                ->whereIn('id', $idsAdmin->all())
                ->update(['oficina_id' => null]);

            $usuariosEliminados = DB::table('users')
                ->whereNotIn('id', $idsAdmin->all())
                ->delete();

            DB::table('user_roles')
                ->whereNotIn('user_id', $idsAdmin->all())
                ->delete();

            RolesSeeder::sincronizar();
            $this->asegurarRolAdminEnUsuarios($idsAdmin);

            $departamentos = (int) DB::table('departamentos')->count();
        } finally {
            $this->activarComprobacionFk($driver);
        }

        return [
            'departamentos' => $departamentos,
            'usuarios_admin' => $idsAdmin->count(),
            'usuarios_eliminados' => $usuariosEliminados,
            'tablas_vaciadas' => $tablasVaciadas,
        ];
    }

    /**
     * @return Collection<int, int>
     */
    private function resolverIdsUsuariosAdmin(?string $rutAdmin): Collection
    {
        RolesSeeder::sincronizar();

        $rolAdminId = Role::query()->where('nombre', 'admin')->value('id');

        if ($rolAdminId === null) {
            return collect();
        }

        $query = DB::table('user_roles')
            ->where('role_id', $rolAdminId)
            ->where('estado', 'activo')
            ->distinct()
            ->pluck('user_id');

        if ($rutAdmin !== null && $rutAdmin !== '') {
            $userId = User::query()->where('rut', $rutAdmin)->value('id');

            if ($userId === null) {
                throw new RuntimeException("No existe un usuario con RUT «{$rutAdmin}».");
            }

            if (! $query->contains($userId)) {
                throw new RuntimeException(
                    "El usuario con RUT «{$rutAdmin}» no tiene el rol activo de administrador del sistema."
                );
            }

            return collect([$userId]);
        }

        return $query->map(static fn ($id): int => (int) $id)->values();
    }

    /**
     * @param Collection<int, int> $idsAdmin
     */
    private function asegurarRolAdminEnUsuarios(Collection $idsAdmin): void
    {
        $rolAdmin = Role::query()->where('nombre', 'admin')->first();

        if ($rolAdmin === null) {
            return;
        }

        foreach ($idsAdmin as $userId) {
            $existe = DB::table('user_roles')
                ->where('user_id', $userId)
                ->where('role_id', $rolAdmin->id)
                ->where('estado', 'activo')
                ->exists();

            if ($existe) {
                continue;
            }

            DB::table('user_roles')->insert([
                'user_id' => $userId,
                'role_id' => $rolAdmin->id,
                'fecha_asignacion' => now()->toDateString(),
                'fecha_remocion' => null,
                'estado' => 'activo',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function desactivarComprobacionFk(string $driver): void
    {
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }
    }

    private function activarComprobacionFk(string $driver): void
    {
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }
}
