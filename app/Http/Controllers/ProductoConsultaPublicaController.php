<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\ProductoOficina;

class ProductoConsultaPublicaController extends Controller
{
    /**
     * Ficha pública del bien (cartola). La URL debe ir firmada (middleware signed);
     * el QR imprimible codifica esa URL completa — no se almacenan códigos QR en BD.
     */
    public function show(Producto $producto)
    {
        return $this->mostrarFichaPublica($producto);
    }

    /**
     * Ficha pública con URL corta /p/{id}/{firma}.
     */
    public function showCorto(Producto $producto, string $firma)
    {
        if (! Producto::validarFirmaQrPublica((int) $producto->id, $firma)) {
            return response()
                ->view('qr.producto-no-encontrado', [], 404);
        }

        return $this->mostrarFichaPublica($producto);
    }

    private function mostrarFichaPublica(Producto $producto)
    {
        $producto->load([
            'categoria',
            'ordenCompra',
            'departamento',
            'oficina.departamento',
        ]);

        // Custodia en oficina (activa o en revisión); el producto.estado no siempre se actualiza al asignar.
        $asignacionActiva = ProductoOficina::query()
            ->where('producto_id', $producto->id)
            ->whereIn('estado', ['activa', 'para_revision'])
            ->with(['oficina.departamento'])
            ->get()
            ->sortBy(fn (ProductoOficina $po): int => $po->estado === 'activa' ? 0 : 1)
            ->first();

        return view('qr.producto-publico', compact('producto', 'asignacionActiva'));
    }
}
