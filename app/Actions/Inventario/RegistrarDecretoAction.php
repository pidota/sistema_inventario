<?php

namespace App\Actions\Inventario;

use App\Http\Requests\Inventario\StoreDecretoRequest;
use App\Models\Decreto;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final class RegistrarDecretoAction
{
    public function execute(StoreDecretoRequest $request): Decreto
    {
        return DB::transaction(function () use ($request): Decreto {
            $filasNormalizadas = $this->normalizarFilasBienes($request->validated('filas_bienes'));
            $v = $request->validated();

            $decreto = Decreto::create([
                'tipo' => $v['tipo'],
                'numero_decreto' => filled($v['numero_decreto'] ?? null)
                    ? trim((string) $v['numero_decreto'])
                    : null,
                'fecha_decreto' => filled($v['fecha_decreto'] ?? null) ? $v['fecha_decreto'] : null,
                'considerando' => trim($v['considerando']),
                'vistos' => trim($v['vistos']),
                'decreto' => trim($v['decreto']),
                'filas_bienes' => $filasNormalizadas,
                'pie_cierre' => $this->trimPiePdf($v['pie_cierre'] ?? null),
                'pie_firma_secretaria' => $this->trimPiePdf($v['pie_firma_secretaria'] ?? null),
                'pie_firma_alcalde' => $this->trimPiePdf($v['pie_firma_alcalde'] ?? null),
                'pie_distribucion' => $this->trimPiePdf($v['pie_distribucion'] ?? null),
                'creado_por' => Auth::id(),
            ]);

            $idsProductos = collect($filasNormalizadas)
                ->pluck('producto_id')
                ->filter(fn (?int $id): bool => $id !== null && $id > 0)
                ->unique()
                ->values()
                ->all();

            if ($decreto->tipo === 'alta') {
                if ($idsProductos !== []) {
                    $decreto->productos()->sync($idsProductos);
                    Producto::query()
                        ->whereIn('id', $idsProductos)
                        ->where('estado', 'pendiente_decreto_alta')
                        ->update(['estado' => 'disponible']);
                }

                return $decreto;
            }

            if ($decreto->tipo === 'baja') {
                if ($idsProductos !== []) {
                    $decreto->productos()->sync($idsProductos);
                    Producto::query()
                        ->whereIn('id', $idsProductos)
                        ->where('estado', 'pendiente_decreto_baja')
                        ->update(['estado' => 'dado_de_baja']);
                }

                return $decreto;
            }

            if ($idsProductos !== []) {
                $decreto->productos()->sync($idsProductos);
            }

            return $decreto;
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $filas
     * @return array<int, array{producto_id: ?int, bienes: string, estado: string, cantidad: string, observacion: string, orden: int}>
     */
    private function normalizarFilasBienes(array $filas): array
    {
        $orden = 0;
        $resultado = [];

        foreach ($filas as $fila) {
            $pid = $fila['producto_id'] ?? null;
            $resultado[] = [
                'producto_id' => $pid !== null && $pid !== '' ? (int) $pid : null,
                'bienes' => trim((string) ($fila['bienes'] ?? '')),
                'estado' => trim((string) ($fila['estado'] ?? '')),
                'cantidad' => trim((string) ($fila['cantidad'] ?? '1')) !== '' ? trim((string) ($fila['cantidad'])) : '1',
                'observacion' => trim((string) ($fila['observacion'] ?? '')),
                'orden' => $orden++,
            ];
        }

        return $resultado;
    }

    private function trimPiePdf(mixed $valor): ?string
    {
        $t = trim((string) ($valor ?? ''));

        return $t === '' ? null : $t;
    }
}
