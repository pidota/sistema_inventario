<?php

namespace App\Http\Middleware;

use App\Support\PanelPorRol;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user()) {
            abort(401, 'No autenticado.');
        }

        $user = $request->user();
        $userRoles = $user->getActiveRoles();

        $hasRequiredRole = $userRoles->contains('nombre', $role);
        if (! $hasRequiredRole) {
            abort(403, 'Acceso no autorizado. Rol requerido: '.$role);
        }

        $selectedRole = session('selected_role');
        if ($selectedRole !== $role && ! in_array($selectedRole, ['admin', 'administrador'], true)) {
            if (! $selectedRole) {
                if ($userRoles->isNotEmpty()) {
                    $selectedRole = $userRoles->first()->nombre;
                    session([
                        'selected_role' => $selectedRole,
                        'selected_role_name' => ucfirst(str_replace('_', ' ', $selectedRole)),
                    ]);
                }
            }

            if ($selectedRole !== $role && ! in_array($selectedRole, ['admin', 'administrador'], true)) {
                $rutaInicio = PanelPorRol::rutaInicio($selectedRole);

                if ($rutaInicio !== null) {
                    return redirect()
                        ->route($rutaInicio)
                        ->with('info', 'Estás trabajando como '.ucfirst(str_replace('_', ' ', (string) $selectedRole)).'. Cambia de rol si necesitas otra sección.');
                }

                abort(403, 'Acceso no autorizado. Tu rol actual es: '.ucfirst(str_replace('_', ' ', $selectedRole ?? 'No seleccionado')).'. Rol requerido: '.ucfirst(str_replace('_', ' ', $role)));
            }
        }

        $response = $next($request);

        return $this->sinCacheDeNavegador($response);
    }

    private function sinCacheDeNavegador(Response $response): Response
    {
        $response->headers->set('Cache-Control', 'private, no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}
