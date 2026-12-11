<?php

namespace App\Services;

use App\Models\Oficina;
use App\Models\ProductoOficina;
use App\Models\User;
use Illuminate\Support\Collection;

class InventarioOficinaService
{
    /**
     * @return array{
     *   productosOficina: Collection<int, ProductoOficina>,
     *   oficinaSeleccionada: Oficina,
     *   oficinasEncargadas: Collection<int, Oficina>,
     *   usuariosOficina: Collection<int, User>,
     *   stats: array{total_productos:int,total_funcionarios:int,total_categorias:int,valor_total:float|int}
     * }
     */
    public function obtenerVistaProductosOficina(User $usuario, ?int $oficinaId = null): array
    {
        $oficinasEncargadas = Oficina::where('id_encargado', $usuario->id)->get();
        if ($oficinasEncargadas->isEmpty()) {
            throw new \RuntimeException('No eres encargado de ninguna oficina.');
        }

        $oficinaSeleccionada = null;
        if ($oficinaId !== null) {
            $oficinaSeleccionada = $oficinasEncargadas->where('id', $oficinaId)->first();
        }
        if (! $oficinaSeleccionada) {
            $oficinaSeleccionada = $oficinasEncargadas->first();
        }

        $usuariosOficina = User::where('oficina_id', $oficinaSeleccionada->id)->get();

        $productosOficina = ProductoOficina::with(['producto.categoria', 'oficina.encargado', 'asignadoPor'])
            ->where('oficina_id', $oficinaSeleccionada->id)
            ->where('estado', 'activa')
            ->orderBy('fecha_asignacion', 'desc')
            ->get();

        $stats = [
            'total_productos' => $productosOficina->count(),
            'total_funcionarios' => $usuariosOficina->count(),
            'total_categorias' => $productosOficina->pluck('producto.categoria_id')->unique()->count(),
            'valor_total' => $productosOficina->sum(function ($asignacion) {
                return ($asignacion->producto->precio_compra ?? 0) * $asignacion->cantidad_asignada;
            }),
        ];

        return compact('productosOficina', 'oficinaSeleccionada', 'oficinasEncargadas', 'usuariosOficina', 'stats');
    }
}
