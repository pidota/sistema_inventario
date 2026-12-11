<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class TomaInventario extends Model
{
    use HasFactory;

    protected $table = 'tomas_inventario';

    protected $fillable = [
        'codigo_periodo',
        'fecha_inicio',
        'fecha_cierre_programada',
        'fecha_cierre_real',
        'estado',
        'observaciones',
        'creado_por',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_cierre_programada' => 'date',
        'fecha_cierre_real' => 'date',
    ];

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function oficinas(): HasMany
    {
        return $this->hasMany(TomaInventarioOficina::class, 'toma_inventario_id');
    }

    public function puedeCerrar(): bool
    {
        if ($this->estado === 'cerrada') {
            return false;
        }

        return ! $this->oficinas()
            ->where('estado', '!=', 'cerrada')
            ->exists();
    }

    /**
     * @return Collection<string,int>
     */
    public function resumenResultados(): Collection
    {
        return TomaInventarioDetalle::query()
            ->selectRaw('resultado, COUNT(*) as total')
            ->whereHas('tomaOficina', function ($query): void {
                $query->where('toma_inventario_id', $this->id);
            })
            ->groupBy('resultado')
            ->pluck('total', 'resultado')
            ->map(fn ($value): int => (int) $value);
    }
}
