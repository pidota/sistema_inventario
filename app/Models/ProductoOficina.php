<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductoOficina extends Model
{
    use HasFactory;

    protected $table = 'productos_oficina';

    protected $fillable = [
        'producto_id',
        'oficina_id',
        'cantidad_asignada',
        'fecha_asignacion',
        'fecha_vencimiento',
        'observaciones',
        'estado',
        'estado_placa',
        'fecha_verificacion_placa',
        'placa_verificada_por',
        'observacion_placa',
        'asignado_por',
        'fecha_baja',
        'motivo_baja',
        'firma_digital',
        'fecha_devolucion',
    ];

    protected $casts = [
        'fecha_asignacion' => 'datetime',
        'fecha_vencimiento' => 'datetime',
        'fecha_devolucion' => 'datetime',
        'fecha_baja' => 'datetime',
        'cantidad_asignada' => 'integer',
        'fecha_verificacion_placa' => 'date',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function oficina(): BelongsTo
    {
        return $this->belongsTo(Oficina::class);
    }

    public function asignadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asignado_por');
    }

    public function placaVerificadaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'placa_verificada_por');
    }

    public function getEstadoBadgeAttribute(): string
    {
        return match ($this->estado) {
            'activa' => 'bg-green-100 text-green-800',
            'reingresado' => 'bg-indigo-100 text-indigo-800',
            'dado_de_baja' => 'bg-red-100 text-red-800',
            'devuelta' => 'bg-blue-100 text-blue-800',
            'perdida' => 'bg-red-100 text-red-800',
            'para_revision' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getEstadoTextoAttribute(): string
    {
        return match ($this->estado) {
            'activa' => 'Activa',
            'reingresado' => 'Reingresado',
            'dado_de_baja' => 'Dado de Baja',
            'devuelta' => 'Devuelta',
            'perdida' => 'Dado de Baja',
            'para_revision' => 'Para Revisión',
            default => 'Desconocido',
        };
    }

    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('estado', 'activa');
    }

    public function scopePorDepartamento(Builder $query, int $departamentoId): Builder
    {
        return $query->whereHas('oficina', function ($q) use ($departamentoId): void {
            $q->where('departamento_id', $departamentoId);
        });
    }

    public function getEstadoPlacaTextoAttribute(): string
    {
        return match ($this->estado_placa) {
            'instalada' => 'Instalada',
            'no_instalada' => 'No instalada',
            'deteriorada' => 'Deteriorada',
            'reemplazada' => 'Reemplazada',
            default => 'No verificada',
        };
    }

    public function getEstadoPlacaBadgeAttribute(): string
    {
        return match ($this->estado_placa) {
            'instalada' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
            'reemplazada' => 'bg-blue-100 text-blue-800 ring-blue-200',
            'no_instalada' => 'bg-red-100 text-red-800 ring-red-200',
            'deteriorada' => 'bg-amber-100 text-amber-800 ring-amber-200',
            default => 'bg-slate-100 text-slate-700 ring-slate-200',
        };
    }
}
