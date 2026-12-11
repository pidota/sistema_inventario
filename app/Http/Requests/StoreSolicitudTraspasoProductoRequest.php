<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Oficina;
use Illuminate\Foundation\Http\FormRequest;

class StoreSolicitudTraspasoProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if ($user === null) {
            return false;
        }

        if (Oficina::query()->where('id_encargado', $user->id)->exists()) {
            return true;
        }

        return $user->oficina_id !== null;
    }

    /**
     * @return array<string, array<int, string|\Illuminate\Contracts\Validation\Rule>>
     */
    public function rules(): array
    {
        return [
            'producto_oficina_id' => ['required', 'integer', 'exists:productos_oficina,id'],
            'oficina_destino_id' => ['required', 'integer', 'exists:oficinas,id'],
            'motivo' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
