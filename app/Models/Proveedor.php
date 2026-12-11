<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    protected $fillable = [
        'razon_social',
        'rut',
        'direccion',
        'telefono',
        'correo',
    ];

    /**
     * Relación con productos
     */
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    /**
     * Relación con órdenes de compra
     */
    public function ordenesCompra()
    {
        return $this->hasMany(OrdenCompra::class);
    }

    /**
     * Contar productos a través de órdenes de compra
     */
    public function productosPorOrdenCompra()
    {
        return Producto::whereHas('ordenCompra', function($query) {
            $query->where('proveedor_id', $this->id);
        })->count();
    }
}