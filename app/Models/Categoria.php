<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'descripcion',
        'es_inventariable',
        'vida_util_meses',
    ];

    protected function casts(): array
    {
        return [
            'es_inventariable' => 'boolean',
            'vida_util_meses' => 'integer',
        ];
    }

    /**
     * Relación con productos
     */
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}