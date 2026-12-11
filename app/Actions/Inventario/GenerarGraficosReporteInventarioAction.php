<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Producto;
use App\Support\ProductoEstado;
use Illuminate\Support\Collection;

final class GenerarGraficosReporteInventarioAction
{
    /** @var list<string> */
    private const ESTADOS_EXCLUIDOS = ['dado_de_baja', 'donado', 'rematado', 'pendiente_decreto_baja'];

  /**
     * @return array{
     *     kpis: array<string, float|int>,
     *     patrimonio: array{labels: list<string>, valores: list<float>},
     *     ubicacion: array{labels: list<string>, unidades: list<int>},
     *     por_departamento: array{labels: list<string>, unidades: list<int>, valores: list<float>},
     *     por_oficina: array{labels: list<string>, unidades: list<int>, valores: list<float>},
     *     por_categoria: array{labels: list<string>, unidades: list<int>, valores: list<float>},
     *     por_estado: array{labels: list<string>, unidades: list<int>},
     *     por_tipo: array{labels: list<string>, unidades: list<int>},
     *     top_productos: array{labels: list<string>, unidades: list<int>},
     *     ingresos_mensuales: array{labels: list<string>, unidades: list<int>}
     * }
     */
    public function execute(): array
    {
        $productos = $this->consultarProductos();

        $valorTotal = 0.0;
        $depreciacionTotal = 0.0;
        $valorResidualTotal = 0.0;
        $enOficina = 0;
        $enBodega = 0;

        $deptoUnidades = [];
        $deptoValores = [];
        $oficinaUnidades = [];
        $oficinaValores = [];
        $categoriaUnidades = [];
        $categoriaValores = [];
        $estadoUnidades = [];
        $tipoUnidades = ['Tangible' => 0, 'Intangible' => 0];
        $productoUnidades = [];
        $unidadesConPrecio = 0;

        foreach ($productos as $producto) {
            $precio = max(0.0, (float) ($producto->precio_compra ?? 0));
            $valorTotal += $precio;
            if ($precio > 0) {
                $unidadesConPrecio++;
            }

            $depreciacion = $producto->depreciacionAcumuladaLineal();
            $residual = $producto->valorResidualLineal();
            if ($depreciacion !== null) {
                $depreciacionTotal += $depreciacion;
            }
            if ($residual !== null) {
                $valorResidualTotal += $residual;
            }

            [$depto, $oficina] = $this->ubicacionProducto($producto);
            if ($oficina === 'Bodega') {
                $enBodega++;
            } else {
                $enOficina++;
            }

            $this->acumular($deptoUnidades, $depto, 1);
            $this->acumular($deptoValores, $depto, $precio);
            $this->acumular($oficinaUnidades, $oficina, 1);
            $this->acumular($oficinaValores, $oficina, $precio);

            $categoria = $producto->categoria?->nombre ?? 'Sin categoría';
            $this->acumular($categoriaUnidades, $categoria, 1);
            $this->acumular($categoriaValores, $categoria, $precio);

            $estado = ProductoEstado::label((string) $producto->estadoOperativoEfectivo());
            $this->acumular($estadoUnidades, $estado, 1);

            $tipo = ($producto->tipo ?? 'tangible') === 'intangible' ? 'Intangible' : 'Tangible';
            $tipoUnidades[$tipo]++;

            $nombreProducto = trim((string) $producto->nombre);
            $this->acumular($productoUnidades, $nombreProducto !== '' ? $nombreProducto : 'Sin nombre', 1);
        }

        arsort($deptoUnidades);
        arsort($oficinaUnidades);
        arsort($categoriaUnidades);
        arsort($estadoUnidades);
        arsort($productoUnidades);

        $topOficinas = $this->topEntradas($oficinaUnidades, $oficinaValores, 12);
        $topProductos = $this->topEntradas($productoUnidades, [], 10);

        $sinDepreciar = max(0.0, $valorTotal - $depreciacionTotal - $valorResidualTotal);

        return [
            'kpis' => [
                'unidades' => $productos->count(),
                'valor_total' => round($valorTotal, 0),
                'depreciacion_total' => round($depreciacionTotal, 0),
                'valor_residual' => round($valorResidualTotal, 0),
                'en_oficinas' => $enOficina,
                'en_bodega' => $enBodega,
            ],
            'patrimonio' => $this->construirPatrimonio(
                $productos->count(),
                $unidadesConPrecio,
                $valorTotal,
                $depreciacionTotal,
                $valorResidualTotal,
                $sinDepreciar,
            ),
            'ubicacion' => [
                'labels' => ['En oficinas', 'En bodega'],
                'unidades' => [$enOficina, $enBodega],
            ],
            'por_departamento' => $this->serializarParejas($deptoUnidades, $deptoValores),
            'por_oficina' => $topOficinas,
            'por_categoria' => $this->serializarParejas($categoriaUnidades, $categoriaValores, 10),
            'por_estado' => $this->serializar($estadoUnidades),
            'por_tipo' => [
                'labels' => array_keys($tipoUnidades),
                'unidades' => array_values($tipoUnidades),
            ],
            'top_productos' => $topProductos,
            'ingresos_mensuales' => $this->ingresosMensuales(),
        ];
    }

