<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\SolicitudAdquisicion;
use Illuminate\Foundation\Http\FormRequest;

final class MarcarIngresadaSolicitudAdquisicionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->hasRole('encargado_inventario');
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'observaciones_inventario' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function solicitud(): SolicitudAdquisicion
    {
        /** @var SolicitudAdquisicion $solicitud */
        $solicitud = $this->route('solicitud_adquisicion');

        return $solicitud;
    }
}
