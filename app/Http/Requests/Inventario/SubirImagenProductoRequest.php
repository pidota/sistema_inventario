<?php

declare(strict_types=1);

namespace App\Http\Requests\Inventario;

use App\Models\Producto;
use Illuminate\Foundation\Http\FormRequest;

class SubirImagenProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Producto $producto */
        $producto = $this->route('producto');

        return $this->user()?->can('subirImagen', $producto) ?? false;
    }

    public function rules(): array
    {
        $maxKb = (int) config('producto_imagen.max_kb', 10240);

        return [
            'imagen' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:'.$maxKb],
        ];
    }

    public function messages(): array
    {
        return [
            'imagen.required' => 'Debes seleccionar una imagen.',
            'imagen.image' => 'El archivo debe ser una imagen válida.',
            'imagen.mimes' => 'Formatos permitidos: JPG, PNG o WebP.',
            'imagen.max' => 'La imagen es demasiado pesada.',
        ];
    }
}
