<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Remate extends Model
{
    use HasFactory;

    protected $table = 'remates';

    protected $fillable = [
        'numero_remate',
        'fecha_remate',
        'lugar_remate',
        'descripcion',
        'empresa_adjudicataria',
        'rut_adjudicatario',
        'estado',
        'observaciones',
        'usuario_id',
        'usuario_finaliza_id',
        'fecha_finalizacion',
    ];

    protected $casts = [
        'fecha_remate' => 'date',
        'fecha_finalizacion' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function usuarioFinaliza(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_finaliza_id');
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'productos_remate')
            ->withPivot(['cantidad', 'observaciones'])
            ->withTimestamps();
    }

    public function getTotalProductosAttribute(): int
    {
        return (int) $this->productos()->sum('productos_remate.cantidad');
    }

    public function getEstadoBadgeAttribute(): string
    {
        return match ($this->estado) {
            'pendiente' => '<span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-950 ring-1 ring-amber-200/90">Pendiente</span>',
            'finalizado' => '<span class="inline-flex items-center rounded-full bg-fuchsia-50 px-2.5 py-0.5 text-xs font-semibold text-fuchsia-900 ring-1 ring-fuchsia-200/90">Finalizado</span>',
            'cancelada' => '<span class="inline-flex items-center rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-900 ring-1 ring-rose-200/90">Cancelada</span>',
            default => '<span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700 ring-1 ring-slate-200/90">Desconocido</span>',
        };
    }

    public static function generarNumeroRemate(): string
    {
        $anio = date('Y');
        $ultimo = self::where('numero_remate', 'LIKE', "REM-{$anio}-%")
            ->orderBy('numero_remate', 'desc')
            ->first();

        if ($ultimo) {
            $ultimoNumero = (int) substr($ultimo->numero_remate, -3);
            $nuevoNumero = str_pad((string) ($ultimoNumero + 1), 3, '0', STR_PAD_LEFT);
        } else {
            $nuevoNumero = '001';
        }

        return "REM-{$anio}-{$nuevoNumero}";
    }
}
