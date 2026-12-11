<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TomaInventarioOficina extends Model
{
    use HasFactory;

    protected $table = 'toma_inventario_oficinas';

    protected $fillable = [
        'toma_inventario_id',
        'oficina_id',
        'estado',
        'fecha_revision_inicio',
        'fecha_revision_fin',
        'firmado_encargado_oficina',
        'firmado_encargado_inventario',
        'firma_encargado_oficina',
        'firma_encargado_inventario',
        'observaciones_cierre',
    ];

    protected $casts = [
        'fecha_revision_inicio' => 'datetime',
        'fecha_revision_fin' => 'datetime',
        'firmado_encargado_oficina' => 'boolean',
        'firmado_encargado_inventario' => 'boolean',
    ];

    public function toma(): BelongsTo
    {
        return $this->belongsTo(TomaInventario::class, 'toma_inventario_id');
    }

    public function oficina(): BelongsTo
    {
        return $this->belongsTo(Oficina::class, 'oficina_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(TomaInventarioDetalle::class, 'toma_inventario_oficina_id');
    }
}
