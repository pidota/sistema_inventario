<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MigrateUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:user-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrar usuarios existentes del campo enum rol a la nueva estructura de roles';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando migración de roles de usuarios...');
        
        // Obtener todos los usuarios
        $users = \App\Models\User::all();
        $roles = \App\Models\Role::all()->keyBy('nombre');
        
        $bar = $this->output->createProgressBar($users->count());
        $bar->start();
        
        foreach ($users as $user) {
            // Obtener el rol del campo enum
            $oldRole = $user->rol;
            
            if ($oldRole && isset($roles[$oldRole])) {
                $role = $roles[$oldRole];
                
                // Asignar el rol en la nueva tabla
                $user->roles()->attach($role->id, [
                    'fecha_asignacion' => now()->toDateString(),
                    'estado' => 'activo'
                ]);
                
                $this->line(" Usuario {$user->name} -> Rol {$role->nombre}");
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info('Migración completada exitosamente!');
        
        return 0;
    }
}
