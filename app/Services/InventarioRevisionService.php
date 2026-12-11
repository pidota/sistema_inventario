<?php

namespace App\Services;

use App\Actions\Inventario\MarcarProductoReingresadoAction;
use App\Models\Producto;
use App\Models\ProductoOficina;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioRevisionService
{
    public function obtenerProductosVidaUtil(): \Illuminate\Support\Collection
    {
        $vidaUtilService = app(VidaUtilService::class);

        return $vidaUtilService
            ->getProductosVencidos()
            ->concat($vidaUtilService->getProductosPorVencer())
            ->concat($vidaUtilService->getProductosEnBuenEstado())
            ->sortBy(static fn (Producto $p) => $p->fechaFinVidaUtilReporte())
            ->values();
    }

    public function procesarRevision(Request $request, int $asignacionId): RedirectResponse|JsonResponse
    {
        if ($request->has('masiva') && $request->masiva) {
            return $this->procesarRevisionMasiva($request);
        }

        $producto = Producto::with(['asignaciones', 'categoria', 'loteRecepcion'])->findOrFail($asignacionId);
        $finActual = $producto->fechaFinVidaUtilReporte();
        $esVencido = $finActual !== null && $finActual->lt(now()->startOfDay());

        if (! $esVencido) {
            return redirect()->back()->with('error', 'Este producto no está vencido');
        }

        DB::beginTransaction();
        try {
            $nuevaFecha = $finActual->copy()->addDays((int) $request->dias);
            $producto->update(['fecha_vencimiento' => $nuevaFecha]);

            $observacion = "[REVISIÓN - EXTENDER] Fecha extendida {$request->dias} días hasta {$nuevaFecha->format('d/m/Y')}. Motivo: ".($request->observaciones ?? 'Sin observaciones');
            $mensaje = "Fecha de vencimiento extendida {$request->dias} días exitosamente";

            $producto->update([
                'observaciones' => ($producto->observaciones ? $producto->observaciones."\n" : '').$observacion,
            ]);

            app(MarcarProductoReingresadoAction::class)->execute($producto->fresh());

            DB::commit();

            return redirect()->route('inventario.vida-util')->with('success', $mensaje.' La unidad quedó como Reingresada.');
        } catch (Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Error al procesar la revisión: '.$e->getMessage());
        }
    }

    public function extenderFecha(Request $request): JsonResponse
    {
        $producto = Producto::with(['categoria', 'loteRecepcion'])->findOrFail($request->producto_id);
        $finActual = $producto->fechaFinVidaUtilReporte();
        if ($finActual === null || ! $finActual->lt(now()->startOfDay())) {
            return response()->json(['success' => false, 'message' => 'Este producto no está vencido']);
        }

        DB::beginTransaction();
        try {
            $mesesExtension = (int) $request->meses_extension;
            $nuevoValor = (float) $request->nuevo_valor;
            $nuevaFecha = $finActual->copy()->addMonthsNoOverflow($mesesExtension);
            $diasExtendidos = $finActual->diffInDays($nuevaFecha, false);

            $estadoFisicoTexto = match ($request->estado_fisico) {
                'bueno' => 'Bueno',
                'regular' => 'Regular',
                'malo' => 'Malo',
                default => 'No especificado'
            };

            $camposActualizar = [
                'precio_compra' => $nuevoValor,
                'estado_fisico' => $request->estado_fisico,
                'observaciones' => ($producto->observaciones ? $producto->observaciones."\n" : '').
                    "[REVISIÓN - REINGRESO] Vida útil extendida {$mesesExtension} mes(es) ({$diasExtendidos} días) hasta {$nuevaFecha->format('d/m/Y')}. Valor actualizado del bien (precio de compra): $".number_format($nuevoValor, 0, ',', '.').". Estado físico: {$estadoFisicoTexto}. Motivo: ".($request->observaciones ?? 'Sin observaciones'),
            ];
            if (($producto->tipo ?? 'tangible') === 'intangible') {
                $camposActualizar['fecha_vencimiento_licencia'] = $nuevaFecha;
            } else {
                $camposActualizar['fecha_vencimiento'] = $nuevaFecha;
            }

            $producto->update($camposActualizar);

            app(MarcarProductoReingresadoAction::class)->execute(
                $producto->fresh(),
                '[REINGRESO] Vida útil extendida '.$mesesExtension.' mes(es). Valor actualizado (precio de compra): $'
                    .number_format($nuevoValor, 0, ',', '.')
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Vida útil extendida {$mesesExtension} mes(es). La unidad quedó como Reingresada (sigue operativa).",
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Error al extender la fecha: '.$e->getMessage()]);
        }
    }

    public function extenderFechaMasivo(Request $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $productos = Producto::with(['categoria', 'loteRecepcion'])
                ->whereIn('id', $request->ids)
                ->get()
                ->filter(static function (Producto $producto): bool {
                    $fin = $producto->fechaFinVidaUtilReporte();

                    return $fin !== null && $fin->lt(now()->startOfDay());
                })
                ->values();

            $nuevaFecha = \Carbon\Carbon::parse($request->nueva_fecha);
            $estadoFisicoTexto = '';

            if ($request->estado_fisico) {
                $estadoFisicoTexto = match ($request->estado_fisico) {
                    'bueno' => 'Bueno',
                    'regular' => 'Regular',
                    'malo' => 'Malo',
                    default => 'No especificado'
                };
            }

            $contador = 0;
            foreach ($productos as $producto) {
                $finPrevio = $producto->fechaFinVidaUtilReporte();
                $diasExtendidos = $finPrevio ? $finPrevio->diffInDays($nuevaFecha, false) : 0;
                $datosActualizacion = [
                    'observaciones' => ($producto->observaciones ? $producto->observaciones."\n" : '').
                        "[REVISIÓN MASIVA - EXTENDER] Fecha extendida {$diasExtendidos} días hasta {$nuevaFecha->format('d/m/Y')}.".
                        ($estadoFisicoTexto ? " Estado físico: {$estadoFisicoTexto}." : '').
                        ' Motivo: '.($request->observaciones ?? 'Sin observaciones'),
                ];
                if (($producto->tipo ?? 'tangible') === 'intangible') {
                    $datosActualizacion['fecha_vencimiento_licencia'] = $nuevaFecha;
                } else {
                    $datosActualizacion['fecha_vencimiento'] = $nuevaFecha;
                }

                if ($request->estado_fisico) {
                    $datosActualizacion['estado_fisico'] = $request->estado_fisico;
                }

                $producto->update($datosActualizacion);
                app(MarcarProductoReingresadoAction::class)->execute($producto->fresh());
                $contador++;
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => "Se extendieron {$contador} producto(s); quedaron como Reingresados."]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Error al extender fechas: '.$e->getMessage()]);
        }
    }

    public function respuestaBajaDeshabilitada(bool $masivo = false): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $masivo
                ? 'Use el botón «Dar de baja» en cada fila de la tabla de vida útil.'
                : 'Use el botón «Dar de baja» en la columna Acciones de la tabla de vida útil.',
        ], 422);
    }

    private function procesarRevisionMasiva(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);
        $decision = $request->input('decision');
        $observaciones = $request->input('observaciones', '');

        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No se seleccionaron productos']);
        }

        DB::beginTransaction();
        try {
            $asignaciones = ProductoOficina::with('producto')
                ->whereIn('id', $ids)
                ->whereIn('estado', ['activa', 'para_revision'])
                ->get();

            $contador = 0;
            foreach ($asignaciones as $asignacion) {
                if ($decision === 'mantener') {
                    $nuevoEstado = 'activa';
                    $observacion = '[REVISIÓN MASIVA - MANTENER] '.($observaciones ?: 'Producto vencido mantenido en uso');
                } elseif ($decision === 'devolver') {
                    $nuevoEstado = 'devuelta';
                    $observacion = '[REVISIÓN MASIVA - DEVOLVER] '.($observaciones ?: 'Producto devuelto al inventario');
                } else {
                    $nuevoEstado = 'perdida';
                    $observacion = '[REVISIÓN MASIVA - PERDIDA] '.($observaciones ?: 'Producto marcado como perdido');
                }

                $asignacion->update([
                    'estado' => $nuevoEstado,
                    'observaciones' => ($asignacion->observaciones ? $asignacion->observaciones."\n" : '').$observacion,
                    'fecha_devolucion' => $decision !== 'mantener' ? now() : null,
                ]);
                $contador++;
            }

            DB::commit();

            return response()->json(['success' => true, 'message' => "Se procesaron {$contador} productos correctamente"]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la revisión masiva: '.$e->getMessage(),
            ]);
        }
    }
}
