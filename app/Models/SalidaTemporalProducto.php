<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalidaTemporalProducto extends Model
{
    protected $table = 'salidas_temporales_productos';

    protected $fillable = [
        'producto_oficina_id',
        'producto_id',
        'oficina_origen_id',
        'solicitado_por_id',
        'autorizado_por_id',
        'estado',
        'motivo',
        'lugar_destino',
        'fecha_salida_desde',
        'fecha_salida_hasta',
        'fecha_autorizacion',
        'fecha_retorno',
        'observacion_rechazo',
        'observacion_retorno',
        'firma_encargado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_salida_desde' => 'date',
            'fecha_salida_hasta' => 'date',
            'fecha_autorizacion' => 'datetime',
            'fecha_retorno' => 'datetime',
        ];
    }

    public function asignacion(): BelongsTo
    {
        return $this->belongsTo(ProductoOficina::class, 'producto_oficina_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function oficinaOrigen(): BelongsTo
    {
        return $this->belongsTo(Oficina::class, 'oficina_origen_id');
    }

    public function solicitadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'solicitado_por_id');
    }

    public function autorizadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autorizado_por_id');
    }
}
