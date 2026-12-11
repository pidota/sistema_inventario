<?php

namespace App\Actions\Inventario;

use App\Http\Requests\Inventario\StoreProductoIngresoRequest;
use App\Models\Categoria;
use App\Models\HistorialCompra;
use App\Models\Lote;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Support\ModalidadIngresoProducto;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class RegistrarIngresoProductosAction
{
    /**
     * @return array{
     *   productos_creados: array<int, Producto>,
     *   tipo_producto: string,
     *   cantidad_solicitada: int,
     *   convertidos: int
     * }
     */
    public function execute(StoreProductoIngresoRequest $request): array
    {
        return DB::transaction(function () use ($request) {
            $productosCreados = [];
            $convertidos = 0;
            $estadoIngreso = (string) ($request->input('estado', 'pendiente_decreto_alta'));
            if (ModalidadIngresoProducto::esPatrimonioHistorico($request->input('modalidad_ingreso'))) {
                $estadoIngreso = (string) ($request->input('estado') ?: 'disponible');
            }
            if (! in_array($estadoIngreso, ['pendiente_decreto_alta', 'disponible', 'asignado', 'reingresado', 'pendiente_decreto_baja', 'dado_de_baja', 'donado', 'rematado'], true)) {
                $estadoIngreso = 'pendiente_decreto_alta';
            }

            $proveedorId = null;
            $fechaOrdenCompra = null;
            $ordenCompra = null;
            if ($request->orden_compra_id) {
                $ordenCompra = OrdenCompra::find($request->orden_compra_id);
                if ($ordenCompra) {
                    $proveedorId = $ordenCompra->proveedor_id;
                    $fechaOrdenCompra = $ordenCompra->fecha_orden;
                }
            }

            if (! $proveedorId) {
                $proveedorGenerico = Proveedor::where('razon_social', 'LIKE', '%Genérico%')
                    ->orWhere('razon_social', 'LIKE', '%Directo%')
                    ->first();

                if (! $proveedorGenerico) {
                    $proveedorGenerico = Proveedor::create([
                        'razon_social' => 'Proveedor Genérico',
                        'rut' => '12345678-9',
                        'direccion' => 'N/A',
                        'telefono' => 'N/A',
                        'correo' => 'generico@sistema.com',
                    ]);
                }
                $proveedorId = $proveedorGenerico->id;
            }

            $this->sincronizarFichaCatalogoDesdeIdentificadorExistente($request);

            $esPatrimonioHistorico = ModalidadIngresoProducto::esPatrimonioHistorico($request->input('modalidad_ingreso'));
            $origenIngreso = $esPatrimonioHistorico ? 'patrimonio_historico' : 'recepcion_municipal';

            $folioIngreso = Producto::resolverFolioParaIngreso(
                $request->input('folio'),
                $esPatrimonioHistorico,
                $ordenCompra,
            );

            $productosIndividualesExistentes = collect();

            if ($request->tipo_producto === 'lote' && ! $esPatrimonioHistorico) {
                $identificador = $request->tipo === 'tangible' ? $request->codigo_barras : $request->nro_licencia;

                if ($identificador) {
                    $productosIndividualesExistentes = Producto::where(function ($query) use ($request, $identificador) {
                        if ($request->tipo === 'tangible') {
                            $query->where('codigo_barras', $identificador);
                        } else {
                            $query->where('nro_licencia', $identificador);
                        }
                    })
                        ->where(function ($query) {
                            $query->whereNull('lote')->orWhere('lote', '');
                        })
                        ->get();

                    if ($productosIndividualesExistentes->count() > 0) {
                        $loteConversion = $request->lote ?: 'LOTE-'.date('Ymd').'-'.rand(1000, 9999);

                        foreach ($productosIndividualesExistentes as $productoViejo) {
                            $productoViejo->update(['lote' => $loteConversion]);
                        }

                        $request->merge(['lote' => $loteConversion]);

                        Log::info('Productos individuales convertidos a lote', [
                            'cantidad_convertidos' => $productosIndividualesExistentes->count(),
                            'lote' => $loteConversion,
                            'codigo' => $identificador,
                        ]);
                    }
                }
                $convertidos = $productosIndividualesExistentes->count();

                $cantidad = max(1, (int) $request->cantidad_agregada);

                $precioUnitario = $this->normalizarPrecio($request->precio_unitario);
                $precioTotal = $this->normalizarPrecio($request->precio_total_lote);

                if (is_null($precioUnitario) && ! is_null($precioTotal)) {
                    $precioUnitario = $cantidad > 0 ? round($precioTotal / $cantidad, 2) : null;
                }

                if (is_null($precioTotal) && ! is_null($precioUnitario)) {
                    $precioTotal = round($precioUnitario * $cantidad, 2);
                }

                $request->merge([
                    'precio_unitario' => $precioUnitario,
                    'precio_total_lote' => $precioTotal,
                ]);
            }

            $cantidadFinal = (int) $request->cantidad_agregada;
            if ($request->tipo === 'intangible' && $request->tipo_licencia !== 'concurrente') {
                $cantidadFinal = 1;
            }

            $fechaAdqEfectivaIndividual = $this->fechaAdquisicionEfectiva($request->input('fecha_adquisicion'), $fechaOrdenCompra);
            $fechaVenTangibleIndividual = $request->tipo === 'tangible'
                ? $this->resolverFechaVencimientoTangible($request, $fechaAdqEfectivaIndividual, $esPatrimonioHistorico)
                : null;
            $vidaUtilPatrimonio = ($esPatrimonioHistorico && $request->tipo === 'tangible' && ! $request->boolean('es_fungible'))
                ? ModalidadIngresoProducto::mesesVidaUtilPatrimonioHistorico()
                : null;

            $loteRecepcionVinculado = $this->obtenerLoteRecepcionVinculado($request);

            // Si no vino lote_recepcion_id pero la OC ya tiene lote LOTE-OC-…, reutilizarlo (1:1) y no crear otro.
            if ($loteRecepcionVinculado === null && $request->filled('orden_compra_id')) {
                $loteRecepcionVinculado = Lote::query()
                    ->where('orden_compra_id', (int) $request->orden_compra_id)
                    ->first();
            }

            if ($request->tipo_producto === 'individual') {
                // Ingreso intangible (ej. create_licencia). Los tangibles fuerzan siempre tipo_producto=lote en StoreProductoIngresoRequest.
                for ($i = 0; $i < $cantidadFinal; $i++) {
                    if ($request->tipo === 'tangible') {
                        $codigoBarrasUnico = $request->cantidad_agregada > 1
                            ? $request->codigo_barras.'-'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)
                            : $request->codigo_barras;
                        $identificador = $codigoBarrasUnico;
                    } else {
                        $identificador = $request->nro_licencia;
                    }

                    $serieManual = $request->input('numero_serie');
                    $serieManual = is_string($serieManual) ? trim($serieManual) : '';
                    $numeroSerie = $serieManual !== '' ? $serieManual : null;

                    $precioCompraNormalizado = $this->normalizarPrecio($request->precio_compra);

                    $producto = Producto::create([
                        'tipo' => $request->tipo,
                        'es_fungible' => $request->boolean('es_fungible'),
                        'es_hechizo' => $request->tipo === 'tangible' && $request->boolean('es_hechizo'),
                        'codigo_barras' => $request->tipo === 'tangible' ? $identificador : null,
                        'nro_licencia' => $request->tipo === 'intangible' ? $request->nro_licencia : null,
                        'nombre' => $request->nombre,
                        'descripcion' => $request->descripcion,
                        'categoria_id' => $request->categoria_id,
                        'proveedor_id' => null,
                        'departamento_id' => null,
                        'oficina_id' => null,
                        'cantidad_agregada' => 1,
                        'stock_minimo' => $request->stock_minimo,
                        'unidad_medida' => $request->unidad_medida,
                        'precio_compra' => $precioCompraNormalizado,
                        'precio_unitario' => $precioCompraNormalizado,
                        'precio_total_lote' => $precioCompraNormalizado,
                        'estado' => $estadoIngreso,
                        'estado_fisico' => $request->tipo === 'tangible' ? ($request->estado_fisico ?? 'bueno') : 'bueno',
                        'fecha_adquisicion' => $fechaAdqEfectivaIndividual,
                        'vida_util' => $vidaUtilPatrimonio,
                        'fecha_vencimiento' => $request->tipo === 'tangible' ? $fechaVenTangibleIndividual : $request->fecha_vencimiento_licencia,
                        'fecha_vencimiento_licencia' => $request->tipo === 'intangible' ? $request->fecha_vencimiento_licencia : null,
                        'marca' => $request->marca,
                        'numero_serie' => $numeroSerie,
                        'lote' => $loteRecepcionVinculado?->codigo,
                        'lote_id' => $loteRecepcionVinculado?->id,
                        'tipo_licencia' => $request->tipo === 'intangible' ? $request->tipo_licencia : null,
                        'usuarios_permitidos' => $this->calcularUsuariosPermitidos($request),
                        'usuarios_asignados' => 0,
                        'ubicacion_fisica' => 'bodega',
                        'observaciones_individual' => $request->observaciones_individual,
                        'orden_compra_id' => $request->orden_compra_id,
                        'folio' => $folioIngreso,
                        'origen_ingreso' => $origenIngreso,
                    ]);

                    $productosCreados[] = $producto;

                    if ($precioCompraNormalizado && $precioCompraNormalizado > 0) {
                        if ($request->tipo === 'intangible' && $i === 0) {
                            HistorialCompra::create([
                                'producto_id' => $producto->id,
                                'cantidad' => $request->cantidad_agregada,
                                'precio_unitario' => $precioCompraNormalizado / $request->cantidad_agregada,
                                'subtotal' => $precioCompraNormalizado,
                                'fecha_compra' => now(),
                                'proveedor_id' => $proveedorId,
                                'usuario_id' => Auth::id(),
                                'orden_compra_id' => $request->orden_compra_id,
                                'tipo_compra' => 'creacion_directa',
                                'observaciones' => 'Producto intangible creado directamente en el sistema',
                            ]);
                        } elseif ($request->tipo === 'tangible') {
                            HistorialCompra::create([
                                'producto_id' => $producto->id,
                                'cantidad' => 1,
                                'precio_unitario' => $precioCompraNormalizado,
                                'subtotal' => $precioCompraNormalizado,
                                'fecha_compra' => now(),
                                'proveedor_id' => $proveedorId,
                                'usuario_id' => Auth::id(),
                                'orden_compra_id' => $request->orden_compra_id,
                                'tipo_compra' => 'creacion_directa',
                                'observaciones' => 'Producto creado directamente en el sistema',
                            ]);
                        }
                    }
                }

                if ($loteRecepcionVinculado !== null) {
                    $loteRecepcionVinculado->sincronizarContadoresDesdeProductos();
                }
            } else {
                $precioUnitario = $request->precio_unitario ?? null;
                $precioTotalLote = $request->precio_total_lote ?? null;

                if (is_null($precioUnitario) && ! is_null($precioTotalLote) && $cantidadFinal > 0) {
                    $precioUnitario = round((float) $precioTotalLote / $cantidadFinal, 2);
                }

                if (is_null($precioTotalLote) && ! is_null($precioUnitario)) {
                    $precioTotalLote = round((float) $precioUnitario * $cantidadFinal, 2);
                }

                if (is_null($precioUnitario) && is_null($precioTotalLote)) {
                    $precioUnitario = null;
                    $precioTotalLote = null;
                }

                $fechaAdquisicion = $this->fechaAdquisicionEfectiva($request->input('fecha_adquisicion'), $fechaOrdenCompra);
                $fechaVenTangibleLote = $request->tipo === 'tangible'
                    ? $this->resolverFechaVencimientoTangible($request, $fechaAdquisicion, $esPatrimonioHistorico)
                    : null;
                $vidaUtilPatrimonioLote = ($esPatrimonioHistorico && $request->tipo === 'tangible' && ! $request->boolean('es_fungible'))
                    ? ModalidadIngresoProducto::mesesVidaUtilPatrimonioHistorico()
                    : null;

                $loteModel = null;
                $lote = null;

                if (! $esPatrimonioHistorico) {
                    if ($loteRecepcionVinculado !== null) {
                        $loteModel = $loteRecepcionVinculado;
                        $lote = $loteModel->codigo;
                    } else {
                        $lote = $request->lote ?: 'LOTE-'.date('Ymd').'-'.rand(1000, 9999);

                        $loteModel = Lote::create([
                            'codigo' => $lote,
                            'descripcion' => 'Recepción municipal: '.$request->nombre,
                            'proveedor_id' => $proveedorId,
                            'orden_compra_id' => $request->orden_compra_id,
                            'fecha_compra' => $fechaAdquisicion,
                            'fecha_recepcion' => now()->toDateString(),
                            'cantidad_total' => 0,
                            'cantidad_disponible' => 0,
                            'cantidad_asignada' => 0,
                            'cantidad_donada' => 0,
                            'cantidad_dada_de_baja' => 0,
                            'valor_total' => $precioTotalLote ? (int) round((float) $precioTotalLote) : 0,
                            'stock_minimo' => $request->stock_minimo,
                            'ubicacion' => null,
                            'notas' => $request->observaciones_individual,
                        ]);

                        Producto::where('lote', $lote)->whereNull('lote_id')->update(['lote_id' => $loteModel->id]);
                    }
                }

                $seriesLoteInformadas = $request->input('series_lote', []);
                if (! is_array($seriesLoteInformadas)) {
                    $seriesLoteInformadas = [];
                }

                for ($i = 0; $i < $cantidadFinal; $i++) {
                    $identificador = $request->tipo === 'tangible' ? $request->codigo_barras : $request->nro_licencia;

                    $serieManual = isset($seriesLoteInformadas[$i]) ? trim((string) $seriesLoteInformadas[$i]) : '';
                    $numeroSerie = $serieManual !== '' ? $serieManual : null;

                    $producto = Producto::create([
                        'tipo' => $request->tipo,
                        'es_fungible' => $request->boolean('es_fungible'),
                        'es_hechizo' => $request->tipo === 'tangible' && $request->boolean('es_hechizo'),
                        'codigo_barras' => $request->tipo === 'tangible' ? $request->codigo_barras : null,
                        'nro_licencia' => $request->tipo === 'intangible' ? $request->nro_licencia : null,
                        'nombre' => $request->nombre,
                        'descripcion' => $request->descripcion,
                        'categoria_id' => $request->categoria_id,
                        'proveedor_id' => null,
                        'departamento_id' => null,
                        'oficina_id' => null,
                        'cantidad_agregada' => 1,
                        'stock_minimo' => $request->stock_minimo,
                        'unidad_medida' => $request->unidad_medida,
                        'precio_compra' => $precioUnitario,
                        'precio_unitario' => $precioUnitario,
                        'precio_total_lote' => $i === 0 ? $precioTotalLote : null,
                        'estado' => $estadoIngreso,
                        'estado_fisico' => $request->tipo === 'tangible' ? ($request->estado_fisico ?? 'bueno') : 'bueno',
                        'fecha_adquisicion' => $fechaAdquisicion,
                        'vida_util' => $vidaUtilPatrimonioLote,
                        'fecha_vencimiento' => $request->tipo === 'tangible' ? $fechaVenTangibleLote : $request->fecha_vencimiento_licencia,
                        'fecha_vencimiento_licencia' => $request->tipo === 'intangible' ? $request->fecha_vencimiento_licencia : null,
                        'marca' => $request->marca,
                        'numero_serie' => $numeroSerie,
                        'lote' => $lote,
                        'lote_id' => $loteModel?->id,
                        'tipo_licencia' => $request->tipo === 'intangible' ? $request->tipo_licencia : null,
                        'usuarios_permitidos' => $this->calcularUsuariosPermitidos($request),
                        'usuarios_asignados' => 0,
                        'ubicacion_fisica' => $esPatrimonioHistorico ? 'oficina' : 'bodega',
                        'observaciones_individual' => $request->observaciones_individual,
                        'orden_compra_id' => $esPatrimonioHistorico ? null : $request->orden_compra_id,
                        'folio' => $folioIngreso,
                        'origen_ingreso' => $origenIngreso,
                    ]);

                    $productosCreados[] = $producto;

                    if ($precioTotalLote && $precioTotalLote > 0 && $i === 0 && ! $esPatrimonioHistorico) {
                        HistorialCompra::create([
                            'producto_id' => $producto->id,
                            'cantidad' => $cantidadFinal,
                            'precio_unitario' => $precioUnitario,
                            'subtotal' => $precioTotalLote,
                            'fecha_compra' => now(),
                            'proveedor_id' => $proveedorId,
                            'usuario_id' => Auth::id(),
                            'orden_compra_id' => $request->orden_compra_id,
                            'tipo_compra' => 'creacion_directa',
                            'observaciones' => "Lote de {$cantidadFinal} unidades creado directamente en el sistema",
                        ]);
                    }
                }

                if ($loteModel !== null) {
                    $loteModel->sincronizarContadoresDesdeProductos();
                }
            }

            $this->propagarStockMinimoSiCorresponde($request);

            return [
                'productos_creados' => $productosCreados,
                'tipo_producto' => $request->tipo_producto,
                'cantidad_solicitada' => $cantidadFinal,
                'convertidos' => $convertidos,
            ];
        });
    }

    private function fechaAdquisicionEfectiva(mixed $fechaRequest, mixed $fechaOrden): ?string
    {
        if ($fechaRequest !== null && $fechaRequest !== '') {
            return Carbon::parse($fechaRequest)->toDateString();
        }
        if ($fechaOrden !== null && $fechaOrden !== '') {
            return Carbon::parse($fechaOrden)->toDateString();
        }

        return null;
    }

    /**
     * Tangible: vencimiento = adquisición + vida útil (meses) de la categoría si aplica; si no, fecha enviada en el request.
     * Patrimonio histórico: 365 días desde el ingreso (sin fecha de adquisición).
     */
    private function resolverFechaVencimientoTangible(
        StoreProductoIngresoRequest $request,
        ?string $fechaAdquisicionEfectiva,
        bool $esPatrimonioHistorico = false,
    ): ?string {
        if ($request->tipo !== 'tangible' || $request->boolean('es_fungible')) {
            return null;
        }

        if ($esPatrimonioHistorico) {
            if ($request->filled('fecha_vencimiento')) {
                return Carbon::parse((string) $request->fecha_vencimiento)->toDateString();
            }

            return Carbon::today()
                ->addDays(ModalidadIngresoProducto::diasVidaUtilPatrimonioHistorico())
                ->toDateString();
        }

        $categoria = $request->categoria_id
            ? Categoria::query()->find($request->categoria_id)
            : null;
        $meses = ($categoria && $categoria->vida_util_meses !== null && (int) $categoria->vida_util_meses > 0)
            ? (int) $categoria->vida_util_meses
            : 0;

        if ($meses > 0 && $fechaAdquisicionEfectiva) {
            return Carbon::parse($fechaAdquisicionEfectiva)->addMonths($meses)->toDateString();
        }

        if ($request->filled('fecha_vencimiento')) {
            return Carbon::parse((string) $request->fecha_vencimiento)->toDateString();
        }

        return null;
    }

    private function normalizarPrecio(mixed $precio): ?float
    {
        if (is_null($precio) || $precio === '' || $precio === '0') {
            return null;
        }

        if (is_string($precio)) {
            $precio = str_replace('.', '', $precio);
            $precio = str_replace(',', '.', $precio);
            $precio = trim($precio);

            if ($precio === '' || $precio === '0') {
                return null;
            }
        }

        $precioFloat = (float) $precio;

        return $precioFloat > 0 ? round($precioFloat, 2) : null;
    }

    private function calcularUsuariosPermitidos(StoreProductoIngresoRequest $request): ?int
    {
        if ($request->tipo !== 'intangible') {
            return null;
        }

        return match ($request->tipo_licencia) {
            'concurrente' => $request->usuarios_permitidos ?: 1,
            'named_user', 'dispositivo' => 1,
            default => null,
        };
    }

    /**
     * Lote de recepción pregenerado (desde OC) para vincular el ingreso sin crear un lote nuevo.
     */
    private function obtenerLoteRecepcionVinculado(StoreProductoIngresoRequest $request): ?Lote
    {
        $id = (int) $request->input('lote_recepcion_id', 0);
        if ($id <= 0) {
            return null;
        }

        $lote = Lote::query()->find($id);
        if ($lote === null) {
            throw new \RuntimeException('El lote de recepción indicado no existe.');
        }
        if ($request->filled('orden_compra_id') && (int) $lote->orden_compra_id !== (int) $request->orden_compra_id) {
            throw new \RuntimeException('El lote de recepción no coincide con la orden de compra seleccionada.');
        }

        return $lote;
    }

    /**
     * Si el identificador ya existe, replica la ficha de catálogo del último ingreso
     * (nombre y clasificación) para mantener coherencia entre unidades.
     * La descripción y la marca quedan a criterio del usuario por cada bien.
     */
    private function sincronizarFichaCatalogoDesdeIdentificadorExistente(StoreProductoIngresoRequest $request): void
    {
        $referencia = null;

        if ($request->tipo === 'tangible' && $request->filled('codigo_barras')) {
            $referencia = Producto::referenciaCatalogoPorIdentificador('tangible', (string) $request->codigo_barras);
        } elseif ($request->tipo === 'intangible' && $request->filled('nro_licencia')) {
            $referencia = Producto::referenciaCatalogoPorIdentificador('intangible', null, (string) $request->nro_licencia);
        }

        if ($referencia === null) {
            return;
        }

        $datosCatalogo = [
            'nombre' => $referencia->nombre,
            'categoria_id' => $referencia->categoria_id,
            'es_fungible' => $referencia->es_fungible,
        ];

        if (! $request->filled('descripcion') && filled($referencia->descripcion)) {
            $datosCatalogo['descripcion'] = $referencia->descripcion;
        }

        if (! $request->filled('marca') && filled($referencia->marca)) {
            $datosCatalogo['marca'] = $referencia->marca;
        }

        if ($request->tipo === 'intangible') {
            $datosCatalogo['tipo_licencia'] = $referencia->tipo_licencia;
            if ($referencia->tipo_licencia === 'concurrente') {
                $datosCatalogo['usuarios_permitidos'] = $referencia->usuarios_permitidos;
            }
        }

        if (! $request->filled('stock_minimo') && $referencia->stock_minimo !== null) {
            $datosCatalogo['stock_minimo'] = $referencia->stock_minimo;
        }

        $request->merge($datosCatalogo);
    }

    private function propagarStockMinimoSiCorresponde(StoreProductoIngresoRequest $request): void
    {
        if (! $request->filled('stock_minimo')) {
            return;
        }

        $stockMinimo = (int) $request->input('stock_minimo');

        if ($request->tipo === 'tangible' && $request->filled('codigo_barras')) {
            Producto::propagarStockMinimoCatalogo('tangible', (string) $request->codigo_barras, null, $stockMinimo);

            return;
        }

        if ($request->tipo === 'intangible' && $request->filled('nro_licencia')) {
            Producto::propagarStockMinimoCatalogo('intangible', null, (string) $request->nro_licencia, $stockMinimo);
        }
    }
}
