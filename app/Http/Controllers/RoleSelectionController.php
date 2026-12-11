<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class RoleSelectionController extends Controller
{
    public function showRoleSelection()
    {
        // Verificar si el usuario tiene múltiples roles
        /** @var User $user */
        $user = Auth::user();
        $activeRoles = $user->roles()->wherePivot('estado', 'activo')->get();
        
        if ($activeRoles->count() <= 1) {
            // Si solo tiene un rol, redirigir directamente al dashboard correcto
            $role = $activeRoles->first();
            Session::put('selected_role', $role->nombre);
            Session::put('selected_role_name', ucfirst(str_replace('_', ' ', $role->nombre)));
            
            // Redirigir según el rol
            switch ($role->nombre) {
                case 'admin':
                    return redirect()->route('dashboard');
                
                case 'encargado_inventario':
                    return redirect()->route('inventario.dashboard');
                
                case 'director':
                    return redirect()->route('director.dashboard');
                
                case 'funcionario':
                    return redirect()->route('funcionario.dashboard');

                case 'directora_finanzas':
                    return redirect()->route('finanzas.solicitudes-baja.index');

                case 'adquisiciones':
                    return redirect()->route('adquisiciones.ordenes-compra.index');

                case 'adquisiciones_finanzas':
                    return redirect()->route('adquisiciones-finanzas.ordenes-compra.index');

                case 'control_interno':
                    return redirect()->route('control-interno.solicitudes-baja.index');

                case 'administrador_municipal':
                    return redirect()->route('admin-municipal.traspaso-productos.index');

                default:
                    return redirect()->route('role.selection')
                        ->with('warning', 'Tu cuenta no tiene un panel de inicio configurado para este rol.');
            }
        }
        
        return view('auth.select-role');
    }
    
    public function selectRole(Request $request)
    {
        $request->validate([
            'selected_role' => 'required|string'
        ]);
        
        /** @var User $user */
        $user = Auth::user();
        $selectedRole = $request->selected_role;
        
        // Verificar que el usuario tenga ese rol
        if (!$user->roles()->where('nombre', $selectedRole)->wherePivot('estado', 'activo')->exists()) {
            return back()->withErrors(['selected_role' => 'No tienes permiso para usar ese rol']);
        }
        
        // Guardar el rol seleccionado en la sesión
        Session::put('selected_role', $selectedRole);
        Session::put('selected_role_name', ucfirst(str_replace('_', ' ', $selectedRole)));
        
        // Redirigir según el rol seleccionado
        switch ($selectedRole) {
            case 'admin':
                return redirect()->route('dashboard')->with('success', 'Rol seleccionado: Administrador');
            
            case 'encargado_inventario':
                return redirect()->route('inventario.dashboard')->with('success', 'Rol seleccionado: Encargado de Inventario');
            
            case 'director':
                return redirect()->route('director.dashboard')->with('success', 'Rol seleccionado: Director');
            
            case 'funcionario':
                return redirect()->route('funcionario.dashboard')->with('success', 'Rol seleccionado: Funcionario');

            case 'directora_finanzas':
                return redirect()->route('finanzas.solicitudes-baja.index');

            case 'adquisiciones':
                return redirect()->route('adquisiciones.ordenes-compra.index')->with('success', 'Rol seleccionado: Adquisiciones');

            case 'adquisiciones_finanzas':
                return redirect()->route('adquisiciones-finanzas.ordenes-compra.index')->with('success', 'Rol seleccionado: Adquisiciones Finanzas');

            case 'control_interno':
                return redirect()->route('control-interno.solicitudes-baja.index');

            case 'administrador_municipal':
                return redirect()->route('admin-municipal.traspaso-productos.index')->with('success', 'Rol seleccionado: Administración municipal');

            default:
                return redirect()->route('role.selection')
                    ->with('info', 'Rol seleccionado. Elige una sección desde el menú o vuelve a cambiar de rol si no ves tu panel.');
        }
    }
    
    public function changeRole()
    {
        // Limpiar el rol seleccionado y volver a la selección
        Session::forget(['selected_role', 'selected_role_name']);
        return redirect()->route('role.selection');
    }
}
