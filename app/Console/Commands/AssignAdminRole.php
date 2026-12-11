<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;

class AssignAdminRole extends Command
{
    protected $signature = 'user:make-admin {email?}';
    protected $description = 'Asignar rol de administrador a un usuario';

    public function handle()
    {
        $this->info('Asignando rol de administrador...');
        
        // Obtener el rol de administrador
        $adminRole = Role::where('nombre', 'admin')->first();
        
        if (!$adminRole) {
            $this->error('El rol "admin" no existe en la base de datos');
            return 1;
        }
        
        // Obtener el primer usuario (o por email si se especifica)
        $email = $this->argument('email');
        
        if ($email) {
            $user = User::where('email', $email)->first();
        } else {
            $user = User::first();
        }
        
        if (!$user) {
            $this->error('No se encontró ningún usuario');
            return 1;
        }
        
        // Verificar si ya tiene el rol
        if ($user->hasRole('admin')) {
            $this->info("El usuario {$user->name} ya tiene el rol de administrador");
            return 0;
        }
        
        // Asignar el rol
        $user->roles()->attach($adminRole->id, [
            'fecha_asignacion' => now()->toDateString(),
            'estado' => 'activo'
        ]);
        
        $this->info("Rol de administrador asignado exitosamente a: {$user->name}");
        
        // Mostrar roles actuales
        $this->info('Roles actuales del usuario:');
        $user->roles->each(function($role) {
            $this->line(" - {$role->nombre}");
        });
        
        return 0;
    }
}
