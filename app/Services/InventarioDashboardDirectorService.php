<?php

namespace App\Services;

use App\Models\Oficina;
use App\Models\ProductoOficina;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InventarioDashboardDirectorService
{
    /**
     * @return array{
     *   asignacionesDepartamento:int,
     *   usuariosDepartamento:int,
     *   valorInventarioDepartamento:float,
     *   productosRecientes:\Illuminate\Support\Collection,
     *   oficinasEnDepartamento:int,
     *   esEncargadoOficina:bool,
     *   productosOficina:int,
     *   productosVencidos:\Illuminate\Support\Collection,
     *   productosPorVencer:\Illuminate\Support\Collection
     * }
     */
    public function obtenerDatos(User $usuario): array
    {
        if (! $usuario->departamento_id) {
            throw new \RuntimeException('No tienes un departamento asignado. Contacta al administrador.');
        }

        $oficinasDelDepartamento = Oficina::where('departamento_id', $usuario->departamento_id)->pluck('id');
        $usuariosDelDepartamento = User::where(function ($query) use ($usuario, $oficinasDelDepartamento): void {
            $query->where('departamento_id', $usuario->departamento_id)
                ->orWhereIn('oficina_id', $oficinasDelDepartamento);
        })->pluck('id');

        // Un director puede estar asignado como encargado en múltiples oficinas (por `oficinas.id_encargado`).
        // Si no hay oficinas en esa relación, mantenemos un fallback por `users.oficina_id` para no romper datos antiguos.
        $oficinasEncargadasIds = Oficina::where('id_encargado', $usuario->id)->pluck('id');
        $oficinasParaDirector = $oficinasEncargadasIds->isNotEmpty()
            ? $oficinasEncargadasIds
            : ($usuario->oficina_id ? collect([$usuario->oficina_id]) : collect());

        $asignacionesDepartamento = ProductoOficina::whereIn('oficina_id', $oficinasDelDepartamento)
            ->where('estado', 'activa')
            ->count();

        $usuariosDepartamento = $usuariosDelDepartamento->count();

        $valorInventarioDepartamento = (float) ProductoOficina::query()
            ->whereIn('productos_oficina.oficina_id', $oficinasDelDepartamento)
            ->where('productos_oficina.estado', 'activa')
            ->where('productos_oficina.cantidad_asignada', '>', 0)
            ->join('productos', 'productos.id', '=', 'productos_oficina.producto_id')
            ->sum(DB::raw('COALESCE(productos.precio_compra, 0) * productos_oficina.cantidad_asignada'));

        $productosRecientes = ProductoOficina::whereIn('oficina_id', $oficinasDelDepartamento)
            ->where('estado', 'activa')
            ->with(['producto.categoria', 'oficina'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $oficinasEnDepartamento = Oficina::where('departamento_id', $usuario->departamento_id)->count();

        $esEncargadoOficina = $oficinasEncargadasIds->isNotEmpty();
        $productosOficina = $esEncargadoOficina
            ? ProductoOficina::whereIn('oficina_id', $oficinasEncargadasIds)
                ->where('estado', 'activa')
                ->count()
            : 0;

        $productosAsignadosDirector = $oficinasParaDirector->isNotEmpty()
            ? ProductoOficina::with(['producto.categoria', 'producto.loteRecepcion'])
                ->whereIn('oficina_id', $oficinasParaDirector)
                ->where('estado', 'activa')
                ->get()
            : collect();

        $productosVencidos = $productosAsignadosDirector->filter(function ($asignacion) {
            $fin = $asignacion->producto->fechaFinVidaUtilReporte();

            return $fin !== null && $fin->lt(now()->startOfDay());
        });

        $productosPorVencer = $productosAsignadosDirector->filter(function ($asignacion) {
            $fin = $asignacion->producto->fechaFinVidaUtilReporte();
            if ($fin === null) {
                return false;
            }
            $diasRestantes = (int) floor(now()->startOfDay()->diffInDays($fin, false));

            return $diasRestantes >= 0 && $diasRestantes <= 30;
        });

        return compact(
            'asignacionesDepartamento',
            'usuariosDepartamento',
            'valorInventarioDepartamento',
            'productosRecientes',
            'oficinasEnDepartamento',
            'esEncargadoOficina',
            'productosOficina',
            'productosVencidos',
            'productosPorVencer'
        );
    }
}
