<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Decreto extends Model
{
    protected $fillable = [
        'tipo',
        'numero_decreto',
        'fecha_decreto',
        'considerando',
        'vistos',
        'decreto',
        'filas_bienes',
        'pie_cierre',
        'pie_firma_secretaria',
        'pie_firma_alcalde',
        'pie_distribucion',
        'creado_por',
    ];

    protected $casts = [
        'fecha_decreto' => 'date',
        'filas_bienes' => 'array',
    ];

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'decreto_producto')
            ->withTimestamps();
    }

    /**
     * @return array{cierre: string, secretaria: string, alcalde: string, distribucion: string}
     */
    public static function defaultsPiePdf(): array
    {
        return [
            'cierre' => 'ANÓTESE, COMUNÍQUESE, DIFUNDASE Y ARCHÍVESE',
            'secretaria' => "_________________________\nSECRETARIO(A) MUNICIPAL\nMinistro(a) de Fe",
            'alcalde' => "_________________________\nALCALDE",
            'distribucion' => "— Indicada.\n— D.A.F.\n— Archivo Oficina de Partes.",
        ];
    }

    public function textoPieCierrePdf(): string
    {
        $t = trim((string) ($this->pie_cierre ?? ''));

        return $t !== '' ? $t : self::defaultsPiePdf()['cierre'];
    }

    public function textoPieFirmaSecretariaPdf(): string
    {
        $t = trim((string) ($this->pie_firma_secretaria ?? ''));

        return $t !== '' ? $t : self::defaultsPiePdf()['secretaria'];
    }

    public function textoPieFirmaAlcaldePdf(): string
    {
        $t = trim((string) ($this->pie_firma_alcalde ?? ''));

        return $t !== '' ? $t : self::defaultsPiePdf()['alcalde'];
    }

    public function textoPieDistribucionPdf(): string
    {
        $t = trim((string) ($this->pie_distribucion ?? ''));

        return $t !== '' ? $t : self::defaultsPiePdf()['distribucion'];
    }
}
