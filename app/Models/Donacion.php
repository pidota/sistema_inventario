<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Donacion extends Model
{
    use HasFactory;

    protected $table = 'donaciones';

    protected $fillable = [
        'numero_donacion',
        'institucion_destino',
        'rut_institucion',
        'contacto_nombre',
        'contacto_telefono',
        'contacto_email',
        'motivo_donacion',
        'fecha_donacion',
        'documento_acta',
        'estado',
        'observaciones',
        'usuario_id',
        'usuario_entrega_id',
        'fecha_entrega'
    ];

    protected $casts = [
        'fecha_donacion' => 'date',
        'fecha_entrega' => 'datetime'
    ];

    // Relaciones
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function usuarioEntrega(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_entrega_id');
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'productos_donacion')
                    ->withPivot(['cantidad', 'observaciones'])
                    ->withTimestamps();
    }

    // Métodos útiles
    public function getTotalProductosAttribute(): int
    {
        return (int) $this->productos()->sum('productos_donacion.cantidad');
    }

    public function getEstadoBadgeAttribute(): string
    {
        return match ($this->estado) {
            'pendiente' => '<span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-950 ring-1 ring-amber-200/90">Pendiente</span>',
            'entregada' => '<span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-900 ring-1 ring-emerald-200/90">Entregada</span>',
            'cancelada' => '<span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-900 ring-1 ring-rose-200/90">Cancelada</span>',
            default => '<span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700 ring-1 ring-slate-200/90">Desconocido</span>',
        };
    }

    public static function generarNumeroDonacion(): string
    {
        $anio = date('Y');
        $ultimaDonacion = self::where('numero_donacion', 'LIKE', "DON-{$anio}-%")
                              ->orderBy('numero_donacion', 'desc')
                              ->first();

        if ($ultimaDonacion) {
            $ultimoNumero = intval(substr($ultimaDonacion->numero_donacion, -3));
            $nuevoNumero = str_pad($ultimoNumero + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $nuevoNumero = '001';
        }

        return "DON-{$anio}-{$nuevoNumero}";
    }
}
