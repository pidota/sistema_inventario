<?php

namespace App\Services;

use App\Models\Categoria;
use App\Models\Oficina;
use App\Models\ProductoOficina;
use App\Models\QrOficina;
use App\Models\SolicitudBajaProducto;
use App\Models\User;
use Illuminate\Support\Collection;

class InventarioDashboardFuncionarioService
{
    /**
     * @return array{
     *   oficina:Oficina|null,
     *   productosInventario:Collection<int, ProductoOficina>,
     *   productosRecientes:Collection<int, ProductoOficina>,
     *   totalUnidades:int,
     *   totalTipos:int,
     *   enParaRevision:int,
     *   productosPorCategoria:Collection,
     *   productosVencidos:Collection<int, ProductoOficina>,
     *   productosPorVencer:Collection<int, ProductoOficina>,
     *   esEncargadoOficina:bool,
     *   diasPorVencer:int,
     *   pendientesFuncionario:array{traspasos:int,salidas_temporales:int,bajas:int},
     *   qrOficina:QrOficina|null
     * }
     */
    public function obtenerDatosDashboard(User $usuario): array
    {
        $esEncargadoOficina = $usuario->esEncargadoDeOficina();
        $diasPorVencer = max(1, (int) config('vida_util.dias_aviso_vencimiento', 30));

        $oficina = $usuario->oficina_id
            ? Oficina::with(['departamento', 'encargado'])->find($usuario->oficina_id)
            : null;

        $productosInventario = $this->productosInventarioOficina($oficina);

        $totalUnidades = (int) $productosInventario->sum('cantidad_asignada');
        $totalTipos = $productosInventario->count();
        $enParaRevision = $productosInventario->where('estado', 'para_revision')->count();

        $productosPorCategoria = $productosInventario
            ->groupBy(fn (ProductoOficina $a) => $a->producto->categoria->nombre ?? 'Sin categoría')
            ->map(fn (Collection $grupo) => (int) $grupo->sum('cantidad_asignada'))
            ->sortDesc();

        $productosVencidos = $productosInventario->filter(function (ProductoOficina $asignacion): bool {
            $fin = $asignacion->producto->fechaFinVidaUtilReporte();

            return $fin !== null && $fin->lt(now()->startOfDay());
        });

        $productosPorVencer = $productosInventario->filter(function (ProductoOficina $asignacion) use ($diasPorVencer): bool {
            $fin = $asignacion->producto->fechaFinVidaUtilReporte();
            if ($fin === null) {
                return false;
            }
            $diasRestantes = (int) floor(now()->startOfDay()->diffInDays($fin, false));

            return $diasRestantes >= 0 && $diasRestantes <= $diasPorVencer;
        });

        $qrOficina = null;
        if ($oficina) {
            $qrOficina = app(InventarioQrService::class)->sincronizarEstadoQrOficina(
                (int) $oficina->id,
                (int) $usuario->id,
            );
        }

        $pendientesFuncionario = ['traspasos' => 0, 'salidas_temporales' => 0, 'bajas' => 0];
        if ($esEncargadoOficina) {
            $oficinaIds = Oficina::query()->where('id_encargado', $usuario->id)->pluck('id');
            $pendientesFuncionario['traspasos'] = (int) \App\Models\SolicitudTraspasoProducto::query()
                ->whereIn('oficina_origen_id', $oficinaIds)
                ->where('estado', 'pendiente_encargado')
                ->count();
            $pendientesFuncionario['salidas_temporales'] = (int) \App\Models\SalidaTemporalProducto::query()
                ->whereIn('oficina_origen_id', $oficinaIds)
                ->where('estado', 'pendiente')
                ->count();
            $pendientesFuncionario['bajas'] = (int) SolicitudBajaProducto::query()
                ->where('usuario_solicitante_id', $usuario->id)
                ->where('estado', 'pendiente')
                ->count();
        }

        return [
            'oficina' => $oficina,
            'productosInventario' => $productosInventario,
            'productosRecientes' => $productosInventario->take(8),
            'totalUnidades' => $totalUnidades,
            'totalTipos' => $totalTipos,
            'enParaRevision' => $enParaRevision,
            'productosPorCategoria' => $productosPorCategoria,
            'productosVencidos' => $productosVencidos,
            'productosPorVencer' => $productosPorVencer,
            'esEncargadoOficina' => $esEncargadoOficina,
            'diasPorVencer' => $diasPorVencer,
            'pendientesFuncionario' => $pendientesFuncionario,
            'qrOficina' => $qrOficina,
        ];
    }

    /**
     * @return Collection<int, ProductoOficina>
     */
    private function productosInventarioOficina(?Oficina $oficina): Collection
    {
        if (! $oficina) {
            return collect();
        }

        return ProductoOficina::with(['producto.categoria', 'producto.loteRecepcion', 'asignadoPor', 'oficina'])
            ->where('oficina_id', $oficina->id)
            ->where('cantidad_asignada', '>', 0)
            ->whereIn('estado', ['activa', 'para_revision'])
            ->orderByDesc('fecha_asignacion')
            ->get();
    }

    /**
     * Inventario de la oficina del funcionario (productos_oficina, no asignación personal).
     *
     * @return array{
     *   productos:\Illuminate\Database\Eloquent\Collection<int, \App\Models\ProductoOficina>,
     *   categorias:\Illuminate\Database\Eloquent\Collection,
     *   oficina:Oficina|null,
     *   stats:array{total_unidades:int,total_registros:int}
     * }
     */
    public function obtenerMisProductos(User $usuario, array $filtros): array
    {
        $oficina = $usuario->oficina_id
            ? Oficina::with(['departamento', 'encargado'])->find($usuario->oficina_id)
            : null;

        $stats = ['total_unidades' => 0, 'total_registros' => 0];

        $query = ProductoOficina::with(['producto.categoria', 'producto.ordenCompra', 'producto.loteRecepcion', 'asignadoPor', 'oficina.departamento'])
            ->where('cantidad_asignada', '>', 0)
            ->whereIn('estado', ['activa', 'para_revision']);

        if (! $oficina) {
            return [
                'productos' => $query->whereRaw('0 = 1')->get(),
                'categorias' => Categoria::orderBy('nombre')->get(),
                'oficina' => null,
                'stats' => $stats,
            ];
        }

        $query->where('oficina_id', $oficina->id);

        if (! empty($filtros['search'])) {
            $search = trim((string) $filtros['search']);
            $query->whereHas('producto', function ($q) use ($search): void {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('codigo_barras', 'like', "%{$search}%")
                    ->orWhere('numero_serie', 'like', "%{$search}%");

                $idBusqueda = ltrim($search, '#');
                if ($idBusqueda !== '' && ctype_digit($idBusqueda)) {
                    $q->orWhere('id', (int) $idBusqueda);
                }
            });
        }
        if (! empty($filtros['estado'])) {
            $query->where('estado', $filtros['estado']);
        }
        if (! empty($filtros['categoria_id'])) {
            $query->whereHas('producto', function ($q) use ($filtros): void {
                $q->where('categoria_id', $filtros['categoria_id']);
            });
        }

        $productos = $query->orderBy('fecha_asignacion', 'desc')->get();
        $stats = [
            'total_unidades' => (int) $productos->sum('cantidad_asignada'),
            'total_registros' => $productos->count(),
        ];
        $categorias = Categoria::orderBy('nombre')->get();

        return compact('productos', 'categorias', 'oficina', 'stats');
    }
}
