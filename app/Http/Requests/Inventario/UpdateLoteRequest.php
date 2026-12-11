<?php

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $lote = $this->route('lote');

        return [
            'codigo' => [
                'required',
                'string',
                'max:100',
                Rule::unique('lotes', 'codigo')->ignore($lote->id),
            ],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'orden_compra_id' => [
                'nullable',
                'integer',
                'exists:ordenes_compra,id',
                Rule::unique('lotes', 'orden_compra_id')
                    ->ignore($lote->id)
                    ->whereNotNull('orden_compra_id'),
            ],
            'fecha_compra' => ['nullable', 'date'],
            'notas' => ['nullable', 'string'],
        ];
    }
}
