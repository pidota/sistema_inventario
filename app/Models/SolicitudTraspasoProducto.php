<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudTraspasoProducto extends Model
{
    protected $table = 'solicitudes_traspaso_productos';

    protected $fillable = [
        'producto_oficina_id',
        'oficina_origen_id',
        'oficina_destino_id',
        'producto_id',
        'usuario_solicitante_id',
        'revisado_encargado_id',
        'fecha_revision_encargado',
        'comentario_revision_encargado',
        'estado',
        'motivo',
        'autorizado_por_id',
        'observacion_rechazo',
        'firma_encargado',
        'comentario_encargado',
        'procesada_at',
        'traspaso_fisico_realizado',
        'traspaso_fisico_realizado_at',
        'traspaso_fisico_realizado_por_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha_revision_encargado' => 'datetime',
            'procesada_at' => 'datetime',
            'traspaso_fisico_realizado' => 'boolean',
            'traspaso_fisico_realizado_at' => 'datetime',
        ];
    }

    public function asignacion(): BelongsTo
    {
        return $this->belongsTo(ProductoOficina::class, 'producto_oficina_id');
    }

    public function oficinaOrigen(): BelongsTo
    {
        return $this->belongsTo(Oficina::class, 'oficina_origen_id');
    }

    public function oficinaDestino(): BelongsTo
    {
        return $this->belongsTo(Oficina::class, 'oficina_destino_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function usuarioSolicitante(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_solicitante_id');
    }

    public function revisadoEncargado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revisado_encargado_id');
    }

    public function autorizadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autorizado_por_id');
    }

    public function traspasoFisicoRealizadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traspaso_fisico_realizado_por_id');
    }

    public function scopePendientesEncargadoOrigen(Builder $query, int $encargadoUserId): Builder
    {
        $oficinaIds = Oficina::query()
            ->where('id_encargado', $encargadoUserId)
            ->pluck('id');

        return $query
            ->whereIn('oficina_origen_id', $oficinaIds)
            ->where('estado', 'pendiente_encargado');
    }

    public function scopePendientesMunicipal(Builder $query): Builder
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopePendientes(Builder $query): Builder
    {
        return $query->where('estado', 'pendiente');
    }

    public function getEstadoBadgeAttribute(): string
    {
        return match ($this->estado) {
            'pendiente_encargado' => '<span class="inline-flex items-center rounded-full bg-violet-100 px-2.5 py-0.5 text-xs font-semibold text-violet-900 ring-1 ring-violet-200">Pendiente encargado</span>',
            'pendiente' => '<span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-900 ring-1 ring-amber-200">Pendiente municipal</span>',
            'aprobada' => '<span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-900 ring-1 ring-emerald-200">Aprobada</span>',
            'rechazada' => '<span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-900 ring-1 ring-rose-200">Rechazada</span>',
            default => '<span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-800 ring-1 ring-slate-200">'.e($this->estado).'</span>',
        };
    }

    public function etiquetaEstado(): string
    {
        return match ($this->estado) {
            'pendiente_encargado' => 'Pendiente encargado',
            'pendiente' => 'Pendiente municipal',
            'aprobada' => 'Aprobada',
            'rechazada' => 'Rechazada',
            default => ucfirst((string) $this->estado),
        };
    }
}
