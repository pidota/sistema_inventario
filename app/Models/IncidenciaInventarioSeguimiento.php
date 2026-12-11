<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidenciaInventarioSeguimiento extends Model
{
    use HasFactory;

    protected $table = 'incidencias_inventario_seguimientos';

    protected $fillable = [
        'incidencia_inventario_id',
        'estado_anterior',
        'estado_nuevo',
        'comentario',
        'usuario_id',
    ];

    public function incidencia(): BelongsTo
    {
        return $this->belongsTo(IncidenciaInventario::class, 'incidencia_inventario_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
