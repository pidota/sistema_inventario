<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Request;

final class PatrimonioHistoricoAsignacionPrefill
{
    private const SESSION_KEY = 'patrimonio_historico.asignacion_prefill';

    public static function guardarDesdeRequest(Request $request): void
    {
        if (! ModalidadIngresoProducto::esPatrimonioHistorico($request->input('modalidad_ingreso'))) {
            return;
        }

        session()->put(self::SESSION_KEY, [
            'oficina_id' => $request->input('oficina_id'),
            'observaciones_asignacion' => (string) $request->input('observaciones_asignacion', ''),
            'asignar_a_oficina' => $request->boolean('asignar_a_oficina'),
        ]);
    }

    /**
     * @return array{oficina_id: mixed, observaciones_asignacion: string, asignar_a_oficina: bool}|null
     */
    public static function resolverParaFormulario(Request $request): ?array
    {
        if ($request->query('continuar_patrimonio') !== '1') {
            self::limpiar();

            return null;
        }

        if (! ModalidadIngresoProducto::esPatrimonioHistorico((string) $request->query('modalidad', ''))) {
            return null;
        }

        $datos = session()->get(self::SESSION_KEY);

        return is_array($datos) ? $datos : null;
    }

    public static function limpiar(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
