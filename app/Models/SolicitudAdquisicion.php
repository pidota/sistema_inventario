<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class SolicitudAdquisicion extends Model
{
    protected $table = 'solicitudes_adquisicion';

    protected $fillable = [
        'numero',
        'usuario_solicitante_id',
        'departamento_id',
        'oficina_id',
        'destino_compra',
        'orden_compra_id',
        'descripcion_producto',
        'cantidad',
        'unidad_medida',
        'justificacion',
        'foto_producto',
        'estado',
        'director_revisor_id',
        'observaciones_director',
        'archivo_memo',
        'fecha_revision_director',
        'fecha_envio_adquisiciones',
        'fecha_recepcion_usuario',
        'recibido_por_id',
        'fecha_ingreso_inventario',
        'ingresado_por_id',
        'observaciones_inventario',
        'vista_inventario_at',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'fecha_revision_director' => 'datetime',
            'fecha_envio_adquisiciones' => 'datetime',
            'fecha_recepcion_usuario' => 'datetime',
            'fecha_ingreso_inventario' => 'datetime',
            'vista_inventario_at' => 'datetime',
        ];
    }

    public function usuarioSolicitante(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_solicitante_id');
    }

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class);
    }

    public function oficina(): BelongsTo
    {
        return $this->belongsTo(Oficina::class);
    }

    public function directorRevisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'director_revisor_id');
    }

    public function recibidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recibido_por_id');
    }

    public function ingresadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ingresado_por_id');
    }

    public function ordenCompra(): BelongsTo
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    public function tieneOrdenCompra(): bool
    {
        return $this->orden_compra_id !== null;
    }

    public function scopePendientesDirector(Builder $query, int $departamentoId): Builder
    {
        return $query
            ->where('departamento_id', $departamentoId)
            ->where('estado', 'pendiente');
    }

    public function scopeHistorialFuncionariosDirector(Builder $query, int $departamentoId, int $directorId): Builder
    {
        return $query
            ->where('departamento_id', $departamentoId)
            ->where('usuario_solicitante_id', '!=', $directorId)
            ->whereIn('estado', ['en_adquisiciones', 'rechazada', 'recibida', 'ingresada']);
    }

    public function scopeEnAdquisiciones(Builder $query): Builder
    {
        return $query->where('estado', 'en_adquisiciones');
    }

    public function scopeSinOrdenCompra(Builder $query): Builder
    {
        return $query->whereNull('orden_compra_id');
    }

    public function scopeParaDestinoCompra(Builder $query, string $destino): Builder
    {
        return $query->where('destino_compra', $destino);
    }

    public function etiquetaDestinoCompra(): string
    {
        return \App\Support\DestinoCompraSolicitud::etiqueta($this->destino_compra);
    }

    public function scopeVisiblesInventario(Builder $query): Builder
    {
        return $query->whereIn('estado', ['en_adquisiciones', 'recibida', 'ingresada']);
    }

    public function scopePendientesIngresoInventario(Builder $query): Builder
    {
        return $query->where('estado', 'recibida');
    }

    public function scopeSinVerInventario(Builder $query): Builder
    {
        return $query
            ->whereIn('estado', ['en_adquisiciones', 'recibida'])
            ->whereNull('vista_inventario_at');
    }

    public function esNuevaParaInventario(): bool
    {
        return in_array($this->estado, ['en_adquisiciones', 'recibida'], true)
            && $this->vista_inventario_at === null;
    }

    public function marcarVistaInventario(): void
    {
        if ($this->vista_inventario_at !== null) {
            return;
        }

        $this->forceFill(['vista_inventario_at' => now()])->save();
    }

    public function puedeMarcarRecibidoPor(User $usuario): bool
    {
        return $this->estado === 'en_adquisiciones'
            && (int) $this->usuario_solicitante_id === (int) $usuario->id;
    }

    public function urlFotoProducto(): ?string
    {
        if (! filled($this->foto_producto)) {
            return null;
        }

        return asset('storage/fotos_solicitud_adquisicion/'.$this->foto_producto);
    }

    public function extensionMemo(): ?string
    {
        if (! filled($this->archivo_memo)) {
            return null;
        }

        return strtolower(pathinfo($this->archivo_memo, PATHINFO_EXTENSION));
    }

    public function memoEsPdf(): bool
    {
        return $this->extensionMemo() === 'pdf';
    }

    public function memoEsImagen(): bool
    {
        return in_array($this->extensionMemo(), ['png', 'jpg', 'jpeg'], true);
    }

    public function memoEsPrevisualizable(): bool
    {
        return $this->memoEsPdf() || $this->memoEsImagen();
    }

    public function nombreMemoDescarga(): ?string
    {
        $extension = $this->extensionMemo();

        if ($extension === null) {
            return null;
        }

        return 'MEMO-'.$this->numero.'.'.$extension;
    }

    public function memoPdfProtegidoConContrasena(): bool
    {
        if (! $this->memoEsPdf() || ! filled($this->archivo_memo)) {
            return false;
        }

        $ruta = storage_path('app/public/memos_adquisicion/'.$this->archivo_memo);

        if (! is_readable($ruta)) {
            return false;
        }

        $handle = fopen($ruta, 'rb');

        if ($handle === false) {
            return false;
        }

        $contenido = fread($handle, 65536);
        fclose($handle);

        return is_string($contenido) && str_contains($contenido, '/Encrypt');
    }

    public function etiquetaEstado(): string
    {
        return match ($this->estado) {
            'pendiente' => 'Pendiente director',
            'rechazada' => 'Rechazada',
            'en_adquisiciones' => $this->destino_compra === \App\Support\DestinoCompraSolicitud::CAJA_CHICA
                ? 'En Caja chica (Finanzas)'
                : 'En Adquisiciones',
            'recibida' => 'Recibida — pendiente ingreso',
            'ingresada' => 'Ingresada a inventario',
            default => ucfirst((string) $this->estado),
        };
    }

    public function cantidadEtiqueta(): string
    {
        $cantidad = (string) $this->cantidad;
        $unidad = strtolower(trim((string) ($this->unidad_medida ?? 'unidad')));

        if ($unidad === '' || $unidad === 'unidad') {
            return $cantidad;
        }

        return "{$cantidad} {$this->unidad_medida}";
    }
}
