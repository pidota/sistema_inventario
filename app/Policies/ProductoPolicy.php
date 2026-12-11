<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Oficina;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\User;

class ProductoPolicy
{
    public function subirImagen(User $user, Producto $producto): bool
    {
        if ($user->hasRole('encargado_inventario')) {
            return true;
        }

        if ($user->hasRole('director') || $user->hasRole('funcionario')) {
            return $this->productoEnOficinaDelUsuario($user, $producto);
        }

        return false;
    }

    private function productoEnOficinaDelUsuario(User $user, Producto $producto): bool
    {
        if (! $user->oficina_id) {
            return false;
        }

        $oficinaId = (int) $user->oficina_id;

        return ProductoOficina::query()
            ->where('producto_id', $producto->id)
            ->where('oficina_id', $oficinaId)
            ->where('cantidad_asignada', '>', 0)
            ->whereIn('estado', ['activa', 'para_revision'])
            ->exists();
    }

    public function subirImagenOficinaEncargado(User $user, Producto $producto, int $oficinaId): bool
    {
        if ($user->hasRole('encargado_inventario')) {
            return true;
        }

        $esEncargado = Oficina::query()
            ->where('id', $oficinaId)
            ->where('id_encargado', $user->id)
            ->exists();

        if (! $esEncargado) {
            return false;
        }

        return ProductoOficina::query()
            ->where('producto_id', $producto->id)
            ->where('oficina_id', $oficinaId)
            ->where('cantidad_asignada', '>', 0)
            ->whereIn('estado', ['activa', 'para_revision'])
            ->exists();
    }
}
