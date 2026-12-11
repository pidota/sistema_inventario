<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * @return list<array{nombre: string, descripcion: string, color: string, icono: string}>
     */
    public static function definicionRoles(): array
    {
        return [
            [
                'nombre' => 'admin',
                'descripcion' => 'Administrador del sistema',
                'color' => '#dc3545',
                'icono' => 'fas fa-user-shield'
            ],
            [
                'nombre' => 'encargado_inventario',
                'descripcion' => 'Encargado de inventario y productos',
                'color' => '#28a745',
                'icono' => 'fas fa-boxes'
            ],
            [
                'nombre' => 'director',
                'descripcion' => 'Director de departamento',
                'color' => '#ffc107',
                'icono' => 'fas fa-user-tie'
            ],
            [
                'nombre' => 'funcionario',
                'descripcion' => 'Funcionario general',
                'color' => '#6c757d',
                'icono' => 'fas fa-user'
            ],
            [
                'nombre' => 'directora_finanzas',
                'descripcion' => 'Dirección de Finanzas — primera revisión de solicitudes de baja',
                'color' => '#0d9488',
                'icono' => 'fas fa-coins'
            ],
            [
                'nombre' => 'control_interno',
                'descripcion' => 'Control interno — autorización final de bajas antes de inventario',
                'color' => '#475569',
                'icono' => 'fas fa-shield-halved'
            ],
            [
                'nombre' => 'administrador_municipal',
                'descripcion' => 'Administración municipal — autorización con firma de traspasos entre oficinas',
                'color' => '#0f766e',
                'icono' => 'fas fa-stamp'
            ],
            [
                'nombre' => 'adquisiciones',
                'descripcion' => 'Adquisiciones — registro de órdenes de compra y documentos',
                'color' => '#2563eb',
                'icono' => 'fas fa-cart-shopping',
            ],
            [
                'nombre' => 'adquisiciones_finanzas',
                'descripcion' => 'Adquisiciones Finanzas — registro de órdenes de compra y documentos',
                'color' => '#7c3aed',
                'icono' => 'fas fa-file-invoice-dollar',
            ],
        ];
    }

    /**
     * Asegura que todos los roles institucionales existan (útil al crear/editar usuarios).
     */
    public static function sincronizar(): void
    {
        foreach (self::definicionRoles() as $role) {
            \App\Models\Role::updateOrCreate(
                ['nombre' => $role['nombre']],
                $role
            );
        }
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        self::sincronizar();
    }
}
