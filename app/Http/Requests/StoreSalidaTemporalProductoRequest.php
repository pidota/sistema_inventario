<?php

namespace App\Http\Requests;

use App\Models\Oficina;
use Illuminate\Foundation\Http\FormRequest;

class StoreSalidaTemporalProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if ($user === null) {
            return false;
        }

        return Oficina::query()->where('id_encargado', $user->id)->exists();
    }

    public function rules(): array
    {
        return [
            'producto_oficina_id' => ['required', 'integer', 'exists:productos_oficina,id'],
            'lugar_destino' => ['required', 'string', 'max:255'],
            'fecha_salida_desde' => ['required', 'date'],
            'fecha_salida_hasta' => ['required', 'date', 'after_or_equal:fecha_salida_desde'],
            'motivo' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
