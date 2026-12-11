<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'rut',
        'email',
        'password',
        'tipo_contrato',
        'cargo',
        'rol',
        'departamento_id',
        'oficina_id',
        'firma'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class);
    }

    public function oficina(): BelongsTo
    {
        return $this->belongsTo(Oficina::class);
    }

    public function oficinasEncargado(): HasMany
    {
        return $this->hasMany(Oficina::class, 'id_encargado');
    }

    /**
     * Registros de asignación a oficina registrados por este usuario (encargado de inventario).
     */
    public function asignacionesRealizadas(): HasMany
    {
        return $this->hasMany(ProductoOficina::class, 'asignado_por');
    }

    // Relación muchos a muchos con roles
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')
                    ->withPivot(['fecha_asignacion', 'fecha_remocion', 'estado'])
                    ->withTimestamps();
    }

    /**
     * Verificar si el usuario tiene un rol específico
     * @param string $roleName
     * @return bool
     */
    public function hasRole(string $roleName): bool
    {
        // Usar la relación de Eloquent que ya está cargada
        return $this->roles()
                    ->wherePivot('estado', 'activo')
                    ->where('nombre', $roleName)
                    ->exists();
    }

    // Método helper para obtener todos los roles activos
    public function getActiveRoles(): EloquentCollection
    {
        return $this->roles()->wherePivot('estado', 'activo')->get();
    }

    public function esEncargadoDeOficina(): bool
    {
        return $this->oficinasEncargado()->exists();
    }
}
