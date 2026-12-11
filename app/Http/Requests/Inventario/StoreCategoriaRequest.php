<?php

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('vida_util_meses') && $this->input('vida_util_meses') === '') {
            $this->merge(['vida_util_meses' => null]);
        }

        $this->merge([
            'es_inventariable' => $this->boolean('es_inventariable', true),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:255|unique:categorias,nombre',
            'descripcion' => 'nullable|string',
            'es_inventariable' => 'required|boolean',
            'vida_util_meses' => 'nullable|integer|min:0|max:1200',
            'return' => 'nullable|string|max:512',
        ];
    }

    public function messages(): array
    {
        return [
            'vida_util_meses.max' => 'La vida útil no puede superar 1200 meses (100 años).',
        ];
    }
}
