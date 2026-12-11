<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Producto;
use App\Models\Remate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventarioRemateService
{
    public function __construct(
        private readonly LoteSyncService $loteSyncService
    ) {}

    public function listarRemates(): LengthAwarePaginator
    {
        return Remate::with(['usuario', 'productos'])
            ->orderByDesc('created_at')
            ->paginate(20);
    }

    /**
     * Productos dados de baja con decreto de baja, excluyendo los ya en remates activos.
     *
     * @return Collection<int, array{
     *   codigo: string,
     *   nombre: string,
     *   categoria: mixed,
     *   cantidad_disponible: int,
     *   productos_ids: array<int, int>,
     *   decreto_numero: string|null,
     *   decreto_fecha: string|null
     * }>
     */
    public function productosDisponiblesParaCrear(): Collection
    {
        $idsEnRemateActivo = DB::table('productos_remate')
            ->join('remates', 'remates.id', '=', 'productos_remate.remate_id')
            ->whereIn('remates.estado', ['pendiente', 'finalizado'])
            ->pluck('productos_remate.producto_id');

        $productosRaw = Producto::query()
            ->where('tipo', 'tangible')
            ->where('estado', 'dado_de_baja')
            ->whereExists(function ($exists) {
                $exists->selectRaw('1')
                    ->from('decreto_producto')
                    ->join('decretos', 'decretos.id', '=', 'decreto_producto.decreto_id')
                    ->whereColumn('decreto_producto.producto_id', 'productos.id')
                    ->where('decretos.tipo', 'baja');
            })
            ->when($idsEnRemateActivo->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $idsEnRemateActivo))
            ->with([
                'categoria',
                'decretos' => fn ($q) => $q->where('tipo', 'baja')->orderByDesc('fecha_decreto'),
            ])
            ->orderBy('nombre')
            ->get();

        $productosAgrupados = [];
        foreach ($productosRaw as $producto) {
            $decretoBaja = $producto->decretos->first();
            $codigo = $producto->codigo_barras ?: 'PROD_'.$producto->id;
            $claveGrupo = $codigo.'|'.($decretoBaja?->id ?? 0);

            if (! isset($productosAgrupados[$claveGrupo])) {
                $productosAgrupados[$claveGrupo] = [
                    'codigo' => $codigo,
                    'nombre' => $producto->nombre,
                    'categoria' => $producto->categoria,
                    'cantidad_disponible' => 0,
                    'productos_ids' => [],
                    'decreto_numero' => $decretoBaja?->numero_decreto,
                    'decreto_fecha' => $decretoBaja?->fecha_decreto?->format('d/m/Y'),
                ];
            }

            $productosAgrupados[$claveGrupo]['cantidad_disponible']++;
            $productosAgrupados[$claveGrupo]['productos_ids'][] = $producto->id;
        }

        return collect(array_values($productosAgrupados))->sortBy('nombre')->values();
    }

    public function crearRemate(array $data): Remate
    {
        $this->validarProductosElegibles(collect($data['productos'])->pluck('id')->all());

        return DB::transaction(function () use ($data) {
            $remate = Remate::create([
                'numero_remate' => Remate::generarNumeroRemate(),
                'fecha_remate' => $data['fecha_remate'],
                'lugar_remate' => $data['lugar_remate'] ?? null,
                'descripcion' => $data['descripcion'] ?? null,
                'empresa_adjudicataria' => $data['empresa_adjudicataria'] ?? null,
                'rut_adjudicatario' => $data['rut_adjudicatario'] ?? null,
                'estado' => 'pendiente',
                'observaciones' => $data['observaciones'] ?? null,
                'usuario_id' => Auth::id(),
            ]);

            foreach ($data['productos'] as $productoData) {
                $remate->productos()->attach($productoData['id'], [
                    'cantidad' => $productoData['cantidad'],
                    'observaciones' => $productoData['observaciones'] ?? null,
                ]);
            }

            return $remate;
        });
    }

    public function actualizarRemate(Remate $remate, array $data): void
    {
        if ($remate->estado !== 'pendiente') {
            throw new \RuntimeException('Solo se pueden editar remates pendientes.');
        }

        $this->validarProductosElegibles(
            collect($data['productos'])->pluck('id')->all(),
            $remate->id
        );

        DB::transaction(function () use ($remate, $data): void {
            $remate->update([
                'fecha_remate' => $data['fecha_remate'],
                'lugar_remate' => $data['lugar_remate'] ?? null,
                'descripcion' => $data['descripcion'] ?? null,
                'empresa_adjudicataria' => $data['empresa_adjudicataria'] ?? null,
                'rut_adjudicatario' => $data['rut_adjudicatario'] ?? null,
                'observaciones' => $data['observaciones'] ?? null,
            ]);

            $remate->productos()->detach();
            foreach ($data['productos'] as $productoData) {
                $remate->productos()->attach($productoData['id'], [
                    'cantidad' => $productoData['cantidad'],
                    'observaciones' => $productoData['observaciones'] ?? null,
                ]);
            }
        });
    }

    public function eliminarRemate(Remate $remate): void
    {
        if ($remate->estado === 'finalizado') {
            throw new \RuntimeException('No se pueden eliminar remates ya finalizados.');
        }
        $remate->delete();
    }

    public function marcarFinalizado(Remate $remate): void
    {
        if ($remate->estado !== 'pendiente') {
            throw new \RuntimeException('Este remate ya fue procesado.');
        }

        DB::transaction(function () use ($remate): void {
            $remate->update([
                'estado' => 'finalizado',
                'usuario_finaliza_id' => Auth::id(),
                'fecha_finalizacion' => now(),
            ]);

            foreach ($remate->productos as $producto) {
                $producto->update([
                    'estado' => 'rematado',
                    'observaciones' => trim(($producto->observaciones ?? '')."\nRematado en {$remate->numero_remate} el ".$remate->fecha_finalizacion->format('d/m/Y H:i')),
                ]);
                $this->loteSyncService->sincronizarDesdeProducto($producto);
            }
        });
    }

    /**
     * @param  array<int, int>  $productoIds
     */
    private function validarProductosElegibles(array $productoIds, ?int $remateIdExcluir = null): void
    {
        if ($productoIds === []) {
            throw new \RuntimeException('Debe seleccionar al menos un producto.');
        }

        $idsEnRemateActivo = DB::table('productos_remate')
            ->join('remates', 'remates.id', '=', 'productos_remate.remate_id')
            ->whereIn('remates.estado', ['pendiente', 'finalizado'])
            ->when($remateIdExcluir !== null, fn ($q) => $q->where('remates.id', '!=', $remateIdExcluir))
            ->pluck('productos_remate.producto_id');

        $elegibles = Producto::query()
            ->whereIn('id', $productoIds)
            ->where('tipo', 'tangible')
            ->where('estado', 'dado_de_baja')
            ->whereExists(function ($exists) {
                $exists->selectRaw('1')
                    ->from('decreto_producto')
                    ->join('decretos', 'decretos.id', '=', 'decreto_producto.decreto_id')
                    ->whereColumn('decreto_producto.producto_id', 'productos.id')
                    ->where('decretos.tipo', 'baja');
            })
            ->when($idsEnRemateActivo->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $idsEnRemateActivo))
            ->pluck('id');

        if ($elegibles->count() !== count(array_unique($productoIds))) {
            throw new \RuntimeException('Uno o más productos no están dados de baja con decreto o ya pertenecen a otro remate.');
        }
    }
}
