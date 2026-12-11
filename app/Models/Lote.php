<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lote extends Model
{
    protected $table = 'lotes';

    protected $fillable = [
        'codigo',
        'descripcion',
        'proveedor_id',
        'orden_compra_id',
        'fecha_compra',
        'fecha_recepcion',
        'cantidad_total',
        'cantidad_disponible',
        'cantidad_asignada',
        'cantidad_donada',
        'cantidad_dada_de_baja',
        'valor_total',
        'stock_minimo',
        'ubicacion',
        'notas',
    ];

    protected $casts = [
        'fecha_compra' => 'date',
        'fecha_recepcion' => 'date',
    ];

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function ordenCompra(): BelongsTo
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    /**
     * Resuelve el id de OC desde la FK o, si falta, desde códigos tipo LOTE-OC-{id}.
     */
    public function resolverOrdenCompraId(): ?int
    {
        if ($this->orden_compra_id !== null) {
            return (int) $this->orden_compra_id;
        }

        $codigo = trim((string) $this->codigo);
        if ($codigo !== '' && preg_match('/^LOTE-OC-(\d+)(?:-|$)/i', $codigo, $coincidencias) === 1) {
            return (int) $coincidencias[1];
        }

        return null;
    }

    public function ordenCompraEfectiva(): ?OrdenCompra
    {
        $ordenId = $this->resolverOrdenCompraId();
        if ($ordenId === null) {
            return null;
        }

        if ($this->relationLoaded('ordenCompra') && $this->ordenCompra !== null) {
            return $this->ordenCompra;
        }

        return OrdenCompra::query()->find($ordenId);
    }

    protected static function booted(): void
    {
        static::saving(function (Lote $lote): void {
            if ($lote->orden_compra_id !== null) {
                return;
            }

            $inferido = $lote->resolverOrdenCompraId();
            if ($inferido === null) {
                return;
            }

            if (OrdenCompra::query()->whereKey($inferido)->exists()) {
                $lote->orden_compra_id = $inferido;
            }
        });
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'lote_id');
    }

    /**
     * Recalcula contadores desnormalizados a partir de las filas de producto vinculadas.
     */
    public function sincronizarContadoresDesdeProductos(): void
    {
        $productos = Producto::where('lote_id', $this->id)->get();
        $ids = $productos->pluck('id');

        $asignadas = ProductoOficina::whereIn('producto_id', $ids)
            ->where('estado', 'activa')
            ->count();

        $cantidadTotal = $productos->count();
        $dadoBaja = $productos->whereIn('estado', ['dado_de_baja', 'pendiente_decreto_baja'])->count();
        $donado = $productos->where('estado', 'donado')->count();
        $disponible = max(0, $cantidadTotal - $dadoBaja - $donado - $asignadas);

        $registroConTotal = $productos->first(function (Producto $p) {
            return $p->precio_total_lote !== null && (float) $p->precio_total_lote > 0;
        });
        $valorTotal = $registroConTotal
            ? (int) round((float) $registroConTotal->precio_total_lote)
            : (int) round($productos->sum(fn (Producto $p) => (float) ($p->precio_compra ?? 0)));

        $this->update([
            'cantidad_total' => $cantidadTotal,
            'cantidad_disponible' => $disponible,
            'cantidad_asignada' => $asignadas,
            'cantidad_donada' => $donado,
            'cantidad_dada_de_baja' => $dadoBaja,
            'valor_total' => $valorTotal,
        ]);
    }
}
