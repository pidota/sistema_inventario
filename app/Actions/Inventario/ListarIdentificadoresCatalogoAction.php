<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Producto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as PaginatorInstance;
use Illuminate\Support\Collection;

final class ListarIdentificadoresCatalogoAction
{
    /**
     * @return LengthAwarePaginator<int, object{
     *     tipo: string,
     *     identificador: string,
     *     producto_referencia_id: int,
     *     unidades: int,
     *     referencia: \App\Models\Producto|null
     * }>
     */
    public function execute(?string $buscar = null, ?string $tipoFiltro = null, int $perPage = 30): LengthAwarePaginator
    {
        $buscar = filled($buscar) ? trim($buscar) : null;
        $perPage = max(10, min($perPage, 100));

        $filas = collect()
            ->merge($this->agruparTangibles($buscar))
            ->merge($this->agruparIntangibles($buscar));

        if ($tipoFiltro === 'tangible' || $tipoFiltro === 'intangible') {
            $filas = $filas->where('tipo', $tipoFiltro)->values();
        }

        $filas = $filas
            ->sortBy(fn (object $fila) => mb_strtolower((string) ($fila->referencia?->nombre ?? $fila->identificador)))
            ->values();

        $referenciaIds = $filas->pluck('producto_referencia_id')->filter()->unique()->values();
        $referencias = Producto::query()
            ->with('categoria')
            ->whereIn('id', $referenciaIds)
            ->get()
            ->keyBy('id');

        $filas = $filas->map(function (object $fila) use ($referencias): object {
            $fila->referencia = $referencias->get((int) $fila->producto_referencia_id);

            return $fila;
        });

        return $this->paginarColeccion($filas, $perPage);
    }

    /**
     * @return Collection<int, object{
     *     tipo: string,
     *     identificador: string,
     *     producto_referencia_id: int,
     *     unidades: int,
     *     referencia: null
     * }>
     */
    private function agruparTangibles(?string $buscar): Collection
    {
        $query = Producto::query()
            ->selectRaw('MIN(id) as producto_referencia_id, codigo_barras as identificador, COUNT(*) as unidades')
            ->where('tipo', 'tangible')
            ->whereNotNull('codigo_barras')
            ->where('codigo_barras', '!=', '');

        if ($buscar !== null) {
            $this->aplicarBusqueda($query, $buscar, 'codigo_barras');
        }

        return $query
            ->groupBy('codigo_barras')
            ->get()
            ->map(fn ($fila) => (object) [
                'tipo' => 'tangible',
                'identificador' => (string) $fila->identificador,
                'producto_referencia_id' => (int) $fila->producto_referencia_id,
                'unidades' => (int) $fila->unidades,
                'referencia' => null,
            ]);
    }

    /**
     * @return Collection<int, object{
     *     tipo: string,
     *     identificador: string,
     *     producto_referencia_id: int,
     *     unidades: int,
     *     referencia: null
     * }>
     */
    private function agruparIntangibles(?string $buscar): Collection
    {
        $query = Producto::query()
            ->selectRaw('MIN(id) as producto_referencia_id, nro_licencia as identificador, COUNT(*) as unidades')
            ->where('tipo', 'intangible')
            ->whereNotNull('nro_licencia')
            ->where('nro_licencia', '!=', '');

        if ($buscar !== null) {
            $this->aplicarBusqueda($query, $buscar, 'nro_licencia');
        }

        return $query
            ->groupBy('nro_licencia')
            ->get()
            ->map(fn ($fila) => (object) [
                'tipo' => 'intangible',
                'identificador' => (string) $fila->identificador,
                'producto_referencia_id' => (int) $fila->producto_referencia_id,
                'unidades' => (int) $fila->unidades,
                'referencia' => null,
            ]);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<Producto>  $query
     */
    private function aplicarBusqueda($query, string $buscar, string $columnaIdentificador): void
    {
        $like = '%'.$buscar.'%';
        $idMatch = ctype_digit($buscar) ? (int) $buscar : null;

        $query->where(function ($sub) use ($like, $idMatch, $columnaIdentificador): void {
            $sub->where($columnaIdentificador, 'like', $like)
                ->orWhere('nombre', 'like', $like)
                ->orWhere('marca', 'like', $like)
                ->orWhere('descripcion', 'like', $like);

            if ($idMatch !== null) {
                $sub->orWhere('id', $idMatch);
            }
        });
    }

    /**
     * @param  Collection<int, object>  $items
     * @return LengthAwarePaginator<int, object>
     */
    private function paginarColeccion(Collection $items, int $perPage): LengthAwarePaginator
    {
        $page = max(1, (int) request()->input('page', 1));
        $total = $items->count();
        $results = $items->slice(($page - 1) * $perPage, $perPage)->values();

        return new PaginatorInstance(
            $results,
            $total,
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }
}
