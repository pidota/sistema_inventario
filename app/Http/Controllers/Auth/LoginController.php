<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('auth.login'); // crea la vista resources/views/auth/login.blade.php
    }

    // Procesar login
    public function login(Request $request)
    {
        // Validación con mensajes personalizados
        $request->validate([
            'rut' => 'required|string|min:8',
            'password' => 'required|string|min:1'
        ], [
            'rut.required' => 'El RUT es obligatorio',
            'rut.min' => 'El RUT debe tener al menos 8 caracteres',
            'password.required' => 'La contraseña es obligatoria',
        ]);

        // Normalizar RUT para soportar ingreso con/sin puntos.
        $rutIngresado = trim((string) $request->rut);
        $rutNormalizado = $this->normalizarRut($rutIngresado);
        $rutConPuntos = $this->formatearRutConPuntos($rutNormalizado);

        // Buscar usuario por posibles representaciones del mismo RUT.
        $user = User::whereIn('rut', array_values(array_unique([
            $rutIngresado,
            $rutNormalizado,
            $rutConPuntos,
        ])))->first();

        // Verificar si el usuario existe
        if (!$user) {
            return back()->withErrors([
                'rut' => 'El RUT ingresado no está registrado en el sistema',
            ])->withInput($request->only('rut'));
        }

        // Verificar si la contraseña es correcta
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'La contraseña ingresada es incorrecta',
            ])->withInput($request->only('rut'));
        }

        // Login exitoso
        Auth::login($user);
        
        // Obtener roles del usuario
        $roles = $user->getActiveRoles();
        
        // Si tiene múltiples roles, redirigir a selección de rol
        if ($roles->count() > 1) {
            $request->session()->flash('info', 'Tienes múltiples roles. Selecciona con cuál quieres trabajar.');
            return redirect()->route('role.selection');
        }
        
        // Si solo tiene un rol, asignarlo automáticamente y redirigir al dashboard correcto
        if ($roles->count() == 1) {
            $role = $roles->first();
            $request->session()->put('selected_role', $role->nombre);
            $request->session()->put('selected_role_name', ucfirst(str_replace('_', ' ', $role->nombre)));
            
            // Mensaje de bienvenida
            $mensaje = '¡Bienvenido ' . $user->name . '! Has iniciado sesión correctamente.';
            $request->session()->flash('success', $mensaje);
            
            // Redirigir según el rol
            switch ($role->nombre) {
                case 'admin':
                    return redirect()->intended(route('dashboard'));
                
                case 'encargado_inventario':
                    return redirect()->intended('/inventario/dashboard');
                
                case 'director':
                    return redirect()->intended('/director/dashboard');
                
                case 'funcionario':
                    return redirect()->intended('/funcionario/dashboard');

                case 'directora_finanzas':
                    return redirect()->intended(route('finanzas.solicitudes-baja.index'));

                case 'adquisiciones':
                    return redirect()->intended(route('adquisiciones.ordenes-compra.index'));

                case 'adquisiciones_finanzas':
                    return redirect()->intended(route('adquisiciones-finanzas.ordenes-compra.index'));

                case 'control_interno':
                    return redirect()->intended(route('control-interno.solicitudes-baja.index'));

                case 'administrador_municipal':
                    return redirect()->route('admin-municipal.traspaso-productos.index');

                default:
                    return redirect()->route('role.selection')
                        ->with('warning', 'Tu cuenta no tiene un panel de inicio configurado para este rol. Selecciona cómo deseas continuar.');
            }
        }
        
        // Mensaje de bienvenida para usuarios con múltiples roles
        $mensaje = '¡Bienvenido ' . $user->name . '! Has iniciado sesión correctamente.';
        $request->session()->flash('success', $mensaje);
        
        return redirect()->route('role.selection');
    }

    // Logout
    public function logout(Request $request)
    {
        $userName = Auth::user()->name ?? 'Usuario';
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('info', 'Has cerrado sesión correctamente. ¡Hasta pronto ' . $userName . '!');
    }

    private function normalizarRut(string $rut): string
    {
        $limpio = preg_replace('/[^0-9kK]/', '', $rut) ?? '';
        $limpio = strtoupper($limpio);

        if (strlen($limpio) <= 1) {
            return $limpio;
        }

        return substr($limpio, 0, -1) . '-' . substr($limpio, -1);
    }

    private function formatearRutConPuntos(string $rut): string
    {
        $limpio = preg_replace('/[^0-9kK]/', '', $rut) ?? '';
        $limpio = strtoupper($limpio);

        if (strlen($limpio) <= 1) {
            return $limpio;
        }

        $cuerpo = substr($limpio, 0, -1);
        $dv = substr($limpio, -1);
        $cuerpoInvertido = strrev($cuerpo);
        $cuerpoConPuntos = strrev(implode('.', str_split($cuerpoInvertido, 3)));

        return $cuerpoConPuntos . '-' . $dv;
    }
}
