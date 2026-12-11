<?php

declare(strict_types=1);

namespace App\Http\Requests\Inventario;

use App\Models\SolicitudAdquisicion;
use App\Support\DestinoCompraSolicitud;
use Illuminate\Validation\Validator;

final class StoreOrdenCompraPortalRequest extends StoreOrdenCompraRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'tipo_vinculo_solicitud' => ['required', 'in:sin_solicitud,con_solicitud'],
            'solicitud_ids' => ['exclude_unless:tipo_vinculo_solicitud,con_solicitud', 'required', 'array', 'min:1'],
            'solicitud_ids.*' => ['integer', 'distinct', 'exists:solicitudes_adquisicion,id'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'tipo_vinculo_solicitud' => 'tipo de compra',
            'solicitud_ids' => 'solicitudes de producto',
            'solicitud_ids.*' => 'solicitud de producto',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('tipo_vinculo_solicitud') !== 'con_solicitud') {
                return;
            }

            $ids = array_values(array_unique(array_map('intval', (array) $this->input('solicitud_ids', []))));
            if ($ids === []) {
                return;
            }

            $destino = DestinoCompraSolicitud::desdeRuta($this->route()?->getName());
            $validas = SolicitudAdquisicion::query()
                ->whereIn('id', $ids)
                ->where('estado', 'en_adquisiciones')
                ->where('destino_compra', $destino)
                ->whereNull('orden_compra_id')
                ->pluck('id')
                ->all();

            if (count($validas) !== count($ids)) {
                $validator->errors()->add(
                    'solicitud_ids',
                    'Algunas solicitudes no están disponibles (ya tienen orden, no son de esta bandeja o ya no están pendientes).',
                );
            }
        });
    }

    /**
     * @return list<int>
     */
    public function solicitudIds(): array
    {
        if ($this->input('tipo_vinculo_solicitud') !== 'con_solicitud') {
            return [];
        }

        return array_values(array_unique(array_map('intval', (array) $this->input('solicitud_ids', []))));
    }
}
