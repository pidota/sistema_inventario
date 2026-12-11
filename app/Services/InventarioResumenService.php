<?php

namespace App\Services;

use App\Models\Producto;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InventarioResumenService
{
    /**
     * @return Collection<int, object>
     */
    public function obtenerProductosAgrupados(): Collection
    {
        $productos = Producto::with(['categoria', 'proveedor', 'departamento', 'oficina', 'loteRecepcion'])->get();

        return $productos->groupBy(function ($producto) {
            return $producto->codigo_barras ?: $producto->nro_licencia ?: $producto->numero_serie ?: "individual_{$producto->id}";
        })->map(function ($productosGrupo) {
            $productoBase = $productosGrupo->first();

            $cantidadTotal = $productosGrupo->count();
            $cantidadDadoBaja = $productosGrupo->where('estado', 'dado_de_baja')->count();
            $cantidadPendienteDecretoBaja = $productosGrupo->where('estado', 'pendiente_decreto_baja')->count();
            $cantidadDonados = $productosGrupo->where('estado', 'donado')->count();

            $cantidadVencidos = $productosGrupo->filter(function ($producto) {
                $tipoProducto = $producto->tipo ?? 'tangible';
                if ($tipoProducto === 'intangible') {
                    if (! $producto->fecha_vencimiento_licencia) {
                        return false;
                    }

                    return \Carbon\Carbon::parse($producto->fecha_vencimiento_licencia)->isPast();
                }

                $fin = $producto->fechaFinVidaUtilReporte();

                return $fin !== null && $fin->isPast();
            })->count();

            $productosIds = $productosGrupo->pluck('id');
            $cantidadAsignada = \App\Models\ProductoOficina::whereIn('producto_id', $productosIds)
                ->whereIn('estado', ['activa', 'reingresado'])
                ->sum('cantidad_asignada');

            $cantidadFueraCirculacion = $cantidadDadoBaja + $cantidadPendienteDecretoBaja + $cantidadDonados + $cantidadVencidos;
            $cantidadEnCirculacion = max(0, $cantidadTotal - $cantidadFueraCirculacion);
            $cantidadDisponible = max(0, $cantidadEnCirculacion - $cantidadAsignada);
            $stockMinimo = Producto::stockMinimoCatalogo(
                $productoBase->tipo ?? 'tangible',
                $productoBase->codigo_barras,
                $productoBase->nro_licencia
            );

            return (object) [
                'id' => $productoBase->id,
                'identificador' => $productoBase->codigo_barras ?? $productoBase->nro_licencia ?? $productoBase->numero_serie ?? "individual_{$productoBase->id}",
                'tipo_identificador' => $productoBase->codigo_barras ? 'codigo_barras' : ($productoBase->nro_licencia ? 'nro_licencia' : ($productoBase->numero_serie ? 'numero_serie' : 'individual')),
                'nombre' => $productoBase->nombre,
                'descripcion' => $productoBase->descripcion,
                'categoria' => $productoBase->categoria,
                'proveedor' => $productoBase->proveedor,
                'departamento' => $productoBase->departamento,
                'oficina' => $productoBase->oficina,
                'marca' => $productoBase->marca,
                'unidad_medida' => $productoBase->unidad_medida,
                'precio_compra' => $productoBase->precio_compra,
                'stock_minimo' => $stockMinimo,
                'tipo' => $productoBase->tipo,
                'tipo_licencia' => $productoBase->tipo_licencia,
                'usuarios_permitidos' => $productoBase->usuarios_permitidos,
                'fecha_vencimiento' => $productoBase->fecha_vencimiento,
                'usuarios_asignados' => $productoBase->tipo === 'intangible' && $productoBase->tipo_licencia === 'concurrente'
                    ? \App\Models\ProductoOficina::whereIn('producto_id', $productosGrupo->pluck('id'))
                        ->where('estado', 'activa')
                        ->sum('cantidad_asignada')
                    : ($productosGrupo->sum('usuarios_asignados') ?? 0),
                'cantidad_total' => $cantidadTotal,
                'cantidad_en_circulacion' => $cantidadEnCirculacion,
                'cantidad_disponible' => $cantidadDisponible,
                'cantidad_asignada' => $cantidadAsignada,
                'cantidad_dado_baja' => $cantidadDadoBaja,
                'cantidad_pendiente_decreto_baja' => $cantidadPendienteDecretoBaja,
                'cantidad_vencidos' => $cantidadVencidos,
                'fecha_creacion_mas_reciente' => $productosGrupo->max('created_at'),
                'fecha_creacion_mas_antigua' => $productosGrupo->min('created_at'),
                'estado' => $cantidadDisponible > 0 ? 'disponible' : ($cantidadAsignada > 0 ? 'asignado' : ($cantidadVencidos > 0 ? 'vencido' : ($cantidadPendienteDecretoBaja > 0 ? 'pendiente_decreto_baja' : ($cantidadDadoBaja > 0 ? 'dado_de_baja' : 'disponible')))),
            ];
        });
    }

    /**
     * @param Collection<int, object> $productosAgrupados
     */
    public function filtrarProductosBajoStockAgrupados(Collection $productosAgrupados): Collection
    {
        return $productosAgrupados->filter(function ($producto) {
            if ($producto->tipo === 'tangible') {
                $enCirculacion = (int) ($producto->cantidad_en_circulacion ?? $producto->cantidad_disponible ?? 0);

                return $producto->stock_minimo > 0 && $enCirculacion <= $producto->stock_minimo;
            }
            if ($producto->tipo === 'intangible' && $producto->tipo_licencia === 'concurrente') {
                $usuariosDisponibles = $producto->usuarios_permitidos - $producto->usuarios_asignados;

                return $usuariosDisponibles <= 1;
            }

            return false;
        });
    }

    /**
     * Claves de catálogo (grupos) con stock bajo, para filtrar listados de unidades.
     *
     * @return array{
     *     codigos_barras: list<string>,
     *     nros_licencia: list<string>,
     *     numeros_serie: list<string>,
     *     ids: list<int>
     * }
     */
    public function clavesCatalogoBajoStock(?Collection $productosAgrupados = null): array
    {
        $grupos = $this->filtrarProductosBajoStockAgrupados(
            $productosAgrupados ?? $this->obtenerProductosAgrupados()
        );

        $claves = [
            'codigos_barras' => [],
            'nros_licencia' => [],
            'numeros_serie' => [],
            'ids' => [],
        ];

        foreach ($grupos as $grupo) {
            $identificador = trim((string) ($grupo->identificador ?? ''));
            $tipo = (string) ($grupo->tipo_identificador ?? '');

            if ($tipo === 'codigo_barras' && $identificador !== '') {
                $claves['codigos_barras'][] = $identificador;
            } elseif ($tipo === 'nro_licencia' && $identificador !== '') {
                $claves['nros_licencia'][] = $identificador;
            } elseif ($tipo === 'numero_serie' && $identificador !== '') {
                $claves['numeros_serie'][] = $identificador;
            } elseif ($tipo === 'individual' && preg_match('/^individual_(\d+)$/', $identificador, $matches) === 1) {
                $claves['ids'][] = (int) $matches[1];
            } elseif (is_numeric($grupo->id ?? null)) {
                $claves['ids'][] = (int) $grupo->id;
            }
        }

        $claves['codigos_barras'] = array_values(array_unique($claves['codigos_barras']));
        $claves['nros_licencia'] = array_values(array_unique($claves['nros_licencia']));
        $claves['numeros_serie'] = array_values(array_unique($claves['numeros_serie']));
        $claves['ids'] = array_values(array_unique($claves['ids']));

        return $claves;
    }

    /**
     * @param Collection<int, object> $productosAgrupados
     */
    public function filtrarProductosVencidosAgrupados(Collection $productosAgrupados): Collection
    {
        return $productosAgrupados->filter(function ($producto) {
            if (isset($producto->cantidad_vencidos) && $producto->cantidad_vencidos > 0) {
                return true;
            }
            $fechaVencimiento = $producto->fecha_vencimiento ?? null;
            if ($fechaVencimiento && \Carbon\Carbon::parse($fechaVencimiento)->isPast()) {
                return true;
            }

            return false;
        });
    }

    public function obtenerProductosPorCategoria(Collection $productosAgrupados): Collection
    {
        return $productosAgrupados->groupBy('categoria.nombre')
            ->map(function ($productos, $categoriaNombre) {
                $valorTotal = 0;
                foreach ($productos as $producto) {
                    $precioUnitario = $this->calcularPrecioUnitarioProducto($producto->id);
                    $valorTotal += $producto->cantidad_total * $precioUnitario;
                }

                return [
                    'nombre' => $categoriaNombre ?: 'Sin categoría',
                    'productos_unicos' => $productos->count(),
                    'total' => $productos->sum('cantidad_total'),
                    'cantidad_total' => $productos->sum('cantidad_total'),
                    'valor_total' => $valorTotal,
                ];
            })
            ->values();
    }

    public function obtenerProductosPorEstado(): Collection
    {
        $todosLosProductos = Producto::all();
        $productosAsignadosIds = \App\Models\ProductoOficina::where('estado', 'activa')
            ->pluck('producto_id')
            ->unique()
            ->toArray();

        $estados = [
            'Disponible' => 0,
            'Asignado' => 0,
            'Vencido' => 0,
            'Donado' => 0,
            'Rematado' => 0,
            'Dado de Baja' => 0,
            'Pendiente decreto baja' => 0,
        ];

        foreach ($todosLosProductos as $producto) {
            if (in_array($producto->id, $productosAsignadosIds)) {
                $estados['Asignado']++;
            } elseif ($producto->estaVencido()) {
                $estados['Vencido']++;
            } elseif ($producto->estado === 'donado') {
                $estados['Donado']++;
            } elseif ($producto->estado === 'rematado') {
                $estados['Rematado']++;
            } elseif ($producto->estado === 'pendiente_decreto_baja') {
                $estados['Pendiente decreto baja']++;
            } elseif ($producto->estado === 'dado_de_baja') {
                $estados['Dado de Baja']++;
            } else {
                $estados['Disponible']++;
            }
        }

        return collect($estados)
            ->filter(fn ($total) => $total > 0)
            ->map(function ($total, $estado) {
                return [
                    'estado' => $estado,
                    'total' => $total,
                    'cantidad_total' => $total,
                ];
            })
            ->values();
    }

    public function calcularValorTotalInventario(Collection $productosAgrupados): object
    {
        $valorTotal = 0;
        foreach ($productosAgrupados as $producto) {
            $precioUnitario = $producto->precio_compra ?: 0;
            $valorTotal += $producto->cantidad_total * $precioUnitario;
        }

        return (object) ['total' => $valorTotal];
    }

    public function obtenerProductosPorTipo(Collection $productosAgrupados): Collection
    {
        return $productosAgrupados->groupBy('tipo')
            ->map(function ($productos, $tipo) {
                $valorTotal = 0;
                foreach ($productos as $producto) {
                    $precioUnitario = $this->calcularPrecioUnitarioProducto($producto->id);
                    $valorTotal += $producto->cantidad_total * $precioUnitario;
                }

                return [
                    'tipo' => $tipo,
                    'total' => $productos->count(),
                    'cantidad_total' => $productos->sum('cantidad_total'),
                    'valor_total' => $valorTotal,
                ];
            })
            ->values();
    }

    public function obtenerProductosPorProveedor(Collection $productosAgrupados): Collection
    {
        return $productosAgrupados->groupBy('proveedor.razon_social')
            ->map(function ($productos, $proveedorNombre) {
                $valorTotal = 0;
                foreach ($productos as $producto) {
                    $precioUnitario = $this->calcularPrecioUnitarioProducto($producto->id);
                    $valorTotal += $producto->cantidad_total * $precioUnitario;
                }

                return [
                    'nombre' => $proveedorNombre ?: 'Sin proveedor',
                    'total' => $productos->count(),
                    'cantidad_total' => $productos->sum('cantidad_total'),
                    'valor_total' => $valorTotal,
                ];
            })
            ->values();
    }

    public function obtenerPrecioUnitarioProducto(int $productoId): float
    {
        return $this->calcularPrecioUnitarioProducto($productoId);
    }

    private function calcularPrecioUnitarioProducto(int $productoId): float
    {
        $historial = DB::table('historial_compras')
            ->where('producto_id', $productoId)
            ->get();

        if ($historial->isEmpty()) {
            $producto = DB::table('productos')->where('id', $productoId)->first();

            return $producto->precio_compra ?: 0;
        }

        $totalCantidad = $historial->sum('cantidad');
        $totalValor = $historial->sum('subtotal');

        return $totalCantidad > 0 ? $totalValor / $totalCantidad : 0;
    }
}
