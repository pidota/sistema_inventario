<?php

namespace App\Services;

use App\Models\Donacion;
use App\Models\Producto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventarioDonacionService
{
    public function __construct(
        private readonly LoteSyncService $loteSyncService
    ) {}

    public function listarDonaciones(): LengthAwarePaginator
    {
        return Donacion::with(['usuario', 'productos'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
    }

    /**
     * Productos dados de baja con decreto de baja, excluyendo los ya en donaciones o remates activos.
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
    public function productosDisponiblesParaCrear(?int $donacionIdExcluir = null): Collection
    {
        $idsOcupados = $this->idsProductosEnDonacionesORematesActivos($donacionIdExcluir);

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
            ->when($idsOcupados->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $idsOcupados))
            ->with([
                'categoria',
                'decretos' => fn ($q) => $q->where('tipo', 'baja')->orderByDesc('fecha_decreto'),
            ])
            ->orderBy('nombre')
            ->get();

        return $this->agruparProductosConDecreto($productosRaw);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function productosDisponiblesParaEditar(Donacion $donacion): Collection
    {
        return $this->productosDisponiblesParaCrear($donacion->id);
    }

    public function crearDonacion(array $data): Donacion
    {
        $this->validarProductosElegibles(collect($data['productos'])->pluck('id')->all());

        return DB::transaction(function () use ($data) {
            $donacion = Donacion::create([
                'numero_donacion' => Donacion::generarNumeroDonacion(),
                'institucion_destino' => $data['institucion_destino'],
                'rut_institucion' => $data['rut_institucion'] ?? null,
                'contacto_nombre' => $data['contacto_nombre'] ?? null,
                'contacto_telefono' => $data['contacto_telefono'] ?? null,
                'contacto_email' => $data['contacto_email'] ?? null,
                'motivo_donacion' => $data['motivo_donacion'] ?? null,
                'fecha_donacion' => $data['fecha_donacion'],
                'estado' => 'pendiente',
                'observaciones' => $data['observaciones'] ?? null,
                'usuario_id' => Auth::id(),
            ]);

            foreach ($data['productos'] as $productoData) {
                $donacion->productos()->attach($productoData['id'], [
                    'cantidad' => $productoData['cantidad'],
                    'observaciones' => $productoData['observaciones'] ?? null,
                ]);
            }

            return $donacion;
        });
    }

    public function actualizarDonacion(Donacion $donacion, array $data): void
    {
        if ($donacion->estado !== 'pendiente') {
            throw new \RuntimeException('Solo se pueden editar donaciones pendientes.');
        }

        $this->validarProductosElegibles(
            collect($data['productos'])->pluck('id')->all(),
            $donacion->id
        );

        DB::transaction(function () use ($donacion, $data): void {
            $donacion->update([
                'institucion_destino' => $data['institucion_destino'],
                'rut_institucion' => $data['rut_institucion'] ?? null,
                'contacto_nombre' => $data['contacto_nombre'] ?? null,
                'contacto_telefono' => $data['contacto_telefono'] ?? null,
                'contacto_email' => $data['contacto_email'] ?? null,
                'motivo_donacion' => $data['motivo_donacion'] ?? null,
                'fecha_donacion' => $data['fecha_donacion'],
                'observaciones' => $data['observaciones'] ?? null,
            ]);

            $donacion->productos()->detach();
            foreach ($data['productos'] as $productoData) {
                $donacion->productos()->attach($productoData['id'], [
                    'cantidad' => $productoData['cantidad'],
                    'observaciones' => $productoData['observaciones'] ?? null,
                ]);
            }
        });
    }

    public function eliminarDonacion(Donacion $donacion): void
    {
        if ($donacion->estado === 'entregada') {
            throw new \RuntimeException('No se pueden eliminar donaciones ya entregadas.');
        }
        $donacion->delete();
    }

    public function marcarEntregada(Donacion $donacion): void
    {
        if ($donacion->estado !== 'pendiente') {
            throw new \RuntimeException('Esta donación ya fue procesada.');
        }

        DB::transaction(function () use ($donacion): void {
            $donacion->update([
                'estado' => 'entregada',
                'usuario_entrega_id' => Auth::id(),
                'fecha_entrega' => now(),
            ]);

            foreach ($donacion->productos as $producto) {
                $producto->update([
                    'estado' => 'donado',
                    'observaciones' => ($producto->observaciones ?? '')."\nDonado a {$donacion->institucion_destino} el ".$donacion->fecha_entrega->format('d/m/Y H:i'),
                ]);
                $this->loteSyncService->sincronizarDesdeProducto($producto);
            }
        });
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Producto>  $productosRaw
     * @return Collection<int, array<string, mixed>>
     */
    private function agruparProductosConDecreto(Collection $productosRaw): Collection
    {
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

    /**
     * @return \Illuminate\Support\Collection<int, int>
     */
    private function idsProductosEnDonacionesORematesActivos(?int $donacionIdExcluir = null): \Illuminate\Support\Collection
    {
        $idsDonacion = DB::table('productos_donacion')
            ->join('donaciones', 'donaciones.id', '=', 'productos_donacion.donacion_id')
            ->whereIn('donaciones.estado', ['pendiente', 'entregada'])
            ->when($donacionIdExcluir !== null, fn ($q) => $q->where('donaciones.id', '!=', $donacionIdExcluir))
            ->pluck('productos_donacion.producto_id');

        $idsRemate = DB::table('productos_remate')
            ->join('remates', 'remates.id', '=', 'productos_remate.remate_id')
            ->whereIn('remates.estado', ['pendiente', 'finalizado'])
            ->pluck('productos_remate.producto_id');

        return $idsDonacion->merge($idsRemate)->unique()->values();
    }

    /**
     * @param  array<int, int>  $productoIds
     */
    private function validarProductosElegibles(array $productoIds, ?int $donacionIdExcluir = null): void
    {
        if ($productoIds === []) {
            throw new \RuntimeException('Debe seleccionar al menos un producto.');
        }

        $idsOcupados = $this->idsProductosEnDonacionesORematesActivos($donacionIdExcluir);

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
            ->when($idsOcupados->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $idsOcupados))
            ->pluck('id');

        if ($elegibles->count() !== count(array_unique($productoIds))) {
            throw new \RuntimeException('Uno o más productos no están dados de baja con decreto o ya pertenecen a otra donación o remate.');
        }
    }
}
