<?php

namespace App\Http\Requests\Inventario;

use App\Models\Producto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreDecretoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $raw = $this->input('filas_bienes');
        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $this->merge(['filas_bienes' => is_array($decoded) ? $decoded : []]);
        } elseif (! is_array($raw)) {
            $this->merge(['filas_bienes' => []]);
        }

        foreach (['numero_decreto', 'fecha_decreto'] as $key) {
            if ($this->has($key) && $this->input($key) === '') {
                $this->merge([$key => null]);
            }
        }
    }

    /**
     * @return array<string, array<int, string|\Illuminate\Validation\Rules\Unique>>
     */
    public function rules(): array
    {
        return [
            'tipo' => ['required', 'in:alta,baja,otro'],
            'numero_decreto' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('decretos', 'numero_decreto')->where(function ($query) {
                    return $query->where('tipo', $this->input('tipo'));
                }),
            ],
            'fecha_decreto' => ['nullable', 'date'],
            'considerando' => ['required', 'string', 'min:3'],
            'vistos' => ['required', 'string', 'min:3'],
            'decreto' => ['required', 'string', 'min:3'],
            'filas_bienes' => ['present', 'array'],
            'filas_bienes.*.producto_id' => ['nullable', 'integer', 'exists:productos,id'],
            'filas_bienes.*.bienes' => ['required', 'string', 'max:2000'],
            'filas_bienes.*.estado' => ['required', 'string', 'max:255'],
            'filas_bienes.*.cantidad' => ['required', 'string', 'max:50'],
            'filas_bienes.*.observacion' => ['nullable', 'string', 'max:2000'],
            'pie_cierre' => ['nullable', 'string', 'max:800'],
            'pie_firma_secretaria' => ['nullable', 'string', 'max:1500'],
            'pie_firma_alcalde' => ['nullable', 'string', 'max:1500'],
            'pie_distribucion' => ['nullable', 'string', 'max:2500'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $tipo = (string) $this->input('tipo');
            if (! in_array($tipo, ['alta', 'baja', 'otro'], true)) {
                return;
            }

            /** @var array<int, mixed> $filas */
            $filas = $this->input('filas_bienes', []);
            if (! is_array($filas)) {
                $validator->errors()->add('filas_bienes', 'El detalle de bienes no es válido.');

                return;
            }

            if ($tipo === 'otro') {
                return;
            }

            if ($filas === []) {
                $validator->errors()->add('filas_bienes', 'Añade al menos una fila en el detalle de bienes.');

                return;
            }

            $idsConProducto = collect($filas)
                ->pluck('producto_id')
                ->filter(fn ($id): bool => $id !== null && $id !== '')
                ->map(fn ($id): int => (int) $id)
                ->unique()
                ->values();

            if ($idsConProducto->isEmpty()) {
                $validator->errors()->add(
                    'filas_bienes',
                    'En decreto de alta o baja debes incluir al menos un bien vinculado a un producto del inventario (usa «Agregar seleccionados»).'
                );

                return;
            }

            if ($tipo === 'alta') {
                $pendientes = Producto::query()
                    ->whereIn('id', $idsConProducto->all())
                    ->where('estado', 'pendiente_decreto_alta')
                    ->count();

                if ($pendientes !== $idsConProducto->count()) {
                    $validator->errors()->add(
                        'filas_bienes',
                        'Solo se pueden vincular productos en estado pendiente de decreto de alta.'
                    );
                }

                return;
            }

            $validosBaja = Producto::query()
                ->whereIn('id', $idsConProducto->all())
                ->where('estado', 'pendiente_decreto_baja')
                ->count();

            if ($validosBaja !== $idsConProducto->count()) {
                $validator->errors()->add(
                    'filas_bienes',
                    'En decreto de baja solo se pueden vincular productos en estado pendiente decreto de baja (baja en inventario sin decreto aún).'
                );
            }
        });
    }
}
