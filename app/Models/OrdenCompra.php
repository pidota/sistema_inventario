<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class OrdenCompra extends Model
{
    use HasFactory;

    protected $table = 'ordenes_compra';

    protected $fillable = [
        'numero_orden',
        'proveedor_id',
        'fecha_orden',
        'fuente_financiamiento',
        'documento_factura',
        'numero_factura',
        'usuario_id',
        'origen_creador',
        'vista_inventario_at',
    ];

    protected $casts = [
        'fecha_orden' => 'date',
        'vista_inventario_at' => 'datetime',
    ];

    public function esNuevaParaInventario(): bool
    {
        return \App\Support\OrdenCompraOrigen::esExterno($this->origen_creador)
            && $this->vista_inventario_at === null;
    }

    public function etiquetaOrigenCreador(): string
    {
        return \App\Support\OrdenCompraOrigen::etiqueta($this->origen_creador);
    }

    // Relaciones
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    public function productos()
    {
        return $this->hasMany(Producto::class, 'orden_compra_id');
    }

    public function solicitudesAdquisicion(): HasMany
    {
        return $this->hasMany(SolicitudAdquisicion::class, 'orden_compra_id');
    }

    /**
     * Un único lote de recepción municipal vinculado a esta OC (trazabilidad 1:1).
     */
    public function loteRecepcion(): HasOne
    {
        return $this->hasOne(Lote::class, 'orden_compra_id');
    }

    public function anexos()
    {
        return $this->hasMany(AnexoOrdenCompra::class);
    }

    // Métodos para documentos
    public function tieneDocumento()
    {
        return !is_null($this->documento_factura);
    }

    public function getDocumentoNombreAttribute()
    {
        if ($this->tieneDocumento()) {
            return basename($this->documento_factura);
        }
        return 'Sin documento';
    }

    public function resolverRutaDocumentoFactura(): ?string
    {
        if (! $this->tieneDocumento()) {
            return null;
        }

        $valor = (string) $this->documento_factura;
        $candidatos = [
            storage_path('app/'.$valor),
            storage_path('app/public/'.$valor),
            storage_path('app/public/facturas_compra/'.$valor),
        ];

        foreach ($candidatos as $ruta) {
            if (is_file($ruta)) {
                return $ruta;
            }
        }

        // Intento final usando disco public por si el valor ya está normalizado para ese disco.
        if (Storage::disk('public')->exists($valor)) {
            return Storage::disk('public')->path($valor);
        }

        return null;
    }

    public function tieneAnexos()
    {
        return $this->anexos()->count() > 0;
    }

    public function cantidadAnexos()
    {
        return $this->anexos()->count();
    }
}