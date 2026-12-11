<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\InventarioBajaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Paneles previos del encargado de inventario:
 * Dirección de Finanzas → Control interno → inventario (solo registro operativo).
 */
final class SolicitudesBajaRevisorController extends Controller
{
    public function indexFinanzas(InventarioBajaService $inventarioBajaService): View
    {
        $solicitudes = $inventarioBajaService->pendientesFinanzas();

        return view('solicitudes-baja.finanzas.index', compact('solicitudes'));
    }

    public function aprobarFinanzas(Request $request, int $id, InventarioBajaService $inventarioBajaService): RedirectResponse
    {
        $request->validate([
            'observaciones_finanzas' => 'nullable|string|max:500',
        ]);

        try {
            $inventarioBajaService->aprobarFinanzas($request->user(), $id, $request->input('observaciones_finanzas'));
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('finanzas.solicitudes-baja.index')
            ->with('success', 'Solicitud aprobada por Finanzas. Se derivó a Control interno.');
    }

    public function rechazarFinanzas(Request $request, int $id, InventarioBajaService $inventarioBajaService): RedirectResponse
    {
        $request->validate([
            'observaciones_finanzas' => 'required|string|max:500',
        ]);

        try {
            $inventarioBajaService->rechazarFinanzas($request->user(), $id, $request->string('observaciones_finanzas')->toString());
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('finanzas.solicitudes-baja.index')
            ->with('success', 'Solicitud rechazada.');
    }

    public function indexControlInterno(InventarioBajaService $inventarioBajaService): View
    {
        $solicitudes = $inventarioBajaService->pendientesControlInterno();

        return view('solicitudes-baja.control-interno.index', compact('solicitudes'));
    }

    public function aprobarControlInterno(Request $request, int $id, InventarioBajaService $inventarioBajaService): RedirectResponse
    {
        $request->validate([
            'observaciones_control_interno' => 'nullable|string|max:500',
        ]);

        try {
            $inventarioBajaService->aprobarControlInterno($request->user(), $id, $request->input('observaciones_control_interno'));
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('control-interno.solicitudes-baja.index')
            ->with('success', 'Autorización de Control interno registrada. El bien quedó en estado pendiente decreto de baja; inventario conserva la vista solo para trazabilidad.');
    }

    public function rechazarControlInterno(Request $request, int $id, InventarioBajaService $inventarioBajaService): RedirectResponse
    {
        $request->validate([
            'observaciones_control_interno' => 'required|string|max:500',
        ]);

        try {
            $inventarioBajaService->rechazarControlInterno($request->user(), $id, $request->string('observaciones_control_interno')->toString());
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->route('control-interno.solicitudes-baja.index')
            ->with('success', 'Solicitud rechazada por Control interno.');
    }
}
