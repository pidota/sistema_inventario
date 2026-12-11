<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrOficina extends Model
{
    use HasFactory;

    protected $table = 'qr_oficinas';

    protected $fillable = [
        'codigo',
        'oficina_id',
        'generado_por',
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
     * Relación con la oficina
     */
    public function oficina(): BelongsTo
    {
        return $this->belongsTo(Oficina::class);
    }

    /**
     * Relación con el usuario que generó el QR
     */
    public function generadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generado_por');
    }

    /**
     * Generar un código único para el QR de oficina
     */
    public static function generarCodigoUnico(): string
    {
        do {
            $codigo = 'OFC-' . Str::random(28); // Prefijo OFC para identificar QR de oficina
        } while (self::where('codigo', $codigo)->exists());
        
        return $codigo;
    }

    /**
     * Crear o actualizar QR para una oficina
     */
    public static function crearOActualizarQR(int $oficinaId, int $usuarioId, array $datosQR): self
    {
        // Buscar QR existente de la oficina
        $qrOficina = self::where('oficina_id', $oficinaId)
                          ->where('activo', true)
                          ->first();

        if ($qrOficina) {
            // Actualizar datos existentes
            $qrOficina->update([
                'datos_qr' => $datosQR,
                'fecha_generacion' => now(),
                'generado_por' => $usuarioId
            ]);
        } else {
            // Crear nuevo QR
            $qrOficina = self::create([
                'codigo' => self::generarCodigoUnico(),
                'oficina_id' => $oficinaId,
                'generado_por' => $usuarioId,
                'datos_qr' => $datosQR,
                'activo' => true,
                'fecha_generacion' => now()
            ]);
        }

        return $qrOficina;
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
     * Obtener URL pública del QR de oficina
     */
    public function getUrlPublicaAttribute(): string
    {
        return url('/qr-oficina/' . $this->codigo);
    }

    /**
     * Obtener URL de la imagen QR
     */
    public function getImagenQrUrlAttribute(): ?string
    {
        // Generar QR local en SVG (data URI) para impresión sin depender de internet.
        try {
            $svg = QrCode::format('svg')
                ->size(400)
                ->margin(1)
                ->generate($this->url_publica);

            return 'data:image/svg+xml;base64,' . base64_encode($svg);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Scope para QRs activos
     */
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para QRs de una oficina
     */
    public function scopeDeOficina(Builder $query, int $oficinaId): Builder
    {
        return $query->where('oficina_id', $oficinaId);
    }
}


