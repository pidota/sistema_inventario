<?php

declare(strict_types=1);

namespace App\Http\Requests\Inventario;

use Illuminate\Foundation\Http\FormRequest;

class ReporteInventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('encargado_inventario') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tipo' => ['nullable', 'in:tangible,intangible'],
            'identificador' => ['nullable', 'string', 'max:100'],
            'categoria_id' => ['nullable', 'integer', 'min:0'],
            'buscar' => ['nullable', 'string', 'max:150'],
            'departamento_id' => ['nullable', 'integer', 'exists:departamentos,id'],
            'oficina_id' => ['nullable', 'integer', 'exists:oficinas,id'],
            'fecha_ingreso_desde' => ['nullable', 'date'],
            'fecha_ingreso_hasta' => ['nullable', 'date', 'after_or_equal:fecha_ingreso_desde'],
            'folio_factura' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', 'string', 'max:50'],
            'tab' => ['nullable', 'in:consulta,graficos'],
        ];
    }

    public function tieneFiltroProducto(): bool
    {
        $datos = $this->validated();

        return filled($datos['identificador'] ?? null)
            || filled($datos['categoria_id'] ?? null)
            || filled($datos['buscar'] ?? null);
    }
}
