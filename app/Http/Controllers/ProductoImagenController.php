<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Inventario\SubirImagenProductoRequest;
use App\Models\Producto;
use App\Services\ProductoImagenService;
use Illuminate\Http\JsonResponse;

class ProductoImagenController extends Controller
{
    public function store(
        SubirImagenProductoRequest $request,
        Producto $producto,
        ProductoImagenService $productoImagenService,
    ): JsonResponse {
        try {
            $producto = $productoImagenService->guardar($producto, $request->file('imagen'));
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'message' => 'Imagen guardada correctamente.',
            'imagen_url' => $producto->imagenUrl(),
            'tiene_imagen' => $producto->tieneImagen(),
        ]);
    }
}
