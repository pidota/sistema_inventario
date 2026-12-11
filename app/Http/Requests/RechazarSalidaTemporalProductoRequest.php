<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RechazarSalidaTemporalProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->hasRole('encargado_inventario');
    }

    public function rules(): array
    {
        return [
            'observacion_rechazo' => ['required', 'string', 'max:1000'],
        ];
    }
}
