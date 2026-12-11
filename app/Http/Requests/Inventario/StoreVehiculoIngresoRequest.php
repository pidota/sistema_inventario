<?php

namespace App\Http\Requests\Inventario;

use App\Models\Categoria;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreVehiculoIngresoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('patente')) {
            $this->merge([
                'patente' => strtoupper(trim((string) $this->input('patente'))),
            ]);
        }
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $anioActual = (int) now()->format('Y') + 1;

        return [
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'marca' => ['required', 'string', 'max:50'],
            'modelo' => ['nullable', 'string', 'max:100'],
            'tipo_vehiculo' => ['required', 'string', 'max:60'],
            'anio_fabricacion' => ['required', 'integer', 'min:1950', 'max:'.$anioActual],
            'patente' => ['required', 'string', 'max:20', 'unique:productos,patente'],
            'numero_motor' => ['required', 'string', 'max:100'],
            'numero_chasis' => ['required', 'string', 'max:100'],
            'tipo_combustible' => ['required', 'in:bencina,diesel,electrico,hibrido,gas,otro'],
            'precio_compra' => ['nullable', 'numeric', 'min:0'],
            'fecha_adquisicion' => ['nullable', 'date'],
            'orden_compra_id' => ['nullable', 'exists:ordenes_compra,id'],
            'observaciones_individual' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->filled('categoria_id')) {
                return;
            }

            $categoria = Categoria::query()->find($this->input('categoria_id'));
            if ($categoria !== null && ! $categoria->es_inventariable) {
                $validator->errors()->add(
                    'categoria_id',
                    "La categoría {$categoria->nombre} está marcada como no inventariable y no puede usarse en Alta de Inventario (Art. 10)."
                );
            }
        });
    }
}

