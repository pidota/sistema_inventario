<?php

namespace App\Policies;

use App\Models\OrdenCompra;
use App\Models\User;
use App\Support\OrdenCompraOrigen;

class OrdenCompraPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->puedeGestionarOrdenes($user);
    }

    public function view(User $user, OrdenCompra $orden): bool
    {
        if ($user->hasRole('encargado_inventario')) {
            return true;
        }

        if ($this->esCreadorPortal($user) && (int) $orden->usuario_id === (int) $user->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $this->puedeGestionarOrdenes($user);
    }

    public function update(User $user, OrdenCompra $orden): bool
    {
        return $user->hasRole('encargado_inventario');
    }

    public function delete(User $user, OrdenCompra $orden): bool
    {
        return $user->hasRole('encargado_inventario');
    }

    public function uploadDocuments(User $user, OrdenCompra $orden): bool
    {
        if ($user->hasRole('encargado_inventario')) {
            return true;
        }

        return $this->esCreadorPortal($user) && (int) $orden->usuario_id === (int) $user->id;
    }

    public function deleteDocuments(User $user, OrdenCompra $orden): bool
    {
        return $user->hasRole('encargado_inventario');
    }

    private function puedeGestionarOrdenes(User $user): bool
    {
        return $user->hasRole('encargado_inventario')
            || $user->hasRole('adquisiciones')
            || $user->hasRole('adquisiciones_finanzas');
    }

    private function esCreadorPortal(User $user): bool
    {
        return $user->hasRole('adquisiciones') || $user->hasRole('adquisiciones_finanzas');
    }
}
