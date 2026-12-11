<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Admin\LimpiarBaseDatosProduccionAction;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LimpiarBaseDatosProduccionCommand extends Command
{
    protected $signature = 'sistema:limpiar-bd
                            {--force : Ejecutar sin confirmación}
                            {--admin-rut= : Conservar solo el administrador con este RUT}';

    protected $description = 'Vacía datos operativos de la BD conservando departamentos y usuario(s) con rol admin';

    public function handle(LimpiarBaseDatosProduccionAction $action): int
    {
        $this->warn('Se eliminarán productos, oficinas, usuarios (excepto admin), órdenes, solicitudes, etc.');
        $this->info('Se conservarán: departamentos y usuario(s) con rol «Administrador del sistema» (admin).');

        if (! $this->option('force') && ! $this->confirm('¿Continuar con la limpieza?', false)) {
            $this->comment('Operación cancelada.');

            return self::SUCCESS;
        }

        try {
            $resultado = $action->ejecutar($this->option('admin-rut') ?: null);
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Base de datos lista para producción / pruebas.');
        $this->table(
            ['Concepto', 'Cantidad'],
            [
                ['Departamentos conservados', $resultado['departamentos']],
                ['Usuarios administrador conservados', $resultado['usuarios_admin']],
                ['Usuarios eliminados', $resultado['usuarios_eliminados']],
            ]
        );

        $this->newLine();
        $this->comment('Administradores conservados:');
        $rolAdminId = Role::query()->where('nombre', 'admin')->value('id');
        $idsAdmin = DB::table('user_roles')
            ->where('role_id', $rolAdminId)
            ->where('estado', 'activo')
            ->pluck('user_id');

        User::query()
            ->whereIn('id', $idsAdmin)
            ->orderBy('id')
            ->get(['id', 'name', 'rut', 'email'])
            ->each(function (User $user): void {
                $email = $user->email ?: '(sin correo)';
                $this->line("  · [{$user->id}] {$user->name} — RUT {$user->rut} — {$email}");
            });

        $filasVaciadas = array_sum($resultado['tablas_vaciadas']);
        $this->newLine();
        $this->line("Tablas operativas vaciadas: {$filasVaciadas} fila(s) en total.");

        return self::SUCCESS;
    }
}
