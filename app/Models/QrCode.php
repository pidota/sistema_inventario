<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class QrCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo',
        'usuario_id',
        'datos_qr',
        'activo',
        'fecha_generacion',
        'ultimo_acceso',
        'veces_accedido'
    ];

    protected $casts = [
        'datos_qr' => 'array',
        'activo' => 'boolean',
        'fecha_generacion' => 'datetime',
        'ultimo_acceso' => 'datetime'
    ];

    /**
     * Relación con el usuario
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generar un código único para el QR
     */
    public static function generarCodigoUnico(): string
    {
        do {
            $codigo = Str::random(32); // Código de 32 caracteres
        } while (self::where('codigo', $codigo)->exists());
        
        return $codigo;
    }

    /**
     * Crear o actualizar QR para un usuario
     */
    public static function crearOActualizarQR(int $usuarioId, array $datosQR): self
    {
        // Buscar QR existente del usuario
        $qrCode = self::where('usuario_id', $usuarioId)
                      ->where('activo', true)
                      ->first();

        if ($qrCode) {
            // Actualizar datos existentes
            $qrCode->update([
                'datos_qr' => $datosQR,
                'fecha_generacion' => now()
            ]);
        } else {
            // Crear nuevo QR
            $qrCode = self::create([
                'codigo' => self::generarCodigoUnico(),
                'usuario_id' => $usuarioId,
                'datos_qr' => $datosQR,
                'activo' => true,
                'fecha_generacion' => now()
            ]);
        }

        return $qrCode;
    }

    /**
     * Registrar acceso al QR
     */
    public function registrarAcceso(): void
    {
        $this->update([
            'ultimo_acceso' => now(),
            'veces_accedido' => $this->veces_accedido + 1
        ]);
    }

    /**
     * Desactivar QR
     */
    public function desactivar(): void
    {
        $this->update(['activo' => false]);
    }

    /**
     * Obtener URL pública del QR
     */
    public function getUrlPublicaAttribute(): string
    {
        return url('/qr/' . $this->codigo);
    }

    /**
     * Scope para QRs activos
     */
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para QRs de un usuario
     */
    public function scopeDelUsuario(Builder $query, int $usuarioId): Builder
    {
        return $query->where('usuario_id', $usuarioId);
    }
}