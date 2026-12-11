<?php

declare(strict_types=1);

namespace App\Http\Requests\Inventario;

use App\Models\Decreto;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UpdateDecretoIdentificacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        foreach (['numero_decreto', 'fecha_decreto'] as $key) {
            if ($this->has($key) && $this->input($key) === '') {
                $this->merge([$key => null]);
            }
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Decreto $decreto */
        $decreto = $this->route('decreto');

        return [
            'numero_decreto' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('decretos', 'numero_decreto')
                    ->where(fn ($query) => $query->where('tipo', $decreto->tipo))
                    ->ignore($decreto->id),
            ],
            'fecha_decreto' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'numero_decreto' => 'número de decreto',
            'fecha_decreto' => 'fecha del decreto',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var Decreto $decreto */
            $decreto = $this->route('decreto');

            if (filled($decreto->numero_decreto) && $decreto->fecha_decreto !== null) {
                $validator->errors()->add(
                    'numero_decreto',
                    'Este decreto ya tiene número y fecha registrados; no se pueden modificar desde el historial.'
                );
            }
        });
    }

    protected function failedValidation(Validator $validator): void
    {
        /** @var Decreto $decreto */
        $decreto = $this->route('decreto');

        throw (new ValidationException($validator))
            ->errorBag('decreto_'.$decreto->id)
            ->redirectTo($this->getRedirectUrl());
    }
}
