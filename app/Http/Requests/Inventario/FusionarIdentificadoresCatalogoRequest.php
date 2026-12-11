<?php



declare(strict_types=1);



namespace App\Http\Requests\Inventario;



use Illuminate\Foundation\Http\FormRequest;



class FusionarIdentificadoresCatalogoRequest extends FormRequest

{

    public function authorize(): bool

    {

        return true;

    }



    public function rules(): array

    {

        return [

            'tipo_destino' => 'required|in:tangible,intangible',

            'identificador_destino' => 'required|string|max:100',

            'producto_origen_id' => 'required|integer|exists:productos,id',

        ];

    }



    public function messages(): array

    {

        return [

            'producto_origen_id.required' => 'Indica el ID de una unidad del catálogo que quieres absorber (ej. 22).',

            'producto_origen_id.exists' => 'No existe ningún producto con ese ID.',

        ];

    }



    protected function prepareForValidation(): void

    {

        $this->merge([

            'identificador_destino' => is_string($this->input('identificador_destino'))

                ? trim($this->input('identificador_destino'))

                : $this->input('identificador_destino'),

        ]);

    }

}

