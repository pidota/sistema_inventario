<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Categoria;
use App\Models\Departamento;
use App\Models\Oficina;
use App\Models\Producto;
use App\Support\ProductoEstado;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class GenerarReportePorProductoAction
{
    /**
     * @param  array<string, mixed>  $filtros
     * @return array{filas: Collection, resumen: array, titulo: string, subtitulo_filtros: string|null, tiene_datos: bool}
     */
    public function execute(array $filtros): array
    {
        $unidades = $this->consultar($filtros);
        $filas = $unidades->map(fn (Producto $p) => $this->mapearFila($p));

        return [
            'filas' => $filas,
            'resumen' => $this->resumen($filas),
            'titulo' => $this->titulo($filtros, $unidades),
            'subtitulo_filtros' => $this->subtituloFiltros($filtros, $unidades),
            'tiene_datos' => $filas->isNotEmpty(),
        ];
    }

    /** @param array<string, mixed> $filtros @return Collection<int, Producto> */
    private function consultar(array $filtros): Collection
    {
        $query = Producto::query()->with([
            'categoria:id,nombre',
            'ordenCompra:id,numero_orden,numero_factura',
            'ordenCompra.proveedor:id,razon_social',
            'asignaciones' => fn ($q) => $q->whereIn('estado', ['activa', 'reingresado', 'para_revision'])
                ->with(['oficina:id,nombre,departamento_id', 'oficina.departamento:id,nombre'])
                ->latest('id'),
        ]);

        if (! filled($filtros['estado'] ?? null)) {
            $query->whereNotIn('estado', ['dado_de_baja', 'donado', 'rematado', 'pendiente_decreto_baja']);
        }

        if (filled($filtros['identificador'] ?? null)) {
            $tipo = (string) ($filtros['tipo'] ?? 'tangible');
            $ids = Producto::queryPorIdentificadorCatalogo($tipo, trim((string) $filtros['identificador']))->pluck('id');
            $query->whereIn('id', $ids);
        }

        if (filled($filtros['categoria_id'] ?? null)) {
            (int) $filtros['categoria_id'] === 0
                ? $query->whereNull('categoria_id')
                : $query->where('categoria_id', (int) $filtros['categoria_id']);
        }

        if (filled($filtros['buscar'] ?? null)) {
            $buscar = trim((string) $filtros['buscar']);
            $query->where(fn (Builder $q) => $q->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('marca', 'like', "%{$buscar}%")
                ->orWhere('codigo_barras', 'like', "%{$buscar}%"));
        }

        if (filled($filtros['oficina_id'] ?? null)) {
            $oid = (int) $filtros['oficina_id'];
            $query->where(fn (Builder $q) => $q->whereHas('asignaciones', fn (Builder $aq) => $aq
                ->whereIn('estado', ['activa', 'reingresado', 'para_revision'])
                ->where('oficina_id', $oid))
                ->orWhere('oficina_id', $oid));
        } elseif (filled($filtros['departamento_id'] ?? null)) {
            $did = (int) $filtros['departamento_id'];
            $query->where(fn (Builder $q) => $q->whereHas('asignaciones.oficina', fn (Builder $of) => $of->where('departamento_id', $did))
                ->orWhere('departamento_id', $did));
        }

        if (filled($filtros['fecha_ingreso_desde'] ?? null)) {
            $query->whereDate('created_at', '>=', (string) $filtros['fecha_ingreso_desde']);
        }
        if (filled($filtros['fecha_ingreso_hasta'] ?? null)) {
            $query->whereDate('created_at', '<=', (string) $filtros['fecha_ingreso_hasta']);
        }
        if (filled($filtros['folio_factura'] ?? null)) {
            $t = trim((string) $filtros['folio_factura']);
            $query->where(fn (Builder $q) => $q->where('folio', $t)
                ->orWhereHas('ordenCompra', fn (Builder $oc) => $oc->where('numero_factura', $t)));
        }
        if (filled($filtros['estado'] ?? null)) {
            $query->where('estado', (string) $filtros['estado']);
        }

        return $query->orderBy('nombre')->orderBy('id')->get();
    }

    /** @return array<string, mixed> */
    private function mapearFila(Producto $producto): array
    {
        $asig = $producto->asignaciones->first();
        $depto = $asig?->oficina?->departamento?->nombre ?? '—';
        $oficina = $asig?->oficina?->nombre ?? (filled($producto->ubicacion_fisica) ? ucfirst((string) $producto->ubicacion_fisica) : 'Bodega');

        return [
            'id' => $producto->id,
            'nombre' => $producto->nombre,
            'descripcion' => filled($producto->descripcion) ? trim((string) $producto->descripcion) : '—',
            'identificador' => $producto->codigo_barras ?: ($producto->nro_licencia ?: '—'),
            'numero_serie' => $producto->numeroSerieParaMostrar('—'),
            'marca' => $producto->marca ?: '—',
            'categoria' => $producto->categoria?->nombre ?? 'Sin categoría',
            'estado' => (string) $producto->estadoOperativoEfectivo(),
            'fecha_ingreso' => $producto->created_at?->format('d/m/Y') ?? '—',
            'fecha_adquisicion' => $producto->fechaAdquisicionParaListados()?->format('d/m/Y') ?? '—',
            'folio' => $producto->folioCartolaOficina(),
            'numero_factura_oc' => $producto->ordenCompra?->numero_factura ?: '—',
            'numero_orden' => $producto->ordenCompra?->numero_orden ?: '—',
            'departamento' => $depto,
            'oficina' => $oficina,
            'precio_compra' => (float) ($producto->precio_compra ?? 0),
            'depreciacion_acumulada' => $producto->depreciacionAcumuladaLineal(),
            'valor_residual' => $producto->valorResidualLineal(),
        ];
    }

    /** @param Collection<int, array<string, mixed>> $filas */
    private function resumen(Collection $filas): array
    {
        return [
            'total' => $filas->count(),
            'valor_total' => $filas->sum(fn (array $f) => $f['precio_compra']),
            'depreciacion_total' => $filas->sum(fn (array $f) => (float) ($f['depreciacion_acumulada'] ?? 0)),
            'por_departamento' => $filas->groupBy('departamento')->map(fn ($g, $n) => ['nombre' => $n, 'cantidad' => $g->count()])->sortByDesc('cantidad')->values(),
            'por_oficina' => $filas->groupBy('oficina')->map(fn ($g, $n) => ['nombre' => $n, 'cantidad' => $g->count()])->sortByDesc('cantidad')->values(),
        ];
    }

    /** @param Collection<int, Producto> $unidades @param array<string, mixed> $filtros */
    private function titulo(array $filtros, Collection $unidades): string
    {
        $etiquetas = $this->etiquetasFiltros($filtros, $unidades);

        if ($etiquetas === []) {
            return 'Todo el inventario municipal';
        }

        if (count($etiquetas) === 1) {
            return match (true) {
                filled($filtros['oficina_id'] ?? null) => 'Productos de: '.$this->nombreOficina($filtros),
                filled($filtros['departamento_id'] ?? null) => 'Productos de: '.$this->nombreDepartamento($filtros),
                filled($filtros['identificador'] ?? null) => ($unidades->first()?->nombre ?? 'Producto').' ('.trim((string) $filtros['identificador']).')',
                filled($filtros['buscar'] ?? null) => 'Búsqueda: «'.trim((string) $filtros['buscar']).'»',
                filled($filtros['categoria_id'] ?? null) => $this->tituloCategoria($filtros),
                filled($filtros['folio_factura'] ?? null) => 'Productos con documento «'.trim((string) $filtros['folio_factura']).'»',
                filled($filtros['estado'] ?? null) => 'Productos en estado «'.ProductoEstado::label((string) $filtros['estado']).'»',
                $this->tieneFiltroFechas($filtros) => $this->tituloFechas($filtros),
                default => $etiquetas[0],
            };
        }

        return 'Inventario filtrado';
    }

    /** @param Collection<int, Producto> $unidades @param array<string, mixed> $filtros */
    private function subtituloFiltros(array $filtros, Collection $unidades): ?string
    {
        $etiquetas = $this->etiquetasFiltros($filtros, $unidades);

        if (count($etiquetas) <= 1) {
            return null;
        }

        return implode(' · ', $etiquetas);
    }

    /**
     * @param  array<string, mixed>  $filtros
     * @param  Collection<int, Producto>  $unidades
     * @return list<string>
     */
    private function etiquetasFiltros(array $filtros, Collection $unidades): array
    {
        $etiquetas = [];

        if (filled($filtros['identificador'] ?? null)) {
            $nombre = $unidades->first()?->nombre ?? 'Producto';
            $etiquetas[] = 'Catálogo: '.$nombre.' ('.trim((string) $filtros['identificador']).')';
        }

        if (filled($filtros['oficina_id'] ?? null)) {
            $etiquetas[] = 'Oficina: '.$this->nombreOficina($filtros);
        } elseif (filled($filtros['departamento_id'] ?? null)) {
            $etiquetas[] = 'Departamento: '.$this->nombreDepartamento($filtros);
        }

        if (filled($filtros['categoria_id'] ?? null)) {
            $etiquetas[] = 'Categoría: '.$this->nombreCategoria($filtros);
        }

        if (filled($filtros['buscar'] ?? null)) {
            $etiquetas[] = 'Nombre: «'.trim((string) $filtros['buscar']).'»';
        }

        if (filled($filtros['folio_factura'] ?? null)) {
            $etiquetas[] = 'Folio/Factura: «'.trim((string) $filtros['folio_factura']).'»';
        }

        if (filled($filtros['estado'] ?? null)) {
            $etiquetas[] = 'Estado: '.ProductoEstado::label((string) $filtros['estado']);
        }

        if ($this->tieneFiltroFechas($filtros)) {
            $etiquetas[] = $this->etiquetaFechas($filtros);
        }

        return $etiquetas;
    }

    /** @param array<string, mixed> $filtros */
    private function nombreOficina(array $filtros): string
    {
        return Oficina::query()
            ->whereKey((int) $filtros['oficina_id'])
            ->value('nombre') ?? 'desconocida';
    }

    /** @param array<string, mixed> $filtros */
    private function nombreDepartamento(array $filtros): string
    {
        return Departamento::query()
            ->whereKey((int) $filtros['departamento_id'])
            ->value('nombre') ?? 'desconocido';
    }

    /** @param array<string, mixed> $filtros */
    private function nombreCategoria(array $filtros): string
    {
        if ((int) ($filtros['categoria_id'] ?? 0) === 0) {
            return 'Sin categoría';
        }

        return Categoria::query()
            ->whereKey((int) $filtros['categoria_id'])
            ->value('nombre') ?? 'desconocida';
    }

    /** @param array<string, mixed> $filtros */
    private function tituloCategoria(array $filtros): string
    {
        return (int) ($filtros['categoria_id'] ?? 0) === 0
            ? 'Productos sin categoría'
            : 'Productos de categoría '.$this->nombreCategoria($filtros);
    }

    /** @param array<string, mixed> $filtros */
    private function tieneFiltroFechas(array $filtros): bool
    {
        return filled($filtros['fecha_ingreso_desde'] ?? null)
            || filled($filtros['fecha_ingreso_hasta'] ?? null);
    }

    /** @param array<string, mixed> $filtros */
    private function tituloFechas(array $filtros): string
    {
        $desde = filled($filtros['fecha_ingreso_desde'] ?? null)
            ? Carbon::parse((string) $filtros['fecha_ingreso_desde'])->format('d/m/Y')
            : null;
        $hasta = filled($filtros['fecha_ingreso_hasta'] ?? null)
            ? Carbon::parse((string) $filtros['fecha_ingreso_hasta'])->format('d/m/Y')
            : null;

        if ($desde && $hasta) {
            return "Productos ingresados entre {$desde} y {$hasta}";
        }

        if ($desde) {
            return "Productos ingresados desde {$desde}";
        }

        return "Productos ingresados hasta {$hasta}";
    }

    /** @param array<string, mixed> $filtros */
    private function etiquetaFechas(array $filtros): string
    {
        $desde = filled($filtros['fecha_ingreso_desde'] ?? null)
            ? Carbon::parse((string) $filtros['fecha_ingreso_desde'])->format('d/m/Y')
            : null;
        $hasta = filled($filtros['fecha_ingreso_hasta'] ?? null)
            ? Carbon::parse((string) $filtros['fecha_ingreso_hasta'])->format('d/m/Y')
            : null;

        if ($desde && $hasta) {
            return "Ingreso: {$desde} – {$hasta}";
        }

        if ($desde) {
            return "Ingreso desde {$desde}";
        }

        return "Ingreso hasta {$hasta}";
    }
}
