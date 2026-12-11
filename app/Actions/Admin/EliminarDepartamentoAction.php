<?php

namespace App\Actions\Admin;

use App\Models\Departamento;
use App\Models\Oficina;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class EliminarDepartamentoAction
{
    public function __construct(
        private readonly EliminarOficinaAction $eliminarOficina,
    ) {}

    public function execute(Departamento $departamento): void
    {
        DB::transaction(function () use ($departamento): void {
            $oficinas = Oficina::query()
                ->where('departamento_id', $departamento->id)
                ->get();

            foreach ($oficinas as $oficina) {
                $this->eliminarOficina->execute($oficina);
            }

            User::query()
                ->where('departamento_id', $departamento->id)
                ->update(['departamento_id' => null]);

            Producto::query()
                ->where('departamento_id', $departamento->id)
                ->update(['departamento_id' => null]);

            $departamento->delete();
        });
    }
}
