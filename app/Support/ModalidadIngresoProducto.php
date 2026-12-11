<?php

namespace App\Support;

final class ModalidadIngresoProducto
{
    public const BIEN_MUNICIPAL = 'bien_municipal';

    public const PATRIMONIO_HISTORICO = 'patrimonio_historico';

    /** @return list<string> */
    public static function valores(): array
    {
        return [
            self::BIEN_MUNICIPAL,
            self::PATRIMONIO_HISTORICO,
        ];
    }

    public static function esPatrimonioHistorico(?string $modalidad): bool
    {
        return $modalidad === self::PATRIMONIO_HISTORICO;
    }

    /** Plazo de revisión por defecto para bienes de patrimonio histórico (sin fecha de adquisición). */
    public static function diasVidaUtilPatrimonioHistorico(): int
    {
        return 365;
    }

    /** Equivalente en meses para el campo legacy `vida_util` del producto. */
    public static function mesesVidaUtilPatrimonioHistorico(): int
    {
        return 12;
    }
}
