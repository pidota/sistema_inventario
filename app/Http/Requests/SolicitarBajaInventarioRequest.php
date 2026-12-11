<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SolicitarBajaInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->hasRole('encargado_inventario');
    }

    protected function prepareForValidation(): void
    {
        $oficinaId = $this->input('oficina_id');
        if ($oficinaId === '' || $oficinaId === null) {
            $this->merge(['oficina_id' => null]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'producto_id' => 'required|integer|exists:productos,id',
            'oficina_id' => 'nullable|integer|exists:oficinas,id',
            'motivo_solicitud' => 'required|string|max:500',
            'fecha_solicitud' => 'required|date|before_or_equal:today',
            'adjunto_informe' => 'nullable|file|max:5120|mimes:pdf,doc,docx,png,jpg,jpeg,xls,xlsx',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'motivo_solicitud.required' => 'Indique el motivo de la solicitud de baja.',
            'fecha_solicitud.before_or_equal' => 'La fecha de solicitud no puede ser futura.',
        ];
    }
}
