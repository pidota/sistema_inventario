<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AprobarSolicitudTraspasoEncargadoOrigenRequest extends FormRequest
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
            'comentario_revision_encargado' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
