<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TomaInventarioDetalle extends Model
{
    use HasFactory;

    protected $table = 'toma_inventario_detalles';

    protected $fillable = [
        'toma_inventario_oficina_id',
        'producto_oficina_id',
        'resultado',
        'observacion',
        'revisado_por',
        'revisado_en',
    ];

    protected $casts = [
        'revisado_en' => 'datetime',
    ];

    public function tomaOficina(): BelongsTo
    {
        return $this->belongsTo(TomaInventarioOficina::class, 'toma_inventario_oficina_id');
    }

    public function productoOficina(): BelongsTo
    {
        return $this->belongsTo(ProductoOficina::class, 'producto_oficina_id');
    }

    public function revisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revisado_por');
    }

    public function incidencias(): HasMany
    {
        return $this->hasMany(IncidenciaInventario::class, 'toma_inventario_detalle_id');
    }
}
