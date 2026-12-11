<?php

namespace App\Models;

use App\Support\ModalidadIngresoProducto;
use App\Support\ProductoEstado;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_barras',
        'numero_serie',
        'lote',
        'lote_id',
        'ubicacion_fisica',
        'observaciones_individual',
        'nombre',
        'descripcion',
        'imagen',
        'categoria_id',
        'proveedor_id',
        'departamento_id',
        'oficina_id',
        'cantidad_agregada',
        'stock_minimo',
        'unidad_medida',
        'precio_compra',
        'precio_unitario',
        'precio_total_lote',
        'estado',
        'estado_fisico',
        'tipo',
        'es_vehiculo',
        'es_fungible',
        'es_hechizo',
        'tipo_vehiculo',
        'anio_fabricacion',
        'patente',
        'numero_motor',
        'numero_chasis',
        'tipo_combustible',
        'nro_licencia',
        'usuarios_permitidos',
        'usuarios_asignados',
        'fecha_adquisicion',
        'vida_util',
        'fecha_vencimiento_licencia',
        'tipo_licencia',
        'fecha_vencimiento',
        'marca',
        'orden_compra_id',
        'folio',
        'origen_ingreso',
        'etiqueta_qr_impresa_at',
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date',
        'fecha_adquisicion' => 'date',
        'fecha_vencimiento_licencia' => 'date',
        'etiqueta_qr_impresa_at' => 'datetime',
        'precio_compra' => 'float',
        'precio_unitario' => 'float',
        'precio_total_lote' => 'float',
        'es_vehiculo' => 'boolean',
        'es_fungible' => 'boolean',
        'es_hechizo' => 'boolean',
        'anio_fabricacion' => 'integer',
    ];

    public function imagenUrl(): ?string
    {
        $servicio = app(\App\Services\ProductoImagenService::class);
        $ruta = $servicio->resolverRutaEfectiva($this);

        if ($ruta === null || ! $servicio->rutaExisteEnDisco($ruta)) {
            return null;
        }

        return $servicio->urlPublica($ruta);
    }

    public function tieneImagen(): bool
    {
        $servicio = app(\App\Services\ProductoImagenService::class);
        $ruta = $servicio->resolverRutaEfectiva($this);

        return $ruta !== null && $servicio->rutaExisteEnDisco($ruta);
    }

    /**
     * Marca visible en UI: ignora vacío y el placeholder "desconocida".
     */
    public function marcaParaMostrar(): ?string
    {
        $marca = is_string($this->marca) ? trim($this->marca) : '';

        if ($marca === '' || strcasecmp($marca, 'desconocida') === 0) {
            return null;
        }

        return $marca;
    }

    /**
     * Relación con categoría
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Relación con proveedor
     */
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    /**
     * Relación con departamento
     */
    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    /**
     * Relación con oficina
     */
    public function oficina()
    {
        return $this->belongsTo(Oficina::class);
    }

    /**
     * Relación con orden de compra
     */
    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    /**
     * Acta de recepción / lote municipal (tabla lotes).
     */
    public function loteRecepcion()
    {
        return $this->belongsTo(Lote::class, 'lote_id');
    }

    /**
     * Asignaciones patrimoniales a oficinas (tabla productos_oficina).
     */
    public function productoOficina()
    {
        return $this->hasMany(ProductoOficina::class);
    }

    public function asignaciones()
    {
        return $this->hasMany(ProductoOficina::class);
    }

    /**
     * Relación con solicitudes de baja
     */
    public function solicitudesBaja()
    {
        return $this->hasMany(SolicitudBajaProducto::class);
    }

    /**
     * Decretos municipales que referencian esta unidad (pivot decreto_producto).
     */
    public function decretos(): BelongsToMany
    {
        return $this->belongsToMany(Decreto::class, 'decreto_producto')
            ->withTimestamps();
    }

    /**
     * Relación con historial de compras
     */
    public function historialCompras()
    {
        return $this->hasMany(HistorialCompra::class)->orderBy('fecha_compra', 'desc');
    }

    /**
     * Calcular precio promedio ponderado basado en historial de compras
     */
    public function calcularPrecioPromedio()
    {
        $historial = $this->historialCompras;

        if ($historial->isEmpty()) {
            return $this->precio_compra;
        }

        $totalCantidad = 0;
        $totalValor = 0;

        foreach ($historial as $compra) {
            $totalCantidad += $compra->cantidad;
            $totalValor += $compra->subtotal;
        }

        return $totalCantidad > 0 ? $totalValor / $totalCantidad : $this->precio_compra;
    }

    /**
     * Obtener productos agrupados por lote (método obsoleto - usar getLotesAgrupados)
     */
    public static function getProductosAgrupados()
    {
        return self::getLotesAgrupados();
    }

    /**
     * Obtener lotes agrupados por número de lote
     */
    public static function getLotesAgrupados()
    {
        $productos = self::query()
            ->where(function ($q) {
                $q->whereNotNull('lote')->orWhereNotNull('lote_id');
            })
            ->with(['categoria', 'proveedor', 'loteRecepcion'])
            ->get();

        $lotes = $productos->groupBy(function (self $p) {
            if ($p->lote_id !== null) {
                return 'id:'.$p->lote_id;
            }

            return 'legacy:'.(string) $p->lote;
        })->map(function ($productosLote) {
            $primerProducto = $productosLote->first();

            // Obtener categorías únicas del lote
            $categorias = $productosLote->pluck('categoria.nombre')->filter()->unique()->values();
            $categoriasTexto = $categorias->count() > 1
                ? $categorias->join(', ').' ('.$categorias->count().' categorías)'
                : $categorias->first() ?? 'Sin categoría';

            // Obtener nombres únicos del lote
            $nombres = $productosLote->pluck('nombre')->unique()->values();
            $nombresTexto = $nombres->count() > 1
                ? $nombres->join(', ').' ('.$nombres->count().' productos)'
                : $nombres->first();

            // Calcular estadísticas correctamente por estado real
            $cantidadTotal = $productosLote->count();
            $cantidadPendienteDecreto = $productosLote->where('estado', 'pendiente_decreto_alta')->count();
            $cantidadPendienteDecretoBaja = $productosLote->where('estado', 'pendiente_decreto_baja')->count();
            $cantidadDadoBaja = $productosLote->where('estado', 'dado_de_baja')->count();
            $cantidadDonado = $productosLote->where('estado', 'donado')->count();
            $cantidadRematado = $productosLote->where('estado', 'rematado')->count();

            // Conteos mutuamente excluyentes (disponible vs asignado por custodia en oficina).
            $conteosLote = self::conteosColumnaInventario($productosLote);
            $cantidadAsignada = $conteosLote['asignado'];
            $cantidadDisponible = $conteosLote['disponible'];

            // Cálculos de precio
            $registroConTotal = $productosLote->first(function ($producto) {
                return ! is_null($producto->precio_total_lote) && $producto->precio_total_lote > 0;
            });
            if ($registroConTotal) {
                $valorTotal = $registroConTotal->precio_total_lote;
            } else {
                $valorTotal = $productosLote->sum(function ($producto) {
                    return $producto->precio_compra ?? 0;
                });
            }
            $precioPromedio = $cantidadTotal > 0 ? ($valorTotal / $cantidadTotal) : 0;

            return (object) [
                'lote' => $primerProducto->lote ?? $primerProducto->loteRecepcion?->codigo,
                'codigo_barras' => $primerProducto->codigo_barras, // Código del primer producto
                'nombre' => $nombresTexto,
                'categoria_id' => $primerProducto->categoria_id, // Para compatibilidad
                'categoria_nombre' => $categoriasTexto,
                'proveedor_id' => $primerProducto->proveedor_id,
                'proveedor' => $primerProducto->proveedor,
                'marca' => $primerProducto->marca,
                'unidad_medida' => $primerProducto->unidad_medida,
                'precio_compra' => $primerProducto->precio_compra,
                'cantidad_total' => $cantidadTotal,
                'cantidad_disponible' => $cantidadDisponible,
                'cantidad_pendiente_decreto' => $cantidadPendienteDecreto,
                'cantidad_pendiente_decreto_baja' => $cantidadPendienteDecretoBaja,
                'cantidad_asignada' => $cantidadAsignada,
                'cantidad_dado_baja' => $cantidadDadoBaja,
                'cantidad_donado' => $cantidadDonado,
                'cantidad_rematado' => $cantidadRematado,
                'valor_total' => $valorTotal,
                'precio_promedio' => $precioPromedio,
            ];
        });

        return $lotes->values();
    }

    /**
     * Obtener unidades individuales de un producto por código de barras
     */
    public static function getUnidadesIndividuales(string $codigo_barras): EloquentCollection
    {
        return self::where('codigo_barras', $codigo_barras)
            ->with(['categoria', 'proveedor', 'departamento', 'oficina'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Primer registro creado con el identificador de catálogo (referencia maestra del artículo).
     */
    public static function referenciaCatalogoPorIdentificador(string $tipo, ?string $codigoBarras = null, ?string $nroLicencia = null): ?self
    {
        $query = self::query()->where('tipo', $tipo);

        if ($tipo === 'tangible' && filled($codigoBarras)) {
            return $query->where('codigo_barras', $codigoBarras)->orderBy('id')->first();
        }

        if ($tipo === 'intangible' && filled($nroLicencia)) {
            return $query->where('nro_licencia', $nroLicencia)->orderBy('id')->first();
        }

        return null;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder<self>
     */
    public static function queryPorIdentificadorCatalogo(string $tipo, string $identificador): \Illuminate\Database\Eloquent\Builder
    {
        $query = self::query()->where('tipo', $tipo);
        $identificador = trim($identificador);

        if ($tipo === 'intangible') {
            return $query->where('nro_licencia', $identificador);
        }

        return $query->where('codigo_barras', $identificador);
    }

    /**
     * Propaga el stock mínimo a todas las unidades del mismo producto (mismo identificador de catálogo).
     * El mínimo es global del artículo, no por oficina ni por unidad suelta.
     */
    public static function propagarStockMinimoCatalogo(string $tipo, ?string $codigoBarras, ?string $nroLicencia, int $stockMinimo): int
    {
        $stockMinimo = max(0, $stockMinimo);

        $query = self::query()->where('tipo', $tipo);

        if ($tipo === 'tangible' && filled($codigoBarras)) {
            $query->where('codigo_barras', $codigoBarras);
        } elseif ($tipo === 'intangible' && filled($nroLicencia)) {
            $query->where('nro_licencia', $nroLicencia);
        } else {
            return 0;
        }

        return $query->update(['stock_minimo' => $stockMinimo]);
    }

    /**
     * Stock mínimo efectivo del catálogo (primer registro con identificador compartido).
     */
    public static function stockMinimoCatalogo(string $tipo, ?string $codigoBarras, ?string $nroLicencia): int
    {
        $referencia = self::referenciaCatalogoPorIdentificador($tipo, $codigoBarras, $nroLicencia);

        return max(0, (int) ($referencia?->stock_minimo ?? 0));
    }

    /**
     * Generar número de serie automático único
     */
    public static function generarNumeroSerie(string $codigo_barras, ?string $lote = null): string
    {
        do {
            $prefijo = strtoupper(substr($codigo_barras, -4));
            $lote_sufijo = $lote ? strtoupper(substr($lote, -4)) : date('y');
            $timestamp = date('His'); // Hora, minuto, segundo para mayor unicidad
            $random = str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            $numeroSerie = $prefijo.'-'.$lote_sufijo.'-'.$timestamp.'-'.$random;

            // Verificar que no exista en la base de datos
            $existe = self::where('numero_serie', $numeroSerie)->exists();

        } while ($existe); // Regenerar si ya existe

        return $numeroSerie;
    }

    /**
     * Prefijo de serie interna según código de la oficina (ej. ADQ).
     */
    public static function prefijoSerieOficina(Oficina $oficina): string
    {
        if (filled($oficina->codigo)) {
            return strtoupper(trim((string) $oficina->codigo));
        }

        $iniciales = collect(preg_split('/\s+/', trim((string) $oficina->nombre)) ?: [])
            ->filter(fn (string $palabra) => $palabra !== '')
            ->map(fn (string $palabra) => strtoupper(substr($palabra, 0, 1)))
            ->join('');

        if (strlen($iniciales) >= 2) {
            return substr($iniciales, 0, 3);
        }

        return 'OFI';
    }

    public static function formatearSerieOficina(string $prefijo, int $correlativo): string
    {
        $ancho = max(2, strlen((string) $correlativo));

        return $prefijo.'-'.str_pad((string) $correlativo, $ancho, '0', STR_PAD_LEFT);
    }

    /**
     * Último correlativo usado para series con formato PREFIJO-NN (ej. ADQ-04 → 4).
     */
    public static function ultimoCorrelativoSerieOficina(string $prefijo): int
    {
        $prefijoNormalizado = strtoupper(trim($prefijo));
        $patron = '/^'.preg_quote($prefijoNormalizado, '/').'-(\d+)$/';

        return (int) self::query()
            ->where('numero_serie', 'like', $prefijoNormalizado.'-%')
            ->pluck('numero_serie')
            ->reduce(function (int $max, ?string $serie) use ($patron): int {
                if (! is_string($serie) || ! preg_match($patron, $serie, $coincidencias)) {
                    return $max;
                }

                return max($max, (int) $coincidencias[1]);
            }, 0);
    }

    /**
     * Planifica series por unidad: manuales, correlativas de oficina o autogeneradas.
     *
     * @param  array<int, mixed>  $seriesManuales
     * @return array<int, string>
     */
    public static function planificarSeriesIngreso(
        ?Oficina $oficina,
        int $cantidad,
        array $seriesManuales,
        string $identificador,
        ?string $prefijoFallback = null
    ): array {
        if ($cantidad <= 0) {
            return [];
        }

        $resultado = [];
        $prefijoOficina = $oficina !== null ? self::prefijoSerieOficina($oficina) : null;
        $correlativo = $prefijoOficina ? self::ultimoCorrelativoSerieOficina($prefijoOficina) : 0;
        $usadosEnPlan = [];

        for ($i = 0; $i < $cantidad; $i++) {
            $manual = isset($seriesManuales[$i]) ? trim((string) $seriesManuales[$i]) : '';
            if ($manual !== '') {
                $resultado[$i] = $manual;
                $usadosEnPlan[] = $manual;

                continue;
            }

            if ($prefijoOficina !== null) {
                do {
                    $correlativo++;
                    $candidata = self::formatearSerieOficina($prefijoOficina, $correlativo);
                } while (
                    self::where('numero_serie', $candidata)->exists()
                    || in_array($candidata, $usadosEnPlan, true)
                );

                $resultado[$i] = $candidata;
                $usadosEnPlan[] = $candidata;

                continue;
            }

            $resultado[$i] = self::generarNumeroSerie($identificador, $prefijoFallback ?? 'LOTE');
        }

        return $resultado;
    }

    /**
     * Scope para productos tangibles
     */
    public function scopeTangibles(Builder $query): Builder
    {
        return $query->where('tipo', 'tangible');
    }

    /**
     * Scope para productos intangibles
     */
    public function scopeIntangibles(Builder $query): Builder
    {
        return $query->where('tipo', 'intangible');
    }

    /**
     * Verificar si el producto es intangible
     */
    public function esIntangible()
    {
        return $this->tipo === 'intangible';
    }

    /**
     * Verificar si el producto es tangible
     */
    public function esTangible()
    {
        return $this->tipo === 'tangible';
    }

    /**
     * Vida útil en meses: primero la definida en la categoría del bien; si no hay, el valor legacy en producto.
     */
    public function vidaUtilMesesEfectiva(): ?int
    {
        $desdeCategoria = $this->categoria?->vida_util_meses;
        if ($desdeCategoria !== null && $desdeCategoria !== '') {
            return (int) $desdeCategoria;
        }

        if ($this->vida_util !== null && $this->vida_util !== '') {
            return (int) $this->vida_util;
        }

        return null;
    }

    /**
     * Fin de vida útil según tabla SII vía categoría: fecha de adquisición (o fecha equivalente del lote)
     * más `vida_util_meses` de la categoría (tabla SII). No usa el campo legacy `vida_util` del producto
     * ni la fecha de vencimiento almacenada.
     */
    public function fechaFinVidaUtilPorCategoriaSii(): ?\Carbon\Carbon
    {
        if (($this->tipo ?? 'tangible') === 'intangible') {
            return null;
        }

        $mesesRaw = $this->categoria?->vida_util_meses;
        if ($mesesRaw === null || $mesesRaw === '' || (int) $mesesRaw <= 0) {
            return null;
        }

        $inicio = $this->fechaAdquisicionParaListados();
        if ($inicio === null) {
            return null;
        }

        return $inicio->copy()->addMonths((int) $mesesRaw)->startOfDay();
    }

    /**
     * Fecha fin de vida útil para reportes.
     * Tangibles: base SII (adquisición + meses de categoría); si existe {@see $fecha_vencimiento}
     * posterior a esa base (p. ej. ampliación por revisión), se usa el máximo de ambas.
     * Si la categoría no define meses, se usa vencimiento almacenado o adquisición + meses efectivos (legacy).
     * Intangibles: fecha de vencimiento de licencia.
     */
    public function fechaFinVidaUtilReporte(): ?\Carbon\Carbon
    {
        if (($this->tipo ?? 'tangible') === 'intangible') {
            if (! $this->fecha_vencimiento_licencia) {
                return null;
            }

            return \Carbon\Carbon::parse($this->fecha_vencimiento_licencia)->startOfDay();
        }

        $finSii = $this->fechaFinVidaUtilPorCategoriaSii();
        $finAlmacenada = filled($this->fecha_vencimiento)
            ? \Carbon\Carbon::parse($this->fecha_vencimiento)->startOfDay()
            : null;

        if ($finSii !== null) {
            return $finAlmacenada !== null ? $finSii->max($finAlmacenada) : $finSii;
        }

        if ($finAlmacenada !== null) {
            return $finAlmacenada;
        }

        $meses = $this->vidaUtilMesesEfectiva();
        $inicio = $this->fechaAdquisicionParaListados();
        if ($inicio !== null && $meses !== null && $meses > 0) {
            return $inicio->copy()->addMonths($meses)->startOfDay();
        }

        return null;
    }

    /**
     * Etiqueta breve para UI: de dónde sale la fecha fin de vida útil en reportes.
     */
    public function etiquetaOrigenFinVidaUtilReporte(): string
    {
        if (($this->tipo ?? 'tangible') === 'intangible') {
            return 'Vencimiento de licencia';
        }

        $finSii = $this->fechaFinVidaUtilPorCategoriaSii();
        $finAlmacenada = filled($this->fecha_vencimiento)
            ? \Carbon\Carbon::parse($this->fecha_vencimiento)->startOfDay()
            : null;

        if ($finSii !== null) {
            if ($finAlmacenada !== null && $finAlmacenada->gt($finSii)) {
                return 'Categoría SII + adquisición; fecha ampliada por revisión';
            }

            return 'Adquisición + meses (categoría SII)';
        }

        if ($finAlmacenada !== null) {
            return 'Vencimiento del bien';
        }

        $meses = $this->vidaUtilMesesEfectiva();
        $inicio = $this->fechaAdquisicionParaListados();
        if ($inicio !== null && $meses !== null && $meses > 0) {
            $desdeCategoria = $this->categoria !== null
                && $this->categoria->vida_util_meses !== null
                && $this->categoria->vida_util_meses !== ''
                && (int) $this->categoria->vida_util_meses > 0;

            return $desdeCategoria ? 'Adquisición + meses (categoría)' : 'Adquisición + meses (producto)';
        }

        return '—';
    }

    /**
     * Inicio del período de vida útil para el reporte (fecha de adquisición si existe).
     */
    public function fechaInicioVidaUtilReporte(): ?\Carbon\Carbon
    {
        if (! $this->fecha_adquisicion) {
            return null;
        }

        return \Carbon\Carbon::parse($this->fecha_adquisicion)->startOfDay();
    }

    /**
     * Fecha para columna «Adquisición» en listados: la del producto o, si viene de recepción agrupada, la del lote.
     */
    public function fechaAdquisicionParaListados(): ?\Carbon\Carbon
    {
        if (filled($this->fecha_adquisicion)) {
            return \Carbon\Carbon::parse($this->fecha_adquisicion)->startOfDay();
        }

        $lote = $this->loteRecepcion;
        if ($lote === null) {
            return null;
        }

        if (filled($lote->fecha_recepcion)) {
            return \Carbon\Carbon::parse($lote->fecha_recepcion)->startOfDay();
        }

        if (filled($lote->fecha_compra)) {
            return \Carbon\Carbon::parse($lote->fecha_compra)->startOfDay();
        }

        return null;
    }

    /**
     * true si la fecha mostrada en listados viene del lote (no del campo fecha_adquisicion del producto).
     */
    public function fechaAdquisicionListadosEsDelLote(): bool
    {
        if (filled($this->fecha_adquisicion)) {
            return false;
        }

        return $this->fechaAdquisicionParaListados() !== null;
    }

    /**
     * Días hasta el fin de vida útil del reporte (negativo si ya venció). null si no hay fecha fin.
     */
    public function diasHastaFinVidaUtilReporte(): ?int
    {
        $fin = $this->fechaFinVidaUtilReporte();
        if (! $fin) {
            return null;
        }

        return (int) floor(now()->startOfDay()->diffInDays($fin, false));
    }

    /**
     * Bandeja de alerta para listados de vida útil (misma regla que la pantalla unificada del inventario).
     */
    public function bandaVidaUtilReporte(): ?string
    {
        $dias = $this->diasHastaFinVidaUtilReporte();
        if ($dias === null) {
            return null;
        }
        $umbralPorVencer = (int) config('vida_util.dias_por_vencer_reporte', 365);
        $umbralPorVencer = max(0, $umbralPorVencer);
        if ($dias < 0) {
            return 'vencido';
        }
        if ($dias <= $umbralPorVencer) {
            return 'por_vencer';
        }

        return 'normal';
    }

    /**
     * Puede el encargado extender el vencimiento del bien desde la revisión de vida útil:
     * fecha de vencimiento del bien vencida; unidad disponible o asignada.
     * La baja no se hace aquí: la solicita el funcionario y el encargado aprueba en Solicitudes de baja.
     */
    public function puedeRevisionExtender(): bool
    {
        if (! in_array($this->estado, ['disponible', 'asignado', 'reingresado'], true)) {
            return false;
        }

        $fin = $this->fechaFinVidaUtilReporte();
        if ($fin === null) {
            return false;
        }

        return $fin->lt(now()->startOfDay());
    }

    /**
     * Indica si la fecha fin mostrada coincide con el vencimiento persistido (no solo con el cálculo SII).
     */
    private function finVidaUtilReporteEsExplicito(): bool
    {
        if (($this->tipo ?? 'tangible') === 'intangible') {
            return filled($this->fecha_vencimiento_licencia);
        }

        if (! filled($this->fecha_vencimiento)) {
            return false;
        }

        $finReporte = $this->fechaFinVidaUtilReporte();
        if ($finReporte === null) {
            return false;
        }

        $almacenada = \Carbon\Carbon::parse($this->fecha_vencimiento)->startOfDay();

        return $almacenada->equalTo($finReporte);
    }

    /**
     * Porcentaje (0–100) para el ancho y la etiqueta de la barra de vida útil en listados.
     *
     * - Fin explícito (vencimiento del bien o de licencia): la barra refleja la urgencia dentro
     *   de la misma ventana de 365 días que usa {@see bandaVidaUtilReporte()}. Así, si se extiende
     *   solo la fecha de vencimiento, no queda un denominador “adquisición → fin” artificialmente
     *   largo que aplasta el porcentaje (p. ej. 2 días con barra al 1 %).
     * - Fin estimado por adquisición + meses: fracción de días restantes sobre el total inicio→fin.
     * - Sin inicio útil: se usa la ventana de 365 días como proporción de días restantes.
     */
    public function porcentajeVidaUtilRestanteVisual(): ?float
    {
        $fin = $this->fechaFinVidaUtilReporte();
        if (! $fin) {
            return null;
        }
        $ventanaPorVencer = (int) config('vida_util.dias_por_vencer_reporte', 365);
        $ventanaPorVencer = max(1, $ventanaPorVencer);

        $now = now()->startOfDay();
        $restantes = (int) floor($now->diffInDays($fin, false));
        if ($restantes <= 0) {
            return 0.0;
        }

        if ($this->finVidaUtilReporteEsExplicito()) {
            if ($restantes > $ventanaPorVencer) {
                return 100.0;
            }

            return max(0.0, min(100.0, (($ventanaPorVencer - $restantes) / (float) $ventanaPorVencer) * 100.0));
        }

        $inicio = $this->fechaInicioVidaUtilReporte();
        if ($inicio !== null && $fin->gt($inicio)) {
            $totalDias = max(1, (int) $inicio->diffInDays($fin));

            return max(0.0, min(100.0, ($restantes / $totalDias) * 100.0));
        }

        if ($restantes > $ventanaPorVencer) {
            return 100.0;
        }

        return max(0.0, min(100.0, ($restantes / (float) $ventanaPorVencer) * 100.0));
    }

    /**
     * Meses transcurridos desde el inicio contable de adquisición (mínimo 0): misma fecha que
     * {@see fechaAdquisicionParaListados()} (producto o, si aplica, recepción/compra del lote).
     */
    public function mesesDesdeAdquisicion(): ?int
    {
        $inicio = $this->fechaAdquisicionParaListados();
        if ($inicio === null) {
            return null;
        }

        return max(0, (int) $inicio->diffInMonths(now()->startOfDay()));
    }

    /**
     * Depreciación lineal simple: porcentaje del valor de compra aún no consumido y monto estimado.
     * Vida útil en meses: {@see vidaUtilMesesEfectiva()} (prioriza categoría). Inicio temporal:
     * {@see fechaAdquisicionParaListados()}. Cuota mensual implícita: precio_compra / meses.
     * Solo aplica a tangibles con esos datos y precio de compra positivo. null si no aplica.
     * Si el fin de vida útil de reporte ya pasó, se considera 0 % restante.
     *
     * @return array{porcentaje: float, valor_residual: float}|null
     */
    public function porcentajeYValorResidualLineal(): ?array
    {
        if ($this->tipo === 'intangible') {
            return null;
        }

        $finVidaUtil = $this->fechaFinVidaUtilReporte();
        if ($finVidaUtil !== null && $finVidaUtil->lt(now()->startOfDay())) {
            return ['porcentaje' => 0.0, 'valor_residual' => 0.0];
        }

        $vidaMeses = $this->vidaUtilMesesEfectiva();
        $precio = $this->precio_compra;
        $inicioAdquisicion = $this->fechaAdquisicionParaListados();

        if (! $vidaMeses || $vidaMeses <= 0 || $inicioAdquisicion === null || $precio === null || (float) $precio <= 0) {
            return null;
        }

        $meses = $this->mesesDesdeAdquisicion();
        if ($meses === null) {
            return null;
        }

        $consumidos = min($meses, $vidaMeses);
        $porcentajeRestante = 100 - ($consumidos / $vidaMeses) * 100;
        $porcentajeRestante = max(0.0, min(100.0, $porcentajeRestante));
        $valorResidual = round((float) $precio * ($porcentajeRestante / 100), 2);

        return [
            'porcentaje' => round($porcentajeRestante, 1),
            'valor_residual' => $valorResidual,
        ];
    }

    /**
     * Monto depreciado (precio de compra menos valor residual lineal). null si no aplica.
     */
    public function depreciacionAcumuladaLineal(): ?float
    {
        $depreciacion = $this->porcentajeYValorResidualLineal();
        $precio = $this->precio_compra;

        if ($depreciacion === null || $precio === null || (float) $precio <= 0) {
            return null;
        }

        $valorResidual = (float) ($depreciacion['valor_residual'] ?? 0.0);

        return max(0.0, round((float) $precio - $valorResidual, 2));
    }

    /**
     * Valor residual estimado por depreciación lineal. null si no aplica.
     */
    public function valorResidualLineal(): ?float
    {
        $depreciacion = $this->porcentajeYValorResidualLineal();

        return $depreciacion === null ? null : (float) ($depreciacion['valor_residual'] ?? 0.0);
    }

    /**
     * Texto corto para listados: estado temporal de la licencia (intangibles).
     */
    public function resumenVencimientoLicenciaListado(): ?string
    {
        if (($this->tipo ?? 'tangible') !== 'intangible') {
            return null;
        }

        if (! $this->fecha_vencimiento_licencia) {
            return 'Sin fecha de vencimiento';
        }

        $dias = $this->diasRestantesLicencia();
        if ($dias === null) {
            return null;
        }

        if ($dias < 0) {
            return 'Licencia vencida';
        }

        if ($dias === 0) {
            return 'Vence hoy';
        }

        return $dias.' día'.($dias === 1 ? '' : 's').' restantes';
    }

    /**
     * Calcular días restantes hasta vencimiento de licencia
     */
    public function diasRestantesLicencia()
    {
        if (! $this->fecha_vencimiento_licencia) {
            return null;
        }

        $hoy = now();
        $vencimiento = $this->fecha_vencimiento_licencia;

        return $hoy->diffInDays($vencimiento, false);
    }

    /**
     * Calcular tiempo restante hasta vencimiento de licencia en formato HH:MM:SS
     */
    public function tiempoRestanteLicencia()
    {
        if (! $this->fecha_vencimiento_licencia) {
            return null;
        }

        $hoy = now();
        $vencimiento = \Carbon\Carbon::parse($this->fecha_vencimiento_licencia);

        if ($vencimiento->isPast()) {
            return 'Vencida';
        }

        $diferencia = $hoy->diff($vencimiento);

        $dias = $diferencia->days;
        $horas = $diferencia->h;
        $minutos = $diferencia->i;
        $segundos = $diferencia->s;

        if ($dias > 0) {
            return sprintf('%d días, %02d:%02d:%02d', $dias, $horas, $minutos, $segundos);
        } else {
            return sprintf('%02d:%02d:%02d', $horas, $minutos, $segundos);
        }
    }

    /**
     * Verificar si la licencia está próxima a vencer (30 días)
     */
    public function licenciaProximaVencer()
    {
        $dias = $this->diasRestantesLicencia();

        return $dias !== null && $dias <= 30 && $dias >= 0;
    }

    /**
     * Verificar si es una licencia concurrente
     */
    public function esLicenciaConcurrente()
    {
        return $this->tipo === 'intangible' && $this->tipo_licencia === 'concurrente';
    }

    /**
     * Verificar si la licencia concurrente tiene disponibilidad
     */
    public function tieneDisponibilidadConcurrente()
    {
        if (! $this->esLicenciaConcurrente()) {
            return false;
        }

        return $this->usuarios_asignados < $this->usuarios_permitidos;
    }

    /**
     * Obtener usuarios disponibles para licencia concurrente
     */
    public function usuariosDisponiblesConcurrente()
    {
        if (! $this->esLicenciaConcurrente()) {
            return 0;
        }

        return max(0, $this->usuarios_permitidos - $this->usuarios_asignados);
    }

    /**
     * Cantidad total asignada en custodias activas.
     */
    public function cantidadAsignadaActiva(): int
    {
        return (int) ProductoOficina::query()
            ->where('producto_id', $this->id)
            ->where('estado', 'activa')
            ->sum('cantidad_asignada');
    }

    /** Custodia en oficina: asignación activa o reingresada (sigue en uso). */
    public function cantidadEnCustodiaOperativa(): int
    {
        return (int) ProductoOficina::query()
            ->where('producto_id', $this->id)
            ->whereIn('estado', ['activa', 'reingresado'])
            ->sum('cantidad_asignada');
    }

    public function tieneCustodiaReingresada(): bool
    {
        if ($this->relationLoaded('asignaciones')) {
            return $this->asignaciones->contains(
                fn (ProductoOficina $a): bool => $a->estado === 'reingresado'
            );
        }

        return ProductoOficina::query()
            ->where('producto_id', $this->id)
            ->where('estado', 'reingresado')
            ->exists();
    }

    public function tieneCustodiaOperativaActiva(): bool
    {
        return $this->cantidadEnCustodiaOperativa() > 0;
    }

    /**
     * Estado que debe mostrarse en UI y reportes (considera asignación en oficina).
     */
    public function estadoOperativoEfectivo(): string
    {
        return ProductoEstado::resolverEfectivo(
            (string) $this->estado,
            $this->tieneCustodiaOperativaActiva(),
            $this->tieneCustodiaReingresada(),
        );
    }

    /**
     * Alinea productos.estado con la custodia real en productos_oficina.
     */
    public function sincronizarEstadoConCustodia(): bool
    {
        if (ProductoEstado::esEstadoLegalInmutable($this->estado)) {
            return false;
        }

        $this->unsetRelation('asignaciones');

        $nuevoEstado = $this->estadoOperativoEfectivo();

        if ((string) $this->estado === $nuevoEstado) {
            return false;
        }

        return $this->forceFill(['estado' => $nuevoEstado])->save();
    }

    /**
     * Corrige en bloque unidades cuyo estado patrimonial no coincide con su custodia.
     */
    public static function sincronizarEstadosPatrimonialesMasivo(): int
    {
        $actualizados = 0;

        self::query()
            ->whereNotIn('estado', ['dado_de_baja', 'donado', 'rematado', 'pendiente_decreto_baja', 'pendiente_decreto_alta'])
            ->orderBy('id')
            ->chunkById(200, function ($productos) use (&$actualizados): void {
                foreach ($productos as $producto) {
                    if ($producto->sincronizarEstadoConCustodia()) {
                        $actualizados++;
                    }
                }
            });

        return $actualizados;
    }

    /** Custodia en oficina: asignación activa o reingresada (sigue en uso). */
    public function cantidadDisponibleActual(): int
    {
        return max(0, (int) ($this->cantidad_agregada ?? 0) - $this->cantidadEnCustodiaOperativa());
    }

    /**
     * Consulta de productos del mismo catálogo (mismo código, licencia o lote).
     *
     * @return Builder<self>
     */
    public function queryGrupoCatalogo(): Builder
    {
        $query = self::query()->where('tipo', $this->tipo ?? 'tangible');

        if (($this->tipo ?? 'tangible') === 'intangible' && filled($this->nro_licencia)) {
            return $query->where('nro_licencia', $this->nro_licencia);
        }

        if (filled($this->codigo_barras)) {
            return $query->where('codigo_barras', $this->codigo_barras);
        }

        if (filled($this->lote)) {
            return $query->where('lote', $this->lote);
        }

        return $query->where('id', $this->id);
    }

    /**
     * Stock disponible agregado del catálogo (suma de unidades con el mismo identificador).
     */
    public function cantidadDisponibleCatalogo(): int
    {
        if (($this->tipo ?? 'tangible') === 'intangible' && $this->tipo_licencia === 'concurrente') {
            return max(0, (int) ($this->usuarios_permitidos ?? 0) - (int) ($this->usuarios_asignados ?? 0));
        }

        $idsGrupo = $this->queryGrupoCatalogo()->pluck('id');

        $stockTotalAgregado = (int) $this->queryGrupoCatalogo()
            ->whereIn('estado', ['disponible', 'reingresado'])
            ->sum('cantidad_agregada');

        $cantidadEnCustodia = (int) ProductoOficina::query()
            ->whereIn('producto_id', $idsGrupo)
            ->whereIn('estado', ['activa', 'reingresado'])
            ->sum('cantidad_asignada');

        return max(0, $stockTotalAgregado - $cantidadEnCustodia);
    }

    /**
     * Unidades individuales del catálogo con stock libre para asignar.
     *
     * @return EloquentCollection<int, self>
     */
    public function unidadesDisponiblesParaAsignacion(): EloquentCollection
    {
        if (($this->tipo ?? 'tangible') === 'intangible' && $this->tipo_licencia === 'concurrente') {
            return new EloquentCollection([$this]);
        }

        return $this->queryGrupoCatalogo()
            ->whereIn('estado', ['disponible', 'reingresado'])
            ->orderBy('id')
            ->get()
            ->filter(fn (self $producto) => $producto->cantidadDisponibleActual() > 0)
            ->values();
    }

    /**
     * Asignar usuario a licencia concurrente
     */
    public function asignarUsuarioConcurrente()
    {
        if (! $this->tieneDisponibilidadConcurrente()) {
            return false;
        }

        $this->usuarios_asignados++;

        return $this->save();
    }

    /**
     * Desasignar usuario de licencia concurrente
     */
    public function desasignarUsuarioConcurrente()
    {
        if ($this->usuarios_asignados <= 0) {
            return false;
        }

        $this->usuarios_asignados--;

        return $this->save();
    }

    /**
     * Verificar si el producto está vencido
     */
    public function estaVencido()
    {
        if ($this->tipo === 'intangible') {
            $fechaVencimiento = $this->fecha_vencimiento_licencia;
        } else {
            $fechaVencimiento = $this->fecha_vencimiento;
        }

        if (! $fechaVencimiento) {
            return false;
        }

        return \Carbon\Carbon::parse($fechaVencimiento)->isPast();
    }

    /**
     * Obtener la fecha de vencimiento relevante según el tipo
     */
    public function getFechaVencimientoRelevante()
    {
        if ($this->tipo === 'intangible') {
            return $this->fecha_vencimiento_licencia;
        }

        return $this->fecha_vencimiento;
    }

    /**
     * Scope para productos no vencidos
     */
    public function scopeNoVencidos(Builder $query): Builder
    {
        return $query->where(function ($q) {
            // Productos sin fecha de vencimiento (siempre no vencidos)
            $q->where(function ($subQ) {
                $subQ->whereNull('fecha_vencimiento')
                    ->where(function ($tipoQ) {
                        $tipoQ->where('tipo', '!=', 'intangible')
                            ->orWhereNull('tipo');
                    });
            })
            // Productos tangibles con fecha futura o nula
                ->orWhere(function ($subQ) {
                    $subQ->where(function ($tipoQ) {
                        $tipoQ->where('tipo', '!=', 'intangible')
                            ->orWhereNull('tipo');
                    })
                        ->where(function ($fechaQ) {
                            $fechaQ->whereNull('fecha_vencimiento')
                                ->orWhere('fecha_vencimiento', '>', now());
                        });
                })
            // Productos intangibles sin fecha de vencimiento de licencia
                ->orWhere(function ($subQ) {
                    $subQ->where('tipo', 'intangible')
                        ->whereNull('fecha_vencimiento_licencia');
                })
            // Productos intangibles con licencia no vencida
                ->orWhere(function ($subQ) {
                    $subQ->where('tipo', 'intangible')
                        ->whereNotNull('fecha_vencimiento_licencia')
                        ->where('fecha_vencimiento_licencia', '>', now());
                });
        });
    }

    /**
     * Scope para productos vencidos
     */
    public function scopeVencidos(Builder $query): Builder
    {
        return $query->where(function ($q) {
            // Productos tangibles vencidos
            $q->where(function ($subQ) {
                $subQ->where(function ($tipoQ) {
                    $tipoQ->where('tipo', '!=', 'intangible')
                        ->orWhereNull('tipo');
                })
                    ->whereNotNull('fecha_vencimiento')
                    ->where('fecha_vencimiento', '<=', now());
            })
            // Productos intangibles (licencias) vencidas
                ->orWhere(function ($subQ) {
                    $subQ->where('tipo', 'intangible')
                        ->whereNotNull('fecha_vencimiento_licencia')
                        ->where('fecha_vencimiento_licencia', '<=', now());
                });
        });
    }

    /**
     * Conteos por estado para listados de categoría / inventario.
     * Una unidad en estado disponible con custodia activa en oficina cuenta como asignada.
     * Los conteos son mutuamente excluyentes (no se suman disponible + asignado por la misma unidad).
     *
     * @param  iterable<int, self>  $productos
     * @return array<string, int>
     */
    public static function conteosColumnaInventario(iterable $productos): array
    {
        $conteos = array_fill_keys(ProductoEstado::VALORES, 0);
        $productosIds = collect($productos)->pluck('id')->filter()->values();

        if ($productosIds->isEmpty()) {
            return $conteos;
        }

        $idsConCustodiaOperativa = ProductoOficina::query()
            ->whereIn('producto_id', $productosIds)
            ->whereIn('estado', ['activa', 'reingresado'])
            ->distinct()
            ->pluck('producto_id')
            ->flip();

        $idsConCustodiaReingresada = ProductoOficina::query()
            ->whereIn('producto_id', $productosIds)
            ->where('estado', 'reingresado')
            ->distinct()
            ->pluck('producto_id')
            ->flip();

        foreach ($productos as $producto) {
            $estado = ProductoEstado::resolverEfectivo(
                (string) $producto->estado,
                isset($idsConCustodiaOperativa[$producto->id]),
                isset($idsConCustodiaReingresada[$producto->id]),
            );

            if (array_key_exists($estado, $conteos)) {
                $conteos[$estado]++;
            }
        }

        return $conteos;
    }

    /**
     * @param  iterable<int, self>  $productos
     * @return array<int, string>
     */
    public static function mapaEstadosColumnaInventario(iterable $productos): array
    {
        $coleccion = collect($productos);
        $productosIds = $coleccion->pluck('id')->filter()->values();

        if ($productosIds->isEmpty()) {
            return [];
        }

        $idsConCustodiaOperativa = ProductoOficina::query()
            ->whereIn('producto_id', $productosIds)
            ->whereIn('estado', ['activa', 'reingresado'])
            ->distinct()
            ->pluck('producto_id')
            ->flip();

        $idsConCustodiaReingresada = ProductoOficina::query()
            ->whereIn('producto_id', $productosIds)
            ->where('estado', 'reingresado')
            ->distinct()
            ->pluck('producto_id')
            ->flip();

        $mapa = [];

        foreach ($coleccion as $producto) {
            $mapa[(int) $producto->id] = ProductoEstado::resolverEfectivo(
                (string) $producto->estado,
                isset($idsConCustodiaOperativa[$producto->id]),
                isset($idsConCustodiaReingresada[$producto->id]),
            );
        }

        return $mapa;
    }

    /**
     * @param  iterable<int, int>  $productoIds
     */
    public static function grupoTieneUnidadesNoFusionables(iterable $productoIds): bool
    {
        $ids = collect($productoIds)->filter()->map(static fn ($id): int => (int) $id)->values();

        if ($ids->isEmpty()) {
            return false;
        }

        if (self::query()->whereIn('id', $ids)->where('estado', 'asignado')->exists()) {
            return true;
        }

        return ProductoOficina::query()
            ->whereIn('producto_id', $ids)
            ->whereIn('estado', ['activa', 'reingresado'])
            ->exists();
    }

    /**
     * Scope para productos disponibles (no vencidos, no dados de baja, no donados)
     */
    public function scopeDisponibles(Builder $query, bool $incluirVencidos = false): Builder
    {
        $query->where('estado', 'disponible');

        if (! $incluirVencidos) {
            $query->noVencidos();
        }

        return $query;
    }

    /**
     * Identificador de la unidad en cartolas y QR de oficina (id incremental del registro).
     */
    public function identificadorUnicoUnidad(): string
    {
        return (string) $this->id;
    }

    /**
     * N° Folio en cartola QR de oficina (número de factura del proveedor).
     */
    public function folioCartolaOficina(): string
    {
        if (ModalidadIngresoProducto::esPatrimonioHistorico($this->origen_ingreso)) {
            return 'Sin factura';
        }

        $folio = filled($this->folio) ? trim((string) $this->folio) : '';
        if ($folio !== '') {
            return $folio;
        }

        $desdeOrden = $this->ordenCompra?->numero_factura;
        if (filled($desdeOrden)) {
            return trim((string) $desdeOrden);
        }

        return 'Sin factura';
    }

    /**
     * Folio a persistir en el ingreso: formulario → factura de la OC → null.
     */
    public static function resolverFolioParaIngreso(
        ?string $folioFormulario,
        bool $esPatrimonioHistorico,
        ?OrdenCompra $ordenCompra = null,
    ): ?string {
        if ($esPatrimonioHistorico) {
            return null;
        }

        $folio = is_string($folioFormulario) ? trim($folioFormulario) : '';
        if ($folio !== '') {
            return $folio;
        }

        $desdeOrden = $ordenCompra?->numero_factura;
        if (filled($desdeOrden)) {
            return trim((string) $desdeOrden);
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $producto
     */
    public static function folioCartolaDesdeSnapshot(array $producto): string
    {
        if (array_key_exists('folio_cartola', $producto) && filled($producto['folio_cartola'])) {
            return (string) $producto['folio_cartola'];
        }

        $origen = $producto['origen_ingreso'] ?? null;
        if (ModalidadIngresoProducto::esPatrimonioHistorico(is_string($origen) ? $origen : null)) {
            return 'Sin factura';
        }

        $folio = isset($producto['folio']) ? trim((string) $producto['folio']) : '';
        if ($folio !== '') {
            return $folio;
        }

        return 'Sin factura';
    }

    /**
     * Código de barras, serie o n.º de licencia (misma idea que columna cartola QR oficina).
     */
    public function codigoSerieEtiquetaCartola(): string
    {
        if (($this->tipo ?? 'tangible') === 'intangible') {
            return filled($this->nro_licencia) ? (string) $this->nro_licencia : 'Sin código';
        }
        if (filled($this->codigo_barras)) {
            return (string) $this->codigo_barras;
        }
        if (filled($this->numero_serie)) {
            return (string) $this->numero_serie;
        }

        return 'Sin código';
    }

    /**
     * Identificador principal para etiqueta QR impresa (código de barras o licencia).
     */
    public function identificadorEtiquetaImpresion(): string
    {
        $identificador = $this->codigoSerieEtiquetaCartola();

        return $identificador !== 'Sin código' ? $identificador : (string) $this->id;
    }

    /**
     * Serie interna correlativa de oficina generada por el sistema (ej. INFOR-05, ADQ-01).
     */
    public static function esSerieInternaOficina(?string $serie): bool
    {
        if (! filled($serie)) {
            return false;
        }

        return (bool) preg_match('/^[A-Z0-9]+-\d+$/i', trim((string) $serie));
    }

    /**
     * Texto de serie para vistas y reportes: oculta correlativos de oficina; conserva seriales de fabricante.
     */
    public static function numeroSerieTextoPublico(?string $serie, string $sinValor = 'S/N'): string
    {
        if (! filled($serie)) {
            return $sinValor;
        }

        $normalizada = trim((string) $serie);

        if (self::esSerieInternaOficina($normalizada)) {
            return $sinValor;
        }

        return $normalizada;
    }

    public function numeroSerieParaMostrar(string $sinValor = 'S/N'): string
    {
        return self::numeroSerieTextoPublico($this->numero_serie, $sinValor);
    }

    public function tieneNumeroSerieRealVisible(): bool
    {
        return filled($this->numero_serie) && ! self::esSerieInternaOficina($this->numero_serie);
    }

    /**
     * Número de serie para etiqueta QR (solo si aplica, no duplica el identificador y no es correlativo de oficina).
     */
    public function numeroSerieEtiquetaImpresion(): ?string
    {
        if (($this->tipo ?? 'tangible') === 'intangible' || ! filled($this->numero_serie)) {
            return null;
        }

        $serie = trim((string) $this->numero_serie);

        if (self::esSerieInternaOficina($serie)) {
            return null;
        }

        return $serie !== $this->identificadorEtiquetaImpresion() ? $serie : null;
    }

    /**
     * Fecha usada para el texto de revisión (cartola / QR oficina).
     */
    public function fechaReferenciaRevisionCartola(): ?\Carbon\Carbon
    {
        if (($this->tipo ?? 'tangible') === 'intangible') {
            $raw = $this->fecha_vencimiento_licencia ?? $this->fecha_vencimiento;
        } else {
            $raw = $this->fecha_vencimiento;
        }

        return $raw ? \Carbon\Carbon::parse($raw) : null;
    }

    /**
     * Texto de revisión (misma lógica que InventarioController::calcularDiasRevision).
     */
    public function textoRevisionEstiloCartola(): string
    {
        $fecha = $this->fechaReferenciaRevisionCartola();
        if (! $fecha) {
            return 'Sin revisión';
        }

        try {
            $diasRestantes = now()->diffInDays($fecha, false);
            if ($diasRestantes < 0) {
                return 'EN REVISIÓN - '.abs((int) round($diasRestantes)).' días';
            }
            if ($diasRestantes <= 7) {
                return 'CRÍTICO - '.(int) round($diasRestantes).' días';
            }
            if ($diasRestantes <= 30) {
                return 'Próx. revisión - '.(int) round($diasRestantes).' días';
            }

            return (int) round($diasRestantes).' días restantes';
        } catch (\Throwable $e) {
            return 'Error en fecha';
        }
    }

    /**
     * @return array{texto: string, clase: string, vencido: bool}
     */
    public function badgeRevisionCartola(): array
    {
        $texto = $this->textoRevisionEstiloCartola();
        $vencido = str_contains($texto, 'EN REVISIÓN');
        $critico = str_contains($texto, 'CRÍTICO');
        $clase = 'bg-slate-100 text-slate-800 border-slate-300';
        if ($vencido) {
            $clase = 'bg-rose-100 text-rose-900 border-rose-300';
        } elseif ($critico) {
            $clase = 'bg-amber-100 text-amber-950 border-amber-300';
        } elseif (str_contains($texto, 'Próx.')) {
            $clase = 'bg-sky-100 text-sky-900 border-sky-300';
        } elseif (str_contains($texto, 'días restantes')) {
            $clase = 'bg-emerald-100 text-emerald-900 border-emerald-300';
        }

        return ['texto' => $texto, 'clase' => $clase, 'vencido' => $vencido];
    }

    /**
     * Firma corta y estable para URL pública QR (sin persistir en BD).
     */
    public static function firmaQrPublicaParaId(int $id): string
    {
        $key = (string) config('app.key');
        $payload = 'producto-publico:'.$id;
        $hash = hash_hmac('sha256', $payload, $key);

        return substr($hash, 0, 12);
    }

    public function firmaQrPublica(): string
    {
        return self::firmaQrPublicaParaId((int) $this->id);
    }

    public static function validarFirmaQrPublica(int $id, ?string $firma): bool
    {
        if (! is_string($firma) || $firma === '') {
            return false;
        }

        return hash_equals(self::firmaQrPublicaParaId($id), strtolower(trim($firma)));
    }
}
