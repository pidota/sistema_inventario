<?php

namespace App\Services;

use App\Models\Oficina;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class InventarioDirectorService
{
    /**
     * @return Collection<int, array{oficina: Oficina, productos: Collection<int, ProductoOficina>, funcionarios: Collection<int, User>, stats: array<string, int>}>
     */
    public function productosPorOficinaEncargada(User $usuario): Collection
    {
        $oficinasEncargadas = Oficina::where('id_encargado', $usuario->id)->get();
        if ($oficinasEncargadas->isEmpty()) {
            throw new \RuntimeException('No tienes oficinas asignadas como encargado');
        }

        $productosPorOficina = collect();
        foreach ($oficinasEncargadas as $oficina) {
            $productosOficina = ProductoOficina::where('oficina_id', $oficina->id)
                ->where('estado', 'activa')
                ->with(['producto.categoria', 'producto.ordenCompra', 'oficina.encargado', 'oficina.departamento', 'asignadoPor'])
                ->get();

            $funcionarios = $oficina->users()
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'cargo', 'rut']);

            $productosPorOficina->push([
                'oficina' => $oficina,
                'productos' => $productosOficina,
                'funcionarios' => $funcionarios,
                'stats' => [
                    'total_productos' => $productosOficina->count(),
                    'total_funcionarios' => $funcionarios->count(),
                    'total_categorias' => $productosOficina->pluck('producto.categoria.nombre')->unique()->count(),
                    'total_cantidad' => $productosOficina->sum('cantidad_asignada'),
                ],
            ]);
        }

        return $productosPorOficina;
    }

    /**
     * @return Collection<int, Oficina>
     */
    public function oficinasEncargadas(User $usuario): Collection
    {
        $oficinasEncargadas = Oficina::where('id_encargado', $usuario->id)->get();
        if ($oficinasEncargadas->isEmpty()) {
            throw new \RuntimeException('Solo los encargados de oficina pueden acceder a esta funcionalidad');
        }

        return $oficinasEncargadas;
    }

    /**
     * @return array{
     *   productosDepartamento: Collection<int, mixed>,
     *   totalProductos:int,
     *   totalGrupos:int,
     *   totalCategorias:int,
     *   valorTotalDepartamento:float|int,
     *   oficinasDisponibles:Collection<int, Oficina>,
     *   productosDisponibles:Collection<int, Producto>
     * }
     */
    public function productosDepartamento(User $usuario, Request $request): array
    {
        if (! $usuario->departamento_id) {
            throw new \RuntimeException('No tienes un departamento asignado');
        }

        $oficinasDelDepartamento = Oficina::where('departamento_id', $usuario->departamento_id)->pluck('id');

        $productosQuery = ProductoOficina::whereIn('oficina_id', $oficinasDelDepartamento)
            ->where('estado', 'activa')
            ->with(['producto.categoria', 'oficina.departamento', 'oficina.encargado']);

        if ($request->filled('oficina')) {
            $productosQuery->whereHas('oficina', function ($query) use ($request): void {
                $query->where('nombre', 'like', '%'.$request->oficina.'%');
            });
        }
        if ($request->filled('producto')) {
            $productosQuery->whereHas('producto', function ($query) use ($request): void {
                $query->where('nombre', 'like', '%'.$request->producto.'%');
            });
        }

        $productosDepartamento = ($request->filled('producto') && ! $request->filled('oficina'))
            ? $productosQuery->get()->groupBy('producto.nombre')
            : $productosQuery->get()->groupBy('oficina.nombre');

        $oficinasDisponibles = Oficina::whereIn('id', $oficinasDelDepartamento)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $productosDisponibles = Producto::whereHas('productoOficina', function ($query) use ($oficinasDelDepartamento): void {
            $query->whereIn('oficina_id', $oficinasDelDepartamento)->where('estado', 'activa');
        })->select('id', 'nombre')->orderBy('nombre')->get();

        $totalProductos = $productosDepartamento->flatten()->sum('cantidad_asignada');
        $totalGrupos = $productosDepartamento->count();
        $totalCategorias = $productosDepartamento->flatten()->pluck('producto.categoria.nombre')->unique()->count();
        $valorTotalDepartamento = $productosDepartamento->flatten()->sum(function ($asignacion) {
            return ($asignacion->producto->precio_compra ?? 0) * $asignacion->cantidad_asignada;
        });

        return compact(
            'productosDepartamento',
            'totalProductos',
            'totalGrupos',
            'totalCategorias',
            'valorTotalDepartamento',
            'oficinasDisponibles',
            'productosDisponibles'
        );
    }
}
