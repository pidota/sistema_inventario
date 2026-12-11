<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IncidenciaInventario extends Model
{
    use HasFactory;

    protected $table = 'incidencias_inventario';

    protected $fillable = [
        'folio',
        'toma_inventario_id',
        'toma_inventario_oficina_id',
        'toma_inventario_detalle_id',
        'producto_oficina_id',
        'oficina_id',
        'producto_id',
        'tipo',
        'estado',
        'prioridad',
        'fecha_deteccion',
        'fecha_evento',
        'fecha_reporte',
        'es_aviso_inmediato',
        'ubicacion_evento',
        'numero_parte',
        'plazo_resolucion',
        'descripcion',
        'creado_por',
        'cerrado_por',
        'fecha_cierre',
    ];

    protected $casts = [
        'fecha_deteccion' => 'date',
        'fecha_evento' => 'datetime',
        'fecha_reporte' => 'datetime',
        'es_aviso_inmediato' => 'boolean',
        'plazo_resolucion' => 'date',
        'fecha_cierre' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $incidencia): void {
            if (filled($incidencia->folio)) {
                return;
            }

            $prefix = 'INC-'.now()->format('Y').'-';
            $last = self::query()
                ->where('folio', 'like', $prefix.'%')
                ->orderByDesc('id')
                ->value('folio');

            $next = 1;
            if (is_string($last) && str_starts_with($last, $prefix)) {
                $num = (int) substr($last, strlen($prefix));
                $next = max(1, $num + 1);
            }

            $incidencia->folio = $prefix.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
        });
    }

    public function toma(): BelongsTo
    {
        return $this->belongsTo(TomaInventario::class, 'toma_inventario_id');
    }

    public function tomaOficina(): BelongsTo
    {
        return $this->belongsTo(TomaInventarioOficina::class, 'toma_inventario_oficina_id');
    }

    public function tomaDetalle(): BelongsTo
    {
        return $this->belongsTo(TomaInventarioDetalle::class, 'toma_inventario_detalle_id');
    }

    public function productoOficina(): BelongsTo
    {
        return $this->belongsTo(ProductoOficina::class, 'producto_oficina_id');
    }

    public function oficina(): BelongsTo
    {
        return $this->belongsTo(Oficina::class, 'oficina_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function cerrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cerrado_por');
    }

    public function seguimientos(): HasMany
    {
        return $this->hasMany(IncidenciaInventarioSeguimiento::class, 'incidencia_inventario_id');
    }
}
