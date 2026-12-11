<?php

namespace App\Http\Middleware;

use App\Support\PanelPorRol;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AnyRoleMiddleware
{
    /**
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            abort(401, 'No autenticado.');
        }

        $user = $request->user();
        $userRoles = $user->getActiveRoles();
        $allowed = collect($roles)->flatMap(fn (string $r) => explode(',', $r))->map(fn (string $r) => trim($r))->filter()->all();

        $hasAny = $userRoles->contains(fn ($role) => in_array($role->nombre, $allowed, true));

        if (! $hasAny) {
            abort(403, 'Acceso no autorizado.');
        }

        $selectedRole = session('selected_role');
        if ($selectedRole && ! in_array($selectedRole, $allowed, true) && $selectedRole !== 'admin') {
            $rutaInicio = PanelPorRol::rutaInicio($selectedRole);
            if ($rutaInicio !== null) {
                return redirect()
                    ->route($rutaInicio)
                    ->with('info', 'Estás trabajando como '.ucfirst(str_replace('_', ' ', $selectedRole)).'. Cambia de rol si necesitas otra sección.');
            }

            abort(403, 'Acceso no autorizado para el rol seleccionado.');
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}
