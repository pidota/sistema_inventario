<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Acceso al panel de autorización de traspasos entre oficinas (administración municipal).
 */
class MunicipalTraspasoRoleMiddleware
{
    /** @var list<string> */
    public const ROLE_NOMBRES = [
        'administrador_municipal',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            abort(401, 'No autenticado.');
        }

        $user = $request->user();
        $userRoles = $user->getActiveRoles();

        $tieneAlguno = $userRoles->contains(fn ($r): bool => in_array($r->nombre, self::ROLE_NOMBRES, true));
        if (! $tieneAlguno) {
            abort(403, 'Acceso no autorizado. Se requiere rol de administración municipal para traspasos entre oficinas.');
        }

        $selectedRole = session('selected_role');
        $permitidos = self::ROLE_NOMBRES;

        if (! in_array((string) $selectedRole, $permitidos, true)) {
            if (! $selectedRole && $userRoles->isNotEmpty()) {
                $primeroMunicipal = $userRoles->first(fn ($r): bool => in_array($r->nombre, $permitidos, true));
                if ($primeroMunicipal !== null) {
                    $selectedRole = $primeroMunicipal->nombre;
                    session([
                        'selected_role' => $selectedRole,
                        'selected_role_name' => ucfirst(str_replace('_', ' ', $selectedRole)),
                    ]);
                }
            }
        }

        if (! in_array((string) session('selected_role'), $permitidos, true)) {
            abort(403, 'Acceso no autorizado. Selecciona el rol de administración municipal para usar esta sección.');
        }

        return $next($request);
    }
}
