<?php

namespace App\Http\Requests\Inventario;

use App\Models\Categoria;
use App\Models\Lote;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Support\ModalidadIngresoProducto;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreProductoIngresoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('numero_serie')) {
            $raw = $this->input('numero_serie');
            $normalizado = is_string($raw) ? trim($raw) : $raw;
            $this->merge([
                'numero_serie' => ($normalizado === '' || $normalizado === null) ? null : $normalizado,
            ]);
        }

        if ($this->has('folio') && is_string($this->input('folio'))) {
            $this->merge(['folio' => trim($this->input('folio')) ?: null]);
        }

        $listaSeries = [];
        if ($this->has('series_lote') && is_array($this->input('series_lote'))) {
            foreach ($this->input('series_lote') as $item) {
                $listaSeries[] = is_string($item) ? trim($item) : trim((string) $item);
            }
        }
        $this->merge(['series_lote' => $listaSeries]);

        $this->merge([
            'es_hechizo' => $this->input('tipo') === 'tangible' ? $this->boolean('es_hechizo') : false,
        ]);

        if ($this->filled('lote_recepcion_id') && ! $this->filled('orden_compra_id')) {
            $lote = Lote::query()->find((int) $this->input('lote_recepcion_id'));
            if ($lote !== null && $lote->orden_compra_id !== null) {
                $this->merge(['orden_compra_id' => $lote->orden_compra_id]);
            }
        }

        if ($this->input('tipo') === 'tangible') {
            // Regla interna de persistencia (no es una opción de formulario): ingreso tangible siempre por flujo de recepción con unidades y series.
            $this->merge(['tipo_producto' => 'lote']);
        }

        if (ModalidadIngresoProducto::esPatrimonioHistorico($this->input('modalidad_ingreso'))) {
            if (! $this->filled('codigo_barras')) {
                $this->merge([
                    'codigo_barras' => 'LEG-'.now()->format('YmdHis').'-'.str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT),
                ]);
            }

            $this->merge([
                'lote_recepcion_id' => null,
                'orden_compra_id' => null,
                'folio' => null,
                'estado' => 'disponible',
            ]);
        } elseif ($this->boolean('asignar_a_oficina')) {
            $this->merge(['estado' => 'disponible']);
        } else {
            $this->merge(['estado' => 'pendiente_decreto_alta']);
        }
    }

    public function rules(): array
    {
        return [
            'modalidad_ingreso' => 'required|in:'.implode(',', ModalidadIngresoProducto::valores()),
            'tipo' => 'required|in:tangible,intangible',
            'tipo_producto' => 'required|in:individual,lote',
            'codigo_barras' => 'nullable|string|max:50',
            'nro_licencia' => 'required_if:tipo,intangible|nullable|string|max:100|unique:productos,nro_licencia',
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'nullable|exists:categorias,id',
            'es_fungible' => 'nullable|boolean',
            'es_hechizo' => 'nullable|boolean',
            'cantidad_agregada' => 'required|integer|min:1',
            'stock_minimo' => 'nullable|integer|min:0',
            'unidad_medida' => 'required|string|max:20',
            'precio_compra' => 'nullable|numeric|min:0',
            'precio_unitario' => 'nullable|numeric|min:0',
            'precio_total_lote' => 'nullable|numeric|min:0',
            'estado' => \App\Support\ProductoEstado::reglaValidacionManual(),
            'estado_fisico' => 'nullable|in:bueno,regular,malo',
            'fecha_adquisicion' => 'nullable|date',
            'fecha_vencimiento' => 'nullable|date',
            'fecha_vencimiento_licencia' => 'required_if:tipo,intangible|nullable|date',
            'marca' => 'nullable|string|max:50',
            'lote' => 'nullable|string|max:100',
            'numero_serie' => 'nullable|string|max:100',
            'series_lote' => 'present|array',
            'series_lote.*' => 'nullable|string|max:100',
            'tipo_licencia' => 'required_if:tipo,intangible|nullable|in:named_user,concurrente,dispositivo',
            'usuarios_permitidos' => 'required_if:tipo_licencia,concurrente|nullable|integer|min:1|max:1000',
            'usuarios_asignados' => 'nullable|integer|min:0',
            'observaciones_individual' => 'nullable|string',
            'orden_compra_id' => 'nullable|exists:ordenes_compra,id',
            'folio' => 'nullable|string|max:50',
            'lote_recepcion_id' => 'nullable|integer|exists:lotes,id',
            'from' => 'nullable|string|max:50',
            'asignar_a_oficina' => 'nullable|boolean',
            'oficina_id' => 'nullable|required_if:asignar_a_oficina,1,true|exists:oficinas,id',
            'observaciones_asignacion' => 'nullable|string|max:500',
            'imagen' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:'.(int) config('producto_imagen.max_kb', 10240),
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $request = $this;

            if ($request->tipo === 'tangible') {
                $esPatrimonio = ModalidadIngresoProducto::esPatrimonioHistorico($request->input('modalidad_ingreso'));
                $esFungible = $request->boolean('es_fungible');
                $categoria = $request->categoria_id
                    ? Categoria::query()->find($request->categoria_id)
                    : null;

                if ($categoria !== null && ! $categoria->es_inventariable && ! $esFungible) {
                    $validator->errors()->add(
                        'categoria_id',
                        "La categoría {$categoria->nombre} está marcada como no inventariable. Marque el bien como fungible (consumo) o elija otra categoría."
                    );
                }

                if ($esPatrimonio) {
                    return;
                }

                if ($request->filled('modalidad_ingreso')) {
                    return;
                }

                if (! $esFungible) {
                    $meses = ($categoria && $categoria->vida_util_meses !== null && (int) $categoria->vida_util_meses > 0)
                        ? (int) $categoria->vida_util_meses
                        : 0;
                    $fechaOrdenValor = null;
                    if ($request->filled('orden_compra_id')) {
                        $orden = OrdenCompra::query()->find($request->orden_compra_id);
                        if ($orden && $orden->fecha_orden) {
                            $fechaOrdenValor = Carbon::parse($orden->fecha_orden)->format('Y-m-d');
                        }
                    }
                    $fechaBase = $request->filled('fecha_adquisicion')
                        ? Carbon::parse((string) $request->fecha_adquisicion)->format('Y-m-d')
                        : $fechaOrdenValor;

                    if ($meses > 0) {
                        if (! $fechaBase) {
                            $validator->errors()->add(
                                'fecha_adquisicion',
                                'La categoría tiene vida útil definida. Ingresa fecha de adquisición o selecciona orden de compra con fecha para calcular el vencimiento automáticamente.'
                            );
                        }
                    } elseif (! $request->filled('fecha_vencimiento')) {
                        $validator->errors()->add(
                            'fecha_vencimiento',
                            'Esta categoría no tiene vida útil cargada. Registre fecha de vencimiento manual (o defina vida útil en la categoría antes de continuar).'
                        );
                    }
                }
            }

            if ($request->tipo === 'intangible' && $request->tipo_licencia === 'concurrente') {
                if (! $request->usuarios_permitidos || $request->usuarios_permitidos < 1) {
                    $validator->errors()->add('usuarios_permitidos', 'Para licencias concurrentes debe especificar al menos 1 usuario permitido.');
                }
            }

            if ($request->tipo === 'intangible' && $request->fecha_vencimiento_licencia) {
                if (strtotime((string) $request->fecha_vencimiento_licencia) <= strtotime('today')) {
                    $validator->errors()->add('fecha_vencimiento_licencia', 'La fecha de vencimiento de la licencia debe ser futura.');
                }
            }

            if ($request->tipo === 'tangible'
                && $request->tipo_producto === 'individual'
                && $request->filled('numero_serie')) {
                $duplicado = Producto::where('numero_serie', $request->numero_serie)->exists();
                if ($duplicado) {
                    $validator->errors()->add('numero_serie', 'Este número de serie ya está registrado en el inventario.');
                }
            }

            if ($request->filled('lote_recepcion_id')) {
                $lote = Lote::query()->find((int) $request->input('lote_recepcion_id'));
                if ($lote !== null && $request->filled('orden_compra_id')
                    && (int) $lote->orden_compra_id !== (int) $request->orden_compra_id) {
                    $validator->errors()->add(
                        'lote_recepcion_id',
                        'El lote municipal seleccionado no corresponde a la orden de compra indicada.'
                    );
                }
            }

            if ($request->tipo === 'tangible' && $request->tipo_producto === 'lote') {
                $series = $request->input('series_lote', []);
                if (! is_array($series)) {
                    $series = [];
                }
                $n = max(1, (int) $request->cantidad_agregada);
                if (count($series) !== $n) {
                    $validator->errors()->add(
                        'series_lote',
                        'La cantidad de campos de serie no coincide con la cantidad de unidades. Actualizá la página o ajustá la cantidad.'
                    );
                } else {
                    $conValor = array_values(array_filter($series, static fn ($s) => $s !== null && $s !== ''));
                    if (count($conValor) !== count(array_unique($conValor))) {
                        $validator->errors()->add('series_lote', 'Hay números de serie repetidos entre las unidades.');
                    } elseif (count($conValor) > 0 && Producto::whereIn('numero_serie', $conValor)->exists()) {
                        $validator->errors()->add('series_lote', 'Uno o más números de serie ya existen en el inventario.');
                    }
                }
            }
        });
    }
}
