<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class AprobarSolicitudAdquisicionDirectorRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->hasRole('director');
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'archivo_memo' => ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx,png,jpg,jpeg'],
            'observaciones_director' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'archivo_memo' => 'MEMO',
            'observaciones_director' => 'observaciones',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $archivo = $this->file('archivo_memo');

            if ($archivo === null || strtolower($archivo->getClientOriginalExtension()) !== 'pdf') {
                return;
            }

            $ruta = $archivo->getRealPath();

            if ($ruta === false || ! is_readable($ruta)) {
                return;
            }

            $handle = fopen($ruta, 'rb');

            if ($handle === false) {
                return;
            }

            $contenido = fread($handle, 65536);
            fclose($handle);

            if (is_string($contenido) && str_contains($contenido, '/Encrypt')) {
                $validator->errors()->add(
                    'archivo_memo',
                    'El MEMO en PDF no puede estar protegido con contraseña; Adquisiciones debe poder verlo en línea.',
                );
            }
        });
    }
}
