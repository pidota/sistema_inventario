<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class RutChileno implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$this->validarRUT($value)) {
            $fail('El RUT ingresado no es válido. Formato: 12.345.678-9 o 12.345.678-K');
        }
    }

    /**
     * Validar formato de RUT chileno
     */
    private function validarRUT($rut)
    {
        // Patrón para validar formato: XX.XXX.XXX-X o XX.XXX.XXX-K
        $patron = '/^(\d{1,2})\.(\d{3})\.(\d{3})-([0-9kK])$/';
        
        return preg_match($patron, $rut) === 1;
    }
}
