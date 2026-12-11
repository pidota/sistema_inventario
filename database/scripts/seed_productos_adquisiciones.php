<?php

declare(strict_types=1);

use App\Models\Categoria;
use App\Models\Oficina;
use App\Models\Producto;
use App\Models\User;
use App\Services\InventarioAsignacionService;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../../vendor/autoload.php';

$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$nombres = [
    'Notebook Dell Latitude',
    'Monitor LG 24 pulgadas',
    'Teclado inalámbrico Logitech',
    'Mouse óptico HP',
    'Impresora multifunción Canon',
    'Silla ergonómica oficina',
    'Escritorio modular 1.40m',
    'Archivador metálico 4 cajones',
    'Proyector Epson',
    'Teléfono IP Cisco',
    'Switch de red 24 puertos',
    'Router WiFi empresarial',
    'Estabilizador de voltaje',
    'UPS 1500VA',
    'Scanner de documentos',
    'Webcam HD reunión',
    'Micrófono de conferencia',
    'Pizarra acrílica',
    'Lámpara de escritorio LED',
    'Caja fuerte documentos',
];

$oficina = Oficina::query()->where('nombre', 'like', '%dquisicion%')->first();
if ($oficina === null) {
    fwrite(STDERR, "No se encontró la oficina Adquisiciones.\n");
    exit(1);
}

$usuario = User::query()->first();
if ($usuario === null) {
    fwrite(STDERR, "No hay usuarios en el sistema.\n");
    exit(1);
}

$categoriaIds = Categoria::query()->pluck('id')->all();
if ($categoriaIds === []) {
    fwrite(STDERR, "No hay categorías en el sistema.\n");
    exit(1);
}

/** @var InventarioAsignacionService $asignacionService */
$asignacionService = app(InventarioAsignacionService::class);

$creados = 0;

DB::transaction(function () use ($nombres, $oficina, $usuario, $categoriaIds, $asignacionService, &$creados): void {
    foreach ($nombres as $indice => $nombre) {
        $codigo = sprintf('DEMO-ADQ-%04d', $indice + 1);
        $precio = random_int(15000, 450000);

        $producto = Producto::query()->create([
            'tipo' => 'tangible',
            'es_fungible' => false,
            'es_hechizo' => false,
            'codigo_barras' => $codigo,
            'nombre' => $nombre,
            'descripcion' => 'Producto de prueba generado automáticamente para oficina Adquisiciones.',
            'categoria_id' => $categoriaIds[array_rand($categoriaIds)],
            'proveedor_id' => 1,
            'cantidad_agregada' => 1,
            'stock_minimo' => 0,
            'unidad_medida' => 'unidad',
            'precio_compra' => $precio,
            'precio_unitario' => $precio,
            'precio_total_lote' => $precio,
            'estado' => 'disponible',
            'estado_fisico' => 'bueno',
            'fecha_adquisicion' => now()->toDateString(),
            'marca' => 'Demo',
            'numero_serie' => Producto::generarNumeroSerie($codigo),
            'origen_ingreso' => 'recepcion_municipal',
        ]);

        $asignacionService->guardarAsignacion($usuario, [
            'producto_id' => $producto->id,
            'oficina_id' => $oficina->id,
            'cantidad_asignada' => 1,
            'observaciones' => 'Carga demo — oficina Adquisiciones',
        ]);

        $creados++;
    }
});

echo "OK: {$creados} productos creados y asignados a {$oficina->etiqueta()} (ID {$oficina->id}).\n";
