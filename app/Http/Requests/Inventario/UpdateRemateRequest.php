<?php

declare(strict_types=1);

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRemateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'fecha_remate' => ['required', 'date'],
            'lugar_remate' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'empresa_adjudicataria' => ['nullable', 'string', 'max:255'],
            'rut_adjudicatario' => ['nullable', 'string', 'max:20'],
            'observaciones' => ['nullable', 'string'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.id' => ['required', 'integer', 'exists:productos,id'],
            'productos.*.cantidad' => ['required', 'integer', 'min:1'],
            'productos.*.observaciones' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'fecha_remate' => 'fecha del remate',
            'lugar_remate' => 'lugar del remate',
            'empresa_adjudicataria' => 'empresa adjudicataria',
            'rut_adjudicatario' => 'RUT adjudicatario',
            'productos' => 'productos',
        ];
    }
}
