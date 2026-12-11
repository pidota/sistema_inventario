<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSolicitudAdquisicionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->hasRole('funcionario') || $user->hasRole('director'));
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'descripcion_producto' => ['required', 'string', 'max:255'],
            'cantidad' => ['required', 'integer', 'min:1', 'max:99999'],
            'unidad_medida' => ['nullable', 'string', 'max:50'],
            'destino_compra' => ['required', 'string', Rule::in(['caja_chica', 'adquisiciones'])],
            'justificacion' => ['required', 'string', 'max:2000'],
            'foto_producto' => ['nullable', 'image', 'max:5120', 'mimes:jpeg,jpg,png,webp,gif'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'foto_producto' => 'foto del producto',
            'destino_compra' => 'destino de la compra',
        ];
    }
}
