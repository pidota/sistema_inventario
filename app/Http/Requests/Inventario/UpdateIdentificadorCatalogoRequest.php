<?php



declare(strict_types=1);



namespace App\Http\Requests\Inventario;



use Illuminate\Foundation\Http\FormRequest;



class UpdateIdentificadorCatalogoRequest extends FormRequest

{

    public function authorize(): bool

    {

        return true;

    }



    public function rules(): array

    {

        return [

            'tipo_original' => 'required|in:tangible,intangible',

            'identificador_original' => 'required|string|max:100',

            'tipo' => 'required|in:tangible,intangible',

            'identificador' => 'required|string|max:100',

            'nombre' => 'required|string|max:150',

            'marca' => 'nullable|string|max:50',

            'descripcion' => 'nullable|string',

            'categoria_id' => 'nullable|exists:categorias,id',

            'es_fungible' => 'nullable|boolean',

            'unidad_medida' => 'required|string|max:20',

            'stock_minimo' => 'nullable|integer|min:0',

        ];

    }



    public function messages(): array

    {

        return [

            'identificador.required' => 'El código de barras o número de licencia es obligatorio.',

            'tipo.required' => 'Debes seleccionar el tipo de producto.',

            'tipo_original.required' => 'No se pudo determinar el identificador original.',

        ];

    }



    protected function prepareForValidation(): void

    {

        $this->merge([

            'es_fungible' => $this->boolean('es_fungible'),

            'identificador' => is_string($this->input('identificador'))

                ? trim($this->input('identificador'))

                : $this->input('identificador'),

            'identificador_original' => is_string($this->input('identificador_original'))

                ? trim($this->input('identificador_original'))

                : $this->input('identificador_original'),

        ]);

    }

}

