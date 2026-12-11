<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleOrdenCompra extends Model
{
    use HasFactory;

    protected $table = 'detalle_orden_compra';

    protected $fillable = [
        'orden_compra_id',
        'producto_id',
        'codigo_barras',
        'nombre_producto',
        'descripcion_producto',
        'cantidad_solicitada',
        'precio_unitario',
        'subtotal',
        'observaciones_producto'
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2'
    ];

    // Relaciones
    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    // Accessors
    public function getSubtotalCalculadoAttribute()
    {
        return $this->cantidad_solicitada * $this->precio_unitario;
    }
}
