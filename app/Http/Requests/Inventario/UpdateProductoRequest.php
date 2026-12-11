<?php

namespace App\Http\Requests\Inventario;

use App\Models\Categoria;
use App\Models\Producto;
use App\Support\ModalidadIngresoProducto;
use App\Support\ProductoEstado;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('folio') && is_string($this->input('folio'))) {
            $this->merge(['folio' => trim($this->input('folio')) ?: null]);
        }

        if ($this->has('eliminar_imagen')) {
            $this->merge(['eliminar_imagen' => $this->boolean('eliminar_imagen')]);
        }

        /** @var Producto|null $producto */
        $producto = $this->route('producto');
        if ($producto instanceof Producto && ModalidadIngresoProducto::esPatrimonioHistorico($producto->origen_ingreso)) {
            $this->merge(['folio' => null]);
        }

        foreach (['categoria_id', 'departamento_id', 'oficina_id', 'estado_fisico'] as $key) {
            if ($this->has($key) && $this->input($key) === '') {
                $this->merge([$key => null]);
            }
        }

        $tipo = $this->input('tipo', 'tangible');
        $this->merge([
            'es_hechizo' => $tipo === 'tangible' ? $this->boolean('es_hechizo') : false,
        ]);

        if ($this->has('codigo_barras') && is_string($this->input('codigo_barras'))) {
            $this->merge(['codigo_barras' => trim($this->input('codigo_barras'))]);
        }

        if ($this->has('nro_licencia') && is_string($this->input('nro_licencia'))) {
            $this->merge(['nro_licencia' => trim($this->input('nro_licencia'))]);
        }

        /** @var Producto|null $producto */
        $producto = $this->route('producto');
        if ($this->has('es_fungible')) {
            $this->merge(['es_fungible' => $this->boolean('es_fungible')]);
        } elseif ($producto instanceof Producto) {
            $this->merge(['es_fungible' => (bool) $producto->es_fungible]);
        }
    }

    public function rules(): array
    {
        /** @var Producto $producto */
        $producto = $this->route('producto');

        return [
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'nullable|exists:categorias,id',
            'es_fungible' => 'nullable|boolean',
            'es_hechizo' => 'nullable|boolean',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'oficina_id' => 'nullable|exists:oficinas,id',
            'cantidad_agregada' => 'required|integer|min:0',
            'stock_minimo' => 'nullable|integer|min:0',
            'unidad_medida' => 'required|string|max:20',
            'precio_compra' => 'nullable|numeric|min:0',
            'estado' => $this->reglaEstadoProducto($producto),
            'estado_fisico' => 'nullable|in:bueno,regular,malo',
            'fecha_vencimiento' => 'nullable|date',
            'fecha_adquisicion' => 'nullable|date',
            'fecha_vencimiento_licencia' => 'nullable|date',
            'marca' => 'nullable|string|max:50',
            'folio' => 'nullable|string|max:50',
            'lote' => 'nullable|string|max:100',
            'numero_serie' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('productos', 'numero_serie')->ignore($producto->id)->whereNotNull('numero_serie'),
            ],
            'ubicacion_fisica' => 'nullable|string|max:100',
            'observaciones_individual' => 'nullable|string',
            'tipo' => 'required|in:tangible,intangible',
            'codigo_barras' => 'nullable|string|max:100',
            'nro_licencia' => 'nullable|string|max:100',
            'tipo_licencia' => 'nullable|in:named_user,concurrente,dispositivo',
            'usuarios_permitidos' => 'nullable|integer|min:1|max:1000',
            'usuarios_asignados' => 'nullable|integer|min:0|max:1000',
            'imagen' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:'.(int) config('producto_imagen.max_kb', 10240),
            'eliminar_imagen' => 'nullable|boolean',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $tipo = $this->input('tipo');

            /** @var Producto $producto */
            $producto = $this->route('producto');
            if ($this->input('estado') === 'reingresado' && $producto->estado !== 'reingresado') {
                $validator->errors()->add(
                    'estado',
                    'El estado Reingresado solo se obtiene al extender la vida útil vencida en Vida útil.'
                );
            }

            if ($this->input('estado') === 'disponible' && $producto->tieneCustodiaOperativaActiva()) {
                $validator->errors()->add(
                    'estado',
                    'No puede marcar como Disponible una unidad con asignación activa en oficina. Use Asignado o elimine la asignación primero.'
                );
            }

            if ($this->filled('categoria_id')) {
                $categoria = Categoria::query()->find($this->input('categoria_id'));
                if ($categoria !== null && ! $categoria->es_inventariable && ! $this->boolean('es_fungible')) {
                    $validator->errors()->add(
                        'categoria_id',
                        "La categoría {$categoria->nombre} está marcada como no inventariable. Marque el bien como fungible (consumo) o elija otra categoría."
                    );
                }
            }

            if ($tipo === 'intangible') {
                if (! $this->filled('nro_licencia')) {
                    $validator->errors()->add('nro_licencia', 'Indique el número de licencia.');
                }
                if (! $this->filled('tipo_licencia')) {
                    $validator->errors()->add('tipo_licencia', 'Seleccione el tipo de licencia.');
                }
                if ($this->input('tipo_licencia') === 'concurrente') {
                    $perm = (int) $this->input('usuarios_permitidos', 0);
                    $asignados = (int) $this->input('usuarios_asignados', 0);
                    if ($perm < 1) {
                        $validator->errors()->add('usuarios_permitidos', 'Para licencia concurrente indique usuarios permitidos (mínimo 1).');
                    }
                    if ($asignados > $perm) {
                        $validator->errors()->add('usuarios_asignados', 'Los usuarios asignados no pueden superar los usuarios permitidos.');
                    }
                }
            }
        });
    }

    private function reglaEstadoProducto(Producto $producto): string
    {
        $permitidos = ProductoEstado::valoresEditablesManualmente();
        if ($producto->estado === 'reingresado') {
            $permitidos[] = 'reingresado';
        }

        return 'required|in:'.implode(',', array_unique($permitidos));
    }
}
