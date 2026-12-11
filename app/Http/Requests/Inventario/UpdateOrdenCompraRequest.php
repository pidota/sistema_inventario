<?php

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrdenCompraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $fuente = $this->input('fuente_financiamiento');

        $this->merge([
            'fuente_financiamiento' => $fuente === null || $fuente === '' ? null : $fuente,
            'numero_factura' => is_string($this->input('numero_factura'))
                ? trim($this->input('numero_factura'))
                : $this->input('numero_factura'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $orden = $this->route('orden');

        return [
            'numero_orden' => [
                'required',
                'string',
                'max:50',
                Rule::unique('ordenes_compra', 'numero_orden')->ignore($orden),
            ],
            'proveedor_id' => 'required|exists:proveedores,id',
            'fecha_orden' => 'required|date',
            'fuente_financiamiento' => 'nullable|numeric',
            'numero_factura' => 'nullable|string|max:50',
            'documento_factura' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ];
    }
}
