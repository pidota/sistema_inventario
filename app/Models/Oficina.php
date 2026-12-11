<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Oficina extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'codigo', 'departamento_id', 'id_encargado'];

    public function setCodigoAttribute(?string $value): void
    {
        $this->attributes['codigo'] = $value !== null ? strtoupper(trim($value)) : null;
    }

    public function etiqueta(): string
    {
        if (filled($this->codigo)) {
            return "{$this->codigo} — {$this->nombre}";
        }

        return (string) $this->nombre;
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function encargado()
    {
        return $this->belongsTo(User::class, 'id_encargado');
    }

    /**
     * Relación con códigos QR de la oficina
     */
    public function qrOficinas()
    {
        return $this->hasMany(QrOficina::class);
    }

    /**
     * Obtener QR activo de la oficina
     */
    public function qrActivo()
    {
        return $this->hasOne(QrOficina::class)->where('activo', true)->latest();
    }

    public function asignacionesProducto()
    {
        return $this->hasMany(ProductoOficina::class, 'oficina_id');
    }
}
