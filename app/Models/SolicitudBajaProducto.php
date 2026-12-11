<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudBajaProducto extends Model
{
    use HasFactory;

    protected $table = 'solicitudes_baja_productos';

    protected $fillable = [
        'producto_id',
        'oficina_id',
        'usuario_solicitante_id',
        'encargado_revisor_id',
        'director_revisor_id',
        'finanzas_revisor_id',
        'control_interno_revisor_id',
        'motivo_solicitud',
        'observaciones_director',
        'observaciones_finanzas',
        'observaciones_control_interno',
        'fecha_solicitud',
        'fecha_revision_director',
        'fecha_revision_finanzas',
        'fecha_revision_control_interno',
        'firma_solicitante',
        'firma_director',
        'firma_finanzas',
        'firma_control_interno',
        'adjunto_informe',
        'estado',
        'etapa_actual',
        'observaciones_encargado',
        'fecha_revision',
        'firma_encargado'
    ];

    protected $casts = [
        'fecha_solicitud' => 'date',
        'fecha_revision_director' => 'date',
        'fecha_revision_finanzas' => 'date',
        'fecha_revision_control_interno' => 'date',
        'fecha_revision' => 'date',
    ];

    // Relaciones
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function oficina(): BelongsTo
    {
        return $this->belongsTo(Oficina::class);
    }

    public function usuarioSolicitante(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_solicitante_id');
    }

    public function directorRevisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'director_revisor_id');
    }

    public function encargadoRevisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'encargado_revisor_id');
    }

    public function finanzasRevisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finanzas_revisor_id');
    }

    public function controlInternoRevisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'control_interno_revisor_id');
    }

    // Scopes
    public function scopePendientes(Builder $query): Builder
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopePendientesDirector(Builder $query): Builder
    {
        return $query->where('estado', 'pendiente')->where('etapa_actual', 'director');
    }

    public function scopePendientesFinanzas(Builder $query): Builder
    {
        return $query->where('estado', 'pendiente')->where('etapa_actual', 'finanzas');
    }

    public function scopePendientesControlInterno(Builder $query): Builder
    {
        return $query->where('estado', 'pendiente')->where('etapa_actual', 'control_interno');
    }

    public function scopePendientesInventario(Builder $query): Builder
    {
        return $query->where('estado', 'pendiente')->where('etapa_actual', 'inventario');
    }

    public function scopeAprobadas(Builder $query): Builder
    {
        return $query->whereIn('estado', ['aprobada', 'hecho']);
    }

    public function scopeRechazadas(Builder $query): Builder
    {
        return $query->where('estado', 'rechazada');
    }

    // Métodos de utilidad
    public function estaPendiente(): bool
    {
        return $this->estado === 'pendiente';
    }

    public function estaAprobada(): bool
    {
        return in_array($this->estado, ['aprobada', 'hecho'], true);
    }

    public function estaHecha(): bool
    {
        return $this->estado === 'hecho';
    }

    public function estaRechazada(): bool
    {
        return $this->estado === 'rechazada';
    }

    public function getEstadoBadgeAttribute(): string
    {
        switch ($this->estado) {
            case 'pendiente':
                return '<span class="badge bg-warning">Pendiente</span>';
            case 'aprobada':
                return '<span class="badge bg-success">Aprobada</span>';
            case 'hecho':
                return '<span class="badge bg-primary">Hecho</span>';
            case 'rechazada':
                return '<span class="badge bg-danger">Rechazada</span>';
            default:
                return '<span class="badge bg-secondary">Desconocido</span>';
        }
    }

    public function getDiasPendienteAttribute(): ?int
    {
        if ($this->estado === 'pendiente') {
            return Carbon::now()->diffInDays($this->fecha_solicitud);
        }
        return null;
    }
}