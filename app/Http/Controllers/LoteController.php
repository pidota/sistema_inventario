<?php

namespace App\Http\Controllers;

use App\Http\Requests\Inventario\StoreLoteRequest;
use App\Http\Requests\Inventario\UpdateLoteRequest;
use App\Models\Lote;
use App\Models\OrdenCompra;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoteController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route('inventario.productos.lotes', $request->query());
    }

    public function create(): View
    {
        return view('inventario.lotes.create', [
            'ordenes_compra' => OrdenCompra::with('proveedor')->orderByDesc('fecha_orden')->limit(300)->get(),
            'ordenes_compra_detalle' => $this->mapaOrdenesCompraDetalle(),
        ]);
    }

    public function store(StoreLoteRequest $request): RedirectResponse
    {
        $data = $this->aplicarDatosDesdeOrden($request->validated());
        $data['cantidad_total'] = 0;
        $data['cantidad_disponible'] = 0;
        $data['cantidad_asignada'] = 0;
        $data['cantidad_donada'] = 0;
        $data['cantidad_dada_de_baja'] = 0;
        $data['valor_total'] = 0;

        Lote::query()->create($data);

        return redirect()
            ->route('inventario.productos.lotes')
            ->with('success', 'Lote de recepción creado. Ya puedes usarlo en el alta de inventario.');
    }

    public function edit(Lote $lote): View
    {
        return view('inventario.lotes.edit', [
            'lote' => $lote,
            'ordenes_compra' => OrdenCompra::with('proveedor')->orderByDesc('fecha_orden')->limit(300)->get(),
            'ordenes_compra_detalle' => $this->mapaOrdenesCompraDetalle(),
        ]);
    }

    public function update(UpdateLoteRequest $request, Lote $lote): RedirectResponse
    {
        $lote->update($this->aplicarDatosDesdeOrden($request->validated()));

        return redirect()
            ->route('inventario.productos.lotes')
            ->with('success', 'Lote actualizado.');
    }

    public function destroy(Lote $lote): RedirectResponse
    {
        if ($lote->productos()->exists()) {
            return redirect()
                ->back()
                ->with('error', 'No se puede eliminar: hay productos vinculados a este lote.');
        }

        $lote->delete();

        return redirect()
            ->route('inventario.productos.lotes')
            ->with('success', 'Lote eliminado.');
    }

    /**
     * Proveedor y fecha de compra desde la orden (si hay OC). Fecha recepción no se usa en el formulario.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function aplicarDatosDesdeOrden(array $data): array
    {
        $data['proveedor_id'] = null;

        if (! empty($data['orden_compra_id'])) {
            $orden = OrdenCompra::query()->find((int) $data['orden_compra_id']);
            if ($orden !== null) {
                $data['proveedor_id'] = $orden->proveedor_id;
                if ($orden->fecha_orden !== null) {
                    $data['fecha_compra'] = $orden->fecha_orden->format('Y-m-d');
                }
            }
        }

        $data['fecha_recepcion'] = null;

        return $data;
    }

    /**
     * Datos para mostrar en el formulario al elegir una orden (JSON por id).
     *
     * @return array<string, array<string, mixed>>
     */
    private function mapaOrdenesCompraDetalle(): array
    {
        return OrdenCompra::query()
            ->with('proveedor')
            ->orderByDesc('fecha_orden')
            ->limit(300)
            ->get()
            ->mapWithKeys(function (OrdenCompra $oc): array {
                return [
                    (string) $oc->id => [
                        'numero_orden' => $oc->numero_orden,
                        'fecha_orden' => $oc->fecha_orden?->format('Y-m-d'),
                        'fecha_orden_fmt' => $oc->fecha_orden?->format('d/m/Y'),
                        'proveedor' => $oc->proveedor?->razon_social ?? '—',
                        'fuente_financiamiento' => $oc->fuente_financiamiento !== null && $oc->fuente_financiamiento !== ''
                            ? (string) $oc->fuente_financiamiento
                            : null,
                        'tiene_factura' => $oc->documento_factura !== null && $oc->documento_factura !== '',
                    ],
                ];
            })
            ->all();
    }
}
