<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'color',
        'icono'
    ];

    /** @var array<string, string> */
    public const ETIQUETAS = [
        'admin' => 'Administrador del sistema',
        'encargado_inventario' => 'Encargado de inventario',
        'director' => 'Director de departamento',
        'funcionario' => 'Funcionario',
        'directora_finanzas' => 'Dirección de Finanzas (bajas)',
        'control_interno' => 'Control interno',
        'administrador_municipal' => 'Administración municipal',
        'adquisiciones' => 'Adquisiciones',
        'adquisiciones_finanzas' => 'Adquisiciones Finanzas',
    ];

    /** Orden sugerido en formularios de usuario. */
    private const ORDEN_FORMULARIO = [
        'admin',
        'encargado_inventario',
        'adquisiciones',
        'adquisiciones_finanzas',
        'directora_finanzas',
        'control_interno',
        'director',
        'funcionario',
        'administrador_municipal',
    ];

    public function etiqueta(): string
    {
        if (isset(self::ETIQUETAS[$this->nombre])) {
            return self::ETIQUETAS[$this->nombre];
        }

        return ucwords(str_replace('_', ' ', (string) $this->nombre));
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Collection<int, self>  $roles
     * @return \Illuminate\Database\Eloquent\Collection<int, self>
     */
    public static function ordenarParaFormulario($roles)
    {
        $orden = array_flip(self::ORDEN_FORMULARIO);

        return $roles->sortBy(function (self $role) use ($orden) {
            return $orden[$role->nombre] ?? 999;
        })->values();
    }

    // Relación muchos a muchos con usuarios
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles')
                    ->withPivot(['fecha_asignacion', 'fecha_remocion', 'estado'])
                    ->withTimestamps();
    }
}