    /** @return Collection<int, Producto> */
    private function consultarProductos(): Collection
    {
        return Producto::query()
            ->whereNotIn('estado', self::ESTADOS_EXCLUIDOS)
            ->with([
                'categoria:id,nombre',
                'asignaciones' => fn ($q) => $q->whereIn('estado', ['activa', 'reingresado', 'para_revision'])
                    ->with(['oficina:id,nombre,departamento_id', 'oficina.departamento:id,nombre'])
                    ->latest('id'),
            ])
            ->get(['id', 'nombre', 'tipo', 'estado', 'estado_fisico', 'precio_compra', 'categoria_id', 'ubicacion_fisica', 'created_at']);
    }

    /** @return array{0: string, 1: string} */
    private function ubicacionProducto(Producto $producto): array
    {
        $asig = $producto->asignaciones->first();
        if ($asig?->oficina) {
            return [
                $asig->oficina->departamento?->nombre ?? 'Sin departamento',
                (string) $asig->oficina->nombre,
            ];
        }

        return [
            'Bodega / sin asignar',
            'Bodega',
        ];
    }

    /** @param array<string, int|float> $acumulador */
    private function acumular(array &$acumulador, string $clave, int|float $monto): void
    {
        $acumulador[$clave] = ($acumulador[$clave] ?? 0) + $monto;
    }

    /**
     * @param  array<string, int>  $unidades
     * @param  array<string, float|int>  $valores
     * @return array{labels: list<string>, unidades: list<int>, valores: list<float>}
     */
    private function serializarParejas(array $unidades, array $valores, ?int $limite = null): array
    {
        $labels = array_keys($unidades);
        if ($limite !== null) {
            $labels = array_slice($labels, 0, $limite);
        }

        return [
            'labels' => $labels,
            'unidades' => array_map(fn (string $k) => (int) ($unidades[$k] ?? 0), $labels),
            'valores' => array_map(fn (string $k) => round((float) ($valores[$k] ?? 0), 0), $labels),
        ];
    }

    /** @param array<string, int> $unidades @return array{labels: list<string>, unidades: list<int>} */
    private function serializar(array $unidades): array
    {
        return [
            'labels' => array_keys($unidades),
            'unidades' => array_values($unidades),
        ];
    }

    /**
     * @param  array<string, int>  $unidades
     * @param  array<string, float|int>  $valores
     * @return array{labels: list<string>, unidades: list<int>, valores: list<float>}
     */
    private function topEntradas(array $unidades, array $valores, int $limite): array
    {
        $labels = array_slice(array_keys($unidades), 0, $limite);

        return [
            'labels' => $labels,
            'unidades' => array_map(fn (string $k) => (int) ($unidades[$k] ?? 0), $labels),
            'valores' => array_map(fn (string $k) => round((float) ($valores[$k] ?? 0), 0), $labels),
        ];
    }

    /** @return array{labels: list<string>, unidades: list<int>} */
    private function ingresosMensuales(): array
    {
        $desde = now()->subMonths(11)->startOfMonth();

        $filas = Producto::query()
            ->whereNotIn('estado', self::ESTADOS_EXCLUIDOS)
            ->where('created_at', '>=', $desde)
            ->selectRaw('YEAR(created_at) as anio, MONTH(created_at) as mes, COUNT(*) as cantidad')
            ->groupBy('anio', 'mes')
            ->orderBy('anio')
            ->orderBy('mes')
            ->get();

        $mapa = [];
        foreach ($filas as $fila) {
            $clave = sprintf('%04d-%02d', (int) $fila->anio, (int) $fila->mes);
            $mapa[$clave] = (int) $fila->cantidad;
        }

        $labels = [];
        $unidades = [];
        $cursor = $desde->copy();

        for ($i = 0; $i < 12; $i++) {
            $clave = $cursor->format('Y-m');
            $labels[] = $cursor->locale('es')->translatedFormat('M Y');
            $unidades[] = (int) ($mapa[$clave] ?? 0);
            $cursor->addMonth();
        }

        return compact('labels', 'unidades');
    }

    /**
     * @return array{formato: string, subtitulo: string, labels: list<string>, valores: list<float|int>, colores: list<string>}
     */
    private function construirPatrimonio(
        int $totalUnidades,
        int $unidadesConPrecio,
        float $valorTotal,
        float $depreciacionTotal,
        float $valorResidualTotal,
        float $sinDepreciar,
    ): array {
        if ($valorTotal > 0) {
            return [
                'formato' => 'moneda',
                'subtitulo' => 'Residual, depreciado y valor sin depreciar calculado',
                'labels' => ['Valor residual', 'Depreciación acumulada', 'Sin depreciar'],
                'valores' => [
                    round($valorResidualTotal, 0),
                    round($depreciacionTotal, 0),
                    round($sinDepreciar, 0),
                ],
                'colores' => ['#3b82f6', '#f59e0b', '#94a3b8'],
            ];
        }

        $sinPrecio = max(0, $totalUnidades - $unidadesConPrecio);

        return [
            'formato' => 'unidades',
            'subtitulo' => 'Aún no hay montos de compra: cobertura de precios en el inventario',
            'labels' => ['Con precio de compra', 'Sin precio registrado'],
            'valores' => [$unidadesConPrecio, $sinPrecio],
            'colores' => ['#10b981', '#cbd5e1'],
        ];
    }
}
