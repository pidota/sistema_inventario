<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Inventario\CrearProductosDesdeFotosOficinaAction;
use App\Models\Oficina;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CrearProductosDesdeFotosOficinaCommand extends Command
{
    protected $signature = 'inventario:crear-productos-desde-fotos
                            {carpeta : Ruta a la carpeta de fotos de UNA oficina}
                            {--oficina= : Nombre de la oficina en BD (si la carpeta no coincide exactamente)}
                            {--usuario-id= : ID del usuario encargado que registra la asignación}
                            {--omitir=* : Omitir archivos cuyo nombre contenga este texto (ej. impresora)}
                            {--incluir-impresoras : No omitir archivos de impresora por defecto}
                            {--observaciones= : Observaciones de asignación}
                            {--dry-run : Simular sin crear productos}
                            {--force : Sin confirmación interactiva}';

    protected $description = 'Crea productos patrimoniales desde fotos, copiando ficha de un producto existente con el mismo nombre y asignándolos a la oficina';

    public function handle(CrearProductosDesdeFotosOficinaAction $action): int
    {
        $carpeta = $this->argument('carpeta');
        $dryRun = (bool) $this->option('dry-run');

        if (! is_dir($carpeta)) {
            $this->error("No existe la carpeta: {$carpeta}");

            return self::FAILURE;
        }

        $nombreCarpeta = basename(rtrim($carpeta, '\\/'));
        $oficina = $this->resolverOficina($nombreCarpeta, (string) $this->option('oficina'));

        if ($oficina === null) {
            $this->error("No se encontró la oficina para la carpeta: {$nombreCarpeta}");
            $this->comment('Crea la oficina en el sistema o usa --oficina="Nombre exacto en BD"');

            return self::FAILURE;
        }

        $usuario = $this->resolverUsuario();
        if ($usuario === null) {
            $this->error('No hay usuario para registrar asignaciones. Usa --usuario-id=');

            return self::FAILURE;
        }

        $omitir = $this->option('omitir');
        if (! is_array($omitir)) {
            $omitir = [];
        }
        if ($omitir === [] && ! $this->option('incluir-impresoras')) {
            $omitir = ['impresora'];
        }

        $catalogosNuevos = $this->resolverCatalogosNuevos($oficina->nombre);
        $catalogosPorArchivo = $this->resolverCatalogosPorArchivo($oficina->nombre);
        $fichasPorArchivo = $this->resolverFichasPorOficina($oficina->nombre, $carpeta);
        $repeticionesPorArchivo = $this->resolverRepeticionesPorOficina($oficina->nombre);
        $indicesPorArchivo = $this->resolverIndicesPorOficina($oficina->nombre);

        $this->info("Oficina: {$oficina->nombre} (#{$oficina->id})");
        $this->info("Carpeta: {$carpeta}");
        $this->info('Usuario: '.$usuario->name.' (#'.$usuario->id.')');
        if ($omitir !== []) {
            $this->comment('Omitir archivos que contengan: '.implode(', ', $omitir));
        }

        if ($dryRun) {
            $this->warn('Modo simulación (--dry-run).');
        } elseif (! $this->option('force') && ! $this->confirm('¿Crear productos y asignar fotos?')) {
            $this->warn('Cancelado.');

            return self::SUCCESS;
        }

        $resultado = $action->execute(
            $carpeta,
            $oficina,
            $usuario,
            $dryRun,
            $omitir,
            $this->option('observaciones') ?: null,
            catalogosNuevos: $catalogosNuevos,
            catalogosPorArchivo: $catalogosPorArchivo,
            fichasPorArchivo: $fichasPorArchivo,
            repeticionesPorArchivo: $repeticionesPorArchivo,
            indicesPorArchivo: $indicesPorArchivo,
        );

        $this->table(
            ['Archivo', 'ID', 'Producto', 'Resultado'],
            collect($resultado['filas'])->map(fn (array $fila) => [
                $fila['archivo'],
                $fila['producto_id'] ? '#'.$fila['producto_id'] : '—',
                $fila['nombre'],
                $fila['resultado'],
            ])->all()
        );

        $this->newLine();
        $this->info(($dryRun ? 'Simulación: ' : '')."Creados: {$resultado['creados']} · Omitidos: {$resultado['omitidos']} · Errores: ".count($resultado['errores']));

        foreach ($resultado['errores'] as $error) {
            $this->warn($error);
        }

        return $resultado['errores'] !== [] ? self::FAILURE : self::SUCCESS;
    }

    private function resolverOficina(string $nombreCarpeta, string $oficinaOption): ?Oficina
    {
        $oficinas = Oficina::query()->orderBy('nombre')->get();

        if ($oficinaOption !== '') {
            return $oficinas->first(fn (Oficina $o) => strcasecmp($o->nombre, $oficinaOption) === 0)
                ?? $oficinas->first(fn (Oficina $o) => $this->normalizarClaveTexto($o->nombre) === $this->normalizarClaveTexto($oficinaOption));
        }

        $claveCarpeta = $this->normalizarClaveTexto($nombreCarpeta);

        $exacta = $oficinas->first(
            fn (Oficina $oficina) => $this->normalizarClaveTexto($oficina->nombre) === $claveCarpeta
        );
        if ($exacta !== null) {
            return $exacta;
        }

        $alias = [
            'deportes juventud' => 'Deportes Juventud',
            'fomento productivo' => 'Oficina fomento Productivo',
            'organizaciones comunitarias' => 'Organizaciones comunitarias',
            'sala de procesos' => 'Sala de Procesos',
            'seguridad publica' => 'Seguridad Publica',
            'oficina de emergencias' => 'Oficina de emergencias',
            'oficina medio ambiente' => 'Medio Ambiente',
            'programa familia 1' => 'Programa Familia 1',
            'programa familia 2' => 'Programa Familia 2',
            'oficina vivienda' => 'Oficina Vivienda',
            'programa pequenas localidades' => 'Programa Pequeñas Localidades',
            'central telefonica' => 'Central Telefonica',
            'oficina de la mujer' => 'Oficina de la mujer',
            'vinculos' => 'Vinculos',
            'meson dideco' => 'Meson DIDECO',
            'pasillo dideco' => 'Pasillo DIDECO',
            'adulto mayor' => 'Adulto Mayor',
            'cultura - eventos' => 'Cultura-Eventos',
            'cultura eventos' => 'Cultura-Eventos',
            'comunicaciones' => 'Comunicaciones',
            'prodesal' => 'Prodesal',
            'discapacidad' => 'Discapacidad',
            'juez policia local' => 'Juez Policia Local',
            'movilidad' => 'Movilidad',
            'pasillo transito registro civil discapacidad' => 'Pasillo Transito-registro civil-discapacidad',
            'partes' => 'Partes',
            'secretaria municipal' => 'Secretaria Municipal',
            'registro social de hogares' => 'Registro Social de hogares',
            'regsitro social de hogares' => 'Registro Social de hogares',
            'secplan' => 'SECPLAN',
            'oln' => 'OLN',
            'abogada' => 'Abogado/a',
            'abogado' => 'Abogado/a',
            'abogado/a' => 'Abogado/a',
            'meson alcaldia' => 'Meson Alcaldia',
            'lobby alcaldia' => 'Lobby Alcaldia',
            'pasillo finanzas-juez' => 'Pasillo Finanzas y Juez',
            'pasillo finanzas y juez' => 'Pasillo Finanzas y Juez',
            'jefe gabinete' => 'Jefe Gabinete',
            'administradora' => 'Administradora',
            'alcalde' => 'Alcalde',
            'concejales' => 'Concejales',
            'control interno' => 'Control Interno',
            'taller diseno grafico' => 'Taller Diseño Grafico',
            'taller diseño grafico' => 'Taller Diseño Grafico',
            'caja' => 'Caja',
            'concejo municipal' => 'Concejo Municipal',
            'entrada finanzas' => 'Entrada Finanzas',
            'director@ finanzas' => 'Directora Finanzas',
            'directora finanzas' => 'Directora Finanzas',
            'recursos humanos' => 'Recursos Humanos',
            'inspectores' => 'Inspectores Transito',
            'sala de documentos' => 'Sala de Documentos',
            'finanzas' => 'Finanzas',
            'rentas' => 'Rentas',
            'contabilidad' => 'Contabilidad',
            'tesorera' => 'Tesorera',
            'apoyo rr.hh' => 'Apoyo RR.HH',
            'apoyo rr hh' => 'Apoyo RR.HH',
            'apoyo rrhh' => 'Apoyo RR.HH',
            'meson obras' => 'Meson Obras',
            'secretaria obras' => 'Secetarias Obras',
            'secretarias obras' => 'Secetarias Obras',
            'obras' => 'Obras',
            'examenes transito' => 'Oficina Examenes',
            'oficina examenes' => 'Oficina Examenes',
            'psicotecnico' => 'Psicotecnico',
            'transito' => 'Transito',
            'director obras' => 'Director/a Obras',
            'directora obras' => 'Director/a Obras',
            'director/a obras' => 'Director/a Obras',
            'director transito' => 'Director/a Transito',
            'directora transito' => 'Director/a Transito',
            'director/a transito' => 'Director/a Transito',
            'casino' => 'Casino',
        ];

        if (isset($alias[$claveCarpeta])) {
            return $oficinas->first(fn (Oficina $o) => $o->nombre === $alias[$claveCarpeta]);
        }

        return $oficinas
            ->map(function (Oficina $oficina) use ($claveCarpeta) {
                $claveOficina = $this->normalizarClaveTexto($oficina->nombre);
                $longitud = 0;
                if (str_starts_with($claveOficina, $claveCarpeta) || str_starts_with($claveCarpeta, $claveOficina)) {
                    $longitud = min(strlen($claveOficina), strlen($claveCarpeta));
                }

                return ['oficina' => $oficina, 'longitud' => $longitud];
            })
            ->filter(fn (array $item) => $item['longitud'] > 0)
            ->sortByDesc('longitud')
            ->first()['oficina'] ?? null;
    }

    private function resolverUsuario(): ?User
    {
        $usuarioId = (int) $this->option('usuario-id');
        if ($usuarioId > 0) {
            return User::query()->find($usuarioId);
        }

        return User::query()
            ->whereHas('roles', fn ($q) => $q->where('nombre', 'encargado_inventario')->where('user_roles.estado', 'activo'))
            ->orderBy('id')
            ->first()
            ?? User::query()->orderBy('id')->first();
    }

    /**
     * Catálogos nuevos por oficina (productos distintos al genérico del inventario municipal).
     *
     * @return array<string, array{nombre: string, codigo_barras: string, plantilla_base_id: int}>
     */
    private function resolverCatalogosNuevos(string $nombreOficina): array
    {
        if (strcasecmp($nombreOficina, 'Programa Mujer jefa de Hogar') === 0) {
            return [];
        }

        if (strcasecmp($nombreOficina, 'Oficina fomento Productivo') === 0) {
            return [
                'mesa de madera' => [
                    'nombre' => 'mesa',
                    'codigo_barras' => '40',
                    'plantilla_base_id' => 208,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Oficina de emergencias') === 0) {
            return [
                'walkie talkie' => [
                    'nombre' => 'Walkie-talkie',
                    'codigo_barras' => '48',
                    'plantilla_base_id' => 236,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Seguridad Publica') === 0) {
            $base = 206;

            return [
                'aire acondicionado' => [
                    'nombre' => 'Aire Acondicionado',
                    'codigo_barras' => '43',
                    'plantilla_base_id' => $base,
                ],
                'smartphone' => [
                    'nombre' => 'smartphone',
                    'codigo_barras' => '44',
                    'plantilla_base_id' => $base,
                ],
                'nbr' => [
                    'nombre' => 'NBR',
                    'codigo_barras' => '45',
                    'plantilla_base_id' => $base,
                ],
                'monitor' => [
                    'nombre' => 'monitor',
                    'codigo_barras' => '47',
                    'plantilla_base_id' => $base,
                ],
                '_contains:smart tv' => [
                    'nombre' => 'Smart TV',
                    'codigo_barras' => '46',
                    'plantilla_base_id' => $base,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Programa Familia 2') === 0) {
            return [
                'pc all in one' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
                'estanteria 4 butacas1' => [
                    'nombre' => 'estantería mixta',
                    'codigo_barras' => '41',
                    'plantilla_base_id' => 1,
                ],
                'estanteria 5 butacas' => [
                    'nombre' => 'estantería 5 niveles',
                    'codigo_barras' => '41',
                    'plantilla_base_id' => 1,
                ],
                'estanteria con puerta 4 butacas' => [
                    'nombre' => 'estante con puertas',
                    'codigo_barras' => '41',
                    'plantilla_base_id' => 1,
                ],
                'estanteria pequeña' => [
                    'nombre' => 'mueble pequeño',
                    'codigo_barras' => '42',
                    'plantilla_base_id' => 4,
                ],
                'corechetera' => [
                    'nombre' => 'corchetera',
                    'codigo_barras' => '15',
                    'plantilla_base_id' => 25,
                ],
                'mesa' => [
                    'nombre' => 'mesa',
                    'codigo_barras' => '40',
                    'plantilla_base_id' => 208,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Oficina Vivienda') === 0) {
            return [
                'pc all in one' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
                'calculadora' => [
                    'nombre' => 'calculadora',
                    'codigo_barras' => '49',
                    'plantilla_base_id' => 26,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Programa Pequeñas Localidades') === 0) {
            return [
                'proyector' => [
                    'nombre' => 'proyector',
                    'codigo_barras' => '50',
                    'plantilla_base_id' => 21,
                ],
                'penton' => [
                    'nombre' => 'penton',
                    'codigo_barras' => '51',
                    'plantilla_base_id' => 1,
                ],
                'notebook' => [
                    'nombre' => 'notebook',
                    'codigo_barras' => '52',
                    'plantilla_base_id' => 16,
                ],
                'monitor' => [
                    'nombre' => 'monitor',
                    'codigo_barras' => '47',
                    'plantilla_base_id' => 206,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Central Telefonica') === 0) {
            return [
                'monitor' => [
                    'nombre' => 'monitor',
                    'codigo_barras' => '47',
                    'plantilla_base_id' => 230,
                ],
                'paneles central telefonica' => [
                    'nombre' => 'paneles',
                    'codigo_barras' => '53',
                    'plantilla_base_id' => 1,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Oficina de la mujer') === 0) {
            return [
                'pc all in one' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Vinculos') === 0) {
            return [
                'pc all in one' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Meson DIDECO') === 0) {
            return [
                'pc all in one' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Pasillo DIDECO') === 0) {
            return [
                'sillas unidas' => [
                    'nombre' => 'sillas unidas',
                    'codigo_barras' => '54',
                    'plantilla_base_id' => 9,
                ],
                'totem' => [
                    'nombre' => 'totem',
                    'codigo_barras' => '55',
                    'plantilla_base_id' => 16,
                ],
                'extintor' => [
                    'nombre' => 'extintor',
                    'codigo_barras' => '56',
                    'plantilla_base_id' => 1,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Adulto Mayor') === 0) {
            return [
                'pc all in one' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
                'monitor' => [
                    'nombre' => 'monitor',
                    'codigo_barras' => '47',
                    'plantilla_base_id' => 230,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Cultura-Eventos') === 0) {
            return [
                'pc all in one' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Comunicaciones') === 0) {
            return [
                'camara' => [
                    'nombre' => 'camara',
                    'codigo_barras' => '57',
                    'plantilla_base_id' => 16,
                ],
                'mesa de mezclas' => [
                    'nombre' => 'mesa de mezcla',
                    'codigo_barras' => '58',
                    'plantilla_base_id' => 152,
                ],
                'mesa de mezcla' => [
                    'nombre' => 'mesa de mezcla',
                    'codigo_barras' => '58',
                    'plantilla_base_id' => 152,
                ],
                'microfono' => [
                    'nombre' => 'microfono',
                    'codigo_barras' => '59',
                    'plantilla_base_id' => 152,
                ],
                'estabilizador' => [
                    'nombre' => 'estabilizador',
                    'codigo_barras' => '60',
                    'plantilla_base_id' => 16,
                ],
                'pc' => [
                    'nombre' => 'pc',
                    'codigo_barras' => '61',
                    'plantilla_base_id' => 16,
                ],
                'pc all in one' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Prodesal') === 0) {
            return [
                'refrigerador pequeno' => [
                    'nombre' => 'refrigerador',
                    'codigo_barras' => '62',
                    'plantilla_base_id' => 19,
                ],
                'refrigerador pequeño' => [
                    'nombre' => 'refrigerador',
                    'codigo_barras' => '62',
                    'plantilla_base_id' => 19,
                ],
                'pc all in one' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
                'notebook' => [
                    'nombre' => 'notebook',
                    'codigo_barras' => '52',
                    'plantilla_base_id' => 390,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Juez Policia Local') === 0) {
            return [
                'maquina de escribir' => [
                    'nombre' => 'maquina de escribir',
                    'codigo_barras' => '63',
                    'plantilla_base_id' => 368,
                ],
                'caja de seguridad' => [
                    'nombre' => 'caja de seguridad',
                    'codigo_barras' => '64',
                    'plantilla_base_id' => 1,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Movilidad') === 0) {
            return [
                'mesa plegable' => [
                    'nombre' => 'mesa plegable',
                    'codigo_barras' => '67',
                    'plantilla_base_id' => 220,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'SECPLAN') === 0) {
            return [
                'plotter' => [
                    'nombre' => 'plotter',
                    'codigo_barras' => '68',
                    'plantilla_base_id' => 18,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'OLN') === 0) {
            return [
                'caballete' => [
                    'nombre' => 'caballete',
                    'codigo_barras' => '69',
                    'plantilla_base_id' => 39,
                ],
                'mesa pequena' => [
                    'nombre' => 'mesa pequeña',
                    'codigo_barras' => '70',
                    'plantilla_base_id' => 220,
                ],
                'mesa pequeña' => [
                    'nombre' => 'mesa pequeña',
                    'codigo_barras' => '70',
                    'plantilla_base_id' => 220,
                ],
                'silla pequena' => [
                    'nombre' => 'silla pequeña',
                    'codigo_barras' => '71',
                    'plantilla_base_id' => 9,
                ],
                'silla pequeña' => [
                    'nombre' => 'silla pequeña',
                    'codigo_barras' => '71',
                    'plantilla_base_id' => 9,
                ],
                'telon' => [
                    'nombre' => 'telon',
                    'codigo_barras' => '72',
                    'plantilla_base_id' => 39,
                ],
                'mesa plegable' => [
                    'nombre' => 'mesa plegable',
                    'codigo_barras' => '67',
                    'plantilla_base_id' => 220,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Lobby Alcaldia') === 0) {
            return [
                'sillon' => [
                    'nombre' => 'sillon',
                    'codigo_barras' => '73',
                    'plantilla_base_id' => 4,
                ],
                'maqueta' => [
                    'nombre' => 'maqueta',
                    'codigo_barras' => '74',
                    'plantilla_base_id' => 4,
                ],
                'paneles movibles' => [
                    'nombre' => 'paneles movibles',
                    'codigo_barras' => '75',
                    'plantilla_base_id' => 400,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Pasillo Finanzas y Juez') === 0) {
            return [
                'scanner huella dactilar-biometrico' => [
                    'nombre' => 'scanner biometrico',
                    'codigo_barras' => '76',
                    'plantilla_base_id' => 21,
                ],
                'paneles movibles' => [
                    'nombre' => 'paneles movibles',
                    'codigo_barras' => '75',
                    'plantilla_base_id' => 400,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Concejales') === 0) {
            return [
                'cajon' => [
                    'nombre' => 'urna',
                    'codigo_barras' => '77',
                    'plantilla_base_id' => 1,
                ],
                'urna' => [
                    'nombre' => 'urna',
                    'codigo_barras' => '77',
                    'plantilla_base_id' => 1,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Taller Diseño Grafico') === 0) {
            return [
                'guillotina' => [
                    'nombre' => 'guillotina',
                    'codigo_barras' => '78',
                    'plantilla_base_id' => 220,
                ],
                'tapete de cortes' => [
                    'nombre' => 'tapete de cortes',
                    'codigo_barras' => '79',
                    'plantilla_base_id' => 220,
                ],
                'scanner de imagenes' => [
                    'nombre' => 'scanner',
                    'codigo_barras' => '12',
                    'plantilla_base_id' => 21,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Caja') === 0) {
            return [
                'cajonera' => [
                    'nombre' => 'cajonera',
                    'codigo_barras' => '81',
                    'plantilla_base_id' => 342,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Concejo Municipal') === 0) {
            return [
                'tripode' => [
                    'nombre' => 'tripode',
                    'codigo_barras' => '82',
                    'plantilla_base_id' => 508,
                ],
                'baul' => [
                    'nombre' => 'baul',
                    'codigo_barras' => '83',
                    'plantilla_base_id' => 220,
                ],
                'receptor de microfonos' => [
                    'nombre' => 'receptor de microfonos',
                    'codigo_barras' => '84',
                    'plantilla_base_id' => 508,
                ],
                'receptor de microfonos modelo Beyerdynamic Quinta CU' => [
                    'nombre' => 'receptor de microfonos',
                    'codigo_barras' => '84',
                    'plantilla_base_id' => 508,
                ],
                'telon (marca quartet)' => [
                    'nombre' => 'telon',
                    'codigo_barras' => '72',
                    'plantilla_base_id' => 957,
                ],
                'gas de 15 kilos' => [
                    'nombre' => 'cilindro de gas',
                    'codigo_barras' => '11',
                    'plantilla_base_id' => 20,
                ],
                'gas de 5 kilos' => [
                    'nombre' => 'cilindro de gas',
                    'codigo_barras' => '11',
                    'plantilla_base_id' => 20,
                ],
                'camara' => [
                    'nombre' => 'camara',
                    'codigo_barras' => '57',
                    'plantilla_base_id' => 498,
                ],
                'estandarte' => [
                    'nombre' => 'estandarte',
                    'codigo_barras' => '86',
                    'plantilla_base_id' => 220,
                ],
                'podio' => [
                    'nombre' => 'podio',
                    'codigo_barras' => '87',
                    'plantilla_base_id' => 220,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Recursos Humanos') === 0) {
            return [
                'cajonera' => [
                    'nombre' => 'cajonera',
                    'codigo_barras' => '81',
                    'plantilla_base_id' => 342,
                ],
                'reloj' => [
                    'nombre' => 'reloj',
                    'codigo_barras' => '85',
                    'plantilla_base_id' => 220,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Inspectores Transito') === 0) {
            return [
                'cajonera' => [
                    'nombre' => 'cajonera',
                    'codigo_barras' => '81',
                    'plantilla_base_id' => 342,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Finanzas') === 0) {
            return [
                'cajonera' => [
                    'nombre' => 'cajonera',
                    'codigo_barras' => '81',
                    'plantilla_base_id' => 342,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Rentas') === 0) {
            return [
                'cajonera' => [
                    'nombre' => 'cajonera',
                    'codigo_barras' => '81',
                    'plantilla_base_id' => 342,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Contabilidad') === 0) {
            return [
                'cajonera' => [
                    'nombre' => 'cajonera',
                    'codigo_barras' => '81',
                    'plantilla_base_id' => 342,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Secetarias Obras') === 0) {
            return [
                'cajonera' => [
                    'nombre' => 'cajonera',
                    'codigo_barras' => '81',
                    'plantilla_base_id' => 342,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Obras') === 0) {
            return [
                'casco de seguridad' => [
                    'nombre' => 'casco de seguridad',
                    'codigo_barras' => '88',
                    'plantilla_base_id' => 448,
                ],
                'tablet' => [
                    'nombre' => 'tablet',
                    'codigo_barras' => '89',
                    'plantilla_base_id' => 16,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Oficina Examenes') === 0) {
            return [
                'foco' => [
                    'nombre' => 'foco',
                    'codigo_barras' => '90',
                    'plantilla_base_id' => 220,
                ],
                'servidor' => [
                    'nombre' => 'servidor',
                    'codigo_barras' => '91',
                    'plantilla_base_id' => 16,
                ],
                'sistema de alimentacion ininterrumpida' => [
                    'nombre' => 'ups',
                    'codigo_barras' => '92',
                    'plantilla_base_id' => 16,
                ],
                'sistema de alimentacion ininterrumpida modelo (apc back-ups pro 1500.)' => [
                    'nombre' => 'ups',
                    'codigo_barras' => '92',
                    'plantilla_base_id' => 16,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Psicotecnico') === 0) {
            return [
                'audifonos' => [
                    'nombre' => 'audifonos',
                    'codigo_barras' => '93',
                    'plantilla_base_id' => 16,
                ],
                'consola psicotecnica' => [
                    'nombre' => 'consola psicotecnica',
                    'codigo_barras' => '94',
                    'plantilla_base_id' => 220,
                ],
                'consola psicotecnica modelo (petrinovic ats integrado)' => [
                    'nombre' => 'consola psicotecnica',
                    'codigo_barras' => '94',
                    'plantilla_base_id' => 220,
                ],
                'pedal de reactimetria' => [
                    'nombre' => 'pedal de reactimetria',
                    'codigo_barras' => '95',
                    'plantilla_base_id' => 220,
                ],
                'visiometro' => [
                    'nombre' => 'visiometro',
                    'codigo_barras' => '96',
                    'plantilla_base_id' => 220,
                ],
                'visiometro modelo(petrinovic vai 2001)' => [
                    'nombre' => 'visiometro',
                    'codigo_barras' => '96',
                    'plantilla_base_id' => 220,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Transito') === 0) {
            return [
                'modulo de llamado' => [
                    'nombre' => 'modulo de llamado',
                    'codigo_barras' => '97',
                    'plantilla_base_id' => 461,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Director/a Obras') === 0) {
            return [
                'gps' => [
                    'nombre' => 'gps',
                    'codigo_barras' => '98',
                    'plantilla_base_id' => 282,
                ],
                'taquillera' => [
                    'nombre' => 'taquillera',
                    'codigo_barras' => '99',
                    'plantilla_base_id' => 1,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Director/a Transito') === 0) {
            return [
                'odometro de rueda' => [
                    'nombre' => 'odometro de rueda',
                    'codigo_barras' => '100',
                    'plantilla_base_id' => 282,
                ],
                'laminadora' => [
                    'nombre' => 'laminadora',
                    'codigo_barras' => '101',
                    'plantilla_base_id' => 18,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Casino') === 0) {
            return [
                'batidora' => [
                    'nombre' => 'batidora',
                    'codigo_barras' => '102',
                    'plantilla_base_id' => 572,
                ],
                'cocina modular' => [
                    'nombre' => 'cocina modular',
                    'codigo_barras' => '103',
                    'plantilla_base_id' => 1,
                ],
                'hervidor' => [
                    'nombre' => 'hervidor',
                    'codigo_barras' => '104',
                    'plantilla_base_id' => 572,
                ],
                'silla comedor' => [
                    'nombre' => 'silla comedor',
                    'codigo_barras' => '105',
                    'plantilla_base_id' => 9,
                ],
                'microondas' => [
                    'nombre' => 'microondas',
                    'codigo_barras' => '106',
                    'plantilla_base_id' => 572,
                ],
            ];
        }

        return [];
    }

    /**
     * @return array<string, array{nombre: string, codigo_barras: string, plantilla_base_id: int}>
     */
    private function resolverCatalogosPorArchivo(string $nombreOficina): array
    {
        if (strcasecmp($nombreOficina, 'Programa Familia 1') === 0) {
            return [
                'pc all in one.jpeg' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
                'estante 4 butacas 2.jpeg' => [
                    'nombre' => 'estantería mixta',
                    'codigo_barras' => '41',
                    'plantilla_base_id' => 1,
                ],
                'estante con puertas 4 butacas.jpeg' => [
                    'nombre' => 'estante con puertas',
                    'codigo_barras' => '41',
                    'plantilla_base_id' => 1,
                ],
                'silla de oficina2.jpeg' => [
                    'nombre' => 'silla oficina visita',
                    'codigo_barras' => '5',
                    'plantilla_base_id' => 9,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Oficina Vivienda') === 0) {
            return [
                'silla de oficina2.jpeg' => [
                    'nombre' => 'silla oficina visita',
                    'codigo_barras' => '5',
                    'plantilla_base_id' => 9,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Meson DIDECO') === 0) {
            return [
                'pc all in one 2.jpeg' => [
                    'nombre' => 'monitor',
                    'codigo_barras' => '47',
                    'plantilla_base_id' => 230,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Cultura-Eventos') === 0) {
            return [
                'pc all in one.jpeg' => [
                    'nombre' => 'monitor',
                    'codigo_barras' => '47',
                    'plantilla_base_id' => 230,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Juez Policia Local') === 0) {
            return [
                'corchetera(estado mala).jpeg' => [
                    'nombre' => 'corchetera',
                    'codigo_barras' => '15',
                    'plantilla_base_id' => 25,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Movilidad') === 0) {
            return [
                'pc all in one 2 (estado malo).jpeg' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
                'teclado 2 (estado malo).jpeg' => [
                    'nombre' => 'teclado',
                    'codigo_barras' => '24',
                    'plantilla_base_id' => 43,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Medio Ambiente') === 0) {
            return [
                'pc all in one.jpeg' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Oficina de emergencias') === 0) {
            return [
                'pc all in one.jpeg' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
                'impresora HP OficeJet PRO 8600.jpeg' => [
                    'nombre' => 'Impresora',
                    'codigo_barras' => '36',
                    'plantilla_base_id' => 18,
                ],
                'estanteria 4 butacas.jpeg' => [
                    'nombre' => 'estantería 4 niveles',
                    'codigo_barras' => '41',
                    'plantilla_base_id' => 1,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Taller Diseño Grafico') === 0) {
            return [
                'estante.jpeg' => [
                    'nombre' => 'guillotina',
                    'codigo_barras' => '78',
                    'plantilla_base_id' => 220,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Concejo Municipal') === 0) {
            return [
                'estante 4.jpeg' => [
                    'nombre' => 'cajonera',
                    'codigo_barras' => '81',
                    'plantilla_base_id' => 342,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Entrada Finanzas') === 0) {
            return [
                'monitor.jpeg' => [
                    'nombre' => 'PC-ALL-IN-ONE',
                    'codigo_barras' => '8',
                    'plantilla_base_id' => 16,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Finanzas') === 0) {
            return [
                // Fotos etiquetadas AIO pero son monitores sueltos.
                'pc all in one 2.jpeg' => [
                    'nombre' => 'monitor',
                    'codigo_barras' => '47',
                    'plantilla_base_id' => 230,
                ],
                'pc all in one 3.jpeg' => [
                    'nombre' => 'monitor',
                    'codigo_barras' => '47',
                    'plantilla_base_id' => 230,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Secetarias Obras') === 0) {
            return [
                'pc all in one 3.jpeg' => [
                    'nombre' => 'monitor',
                    'codigo_barras' => '47',
                    'plantilla_base_id' => 230,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Director/a Transito') === 0) {
            return [
                // Archivo mal nombrado: es laminadora (caja PL-1310), no scanner.
                'scanner.jpeg' => [
                    'nombre' => 'laminadora',
                    'codigo_barras' => '101',
                    'plantilla_base_id' => 18,
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Seguridad Publica') !== 0) {
            return [];
        }

        return [
            'PC-ALL-IN-ONE.jpeg' => [
                'nombre' => 'monitor',
                'codigo_barras' => '47',
                'plantilla_base_id' => 206,
            ],
        ];
    }

    /**
     * @return array<string, int>
     */
    private function resolverRepeticionesPorOficina(string $nombreOficina): array
    {
        if (strcasecmp($nombreOficina, 'Programa Familia 1') === 0) {
            return [
                'silla de oficina1.jpeg' => 6,
            ];
        }

        if (strcasecmp($nombreOficina, 'Sala de Documentos') === 0) {
            return [
                // Dos conos apilados en la misma foto.
                'conos.jpeg' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Seguridad Publica') !== 0) {
            return [];
        }

        return [
            'NBR.jpeg' => 4,
        ];
    }

    /**
     * @return array<string, int>
     */
    private function resolverIndicesPorOficina(string $nombreOficina): array
    {
        if (strcasecmp($nombreOficina, 'Pasillo DIDECO') === 0) {
            return [
                'estanteria.jpeg' => 3,
                'estanteria 2.jpeg' => 4,
            ];
        }

        if (strcasecmp($nombreOficina, 'Prodesal') === 0) {
            return [
                'pc all in one.jpeg' => 2,
                'pc all in one 2.jpeg' => 1,
            ];
        }

        if (strcasecmp($nombreOficina, 'Juez Policia Local') === 0) {
            return [
                'sillas unidas.jpeg' => 1,
                'sillas unidas 2.jpeg' => 2,
                'sillas unidas 3.jpeg' => 3,
                'sillas unidas 4.jpeg' => 4,
                'sillas unidas 5.jpeg' => 5,
                'sillas unidas 6.jpeg' => 6,
            ];
        }

        if (strcasecmp($nombreOficina, 'Movilidad') === 0) {
            return [
                'pc all in one 2 (estado malo).jpeg' => 2,
                'teclado 2 (estado malo).jpeg' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Secretaria Municipal') === 0) {
            return [
                // Orden de disco procesa "IP 3" antes que "Ip"; forzar cupo libre para la unidad restante.
                'telefono Ip.jpeg' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'SECPLAN') === 0) {
            return [
                'mesa.jpeg' => 1,
                'mesa 1.jpeg' => 2,
                // Dos archivos numerados como "3"; el bueno SECPLAN va como unidad 4.
                'telefono ip 3 (estado malo).jpeg' => 3,
                'Telefono IP 3.jpeg' => 4,
                'telefono IP 5 (estado malo).txt' => 5,
                // Segunda unidad del par de teclados malos (misma foto; estaban unidos).
                'teclado 3(estado malo) - copia.jpeg' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'OLN') === 0) {
            return [
                'ventilador.jpeg' => 1,
                'ventilador 1.jpeg' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Pasillo Transito-registro civil-discapacidad') === 0) {
            return [
                'sillas unidas.jpeg' => 1,
                'sillas unidas 2.jpeg' => 2,
                'sillas unidas 3.jpeg' => 3,
                'sillas unidas 4.jpeg' => 4,
            ];
        }

        if (strcasecmp($nombreOficina, 'Concejales') === 0) {
            return [
                'impresora 01.jpeg' => 1,
                'impresora (mala).jpeg' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Taller Diseño Grafico') === 0) {
            return [
                // Disco procesa estante.jpeg (→ guillotina) antes que guillotina.jpeg.
                'guillotina.jpeg' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Concejo Municipal') === 0) {
            return [
                // Orden alfabético del disco: "... 2" antes que sin sufijo.
                'gas de 15 kilos 2.jpeg' => 1,
                'gas de 15 kilos.jpeg' => 2,
                'gas de 5 kilos 2.jpeg' => 3,
                'gas de 5 kilos.jpeg' => 4,
                // Remapeado a cajonera; el "4" del nombre no aplica.
                'estante 4.jpeg' => 1,
                // Complemento sin foto: estandarte 2 antes que estandarte.
                'estandarte 2.txt' => 1,
                'estandarte.txt' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Entrada Finanzas') === 0) {
            return [
                // Orden alfabético: (pequeño) 2, (pequeño), 2, sin número.
                'estante (pequeño) 2.jpeg' => 1,
                'estante (pequeño).jpeg' => 2,
                'estante 2.jpeg' => 3,
                'estante.jpeg' => 4,
                // monitor.jpeg es ThinkCentre AIO; disco lo procesa antes que "pc all in one*".
                'monitor.jpeg' => 1,
                'pc all in one 2.jpeg' => 2,
                'pc all in one.jpeg' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'Directora Finanzas') === 0) {
            return [
                'estante (pequeño).jpeg' => 1,
                'estante 2.jpeg' => 2,
                'estante.jpeg' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'Recursos Humanos') === 0) {
            return [
                // Orden alfabético: "(pequeño)  2" (doble espacio), "(pequeño)", sin número.
                'estante (pequeño)  2.jpeg' => 1,
                'estante (pequeño).jpeg' => 2,
                'estante.jpeg' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'Inspectores Transito') === 0) {
            return [
                // Sufijos numerados se procesan antes que el archivo sin número; remapeo secuencial.
                'cajonera 2.jpeg' => 1,
                'cajonera.jpeg' => 2,
                'corchetera 2.jpeg' => 1,
                'corchetera.jpeg' => 2,
                'escritorio 2.jpeg' => 1,
                'escritorio 3.jpeg' => 2,
                'escritorio.jpeg' => 3,
                'mouse 2.jpeg' => 1,
                'mouse.jpeg' => 2,
                'pc all in one 2.jpeg' => 1,
                'pc all in one.jpeg' => 2,
                'pc all in one 3.txt' => 3,
                'perforadora 2.jpeg' => 1,
                'perforadora.jpeg' => 2,
                'scanner 2.jpeg' => 1,
                'scanner.jpeg' => 2,
                'silla ergonomica 2.jpeg' => 1,
                'silla ergonomica 3.jpeg' => 2,
                'silla ergonomica 4.jpeg' => 3,
                'silla ergonomica.jpeg' => 4,
                // teclado 3/4/5 = misma foto (3 teclados unidos en el piso).
                'teclado 2.jpeg' => 1,
                'teclado 3.jpeg' => 2,
                'teclado 4.jpeg' => 3,
                'teclado 5.jpeg' => 4,
                'teclado.jpeg' => 5,
            ];
        }

        if (strcasecmp($nombreOficina, 'Sala de Documentos') === 0) {
            return [
                // Orden alfabético: "impresora (mala) 3", "impresora(mala) 2", "impresora(mala)".
                'impresora (mala) 3.jpeg' => 1,
                'impresora(mala) 2.jpeg' => 2,
                'impresora(mala).jpeg' => 3,
                'estante 2.jpeg' => 1,
                'estante.jpeg' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Finanzas') === 0) {
            return [
                // Remanente tras separar Rentas/Contabilidad/Tesorera/Apoyo RR.HH.
                'basurero 3.jpeg' => 1,
                'basurero 4.jpeg' => 2,
                'escritorio 3.jpeg' => 1,
                'estante 2.jpeg' => 1,
                'estante 3.jpeg' => 2,
                'estante.jpeg' => 3,
                'mesa 2.jpeg' => 1,
                'pc 2.jpeg' => 1,
                'silla ergonomica 3.jpeg' => 1,
                'ventilador (malo).jpeg' => 1,
                'ventilador 2.jpeg' => 2,
                'ventilador 3.jpeg' => 3,
                'ventilador.jpeg' => 4,
            ];
        }

        if (strcasecmp($nombreOficina, 'Rentas') === 0) {
            return [
                'basurero 2.jpeg' => 1,
                'basurero.jpeg' => 2,
                'escritorio 2.jpeg' => 1,
                'escritorio.jpeg' => 2,
                'estante (pequeño) 2.jpeg' => 1,
                'estante (pequeño).jpeg' => 2,
                'perforadora.jpeg' => 1,
                'perforadora 2.txt' => 2,
                'silla de oficina 2.jpeg' => 1,
                'silla de oficina.jpeg' => 2,
                'silla ergonomica 2.jpeg' => 1,
                'silla ergonomica.jpeg' => 2,
                'telefono ip 2.jpeg' => 1,
                'telefono ip.jpeg' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Tesorera') === 0) {
            return [
                'corchetera 2.jpeg' => 1,
                'corchetera.jpeg' => 2,
                'corchetera.txt' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'Apoyo RR.HH') === 0) {
            return [
                'estante 2.jpeg' => 1,
                'estante.jpeg' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Meson Obras') === 0) {
            return [
                'corchetera 2.jpeg' => 1,
                'corchetera.jpeg' => 2,
                'estante 2.jpeg' => 1,
                'estante.jpeg' => 2,
                'plotter modelo (HP DesignJet T830 MFP).jpeg' => 1,
                'plotter.jpeg' => 2,
                'ventilador 2.jpeg' => 1,
                'ventilador.jpeg' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Secetarias Obras') === 0) {
            return [
                'calculadora 2.jpeg' => 1,
                'calculadora.jpeg' => 2,
                'corchetera 2.jpeg' => 1,
                'corchetera 3.jpeg' => 2,
                'corechetera.jpeg' => 3,
                'escritorio 2.jpeg' => 1,
                'escritorio 3.jpeg' => 2,
                'escritorio.jpeg' => 3,
                'estante 2.jpeg' => 1,
                'estante.jpeg' => 2,
                'mouse 2.jpeg' => 1,
                'mouse 3.jpeg' => 2,
                'mouse.jpeg' => 3,
                'pc all in one 2.jpeg' => 1,
                'pc all in one.jpeg' => 2,
                'pc all in one 3.jpeg' => 1, // remapeado a monitor
                'silla ergonomica 2.jpeg' => 1,
                'silla ergonomica 3.jpeg' => 2,
                'silla ergonomica.jpeg' => 3,
                'teclado 2.jpeg' => 1,
                'teclado 3.jpeg' => 2,
                'teclado.jpeg' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'Obras') === 0) {
            return [
                'basurero 2.jpeg' => 1,
                'basurero 3.jpeg' => 2,
                'basurero 4.jpeg' => 3,
                'basurero.jpeg' => 4,
                'casco de seguridad 2.jpeg' => 1,
                'casco de seguridad 3.jpeg' => 2,
                'casco de seguridad 4.jpeg' => 3,
                'casco de seguridad.jpeg' => 4,
                'corchetera 2.jpeg' => 1,
                'corchetera 3.jpeg' => 2,
                'corchetera 4.jpeg' => 3,
                'corchetera.jpeg' => 4,
                'escritorio 2.jpeg' => 1,
                'escritorio 3.jpeg' => 2,
                'escritorio 4.jpeg' => 3,
                'escritorio 5.jpeg' => 4,
                'escritorio.jpeg' => 5,
                'estante 2.jpeg' => 1,
                'estante 3.jpeg' => 2,
                'estante 4.jpeg' => 3,
                'estante 5.jpeg' => 4,
                'estante.jpeg' => 5,
                'monitor 2.jpeg' => 1,
                'monitor 3.jpeg' => 2,
                'monitor.jpeg' => 3,
                'mouse 2.jpeg' => 1,
                'mouse 3.jpeg' => 2,
                'mouse 4.jpeg' => 3,
                'mouse.jpeg' => 4,
                'notebook 2.jpeg' => 1,
                'notebook.jpeg' => 2,
                'pc all in one 2.jpeg' => 1,
                'pc all in one(malo).jpeg' => 2,
                'pc all in one.jpeg' => 3,
                'perforadora 2.jpeg' => 1,
                'perforadora 3.jpeg' => 2,
                'perforadora 4.jpeg' => 3,
                'perforadora.jpeg' => 4,
                'silla de oficina 2.jpeg' => 1,
                'silla de oficina 3.jpeg' => 2,
                'silla de oficina.jpeg' => 3,
                'silla ergonomica 2.jpeg' => 1,
                'silla ergonomica 3.jpeg' => 2,
                'silla ergonomica 4.jpeg' => 3,
                'silla ergonomica.jpeg' => 4,
                'teclado 2.jpeg' => 1,
                'teclado 3.jpeg' => 2,
                'teclado.jpeg' => 3,
                'telefono ip 2.jpeg' => 1,
                'telefono ip 3.jpeg' => 2,
                'telefono ip.jpeg' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'Oficina Examenes') === 0) {
            return [
                'camara 2.jpeg' => 1,
                'camara.jpeg' => 2,
                'escritorio 2.jpeg' => 1,
                'escritorio 3.jpeg' => 2,
                'escritorio 4.jpeg' => 3,
                'escritorio 5.jpeg' => 4,
                'escritorio.jpeg' => 5,
                'foco 2.jpeg' => 1,
                'foco 3.jpeg' => 2,
                'foco.jpeg' => 3,
                'mouse 2.jpeg' => 1,
                'mouse 3.jpeg' => 2,
                'mouse.jpeg' => 3,
                'pc all in one 2.jpeg' => 1,
                'pc all in one 3.jpeg' => 2,
                'pc all in one 4.jpeg' => 3,
                'pc all in one 5.jpeg' => 4,
                'pc all in one.jpeg' => 5,
                'pc all in one 6.jpeg' => 6,
                'silla de oficina 2.jpeg' => 1,
                'silla de oficina 3.jpeg' => 2,
                'silla de oficina 4.jpeg' => 3,
                'silla de oficina 5.jpeg' => 4,
                'silla de oficina.jpeg' => 5,
                'teclado 2.jpeg' => 1,
                'teclado 3.jpeg' => 2,
                'teclado.jpeg' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'Psicotecnico') === 0) {
            return [
                'notebook 1.jpeg' => 1,
                'notebook 2.jpeg' => 2,
                'silla de oficina 2.jpeg' => 1,
                'silla de oficina 3.jpeg' => 2,
                'silla de oficina.jpeg' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'Transito') === 0) {
            return [
                // Orden alfabético: numerados antes que sin sufijo; remap a cupos 1..n.
                'basurero 2.jpeg' => 1,
                'basurero 3.jpeg' => 2,
                'basurero 4.jpeg' => 3,
                'basurero.jpeg' => 4,
                'cajonera 2.jpeg' => 1,
                'cajonera.jpeg' => 2,
                'calculadora 2.jpeg' => 1,
                'calculadora 3.jpeg' => 2,
                'calculadora.jpeg' => 3,
                'corchetera 2.jpeg' => 1,
                'corchetera 3.jpeg' => 2,
                'corchetera 4.jpeg' => 3,
                'corchetera.jpeg' => 4,
                'esccritorio 3.jpeg' => 1,
                'escritorio 2.jpeg' => 2,
                'escritorio 3.jpeg' => 3,
                'escritorio.jpeg' => 4,
                'escritorio 5.txt' => 5,
                'estante 2.jpeg' => 1,
                'estante 3.jpeg' => 2,
                'estante 4.jpeg' => 3,
                'estante.jpeg' => 4,
                'impresora 2.jpeg' => 1,
                'impresora 3.jpeg' => 2,
                'impresora 4.jpeg' => 3,
                'impresora 5.jpeg' => 4,
                'impresora.jpeg' => 5,
                'mouse 2.jpeg' => 1,
                'mouse 3.jpeg' => 2,
                'mouse 4.jpeg' => 3,
                'mouse.jpeg' => 4,
                'pc all in one 2.jpeg' => 1,
                'pc all in one 3.jpeg' => 2,
                'pc all in one 4.jpeg' => 3,
                'pc all in one.jpeg' => 4,
                'perforadora 2.jpeg' => 1,
                'perforadora 3.jpeg' => 2,
                'perforadora.jpeg' => 3,
                'silla de oficina 3.jpeg' => 1,
                'silla de oficina 4.jpeg' => 2,
                'silla de oficina 5.jpeg' => 3,
                'silla de oficina 6.jpeg' => 4,
                'silla de oficina.jpeg' => 5,
                // Ya existe unidad 1 (#1654); continuar desde 2.
                'silla ergonomica 2.jpeg' => 2,
                'silla ergonomica 3.jpeg' => 3,
                'silla ergonomica 4.jpeg' => 4,
                'silla ergonomica.jpeg' => 5,
                'silla unida 2.jpeg' => 1,
                'sillas unidas.jpeg' => 2,
                'teclado 2.jpeg' => 1,
                'teclado 3.jpeg' => 2,
                'teclado 4.jpeg' => 3,
                'teclado.jpeg' => 4,
                'telefono ip 2.jpeg' => 1,
                'telefono ip 3.jpeg' => 2,
                'telefono ip 4.jpeg' => 3,
                'telefono ip.jpeg' => 4,
            ];
        }

        if (strcasecmp($nombreOficina, 'Director/a Obras') === 0) {
            return [
                'estante 2.jpeg' => 1,
                'estante.jpeg' => 2,
                'impresora 2.jpeg' => 1,
                'impresora.jpeg' => 2,
                'radio 2.jpeg' => 1,
                'radio 3.jpeg' => 2,
                'radio 4.jpeg' => 3,
                'radio 5.jpeg' => 4,
                'radio 6.jpeg' => 5,
                'radio 7.jpeg' => 6,
                'radio.jpeg' => 7,
                'silla de oficina 2.jpeg' => 1,
                'silla de oficina 3.jpeg' => 2,
                'silla de oficina.jpeg' => 3,
            ];
        }

        if (strcasecmp($nombreOficina, 'Director/a Transito') === 0) {
            return [
                'estante 2.jpeg' => 1,
                'estante.jpeg' => 2,
                // Ya existe unidad 1 (#1749 Epson L5590).
                'impresora 2.txt' => 2,
                'silla de oficina 2.jpeg' => 1,
                'silla de oficina.jpeg' => 2,
            ];
        }

        if (strcasecmp($nombreOficina, 'Casino') === 0) {
            $indices = [
                'mesa 10.jpeg' => 1,
                'mesa 2.jpeg' => 2,
                'mesa 3.jpeg' => 3,
                'mesa 4.jpeg' => 4,
                'mesa 5.jpeg' => 5,
                'mesa 6.jpeg' => 6,
                'mesa 7.jpeg' => 7,
                'mesa 8.jpeg' => 8,
                'mesa 9.jpeg' => 9,
                'mesa.jpeg' => 10,
                'silla comedor 2.jpeg' => 1,
                'silla comedor 3.jpeg' => 2,
                'silla comedor 4.jpeg' => 3,
                'silla comedor 5.jpeg' => 4,
                'silla comedor.jpeg' => 5,
                'silla de oficina 10.jpeg' => 1,
                'silla de oficina 11.jpeg' => 2,
                'silla de oficina 12.jpeg' => 3,
                'silla de oficina 2.jpeg' => 4,
                'silla de oficina 3.jpeg' => 5,
                'silla de oficina 4.jpeg' => 6,
                'silla de oficina 5.jpeg' => 7,
                'silla de oficina 6.jpeg' => 8,
                'silla de oficina 7.jpeg' => 9,
                'silla de oficina 8.jpeg' => 10,
                'silla de oficina 9.jpeg' => 11,
                'silla de oficina.jpeg' => 12,
            ];

            for ($i = 6; $i <= 25; $i++) {
                $indices["silla comedor {$i}.txt"] = $i;
            }

            return $indices;
        }

        return [];
    }

    /**
     * Marca y descripción resumida por archivo (observadas en fotos de la oficina).
     *
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasPorOficina(string $nombreOficina, string $carpeta = ''): array
    {
        if (strcasecmp($nombreOficina, 'Programa Familia 1') === 0) {
            return $this->resolverFichasProgramaFamilia1();
        }

        if (strcasecmp($nombreOficina, 'Programa Familia 2') === 0) {
            return $this->resolverFichasProgramaFamilia2();
        }

        if (strcasecmp($nombreOficina, 'Oficina Vivienda') === 0) {
            return $this->resolverFichasOficinaVivienda();
        }

        if (strcasecmp($nombreOficina, 'Programa Pequeñas Localidades') === 0) {
            return $this->resolverFichasProgramaPequenasLocalidades();
        }

        if (strcasecmp($nombreOficina, 'Central Telefonica') === 0) {
            return $this->resolverFichasCentralTelefonica();
        }

        if (strcasecmp($nombreOficina, 'Oficina de la mujer') === 0) {
            return $this->resolverFichasOficinaDeLaMujer();
        }

        if (strcasecmp($nombreOficina, 'Vinculos') === 0) {
            return $this->resolverFichasVinculos();
        }

        if (strcasecmp($nombreOficina, 'Meson DIDECO') === 0) {
            return $this->resolverFichasMesonDideco();
        }

        if (strcasecmp($nombreOficina, 'Pasillo DIDECO') === 0) {
            return $this->resolverFichasPasilloDideco();
        }

        if (strcasecmp($nombreOficina, 'Adulto Mayor') === 0) {
            return $this->resolverFichasAdultoMayor();
        }

        if (strcasecmp($nombreOficina, 'Cultura-Eventos') === 0) {
            return $this->resolverFichasCulturaEventos();
        }

        if (strcasecmp($nombreOficina, 'Comunicaciones') === 0) {
            return $this->resolverFichasComunicaciones();
        }

        if (strcasecmp($nombreOficina, 'Prodesal') === 0) {
            return $this->resolverFichasProdesal();
        }

        if (strcasecmp($nombreOficina, 'Discapacidad') === 0) {
            return $this->resolverFichasDiscapacidad();
        }

        if (strcasecmp($nombreOficina, 'Juez Policia Local') === 0) {
            return $this->resolverFichasJuezPoliciaLocal();
        }

        if (strcasecmp($nombreOficina, 'Movilidad') === 0) {
            return $this->resolverFichasMovilidad();
        }

        if (strcasecmp($nombreOficina, 'Partes') === 0) {
            return $this->resolverFichasPartes();
        }

        if (strcasecmp($nombreOficina, 'Secretaria Municipal') === 0) {
            return $this->resolverFichasSecretariaMunicipal();
        }

        if (strcasecmp($nombreOficina, 'Registro Social de hogares') === 0) {
            return $this->resolverFichasRegistroSocialDeHogares();
        }

        if (strcasecmp($nombreOficina, 'SECPLAN') === 0) {
            return $this->resolverFichasSecplan();
        }

        if (strcasecmp($nombreOficina, 'OLN') === 0) {
            return $this->resolverFichasOln();
        }

        if (strcasecmp($nombreOficina, 'Abogado/a') === 0) {
            return $this->resolverFichasAbogadoA();
        }

        if (strcasecmp($nombreOficina, 'Meson Alcaldia') === 0) {
            return $this->resolverFichasMesonAlcaldia();
        }

        if (strcasecmp($nombreOficina, 'Lobby Alcaldia') === 0) {
            return $this->resolverFichasLobbyAlcaldia();
        }

        if (strcasecmp($nombreOficina, 'Pasillo Finanzas y Juez') === 0) {
            return $this->resolverFichasPasilloFinanzasYJuez();
        }

        if (strcasecmp($nombreOficina, 'Jefe Gabinete') === 0) {
            return $this->resolverFichasJefeGabinete();
        }

        if (strcasecmp($nombreOficina, 'Administradora') === 0) {
            return $this->resolverFichasAdministradora();
        }

        if (strcasecmp($nombreOficina, 'Alcalde') === 0) {
            return $this->resolverFichasAlcalde();
        }

        if (strcasecmp($nombreOficina, 'Concejales') === 0) {
            return $this->resolverFichasConcejales();
        }

        if (strcasecmp($nombreOficina, 'Control Interno') === 0) {
            return $this->resolverFichasControlInterno();
        }

        if (strcasecmp($nombreOficina, 'Taller Diseño Grafico') === 0) {
            return $this->resolverFichasTallerDisenoGrafico();
        }

        if (strcasecmp($nombreOficina, 'Caja') === 0) {
            return $this->resolverFichasCaja();
        }

        if (strcasecmp($nombreOficina, 'Concejo Municipal') === 0) {
            return $this->resolverFichasConcejoMunicipal();
        }

        if (strcasecmp($nombreOficina, 'Entrada Finanzas') === 0) {
            return $this->resolverFichasEntradaFinanzas();
        }

        if (strcasecmp($nombreOficina, 'Directora Finanzas') === 0) {
            return $this->resolverFichasDirectoraFinanzas();
        }

        if (strcasecmp($nombreOficina, 'Recursos Humanos') === 0) {
            return $this->resolverFichasRecursosHumanos();
        }

        if (strcasecmp($nombreOficina, 'Inspectores Transito') === 0) {
            return $this->resolverFichasInspectoresTransito();
        }

        if (strcasecmp($nombreOficina, 'Sala de Documentos') === 0) {
            return $this->resolverFichasSalaDeDocumentos();
        }

        if (strcasecmp($nombreOficina, 'Finanzas') === 0) {
            return $this->resolverFichasFinanzas();
        }

        if (strcasecmp($nombreOficina, 'Rentas') === 0) {
            return $this->resolverFichasRentas();
        }

        if (strcasecmp($nombreOficina, 'Contabilidad') === 0) {
            return $this->resolverFichasContabilidad();
        }

        if (strcasecmp($nombreOficina, 'Tesorera') === 0) {
            return $this->resolverFichasTesorera();
        }

        if (strcasecmp($nombreOficina, 'Apoyo RR.HH') === 0) {
            return $this->resolverFichasApoyoRrHh();
        }

        if (strcasecmp($nombreOficina, 'Meson Obras') === 0) {
            return $this->resolverFichasMesonObras();
        }

        if (strcasecmp($nombreOficina, 'Secetarias Obras') === 0) {
            return $this->resolverFichasSecetariasObras();
        }

        if (strcasecmp($nombreOficina, 'Obras') === 0) {
            return $this->resolverFichasObras();
        }

        if (strcasecmp($nombreOficina, 'Oficina Examenes') === 0) {
            return $this->resolverFichasOficinaExamenes();
        }

        if (strcasecmp($nombreOficina, 'Psicotecnico') === 0) {
            return $this->resolverFichasPsicotecnico();
        }

        if (strcasecmp($nombreOficina, 'Transito') === 0) {
            return $this->resolverFichasTransito();
        }

        if (strcasecmp($nombreOficina, 'Director/a Obras') === 0) {
            return $this->resolverFichasDirectorObras();
        }

        if (strcasecmp($nombreOficina, 'Director/a Transito') === 0) {
            return $this->resolverFichasDirectorTransito();
        }

        if (strcasecmp($nombreOficina, 'Casino') === 0) {
            return $this->resolverFichasCasino();
        }

        if (strcasecmp($nombreOficina, 'Pasillo Transito-registro civil-discapacidad') === 0) {
            return $this->resolverFichasPasilloTransitoRegistroCivilDiscapacidad();
        }

        if (strcasecmp($nombreOficina, 'Medio Ambiente') === 0) {
            return $this->resolverFichasOficinaMedioAmbiente();
        }

        if (strcasecmp($nombreOficina, 'Oficina de emergencias') === 0) {
            return $this->resolverFichasOficinaEmergencias();
        }

        if (strcasecmp($nombreOficina, 'Seguridad Publica') === 0) {
            return $this->resolverFichasSeguridadPublica($carpeta);
        }

        if (strcasecmp($nombreOficina, 'Sala de Procesos') === 0) {
            return [
                'basurero.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Basurero cilíndrico gris oscuro, perforado',
                ],
                'escritorio sin mampara.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Escritorio blanco sin mampara, patas metálicas',
                ],
                'PC-ALL-IN-ONE.jpeg' => [
                    'marca' => 'HP',
                    'descripcion' => 'All-in-one blanco/plata, pantalla fina, base HP',
                ],
                'mouse.jpeg' => [
                    'marca' => 'HP',
                    'descripcion' => 'Mouse alámbrico blanco, juego PC HP',
                ],
                'teclado.jpeg' => [
                    'marca' => 'HP',
                    'descripcion' => 'Teclado alámbrico blanco, layout español, juego PC HP',
                ],
                'telefono IP.jpeg' => [
                    'marca' => 'Scharfstein',
                    'descripcion' => 'Teléfono IP negro, pantalla LCD, 2 líneas',
                ],
                'silla de oficina generica.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Silla fija azul, respaldo malla negro, sin ruedas',
                ],
                'silla ergonomica generica.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Silla giratoria negra, respaldo malla, con ruedas',
                ],
            ];
        }

        if (strcasecmp($nombreOficina, 'Oficina fomento Productivo') === 0) {
            return [
                'basurero.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Basurero plástico negro rectangular',
                ],
                'corchetera.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Corchetera negra de escritorio',
                ],
                'escritorio con mampara.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Escritorio blanco con mampara acrílica, patas grises',
                ],
                'estanteria con 4 butacas.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Estantería metálica gris, 4 niveles',
                ],
                'estanteria de 2 cajones.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Módulo gris 2 cajones, cubierta madera clara',
                ],
                'mesa de madera.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Mesa redonda madera clara, base negra 4 patas',
                ],
                'PC-ALL-IN-ONE.jpeg' => [
                    'marca' => 'Lenovo',
                    'descripcion' => 'Monitor con PC ThinkCentre negro compacto',
                ],
                'perforadora.jpeg' => [
                    'marca' => 'Maped',
                    'descripcion' => 'Perforadora 2 huecos azul',
                ],
                'perforadora 2.jpeg' => [
                    'marca' => 'Maped',
                    'descripcion' => 'Perforadora 2 huecos azul',
                ],
                'perforadora 3.jpeg' => [
                    'marca' => 'Maped',
                    'descripcion' => 'Perforadora 2 huecos azul',
                ],
                'silla ergonomica.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Silla negra/azul, respaldo malla, con ruedas',
                ],
                'teclado.jpeg' => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Teclado negro alámbrico, layout español',
                ],
            ];
        }

        return [];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasSeguridadPublica(string $carpeta): array
    {
        $fichas = [
            'aire acondicionado.jpeg' => [
                'marca' => 'Hisense',
                'descripcion' => 'Split mural interior Hisense blanco, rejilla frontal horizontal, etiquetas técnicas y código QR en panel derecho, cañerías en canaleta blanca lateral',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico gris con perforaciones verticales, bolsa plástica negra en el borde, apoyado sobre recogedor plástico azul',
            ],
            'escritorio con mampara.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco laminado rectangular sin mampara, patas cuadradas metálicas grises, módulo lateral blanco de 3 cajones bajo la cubierta, desgaste en borde frontal',
            ],
            'escritorio con mampara 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco con mampara acrílica transparente en frente y lateral derecho, patas metálicas grises, módulo madera clara de 3 cajones bajo la mesa',
            ],
            'estanteria.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica gris antracita con repisas melamina madera clara, 2 cajones anchos con manillas curvas plateadas (cajón superior con cerradura) y 2 repisas abiertas',
            ],
            'monitor.jpeg' => [
                'marca' => 'Gear',
                'descripcion' => 'Monitor LED Gear negro, bisel fino en tres lados, logo gear en bisel inferior central, botones de control discretos en esquina inferior derecha',
            ],
            'NBR.jpeg' => [
                'marca' => 'Dahua',
                'descripcion' => 'NVR grabador de video en red Dahua, chasis negro delgado con puerto USB frontal, montado sobre monitor de la central CCTV',
            ],
            'PC-ALL-IN-ONE.jpeg' => [
                'marca' => 'LG',
                'descripcion' => 'Monitor LG de gran formato para central de videovigilancia, pantalla multivista con software Smart PSS, bisel fino negro y base central negra',
            ],
            'PC-ALL-IN-ONE 2.jpeg' => [
                'marca' => 'Dell',
                'descripcion' => 'Computador todo-en-uno Dell negro, pantalla fina con bisel inferior ancho, sticker Intel Core en marco, en uso con Windows',
            ],
            'silla de oficina generica con respaldo negro.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija de visita con asiento vinilo azul brillante, respaldo malla negra, apoyabrazos fijos integrados y estructura metálica negra de 4 patas',
            ],
            'silla de oficina generica con respaldo negro 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija asiento acolchado negro tipo vinilo, respaldo malla negra en marco plástico, apoyabrazos plásticos fijos y patas tubulares negras',
            ],
            'silla egonomica.jpeg' => [
                'marca' => 'Vidita',
                'descripcion' => 'Silla gamer ergonómica VIDITA negra con acentos azul claro, cuero sintético, cabecera y soporte lumbar con logo VIDITA, apoyabrazos en T ajustables, base 5 ruedas',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria respaldo alto malla negra, asiento tapizado negro, apoyabrazos plástico negro ajustables, base nylon 5 ruedas con palanca de altura',
            ],
            'Smartphone.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Smartphone Android con cámara frontal tipo punch-hole, funda de silicona transparente amarillenta, sin marca legible en el frontal',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado HP alámbrico negro estilo chiclet, layout español con tecla Ñ, teclas multimedia en F1–F12, pad numérico completo, logo HP plateado superior',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'Dell',
                'descripcion' => 'Teclado Dell alámbrico negro chiclet, layout español, teclas función con iconos multimedia azules, pad numérico y LEDs de bloq mayús/num/scroll',
            ],
            'Telefono IP.jpeg' => [
                'marca' => 'Yealink',
                'descripcion' => 'Teléfono IP Yealink serie T2, pantalla LCD retroiluminada, teclado numérico, 4 teclas programables bajo pantalla, auricular negro con cable espiral',
            ],
            'Smart TV 4 (TCL).jpeg' => [
                'marca' => 'TCL',
                'descripcion' => 'Smart TV TCL 55" LED negro, videowall principal de monitoreo con grilla 4×4 (16 cámaras en vivo), logo TCL en bisel inferior',
            ],
            'Smart TV 4 (YCL).jpeg' => [
                'marca' => 'TCL',
                'descripcion' => 'Smart TV TCL 55" LED negro, videowall principal de monitoreo con grilla 4×4 (16 cámaras en vivo), logo TCL en bisel inferior',
            ],
            'Smart TV 5\'(Caixun).jpeg' => [
                'marca' => 'Caixun',
                'descripcion' => 'Smart TV Caixun 55" LED negro, videowall de monitoreo con grilla 4×4 (16 cámaras), logo Caixun en bisel inferior',
            ],
            'Smart TV 6 (Philips).jpeg' => [
                'marca' => 'Philips',
                'descripcion' => 'Smart TV Philips 55" negro en muro CCTV, multivista con cámaras Iglesia, Manuel Montt, Valle Verde, Villa Jardín, Diamelos y Copec, logo Philips en bisel',
            ],
            'Smart TV 7 (Philips).jpeg' => [
                'marca' => 'Philips',
                'descripcion' => 'Smart TV Philips 55" videowall de seguridad pública, grilla 4×4 con vistas PTZ y fijas (18 Sept, Villa Colonial, O\'Higgins, Sta Rosa), marco negro fino',
            ],
            'Smart TV pequeño.jpeg' => [
                'marca' => 'Caixun',
                'descripcion' => 'Smart TV Caixun 32" Google TV en rack vertical, multivista Jauregui activa, stickers eficiencia energética clase A y TVD en marco superior',
            ],
            'Smart TV pequeño 2.jpeg' => [
                'marca' => 'Caixun',
                'descripcion' => 'Smart TV Caixun 32" LED, bisel negro fino, videovigilancia 8 canales, stickers TVD y eficiencia energética clase A en marco',
            ],
            'Smart TV pequeño 3.jpeg' => [
                'marca' => 'Caixun',
                'descripcion' => 'Smart TV Caixun 32" LED, pantalla dividida en 8 cámaras (D1–D8), etiqueta energética 41,5 kWh/mes clase A y sticker TVD en esquina superior',
            ],
            'Smart TV pequeño 4.jpeg' => [
                'marca' => 'Caixun',
                'descripcion' => 'Smart TV Caixun LED negro, monitor de videovigilancia 8 canales con NVR Dahua apoyado encima, stickers TVD y etiqueta de eficiencia energética',
            ],
            'Smart TV(caixun).jpeg' => [
                'marca' => 'Caixun',
                'descripcion' => 'Smart TV Caixun Google TV (caja original), sistema Google TV con YouTube, Prime Video y Disney+, Dolby Audio, ISDB-T, control remoto incluido, garantía 1 año',
            ],
            'Smart tv 2 (caixun).jpeg' => [
                'marca' => 'Caixun',
                'descripcion' => 'Smart TV Caixun LED negro con base metálica vertical, barra inferior integrada, videovigilancia en grilla 3×3 (9 cámaras), logo Caixun en bisel inferior',
            ],
            'Smart tv 3 (TCL).jpeg' => [
                'marca' => 'TCL',
                'descripcion' => 'Smart TV TCL 55" LED negro, grilla 16 canales CCTV (Cordillera Entrada, Conquistadores Sede y D-Almagro), apoyado sobre caja de cartón',
            ],
            'Smart tv 3 (YCL).jpeg' => [
                'marca' => 'TCL',
                'descripcion' => 'Smart TV TCL 55" LED negro, grilla 16 canales CCTV (Cordillera Entrada, Conquistadores Sede y D-Almagro), apoyado sobre caja de cartón',
            ],
        ];

        for ($i = 1; $i <= 9; $i++) {
            $archivo = $i === 1 ? 'mouse.jpeg' : 'mouse '.$i.'.jpeg';
            $fichas[$archivo] = match ($i) {
                1 => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Mouse óptico alámbrico negro mate simétrico con rueda central, etiqueta patrimonial blanca "JJVV LOS ANDES" en carcasa inferior',
                ],
                2 => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Mouse inalámbrico negro perfil bajo con rueda de desplazamiento, etiqueta patrimonial blanca "JJVV SANTA ROSA" en lateral derecho',
                ],
                3 => [
                    'marca' => 'Genius',
                    'descripcion' => 'Mouse inalámbrico Genius dos tonos gris mate y negro brillante, rueda plateada con centro negro, logo Genius en reposamanos',
                ],
                4 => [
                    'marca' => 'E-More',
                    'descripcion' => 'Mouse ergonómico vertical inalámbrico rosa cobre y negro, botón DPI plateado, etiqueta de inventario verde nº 3 en carcasa',
                ],
                5 => [
                    'marca' => 'Data-Com',
                    'descripcion' => 'Mouse inalámbrico Data-Com plateado y negro, rueda negra texturizada, etiqueta de inventario naranja nº 2 con cinta adhesiva',
                ],
                6 => [
                    'marca' => 'Dm',
                    'descripcion' => 'Mouse ergonómico inalámbrico rosa cobre y negro con reposapulgares, botón CPI bajo la rueda, etiqueta amarilla nº 1 en carcasa',
                ],
                7 => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Mouse óptico negro mate con rueda e indicador LED central, etiqueta patrimonial "Villa Cordillera" en reposamanos',
                ],
                8 => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Mouse óptico alámbrico negro simétrico, cable delantero, diseño estándar con rueda de desplazamiento central',
                ],
                default => [
                    'marca' => 'desconocida',
                    'descripcion' => 'Mouse óptico alámbrico negro básico, dos botones y rueda de desplazamiento, sin marca visible en la superficie',
                ],
            };
        }

        if ($carpeta !== '' && is_dir($carpeta)) {
            foreach (scandir($carpeta) ?: [] as $archivo) {
                if (! is_string($archivo) || ! preg_match('/\.(jpe?g|png|webp)$/i', $archivo)) {
                    continue;
                }

                if (isset($fichas[$archivo])) {
                    continue;
                }

                $nombre = strtolower($archivo);
                if (! str_contains($nombre, 'smart') || ! str_contains($nombre, 'tv')) {
                    continue;
                }

                $fichas[$archivo] = [
                    'marca' => 'desconocida',
                    'descripcion' => 'Smart TV LED negro usado en central de videovigilancia, bisel fino, pantalla multivista con cámaras en vivo',
                ];
            }
        }

        return $fichas;
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasProgramaPequenasLocalidades(): array
    {
        $programa = $this->sufijoProgramaPequenasLocalidades();

        return [
            'basurero1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cuadrado de plástico, color gris claro',
            ],
            'basurero2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cuadrado de plástico, color gris claro',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio de plástico negro con mecanismo metálico',
            ],
            'corchetera2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio de plástico negro con mecanismo metálico',
            ],
            'escritorio1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina color blanco con patas metálicas',
            ],
            'escritorio2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina color blanco con patas metálicas',
            ],
            'estanteria.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario melamina de dos puertas, marco gris y puertas beige, con cerradura'.$programa,
            ],
            'impresora.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Multifuncional Epson EcoTank con alimentador superior, color negro'.$programa,
            ],
            'monitor.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Monitor LED de pantalla ancha con soporte en V, color negro',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico de dos botones con rueda, color negro',
            ],
            'notebook.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP Victus con Intel Core i7 y NVIDIA GeForce RTX, color gris oscuro'.$programa,
            ],
            'penton.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Pendón retráctil con base metálica plateada'.$programa,
            ],
            'perforadora.jpeg' => [
                'marca' => 'Hand',
                'descripcion' => 'Perforadora de dos orificios Hand, color negro',
            ],
            'pizarra.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Pizarra acrílica doble cara 90x120 cm con marco metálico'.$programa,
            ],
            'proyector.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Proyector Epson 3LCD, color blanco'.$programa,
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con respaldo y asiento de malla negros, apoyabrazos y base de cinco ruedas'.$programa,
            ],
            'silla ergonomica2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con respaldo y asiento de malla negros, apoyabrazos y base de cinco ruedas'.$programa,
            ],
        ];
    }

    private function sufijoProgramaPequenasLocalidades(): string
    {
        return ' (Pertenece al programa Pequeñas Localidades)';
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasPasilloTransitoRegistroCivilDiscapacidad(): array
    {
        $tandem4 = [
            'marca' => 'desconocida',
            'descripcion' => 'Tándem de 4 sillas unidas: asientos acolchados azul oscuro, respaldos plásticos grises perforados, barra metálica compartida y patas curvas plateadas con tope negro',
        ];
        $tandem5 = [
            'marca' => 'desconocida',
            'descripcion' => 'Tándem de 5 sillas unidas: asientos acolchados azul oscuro, respaldos plásticos grises perforados, barra metálica negra y patas curvas plateadas con tope negro',
        ];
        $sillaNaranja = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla individual de visita color naranja de plástico texturizado, estructura tubular negra de cuatro patas sin ruedas',
        ];

        return [
            'extintor.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Extintor rojo de polvo químico seco multipropósito (clases A, B y C), con manómetro en zona verde, manguera negra y servicio EXTINTORES SANTA CRUZ; montado en soporte de pared',
            ],
            'silla oficina.jpeg' => $sillaNaranja,
            'silla oficina 2.jpeg' => $sillaNaranja,
            'silla oficina 3.jpeg' => $sillaNaranja,
            'sillas unidas.jpeg' => $tandem4,
            'sillas unidas 2.jpeg' => $tandem5,
            'sillas unidas 3.jpeg' => $tandem5,
            'sillas unidas 4.jpeg' => $tandem4,
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasMovilidad(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero plástico rectangular negro con tapa y pedal gris, forrado con bolsa negra; etiqueta HOUSEHOLD GOODS / trash can y residuo de adhesivo en la tapa',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Grapadora de escritorio Isofit con cuerpo metálico plateado, empuñadura negra con inserto de goma y base plástica negra',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio de oficina melamina blanca de gran superficie, con pedestal lateral blanco y patas/estructura blanca',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto de dos puertas melamina color madera rojiza, manillas metálicas verticales plateadas; etiqueta DECRETOS ALCALDICIO 2025',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto de dos puertas melamina color madera clara, manillas curvas claras y cerradura circular inferior',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería/biblioteca blanca de varios niveles para archivadores y útiles de oficina',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica abierta color crema/blanco con varios niveles para archivadores; etiqueta DOCUMENTOS 2023 en el borde',
            ],
            'impresora.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Impresora multifunción Epson L656 negra con pantalla LCD, teclado numérico, Wi-Fi/Ethernet y bandeja de papel extendida',
            ],
            'mesa plegable.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa plegable rectangular de plástico blanco tipo maleta, con manilla negra de transporte; inscripción MUNICIPALIDAD CHÉPICA y marcas de uso',
            ],
            'mouse.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo negro mate con rueda de desplazamiento roja',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo ThinkCentre negro de pantalla ancha con base/soporte metálico y cableado posterior',
            ],
            'pc all in one 2 (estado malo).jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo negro con ventilación lateral, soporte ajustable gris y adhesivo Intel; unidad fuera de uso apoyada de costado',
                'estado_fisico' => 'malo',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora de dos orificios Isofit PP-30 negra con base gris y agarre texturizado; nombre JUAN escrito en la guía interna',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de oficina giratoria con estructura cromada, base de cinco ruedas y tapiz negro sintético muy desgastado/pelado; cojín verde y soporte lumbar de malla añadidos',
                'estado_fisico' => 'malo',
            ],
            'silla de oficina 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de oficina giratoria negra con costuras horizontales, apoyabrazos y base cromada de cinco ruedas; tapiz sintético pelado en el borde del asiento',
                'estado_fisico' => 'malo',
            ],
            'teclado.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado alámbrico Lenovo negro layout español con Ñ, pad numérico y cable superior',
            ],
            'teclado 2 (estado malo).jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP negro layout español con logo HP plateado, pad numérico y cable USB; presenta polvo y desgaste de uso',
                'estado_fisico' => 'malo',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, auricular HD, teclas L1/L2 y navegación OK',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasOln(): array
    {
        $sillaOficina = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de visita fija con asiento naranja texturizado, respaldo de malla negra, apoyabrazos y patas tubulares negras',
        ];
        $sillaPequenaApilada = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla infantil apilable con estructura metálica y asiento/respaldo laminado rojo o azul; foto compartida del stack junto a cartel OLN Chépica',
        ];
        $mesaPlegablePrograma = [
            'marca' => 'desconocida',
            'descripcion' => 'Mesa plegable rectangular de plástico blanco del Programa OLN, apoyada de canto contra la pared (foto compartida del par)',
        ];
        $sillaErgPrograma = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla ergonómica negra del Programa OLN con respaldo de malla, soporte lumbar y base de cinco ruedas',
        ];

        return [
            'basurero 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Papelero metálico cilíndrico gris claro con perforaciones circulares y bolsa plástica interior',
            ],
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Papelero metálico cilíndrico blanco/grisáceo perforado con bolsa plástica',
            ],
            'basurero 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Papelero metálico cilíndrico gris perforado con etiqueta de código de barras cerca de la base',
            ],
            'basurero 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Papelero metálico cilíndrico gris con perforaciones en columnas verticales y bolsa plástica',
            ],
            'basurero 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero de malla metálica negra; en la foto contiene bidón plástico blanco de jabón con tapa roja',
            ],
            'caballete 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Caballete de madera clara sosteniendo pizarra blanca con marco de aluminio',
            ],
            'caballete 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Caballete de pie de madera clara tipo trípode con soporte horizontal ajustable para lienzo o pizarra',
            ],
            'escritorio 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco en L con mampara acrílica transparente y superficie de trabajo amplia',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco de oficina con superficie amplia para notebook y útiles',
            ],
            'estante 1 (programa).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Archivero de madera clara del Programa OLN con dos cajones, tiradores negros y etiqueta SPE',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca de varios niveles con archivadores Chile Crece Contigo, cajas equalit e insumos',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca con archivadores OLN / Chile Crece Más y cajas de insumos',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto de dos puertas en madera clara con tiradores metálicos horizontales y cerradura',
            ],
            'estante 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca con archivadores Chile Crece Contigo, kits educativos y caja en la base',
            ],
            'estante 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble bajo de madera clara con dos puertas, tiradores negros curvos y etiqueta de inventario',
            ],
            'estufa (programa).jpeg' => [
                'marca' => 'Fensa',
                'descripcion' => 'Estufa a gas portátil negra Fensa FEL 1400 CP del Programa OLN, con perilla y botón rojo de encendido',
            ],
            'estufa 2.jpeg' => [
                'marca' => 'NEX',
                'descripcion' => 'Estufa eléctrica blanca vertical tipo radiante NEX con rejilla frontal',
            ],
            'impresora 1(programa).jpeg' => [
                'marca' => 'Canon',
                'descripcion' => 'Impresora multifunción Canon G3100 negra del Programa OLN, con tanques de tinta frontales',
            ],
            'mesa 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa redonda de madera clara con pedestal metálico gris',
            ],
            'mesa 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa larga de madera clara; anotación manuscrita RBP - OLN sobre la superficie',
            ],
            'mesa pequeña 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa pequeña rectangular roja de uso infantil/lúdico',
            ],
            'mesa pequeña 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa pequeña roja de uso infantil; en la foto con sillas infantiles invertidas encima',
            ],
            'mesa plegable 1 (programa).jpeg' => $mesaPlegablePrograma,
            'mesa plegable 2 (programa).jpeg' => $mesaPlegablePrograma,
            'monitor.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Monitor de pantalla plana Lenovo negro con base circular',
            ],
            'mouse 1.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo negro mate con rueda de desplazamiento roja',
            ],
            'notebook 1 (programa).jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP plateada del Programa OLN (cerrada en la foto) con cable de alimentación',
            ],
            'notebook 2 (programa).txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Notebook del Programa OLN (sin foto; marcador de inventario)',
            ],
            'notebook 3 (programa).txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Notebook del Programa OLN (sin foto; marcador de inventario)',
            ],
            'parlante.jpeg' => [
                'marca' => 'AMAZING',
                'descripcion' => 'Parlante Bluetooth AMAZING BIG PRO 650 negro con dos parlantes de 6.5" y luces LED (en caja)',
            ],
            'pc.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mini PC Lenovo ThinkCentre negra con sticker AMD Ryzen; etiqueta Ofic. Enc Chile crece contigo',
            ],
            'pizarra.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Pizarra blanca pequeña con marco de aluminio (sobre caballete de madera en la foto)',
            ],
            'pizarra 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Pizarra blanca mural con marco metálico; calendario mensual manuscrito en marcador',
            ],
            'silla de oficina 1.jpeg' => $sillaOficina,
            'silla de oficina 2.jpeg' => $sillaOficina,
            'silla de oficina 3.jpeg' => $sillaOficina,
            'silla de oficina 4.jpeg' => $sillaOficina,
            'silla de oficina 5.jpeg' => $sillaOficina,
            'silla de oficina 6.jpeg' => $sillaOficina,
            'silla ergonomica 1 (programa).jpeg' => $sillaErgPrograma,
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra de malla con base de cinco ruedas',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra giratoria con respaldo de malla y asiento de tela',
            ],
            'silla ergonomica 4 (programa).jpeg' => $sillaErgPrograma,
            'silla ergonomica 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla y base de cinco ruedas',
            ],
            'silla ergonomica 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla y asiento acolchado',
            ],
            'silla ergonomica 7.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra de malla con base de cinco ruedas',
            ],
            'silla ergonomica 8.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla y base de cinco ruedas',
            ],
            'silla ergonomica 9.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra de malla con soporte lumbar',
            ],
            'silla ergonomica 10(programa).jpeg' => $sillaErgPrograma,
            'silla ergonomica 11.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra (sin foto; marcador de inventario)',
            ],
            'silla pequeña 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla infantil con asiento de madera y marco metálico',
            ],
            'silla pequeña 2.jpeg' => $sillaPequenaApilada,
            'silla pequeña 3.jpeg' => $sillaPequenaApilada,
            'silla pequeña 4.jpeg' => $sillaPequenaApilada,
            'silla pequeña 5.jpeg' => $sillaPequenaApilada,
            'silla pequeña 6.jpeg' => $sillaPequenaApilada,
            'silla pequeña 7.jpeg' => $sillaPequenaApilada,
            'silla pequeña 8.jpeg' => $sillaPequenaApilada,
            'silla pequeña 9.jpeg' => $sillaPequenaApilada,
            'silla pequeña 10.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla infantil con asiento de madera clara y estructura tubular metálica gris',
            ],
            'silla pequeña 11.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla infantil con asiento de madera, respaldo azul y estructura metálica',
            ],
            'teclado 1.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado de escritorio Lenovo negro completo layout español con pad numérico',
            ],
            'telefono IP.jpeg' => [
                'marca' => 'Yealink',
                'descripcion' => 'Teléfono IP de escritorio Yealink gris oscuro con pantalla LCD, auricular y teclado numérico',
            ],
            'televisor (programa).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Smart TV / televisor de pantalla plana negro del Programa OLN',
            ],
            'telon.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Telón/pantalla de proyección portátil negra plegada con poste cromado y palancas rojas de ajuste',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Somela',
                'descripcion' => 'Ventilador de pedestal Somela negro con rejilla circular, tubo telescópico cromado y base redonda',
            ],
            'ventilador 1.jpeg' => [
                'marca' => 'enaxxion',
                'descripcion' => 'Ventilador de sobremesa enaxxion blanco crema con rejilla de alambre y tres aspas de plástico',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasSecplan(): array
    {
        $sillaOficinaNaranja = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de visita fija con asiento naranja de ecocuero, respaldo de malla negra, apoyabrazos y patas metálicas negras',
        ];

        return [
            'aire acondicionado 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Unidad interior de aire acondicionado split blanca de pared, con etiqueta de eficiencia energética clase A',
            ],
            'aire acondicionado 2.jpeg' => [
                'marca' => 'Clark',
                'descripcion' => 'Unidad interior de aire acondicionado split color crema mate marca Clark, con rejilla inferior y conductos laterales',
            ],
            'basurero 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Papelero metálico cilíndrico gris con perforaciones circulares y bolsa negra interior',
            ],
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica negra con base sólida y bolsa plástica negra',
            ],
            'basurero 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Papelero metálico cilíndrico gris claro con filas de perforaciones circulares y bolsa negra',
            ],
            'corchetera 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de oficina con brazo metálico plateado y base negra; nombre ESCARLETH escrito en el brazo',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'Maped',
                'descripcion' => 'Grapadora negra mate de plástico Maped con mecanismo metálico y marca en relieve en el mango',
            ],
            'corchetera 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora negra ergonómica de plástico con mecanismo metálico plateado, sin logo visible',
            ],
            'corchetera 4.jpeg' => [
                'marca' => 'Fulton\'s Office',
                'descripcion' => 'Grapadora negra mate Fulton\'s Office de plástico con mecanismo metálico',
            ],
            'escritorio 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular blanco con patas metálicas y superficie de trabajo amplia para PC y papeles',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco en L con estación de trabajo para monitor, teclado y mouse',
            ],
            'escritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco en L con cajonera blanca lateral y espacio para notebook y monitor',
            ],
            'escritorio 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco de oficina con superficie amplia para notebook y periféricos',
            ],
            'escritorio 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco en L con estación de trabajo para notebook, mouse y teléfono de oficina',
            ],
            'escritorio 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco en L con superficie para monitor de perfil, teclado y mouse',
            ],
            'escritorio 7.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesón/escritorio de recepción blanco con panel frontal sólido y estante lateral azul',
            ],
            'estante 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica gris de varios niveles llena de archivadores de varios colores',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica gris de tres niveles repleta de archivadores blancos, burdeos y negros con etiquetas municipales',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica beige con rollos de papel, cajas Dimerc/RHEIN y cajas de insumos',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble/estante blanco de apoyo; en la foto sostiene impresora multifunción y caja Epson PowerLite 118',
            ],
            'estante 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica gris alta de cinco niveles con archivadores auca/Adetec y rollos de planos',
            ],
            'estante 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto de dos puertas melamina color madera clara con tiradores metálicos plateados horizontales',
            ],
            'estante 7.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante de madera blanca de cuatro niveles con archivadores BUHO, auca, RHEIN y Adetec de proyectos',
            ],
            'estante 8.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca de cinco niveles con cajas, archivadores (uno etiquetado TURISMO) y rollos de papel',
            ],
            'estante 9(estado malo).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera móvil melamina blanca con tres cajones, puerta lateral café, ruedas negras y cerradura; presenta deterioro',
                'estado_fisico' => 'malo',
            ],
            'estante 10.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería de madera clara con archivadores auca, etiqueta EDUCACIÓN, resmas y cajas Adetec',
            ],
            'estante 11.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca melamina con archivadores Adetec etiquetados ADMINISTRATIVOS y PROYECTOS (Municipalidad de Chépica)',
            ],
            'estante 12.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto de dos puertas acabado madera clara, manillas plateadas horizontales y cerradura en puerta derecha',
            ],
            'impresora 1.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Impresora multifunción Epson WorkForce Pro WF-6590 blanca/negra con pantalla y bandejas LGL/LTR',
            ],
            'impresora 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifunción HP Officejet Pro X476dw MFP gris oscuro con pantalla táctil y alimentador superior',
            ],
            'mesa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa auxiliar de estructura metálica plateada y superficie azul; usada como soporte de impresora',
            ],
            'mesa 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa rectangular de estructura blanca y tapa madera clara; mat de corte negro SHANO A0 sobre la superficie',
            ],
            'monitor 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Monitor curvo negro de escritorio; pantalla con Word/Excel sobre proyectos de obras',
            ],
            'monitor 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Monitor plano gris oscuro Lenovo; pantalla con AutoCAD LT 2025 y notas adhesivas en el marco',
            ],
            'monitor 3.jpeg' => [
                'marca' => 'gear',
                'descripcion' => 'Monitor negro marca gear con base en V; pantalla con documento de proyecto de paraderos en Chépica',
            ],
            'mouse 1.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro ovalado con logo plateado en el lomo',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'Logitech',
                'descripcion' => 'Mouse gamer inalámbrico Logitech G negro con rueda texturizada y botones laterales',
            ],
            'mouse 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse gamer negro con carcasa de panal hexagonal, botones laterales rojos y rueda con borde dorado',
            ],
            'mouse 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse gamer negro diseño panal con botones rojos laterales, botón rojo central y rueda con LED púrpura',
            ],
            'mouse 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico negro mate simétrico con luz roja cerca de la rueda',
            ],
            'mouse 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico negro mate de diseño simétrico redondeado',
            ],
            'notebook 1.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP Victus gris oscuro con teclado numérico y stickers Intel/NVIDIA RTX',
            ],
            'notebook 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP Victus gris oscuro layout español, stickers Intel Core i7, NVIDIA RTX y B&O',
            ],
            'notebook 3.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP Victus gris oscuro con tecla Ñ y stickers Intel/NVIDIA/B&O; correo secplan en pantalla',
            ],
            'pc all in one 1.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one/pantalla negra HP de marcos delgados con base rectangular y cámara web externa',
            ],
            'PC all in one 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one negro HP con logo plateado, pegatina Intel Core i5 y calendario JULIO 2026 en el marco',
            ],
            'pc all in one 3.jpeg' => [
                'marca' => 'Dell',
                'descripcion' => 'Computador all-in-one/pantalla negra Dell con pegatina Intel Core i5 y notas adhesivas en la base',
            ],
            'pc.jpeg' => [
                'marca' => 'Xtech',
                'descripcion' => 'Torre PC negra Xtech con frontal de rejilla metálica, unidad óptica LG y stickers HyperX/Intel Core',
            ],
            'perforadora 1.jpeg' => [
                'marca' => 'aura',
                'descripcion' => 'Perforadora de dos orificios con palanca negra, base gris, óvalo ESCARLET y logo aura',
            ],
            'perforadora 2.jpeg' => [
                'marca' => 'auca',
                'descripcion' => 'Perforadora de papel con mango negro mate, base gris claro y marca auca en etiqueta plateada',
            ],
            'perforadora 3.jpeg' => [
                'marca' => 'HAND',
                'descripcion' => 'Perforadora metálica negra de dos orificios HAND con base plástica',
            ],
            'perforadora 4.jpeg' => [
                'marca' => 'HAND',
                'descripcion' => 'Perforadora negra de dos orificios HAND con óvalo central, estrías horizontales y guía de papel',
            ],
            'pizarra 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Pizarra blanca rectangular con marco de madera clara; anotaciones de licitaciones y planilla SUBDERE',
            ],
            'plotter.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Plotter multifunción HP DesignJet T830 gris/plateado sobre base con ruedas y cesta negra para rollos',
            ],
            'scanner.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Escáner de documentos Brother ADS-3100 blanco/negro con alimentador extendido y luces indicadoras',
            ],
            'silla de oficina 1.jpeg' => $sillaOficinaNaranja,
            'silla de oficina 2.jpeg' => $sillaOficinaNaranja,
            'silla de oficina 3.jpeg' => $sillaOficinaNaranja,
            'silla de oficina 4.jpeg' => $sillaOficinaNaranja,
            'silla de oficina 5.jpeg' => $sillaOficinaNaranja,
            'silla de oficina 6.jpeg' => $sillaOficinaNaranja,
            'silla de oficina 7.jpeg' => $sillaOficinaNaranja,
            'silla de oficina 8.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de visita fija con asiento azul de ecocuero, respaldo de malla negra, apoyabrazos y estructura metálica negra',
            ],
            'silla de oficina 9.jpeg' => $sillaOficinaNaranja,
            'silla oficina 10.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de visita fija con asiento azul de ecocuero y respaldo de malla negra; prenda verde lima sobre el asiento',
            ],
            'silla oficina 11.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de visita con armazón cromado tubular y cojines negros de ecocuero',
            ],
            'silla ergonomica 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria negra con respaldo de malla y asiento con cojín gris de patrón espiga',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria negra con respaldo de malla, soporte lumbar, reposabrazos y base de cinco ruedas',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo alto de malla, asiento de tela, reposabrazos y base cromada',
            ],
            'silla ergonomica 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria negra con respaldo de malla y asiento de tela',
            ],
            'silla ergonomica 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria negra con asiento de tela que presenta manchas/pelusa blanca visibles',
            ],
            'silla ergonomica 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria negra con respaldo de malla y asiento acolchado',
            ],
            'silla ergonomica 7.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria negra de malla con base de cinco ruedas',
            ],
            'silla ergonomica 8 (estado malo).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria negra con respaldo de malla y base cromada; apoyabrazos derecho sin la pieza superior de apoyo',
                'estado_fisico' => 'malo',
            ],
            'teclado 1.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado completo negro mate HP layout español con Ñ, pad numérico y logo circular en teclas de función',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'Philips',
                'descripcion' => 'Teclado completo negro Philips layout español con Ñ, pad numérico y logo PHILIPS',
            ],
            'teclado 3(estado malo) - copia.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado negro fuera de uso; misma foto que el otro teclado malo (estaban unidos al inventariar)',
                'estado_fisico' => 'malo',
            ],
            'teclado 4(estado malo).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado negro fuera de uso; misma foto que el otro teclado malo (estaban unidos al inventariar)',
                'estado_fisico' => 'malo',
            ],
            'teclado 5.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado completo negro HP layout español con Ñ, pad numérico y logo plateado hp; brillo por uso en teclas',
            ],
            'teclado 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado completo negro mate layout español con Ñ, pad numérico y cable USB superior, sin logo visible',
            ],
            'telefono IP 1.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD azul, auricular HD y teclado numérico',
            ],
            'telefono IP 2.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP Scharfstein negro con pantalla azul mostrando extensión 215 Secplan',
            ],
            'telefono ip 3 (estado malo).jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono fijo/IP Scharfstein negro con botones M1-M5, etiqueta amarilla 209/285 y luz MENSAJE; unidad en mal estado',
                'estado_fisico' => 'malo',
            ],
            'Telefono IP 3.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP Scharfstein negro con pantalla azul SECPLAN, auricular HD y nota adhesiva de instrucciones',
            ],
            'telefono IP 5 (estado malo).txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teléfono IP en mal estado (sin foto; marcador de inventario SECPLAN)',
                'estado_fisico' => 'malo',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Airolite',
                'descripcion' => 'Ventilador de sobremesa Airolite gris claro con rejilla metálica circular, cinco aspas translúcidas y cuatro botones',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasRegistroSocialDeHogares(): array
    {
        $sillaOficina = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de visita fija con asiento sintético naranja, respaldo de malla negra, apoyabrazos y patas tubulares negras',
        ];

        return [
            'aire acondicionado.jpeg' => [
                'marca' => 'AIRSYS',
                'descripcion' => 'Aire acondicionado split de pared blanco AIRSYS con display LED y rejilla inferior',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero forrado con bolsa plástica negra cilíndrica, sobre piso de baldosas claras',
            ],
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Contenedor forrado con bolsa de basura plástica negra arrugada sobre piso claro',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Fulton\'s Office',
                'descripcion' => 'Grapadora de escritorio Fulton\'s Office negra mate de plástico y metal',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'Atlantik',
                'descripcion' => 'Grapadora de plástico blanco y azul Atlantik con diseño ergonómico; texto atlantik.cl en el lateral',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio de madera clara con superficie de trabajo amplia; torre PC bajo el escritorio y monitor sobre el tablero',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco con patas metálicas y protector/mampara acrílica transparente',
            ],
            'escritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco en L con protector acrílico y letrero Registro Social de Hogares',
            ],
            'escritorio 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina color madera clara con dos estantes laterales abiertos a la izquierda',
            ],
            'escritorio 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco con protector acrílico; estación de trabajo del Registro Social de Hogares',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante/módulo gris oscuro sobre mueble de madera con cajas de archivo RHEIN/Memphis e insumos',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera de madera café rojizo con tres cajones, tiradores plateados y llaves en la cerradura',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera blanca de tres cajones con tiradores metálicos; falta la cerradura en el frente superior',
                'estado_fisico' => 'malo',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Archivero de madera gris/café oscuro con dos cajones, tirador plateado y cerradura',
            ],
            'estante 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto de dos puertas acabado madera clara, con tiradores metálicos horizontales y cerradura central',
            ],
            'estante 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera blanca de tres cajones con tiradores tubulares metálicos y cerradura superior',
            ],
            'estante 7.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble café con puertas inferiores y estantes superiores con carpetas auca/RHEIN/Adetec',
            ],
            'estante 8.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto gris claro de dos puertas con tiradores metálicos horizontales y cerradura',
            ],
            'estante 9.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca de cinco niveles abiertos llena de archivadores de palanca (auca, Rhein, BUHO)',
            ],
            'estante 10.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera/pedestal blanca con etiqueta Dideco y código de barras; superficie superior para papeles y teléfono',
            ],
            'estante 11.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera blanca de tres cajones con manillas metálicas curvas, cerradura superior y etiqueta de inventario',
            ],
            'estante 12.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Archivador metálico vertical gris de cuatro cajones con tapa superior de madera clara y cerradura',
            ],
            'estante 13.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble de madera clara con dos módulos apilados y doce cajones con tiradores plateados curvados',
            ],
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifunción HP OfficeJet Pro 9020 blanca/gris con ADF, pantalla táctil y bandeja de salida',
            ],
            'impresora 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifunción HP OfficeJet Pro 9020 blanca/gris oscuro con pantalla táctil inclinada',
            ],
            'impresora 3.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Impresora Epson EcoTank L3250 Wi-Fi negra con tanques de tinta visibles al frente y panel de botones',
            ],
            'impresora 4.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifunción HP OfficeJet Pro 9020 blanca/gris con pantalla táctil y documentos sobre la tapa',
            ],
            'impresora 5 (estado mala).jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifunción HP PageWide Pro MFP 477dw blanca/negra con pantalla táctil; etiqueta Ofic Ficha Prot Soc',
                'estado_fisico' => 'malo',
            ],
            'impresora 6 (estado mala).jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifunción HP Officejet Pro 8620 gris/negra con pantalla táctil; aviso de consultas al 2° piso Mesón DIDECO',
                'estado_fisico' => 'malo',
            ],
            'impresora 7 (estado mala).jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Impresora Epson L6191 Wi-Fi negra con pantalla LCD y tanques BK/C/M/Y; etiqueta Ofic reg Social y polvo en bandeja',
                'estado_fisico' => 'malo',
            ],
            'monitor.jpeg' => [
                'marca' => 'Dell',
                'descripcion' => 'Equipo Dell negro tipo all-in-one/monitor con etiqueta OBEDIENCIA en el marco superior y teclado Dell asociado (archivo etiquetado como monitor)',
            ],
            'mouse (estado malo).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse no claramente visible en la foto; cables negros enredados y base plástica sobre piso de goma azul (unidad fuera de uso)',
                'estado_fisico' => 'malo',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro con rueda de desplazamiento y logo HP plateado',
            ],
            'mouse 3.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico HP negro brillante con logo HP blanco, rueda central y forma ergonómica',
            ],
            'mouse 4.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico HP negro brillante con logo plateado y rueda mate (sin cable visible en la foto)',
            ],
            'mouse 5.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico HP negro con laterales mates, logo HP blanco y rueda gris',
            ],
            'pc all in one (estado malo).jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con sticker AMD Ryzen; apoyado fuera de uso junto a teclado y adaptador',
                'estado_fisico' => 'malo',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador/monitor all-in-one HP negro con etiquetas adhesivas en el marco; pantalla con Registro Social de Hogares',
            ],
            'pc all in one 3.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo ThinkCentre negro con base cuadrada, franja roja y notas adhesivas en el marco',
            ],
            'pc all in one 4.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con sticker Intel Core i7 vPro, etiqueta TUV SUD y bisel inferior texturizado',
            ],
            'pc.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Torre PC delgada gris oscuro con unidad DVD, botón plateado, puertos frontales y sticker Intel',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Rexel',
                'descripcion' => 'Perforadora de escritorio Rexel negra redondeada de metal/plástico con logo ovalado y guía lateral',
            ],
            'scanner.jpeg' => [
                'marca' => 'Canon',
                'descripcion' => 'Escáner de documentos Canon imageFORMULA R40 blanco/gris con bandeja superior y botones Job Select/Start/Stop',
            ],
            'silla de oficina.jpeg' => $sillaOficina,
            'silla de oficina 2.jpeg' => $sillaOficina,
            'silla de oficina 3.jpeg' => $sillaOficina,
            'silla de oficina 4.jpeg' => $sillaOficina,
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con tapiz de rayas blancas, panel de malla en V, apoyabrazos en T y base cromada',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla, asiento de tela con manchas de polvo, reposabrazos y base de cinco ruedas',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra de malla con asiento de tela; chaqueta y paño sobre el asiento/respaldo',
            ],
            'silla ergonomica 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla, reposacabezas, apoyabrazos y base de cinco ruedas',
            ],
            'silla ergonomica 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica de malla gris oscuro con reposacabezas y apoyabrazos en T; chaqueta colgada en el respaldo',
            ],
            'silla ergonomica 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla, reposacabezas, apoyabrazos curvos, asiento de tela y base cromada',
            ],
            'silla ergonomica 7.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla, cabezal, apoyabrazos curvos, asiento de tela y base cromada con ruedas',
            ],
            'teclado (estado malo).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado negro completo con pad numérico; fuera de uso junto a cables enredados y adaptador sobre piso de goma azul',
                'estado_fisico' => 'malo',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico negro layout español con Ñ, pad numérico y botones multimedia',
            ],
            'teclado 3.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP negro layout español con Ñ, pad numérico, teclas de acceso rápido y reposamuñecas',
            ],
            'teclado 4.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP negro layout español con Ñ, pad numérico y reposamuñecas texturizado',
            ],
            'teclado 5.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP negro con pad numérico, tecla Ñ, logo HP plateado y reposamuñecas con puntos',
            ],
            'telefono IP.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP Scharfstein negro con auricular HD, pantalla LCD azul y luces L1/L2',
            ],
            'telefono IP 2.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP Scharfstein negro con pantalla azul mostrando extensión RSH 233 y llamadas perdidas',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Somela',
                'descripcion' => 'Ventilador de pedestal Somela negro con rejilla circular, aspas translúcidas, poste telescópico y base circular',
            ],
            'ventilador 2.jpeg' => [
                'marca' => 'Somela',
                'descripcion' => 'Ventilador de pedestal Somela negro con tres aspas grises translúcidas, rejilla metálica circular y base plana ancha',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasSecretariaMunicipal(): array
    {
        $sillaOficina = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de visita fija con asiento azul texturado, respaldo de malla negra, apoyabrazos y patas tubulares negras',
        ];

        return [
            'basuero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico gris mate con paneles perforados de agujeros circulares y borde superior reforzado',
            ],
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Papelero plástico color blanco hueso/moteado de forma cónica con esquinas redondeadas y bolsa negra',
            ],
            'basurero 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico completamente forrado con bolsa de plástico negra, ubicado en esquina sobre baldosas',
            ],
            'basurero 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica negra con patrón de rombos y bolsa negra interior',
            ],
            'basurero 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Papelero cilíndrico blanco perforado con pequeños agujeros circulares y bolsa negra sobre el borde',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Grapadora de escritorio Isofit negra de metal y plástico con agarre de goma gris',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'Bostitch',
                'descripcion' => 'Grapadora de escritorio Bostitch negra con base metálica y carcasa plástica; marca BOSTITCH en relieve frontal',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina blanco con mampara/panel acrílico transparente, superficie amplia para PC y teléfono',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina blanca en L con módulo lateral de puerta azul y superficie de trabajo amplia',
            ],
            'escritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco con panel acrílico protector transparente y estructura de oficina para All-in-One',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca de varios niveles con archivadores Adetec rotulados DECRETOS SIAPER (años 2024-2026)',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble/estantería blanca de apoyo con resmas de papel; superficie usada para impresora multifunción Brother',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica blanca con archivadores de actas de sesiones del Concejo Municipal y cajas de insumos',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica de varios niveles con cajas de archivo RHEIN de correspondencia e insumos de oficina',
            ],
            'estante 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica de cuatro niveles con archivadores RHEIN/Torre, decretos alcaldicios y carpetas MANUAL MUNICIPAL',
            ],
            'estante 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica con archivadores guinda de actas del Concejo, caja COLÓN y cajas de archivo RHEIN',
            ],
            'estante 7.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto gris claro de dos puertas con tiradores horizontales plateados y cerradura en puerta derecha',
            ],
            'estante 8.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca de cuatro niveles llena de archivadores rotulados Secretaria Municipal y ACTAS SESIONES',
            ],
            'estante 9.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Archivador vertical de madera tono roble con cuatro cajones, tiradores metálicos plateados y cerradura superior',
            ],
            'estante 10.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca con archivadores Adetec etiquetados; superficie lateral con escáner Epson y teléfono',
            ],
            'estante 11.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca tipo casilleros con etiquetas de departamentos municipales (Alcaldía, Finanzas, DIDECO, etc.)',
            ],
            'estante 12.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble bajo de madera clara con ruedas y bandeja deslizante; libro verde de sugerencias, felicitaciones y reclamos',
            ],
            'impresora.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Impresora multifunción Brother MFC-T4500DW negra con ADF, pantalla LCD, teclado numérico y tanques de tinta',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico blanco de dos botones con rueda central blanca y marcas leves de uso',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico negro brillante con rueda de desplazamiento roja',
            ],
            'mouse 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico blanco con calcomanía circular amarilla desgastada en el centro de la carcasa',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP blanco con soporte metálico en V, rejilla de parlantes frontal y pantalla ancha',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo ThinkCentre negro con webcam externa y notas adhesivas en el marco inferior',
            ],
            'pc all in one 3.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP blanco con rejilla frontal plateada, pegatinas AMD Ryzen/Radeon y notas adhesivas en el marco',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Rexel',
                'descripcion' => 'Perforadora de dos orificios Rexel negra de cuerpo plástico redondeado, base metálica y guía de papel lateral',
            ],
            'perforadora 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de metal con palanca negra y base gris, etiqueta de vaciado y triángulo en relieve al centro',
            ],
            'scanner.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Escáner de documentos Brother ADS-3100 blanco/gris con alimentador automático y bandejas negras de entrada/salida',
            ],
            'scanner 2.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Escáner de documentos Epson WorkForce ES-400 II negro con alimentador automático y logo Epson frontal',
            ],
            'silla de oficina.jpeg' => $sillaOficina,
            'silla de oficina 2.jpeg' => $sillaOficina,
            'silla de oficina 3.jpeg' => $sillaOficina,
            'silla de oficina 4.jpeg' => $sillaOficina,
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con ruedas y apoyabrazos; en la foto cubierta parcialmente por manta polar y chaqueta',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria ergonómica con respaldo de malla negra, soporte lumbar, asiento gris, apoyabrazos y base de cinco ruedas',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla, asiento de tela, apoyabrazos regulables y base cromada de cinco ruedas',
            ],
            'silla ergonomica 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla negra de malla con cojín lumbar gris/azul sujeto con correa, asiento negro y base plástica de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado completo alámbrico gris claro/crema layout español con pad numérico y botones de volumen circulares',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado completo alámbrico Lenovo negro mate layout español con Ñ y pad numérico',
            ],
            'teclado 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado completo alámbrico blanco/crema layout español con Ñ, pad numérico y LEDs indicadores',
            ],
            'telefono Ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP Scharfstein negro con pantalla LCD; extensión SIAPER 260 visible en pantalla',
            ],
            'telefono ip 2.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP Scharfstein negro con pantalla LCD azul mostrando SS MUNICIPAL; auricular HD',
            ],
            'telefono IP 3.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP Scharfstein negro con pantalla LCD; extensión Secretario 281 visible en pantalla',
            ],
            'trituradora de papel.jpeg' => [
                'marca' => 'Rexel',
                'descripcion' => 'Trituradora de papel Rexel negra (ACCO) con interruptores superiores e iconos de advertencia; etiqueta Secretaria Mun.',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Somela',
                'descripcion' => 'Ventilador de pedestal Somela Wind Breeze 160S negro con rejilla metálica, aspas grises y botones de control en el soporte',
            ],
            'ventilador 2.jpeg' => [
                'marca' => 'Somela',
                'descripcion' => 'Ventilador de pedestal Somela negro/gris con rejilla metálica, aspas ahumadas, botonera lateral y base circular',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasPartes(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico color gris/plata con paneles perforados y borde superior reforzado',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Fulton\'s Office',
                'descripcion' => 'Grapadora de escritorio Fulton\'s Office de cuerpo negro con base antideslizante y mecanismo metálico superior',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina blanco con mampara frontal azul impresa “OFICINA DE PARTES”, pedestal lateral y estructura blanca',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto melamina color madera con cuatro puertas y manillas verticales color crema',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto melamina color madera con cuatro puertas, manillas crema y cerradura en puerta inferior',
            ],
            'mesa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa auxiliar pequeña de madera oscura con patas metálicas; superficie para teléfono y útiles; etiqueta “G 49” en el tablero',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico de dos botones con rueda de desplazamiento, color blanco',
            ],
            'pc all in on.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP blanco de pantalla ancha con soporte integrado, procesador AMD Ryzen y cableado posterior',
            ],
            'perforadora.jpeg' => [
                'marca' => 'COLÓN',
                'descripcion' => 'Perforadora de dos orificios COLÓN con cuerpo negro, base gris y palanca de presión ergonómica',
            ],
            'scanner.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Escáner de documentos Epson WorkForce ES-400 II color negro, con alimentador automático de hojas y panel frontal de control',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla transpirable, soporte lumbar adicional, apoyabrazos y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado alámbrico Lenovo negro con layout español (Ñ), pad numérico y cable superior',
            ],
            'telefono IP.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, auricular HD y etiqueta de extensión PARTES 205',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasJuezPoliciaLocal(): array
    {
        $estanteMetal = [
            'marca' => 'desconocida',
            'descripcion' => 'Estantería metálica abierta de archivo, color gris/blanco, con múltiples niveles para expedientes y cajas',
        ];
        $sillaErg = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla ergonómica negra con respaldo alto de malla, asiento acolchado, apoyabrazos ajustables en T y base de cinco ruedas',
        ];
        $sillaOficinaAzul = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de oficina fija con asiento acolchado azul texturado, respaldo de malla negra, apoyabrazos y cuatro patas metálicas negras',
        ];
        $tandem3 = [
            'marca' => 'desconocida',
            'descripcion' => 'Tándem de 3 sillas unidas: asientos acolchados azul oscuro, respaldos plásticos grises perforados, barra metálica negra y patas curvas plateadas con tope negro',
        ];
        $tandem4 = [
            'marca' => 'desconocida',
            'descripcion' => 'Tándem de 4 sillas unidas: asientos acolchados azul oscuro, respaldos plásticos grises perforados, barra metálica compartida y patas curvas plateadas con tope negro',
        ];

        return [
            'aire acondicionado.jpeg' => [
                'marca' => 'AIRSYS',
                'descripcion' => 'Aire acondicionado split mural blanco marca AIRSYS, con display digital y tecnología inverter; deflector de aire abierto',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero plástico cilíndrico gris claro con paneles perforados cuadrados; etiqueta JUZG.P.LOCAL visible en el borde',
            ],
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero plástico rectangular blanco/gris claro con tapa y pedal para apertura manos libres, forrado con bolsa negra',
            ],
            'basurero 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico color plata/gris con paneles perforados circulares y bolsa plástica negra',
            ],
            'caja de seguridad.jpeg' => [
                'marca' => 'BASH',
                'descripcion' => 'Caja de seguridad metálica beige/crema marca BASH, puerta frontal con cerradura de llave; etiquetas JUEZ P LOCAL 2-253 y adhesivo azul 28',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MS-20S de 12 dígitos, color negro, teclas TAX en verde y C/AC en naranjo, alimentación Two Way Power',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Atlantik',
                'descripcion' => 'Grapadora de escritorio Atlantik blanca con acentos azul oscuro y logo atlántik.cl; manchas de tinta azul en el cuerpo',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora metálica de escritorio con cuerpo rojo y acabado dorado desgastado, base y empuñadura negras; etiqueta JUZG P LOCAL',
            ],
            'corchetera(estado mala).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio negra con mecanismo metálico y etiqueta JUZG. P. LOCAL 1.215; presenta desgaste visible',
                'estado_fisico' => 'malo',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio de oficina en L color blanco con patas metálicas grises de perfil rectangular',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular blanco con estructura metálica blanca, superficie amplia para trabajo',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario/estante alto de dos puertas melamina: laterales blancos y puertas grises, manillas horizontales plateadas y cerradura con llaves',
            ],
            'estante 2.jpeg' => $estanteMetal,
            'estante 3.jpeg' => $estanteMetal,
            'estante 4.jpeg' => $estanteMetal,
            'estante 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica abierta de cinco niveles color gris/blanco, usada para archivo de expedientes y cajas Dimerc/Rhein',
            ],
            'estante 6.jpeg' => $estanteMetal,
            'estante 7.jpeg' => $estanteMetal,
            'estante 8.jpeg' => $estanteMetal,
            'estante 9.jpeg' => $estanteMetal,
            'estante 10.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica abierta color blanco/gris de uso general, con varios niveles para insumos y almacenamiento',
            ],
            'estante 11.jpeg' => $estanteMetal,
            'estante 12.jpeg' => $estanteMetal,
            'estante 13.jpeg' => $estanteMetal,
            'estante 14.jpeg' => $estanteMetal,
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifunción HP Officejet Pro 8600 Plus gris oscuro, con pantalla táctil a color, ADF y bandeja A4/LETTER extendida',
            ],
            'impresora 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora láser HP LaserJet P1102w negra compacta, con Wi-Fi, bandeja frontal abierta y bandeja de salida desplegada',
            ],
            'maquina de escribir.jpeg' => [
                'marca' => 'Olympia',
                'descripcion' => 'Máquina de escribir mecánica Olympia carcasa crema/beige y carro negro, teclado español con Ñ; desgaste de pintura en el borde frontal',
            ],
            'monitor.jpeg' => [
                'marca' => 'LG',
                'descripcion' => 'Monitor LED LG negro de pantalla ancha con base rectangular plana y bisel inferior con logo LG',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico color blanco, diseño simétrico con rueda de desplazamiento; signos de uso en las uniones',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo negro mate con rueda gris/plateada y cable frontal',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP blanco/plata con soporte metálico fino, parlantes inferiores, AMD Ryzen y gráficos AMD Radeon',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Computador all-in-one negro de biseles delgados con base rectangular y leyenda audio by HARMAN en el bisel inferior',
            ],
            'perforadora.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de dos orificios de escritorio, palanca beige/verde claro y base oscura; etiqueta JUZG. P. LOCAL 1.188',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla individual de visita negra: asiento y respaldo plásticos, estructura tubular negra con apoyabrazos integrados y cuatro patas',
            ],
            'silla de oficina 2.jpeg' => $sillaOficinaAzul,
            'silla de oficina 3.jpeg' => $sillaOficinaAzul,
            'silla ergonomica.jpeg' => $sillaErg,
            'silla ergonomica 2.jpeg' => $sillaErg,
            'sillas unidas.jpeg' => $tandem3,
            'sillas unidas 2.jpeg' => $tandem4,
            'sillas unidas 3.jpeg' => $tandem4,
            'sillas unidas 4.jpeg' => $tandem4,
            'sillas unidas 5.jpeg' => $tandem3,
            'sillas unidas 6.jpeg' => $tandem3,
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico beige/crema layout español con Ñ, pad numérico y teclas multimedia circulares; signos de uso',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado alámbrico Lenovo negro layout español con pad numérico y fila de funciones F1-F12',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teléfono de escritorio negro con auricular, teclas FLASH/SILENCIAR/REM-PAUSA/GUARDAR, memorias M1-M5 y etiqueta JUZG P LOCAL 1.169',
            ],
            'telefono ip 2.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP Scharfstein negro con pantalla LCD azul, auricular HD, teclas L1/L2 y extensión visible 236 JPL',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasDiscapacidad(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico color plata/gris con paneles perforados y borde superior reforzado',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina color madera clara, con módulo lateral de estante abierto y puerta con manilla metálica',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio de oficina en L color blanco con patas metálicas de perfil cuadrado',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario/estante metálico alto de dos puertas, color gris claro, con manillas horizontales plateadas',
            ],
            'notebook.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP Victus azul oscuro, teclado con pad numérico, Intel Core i5 y gráfica NVIDIA GeForce RTX',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla, apoyabrazos en T, asiento acolchado y base de cinco ruedas',
            ],
            'silla oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de oficina fija con asiento azul texturado, respaldo de malla negra, apoyabrazos y cuatro patas metálicas',
            ],
            'silla oficina 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de oficina fija con asiento azul texturado, respaldo de malla negra, apoyabrazos y cuatro patas metálicas',
            ],
            'telefono IP.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, auricular HD y teclado numérico',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasProdesal(): array
    {
        $basurero = [
            'marca' => 'desconocida',
            'descripcion' => 'Basurero cilíndrico metálico color gris con paneles perforados',
        ];
        $escritorio = [
            'marca' => 'desconocida',
            'descripcion' => 'Escritorio melamina color claro para oficina',
        ];
        $estante = [
            'marca' => 'desconocida',
            'descripcion' => 'Estante de oficina melamina',
        ];
        $sillaErg = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla ergonómica negra con respaldo de malla, asiento acolchado, apoyabrazos y base de cinco ruedas',
        ];
        $sillaOficina = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de oficina/visita con estructura fijas o giratoria según unidad',
        ];
        $sillaOficinaFija = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija de oficina con asiento y respaldo, cuatro patas',
        ];
        $mouseLenovo = [
            'marca' => 'Lenovo',
            'descripcion' => 'Mouse óptico alámbrico Lenovo color negro',
        ];
        $tecladoLenovo = [
            'marca' => 'Lenovo',
            'descripcion' => 'Teclado alámbrico Lenovo con layout español y pad numérico, color negro',
        ];
        $fonoBasico = [
            'marca' => 'Scharfstein',
            'descripcion' => 'Teléfono de escritorio Scharfstein con auricular, color negro',
        ];

        $fichas = [
            'basurero.jpeg' => $basurero,
            'basurero 2.jpeg' => $basurero,
            'basurero 3.jpeg' => $basurero,
            'basurero 4.jpeg' => $basurero,
            'basurero 5.jpeg' => $basurero,
            'basurero 6.jpeg' => $basurero,
            'calculadora.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MX-12B de doce dígitos, color negro',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio de plástico negro con mecanismo metálico',
            ],
            'escritorio.jpeg' => $escritorio,
            'escritorio 2.jpeg' => $escritorio,
            'escritorio 3.jpeg' => $escritorio,
            'escritorio 4.jpeg' => $escritorio,
            'escritorio 5.jpeg' => $escritorio,
            'escritorio 6.jpeg' => $escritorio,
            'escritorio 7.jpeg' => $escritorio,
            'escritorio 8.jpeg' => $escritorio,
            'estante.jpeg' => $estante,
            'estante 2.jpeg' => $estante,
            'estante 3.jpeg' => $estante,
            'estante 4.jpeg' => $estante,
            'estante 5.jpeg' => $estante,
            'estante 6.jpeg' => $estante,
            'estante 7.jpeg' => $estante,
            'estante 8.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante de oficina (sin foto)',
            ],
            'estante 9.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante de oficina (sin foto)',
            ],
            'estante 10.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante de oficina (sin foto)',
            ],
            'estante 11.jpeg' => $estante,
            'estante 12.jpeg' => $estante,
            'estante 13.jpeg' => $estante,
            'estante 14.jpeg' => $estante,
            'estufa.jpeg' => [
                'marca' => 'home Kendal',
                'descripcion' => 'Estufa a gas portátil home Kendal negra con quemadores cerámicos, reja metálica y ruedas',
            ],
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifunción HP OfficeJet Pro 8720 blanca y gris, con pantalla táctil y ADF',
            ],
            'mesa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa rectangular melamina color madera clara',
            ],
            'monitor.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Monitor LED HP de pantalla ancha, color negro',
            ],
            'mouse.jpeg' => $mouseLenovo,
            'mouse 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo negro con rueda roja',
            ],
            'mouse 3.jpeg' => $mouseLenovo,
            'notebook.jpeg' => [
                'marca' => 'Dell',
                'descripcion' => 'Notebook Dell color gris oscuro con teclado español y pad numérico',
            ],
            'notebook 2.jpeg' => [
                'marca' => 'Acer',
                'descripcion' => 'Notebook Acer negra',
            ],
            'notebook 3.jpeg' => [
                'marca' => 'Acer',
                'descripcion' => 'Notebook Acer Aspire 3 A315-51-30CQ negra, Intel Core i3',
            ],
            'notebook 4.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP color plateado',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo negro',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo negro con Intel y cámara integrada',
            ],
            'pc all in one 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Computador all-in-one de pantalla ancha color negro',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Hand',
                'descripcion' => 'Perforadora de dos orificios Hand color negro',
            ],
            'perforadora 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de escritorio',
            ],
            'refrigerador pequeño.jpeg' => [
                'marca' => 'IRT',
                'descripcion' => 'Refrigerador compacto IRT blanco de 150 litros',
            ],
            'silla de oficina.jpeg' => $sillaOficinaFija,
            'silla de oficina 2.jpeg' => $sillaOficinaFija,
            'silla oficina 3.jpeg' => $sillaOficina,
            'silla oficina 4.jpeg' => $sillaOficina,
            'silla oficina 5.jpeg' => $sillaOficina,
            'silla oficina 6.jpeg' => $sillaOficina,
            'silla oficina 7.jpeg' => $sillaOficina,
            'silla oficina 8.jpeg' => $sillaOficina,
            'silla oficina 9.jpeg' => $sillaOficina,
            'silla ergonomica.jpeg' => $sillaErg,
            'silla ergonomica 2.jpeg' => $sillaErg,
            'silla ergonomica 3.jpeg' => $sillaErg,
            'silla ergonomcia 4.jpeg' => $sillaErg,
            'silla ergonomica 5.jpeg' => $sillaErg,
            'silla ergonomica 6.jpeg' => $sillaErg,
            'silla ergonomica 7.jpeg' => $sillaErg,
            'teclado.jpeg' => $tecladoLenovo,
            'teclado 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado alámbrico Lenovo modelo LXH-EKB-10YA, layout español, color negro',
            ],
            'teclado 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado de escritorio color negro',
            ],
            'telfono IP.jpeg' => $fonoBasico,
            'telefono ip 2.jpeg' => $fonoBasico,
            'telefono ip 3.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein con pantalla LCD y auricular HD, color negro',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Somela',
                'descripcion' => 'Ventilador de pedestal Somela negro con reja circular y base redonda',
            ],
        ];

        return $fichas;
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasComunicaciones(): array
    {
        $escritorio = [
            'marca' => 'desconocida',
            'descripcion' => 'Escritorio rectangular melamina color madera clara',
        ];
        $rodeTx = [
            'marca' => 'Rode',
            'descripcion' => 'Micrófono inalámbrico Rode Wireless ME transmisor (TX) negro con paraviento',
        ];
        $sillaOficinaMala = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla giratoria negra acanalada con apoyabrazos cromados y base de cinco ruedas; tapiz desgastado y desprendido',
            'estado_fisico' => 'malo',
        ];

        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico color gris con paneles perforados',
            ],
            'camara.jpeg' => [
                'marca' => 'Sony',
                'descripcion' => 'Cámara mirrorless Sony Alpha 7 II negra con lente FE 28-70mm OSS',
            ],
            'camara 2.jpeg' => [
                'marca' => 'Sony',
                'descripcion' => 'Cámara digital Sony Cyber-shot negra con Optical SteadyShot y correa',
            ],
            'escritorio.jpeg' => $escritorio,
            'escritorio 2.jpeg' => $escritorio,
            'escritorio 3.jpeg' => $escritorio,
            'estabilizador.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estabilizador tipo gimbal portátil gris para smartphone, con joystick y botones de grabación',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante melamina color blanco de varios niveles abiertos',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante con niveles grises y base de dos puertas melamina madera clara',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante alto melamina color blanco de cinco niveles',
            ],
            'mesa de mezclas.jpeg' => [
                'marca' => 'Novik',
                'descripcion' => 'Mesa de mezcla Novik NK-8 multipista con faders, EQ gráfico, USB/SD y paneles laterales rojos',
            ],
            'microfono.jpeg' => $rodeTx,
            'microfono 2.jpeg' => [
                'marca' => 'Rode',
                'descripcion' => 'Micrófono inalámbrico Rode Wireless ME receptor (RX) negro con paraviento',
            ],
            'microfono 3.jpeg' => $rodeTx,
            'microfono 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Micrófono condensador de diafragma grande plata/negro, en soporte de escritorio con filtro antipop',
            ],
            'microfono 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Micrófono condensador plata/negro en soporte Hercules de escritorio con filtro antipop y shock mount',
            ],
            'monitor.jpeg' => [
                'marca' => 'Samsung',
                'descripcion' => 'Monitor LED Samsung de pantalla ancha, color negro, base circular',
            ],
            'mouse.jpeg' => [
                'marca' => 'Alway TECH',
                'descripcion' => 'Mouse alámbrico gaming negro y plateado con iluminación LED roja',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico HP color negro',
            ],
            'parlante 1.jpeg' => [
                'marca' => 'Samson',
                'descripcion' => 'Parlante monitor de estudio Samson Resolv SE negro con woofer claro y tweeter',
            ],
            'parlante 2.jpeg' => [
                'marca' => 'Samson',
                'descripcion' => 'Parlante monitor de estudio Samson Resolv SE negro con woofer claro y tweeter',
            ],
            'parlante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Parlante monitor de estudio negro de dos vías con rejillas metálicas y perilla frontal',
            ],
            'parlante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Parlante/subwoofer tipo caja rectangular color negro',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con cámara integrada',
            ],
            'pc.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Computador de escritorio tipo torre negra con detalles rojos en frontal',
            ],
            'silla.jpeg' => $sillaOficinaMala,
            'silla 2.jpeg' => $sillaOficinaMala,
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla, asiento acolchado, apoyabrazos y base de cinco ruedas',
            ],
            'silla ergonomica 2.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra (sin foto)',
            ],
            'teclado.jpeg' => [
                'marca' => 'Blackweb',
                'descripcion' => 'Teclado alámbrico Blackweb con layout español, iluminación LED verde y pad numérico',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado delgado negro con layout español y pad numérico',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Somela',
                'descripcion' => 'Ventilador de sobremesa Somela Aero 80, reja circular plateada y base con botones',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasCulturaEventos(): array
    {
        $escritorio = [
            'marca' => 'desconocida',
            'descripcion' => 'Escritorio rectangular melamina color madera clara',
        ];
        $basurero = [
            'marca' => 'desconocida',
            'descripcion' => 'Basurero cilíndrico metálico color gris con paneles perforados',
        ];

        return [
            'basurero.jpeg' => $basurero,
            'basurero 2.jpeg' => $basurero,
            'escritorio.jpeg' => $escritorio,
            'escritorio 2.jpeg' => $escritorio,
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante alto con tres niveles abiertos grises y base de dos cajones melamina madera clara con manillas plateadas',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante con dos niveles abiertos grises y base de dos puertas melamina madera clara',
            ],
            'mouse.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo de dos botones con rueda, color negro',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP de dos botones con rueda, color negro',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Monitor LED de pantalla ancha, color negro',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP ProOne, color negro, con Intel Core',
            ],
            'pc all in one 2.txt' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo (sin foto; marca referencial)',
            ],
            'pc all in one 3.txt' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo (sin foto; marca referencial)',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla, detalles amarillos en el marco del respaldo, apoyabrazos y base cromada de cinco ruedas',
            ],
            'silla oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento y respaldo plásticos naranjas, estructura metálica negra y apoyabrazos',
            ],
            'silla oficina 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento azul, respaldo de malla negra, apoyabrazos y cuatro patas metálicas negras',
            ],
            'silla oficina 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento naranja, respaldo de malla negra, apoyabrazos y cuatro patas metálicas negras',
            ],
            'teclado.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado alámbrico Lenovo con layout español, color negro',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP con layout español y pad numérico, color negro',
            ],
            'telefono Ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein con pantalla LCD y auricular HD, color negro',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasAdultoMayor(): array
    {
        $sillaOficina = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija negra con respaldo de malla, asiento acolchado, apoyabrazos y cuatro patas metálicas',
        ];

        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico color gris con paneles perforados',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina color blanco con cajonera lateral integrada',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante melamina color madera con tres niveles abiertos superiores y base de dos puertas con tiradores negros',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante melamina color blanco de cuatro niveles, cubierta superior color madera clara',
            ],
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifunción HP LaserJet 1536dnf MFP, color negro, con alimentador automático',
            ],
            'silla de oficina.jpeg' => $sillaOficina,
            'silla de oficina 2.jpeg' => $sillaOficina,
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla, apoyabrazos y base de cinco ruedas; incluye cojines ortopédicos mauve en asiento y respaldo',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla, asiento acolchado, apoyabrazos ajustables y base de cinco ruedas',
            ],
            'telefono IP.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein con pantalla LCD, color negro',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Somela',
                'descripcion' => 'Ventilador de sobremesa Somela, color negro, reja circular y aspas translúcidas',
            ],
            'pc all in one.txt' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo (sin foto; marca referencial desde monitor del puesto)',
            ],
            'monitor.txt' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Monitor LED Lenovo color negro (sin foto; marca observada en el puesto)',
            ],
            'teclado.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico de escritorio (sin foto)',
            ],
            'mouse.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico de escritorio (sin foto)',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasPasilloDideco(): array
    {
        $sillasUnidas4 = [
            'marca' => 'desconocida',
            'descripcion' => 'Módulo de cuatro sillas unidas con asientos azules, respaldo perforado gris y estructura metálica gris',
        ];
        $sillasUnidas3 = [
            'marca' => 'desconocida',
            'descripcion' => 'Módulo de tres sillas unidas con asientos azules, respaldo perforado gris y estructura metálica',
        ];

        return [
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante alto melamina color roble claro, dos puertas verticales, tiradores negros y cerradura',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante bajo melamina color madera con dos puertas corredizas, tiradores circulares y cerradura',
            ],
            'estanteria.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante compuesto: base melamina de dos cajones color madera clara y módulo superior gris de dos niveles abiertos',
            ],
            'estanteria 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estante abierto de tres niveles color negro/café oscuro',
            ],
            'extintor.jpeg' => [
                'marca' => 'Seal Fire',
                'descripcion' => 'Extintor CO2 multipropósito (clases B y C), cilindro rojo con manguera y boquilla cónica negra',
            ],
            'mesa pequeña.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa pequeña de tapa triangular color azul y tres patas metálicas plateadas',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con apoyabrazos, base metálica y anillo reposapiés',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica con respaldo de malla negra, asiento acolchado, apoyabrazos y base cromada de cinco ruedas',
                'estado_fisico' => 'malo',
            ],
            'sillas unidas.jpeg' => $sillasUnidas4,
            'sillas unidas 2.jpeg' => $sillasUnidas3,
            'sillas unidas 3.jpeg' => $sillasUnidas4,
            'sillas unidas 4.jpeg' => $sillasUnidas4,
            'sillas unidas 5.jpeg' => $sillasUnidas4,
            'sillas unidas 6.jpeg' => $sillasUnidas4,
            'sillas unidas 7.jpeg' => $sillasUnidas3,
            'sillas unidas 8.jpeg' => $sillasUnidas4,
            'sillas unidas 9.jpeg' => $sillasUnidas4,
            'totem.jpeg' => [
                'marca' => 'ChileAtiende',
                'descripcion' => 'Tótem autoservicio ChileAtiende Express con pantalla táctil, lector de huella y ranura de impresión',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Somela',
                'descripcion' => 'Ventilador de pedestal Somela AERO 160N, reja circular negra y base de cruceta',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasMesonDideco(): array
    {
        $pc = [
            'marca' => 'HP',
            'descripcion' => 'Computador all-in-one HP con AMD Ryzen, color blanco y base plateada',
        ];
        $silla = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla ergonómica giratoria con asiento y respaldo negros, apoyabrazos y base de cinco ruedas',
        ];

        return [
            'escritorio meson.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesón de atención melamina color blanco con frontal alto y zócalo metálico',
            ],
            'escritorio meson 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesón de atención melamina rectangular, color blanco',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera melamina de tres cajones, tapa blanca y frente madera clara, manillas plateadas',
            ],
            'estante pequeña.jpeg' => [
                'marca' => 'Guerry',
                'descripcion' => 'Cajonera melamina de tres cajones color blanco, manillas plateadas',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico de dos botones con rueda, color blanco',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo de dos botones con rueda roja, color negro',
            ],
            'pc all in one.jpeg' => $pc,
            'pc all in one 2.txt' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo (sin foto; marca referencial)',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Monitor LED Lenovo de pantalla ancha, color negro, base circular',
            ],
            'scanner.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Escáner de documentos Brother ADS-3100 con alimentador automático, color blanco y negro',
            ],
            'silla ergonomica 1.jpeg' => $silla,
            'silla ergonomica 2.jpeg' => $silla,
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico con layout español y pad numérico, color blanco',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado alámbrico Lenovo con layout español y pad numérico, color negro',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasVinculos(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cuadrado de madera color café oscuro',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio metálica plateada con base negra',
            ],
            'escritorio 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina rectangular, color madera oscura',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina rectangular, color blanco, patas metálicas',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario melamina de dos puertas, color madera clara, manillas plateadas',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina con repisas abiertas y módulo inferior de dos puertas, color madera clara',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble bajo melamina con repisa abierta, color blanco',
            ],
            'impresora.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Multifuncional inkjet Brother DCP-T710W con sistema de tanque de tinta, color negro',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP de dos botones con rueda, color negro',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP con Intel vPRO, pantalla negra y base plateada',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora de dos orificios Isofit PM-40, color negro',
            ],
            'pizarra.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Pizarra blanca magnética de pared con marco metálico',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento tapizado color azul, respaldo de malla negro y apoyabrazos negros',
            ],
            'silla de oficina 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento tapizado color azul, respaldo de malla negro y apoyabrazos negros',
            ],
            'silla ergonomica 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con asiento y respaldo de malla negros, apoyabrazos y base de cinco ruedas',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con asiento y respaldo de malla negros, apoyabrazos y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP con layout español y pad numérico, color negro',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Somela',
                'descripcion' => 'Ventilador de pedestal Somela, color negro',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasOficinaDeLaMujer(): array
    {
        return [
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina rectangular, color blanco, patas metálicas',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico de dos botones con rueda, color blanco',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP con AMD Ryzen, pantalla blanca y base plateada',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con asiento y respaldo negros, apoyabrazos y base de cinco ruedas',
            ],
            'silla oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento tapizado color azul, respaldo de malla negro y apoyabrazos negros',
            ],
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico con layout español y pad numérico, color blanco',
            ],
            'telefono IP.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein con pantalla LCD, color negro',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasCentralTelefonica(): array
    {
        return [
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina rectangular, color madera clara',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble bajo melamina de dos puertas, color madera clara, manillas plateadas',
            ],
            'monitor.jpeg' => [
                'marca' => 'Samsung',
                'descripcion' => 'Monitor LED Samsung de pantalla ancha, color negro, base circular',
            ],
            'paneles central telefonica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Paneles divisorios de oficina color blanco con marco metálico gris',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija de plástico color naranja con estructura metálica negra',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con asiento acolchado y respaldo de malla negros, apoyabrazos y base de cinco ruedas',
            ],
            'telefono IP.jpeg' => [
                'marca' => 'Yealink',
                'descripcion' => 'Teléfono IP de escritorio Yealink T19P E2 con pantalla LCD, color negro',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasOficinaVivienda(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica, color gris plateado',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MX-120B de doce dígitos, color negro y plateado',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio de plástico negro con mecanismo metálico',
            ],
            'estanteria 4 butacas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina de cuatro niveles, color blanco',
            ],
            'mouse.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo de dos botones con rueda roja, color negro',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo ThinkCentre, pantalla fina y soporte tubular negro',
            ],
            'perforadora.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de dos orificios de metal, color negro',
            ],
            'silla de oficina1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento tapizado color naranja, respaldo de malla negro y patas metálicas',
            ],
            'silla de oficina2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento tapizado color naranja, respaldo de malla negro y apoyabrazos negros',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con asiento y respaldo negros, apoyabrazos y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado alámbrico Lenovo con layout español y pad numérico, color negro',
            ],
            'telefono IP.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein con pantalla LCD, color negro',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasProgramaFamilia1(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica, color negro',
            ],
            'escritorio con mampara.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina color blanco con mampara acrílica y patas metálicas grises',
            ],
            'estante 4 butacas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina de cuatro niveles, color blanco',
            ],
            'estante 4 butacas 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina de cuatro niveles, color blanco',
            ],
            'estante con puertas 4 butacas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble melamina de dos puertas, color gris, manillas plateadas',
            ],
            'impresora.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Multifuncional inkjet Brother DCP-T710W con sistema de tanque de tinta, color negro',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico de dos botones con rueda, color negro mate',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP, pantalla plana, bisel fino y base central, color negro',
            ],
            'pizarra.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Pizarra blanca magnética de pared con marco metálico',
            ],
            'silla de oficina1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento tapizado color azul, respaldo de malla negro y patas metálicas',
            ],
            'silla de oficina2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento tapizado color azul, respaldo de malla negro y apoyabrazos negros',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con respaldo y asiento negros, base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP con layout español y pad numérico, color negro',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein con pantalla LCD y auricular HD, color negro',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasProgramaFamilia2(): array
    {
        $basurero = [
            'marca' => 'desconocida',
            'descripcion' => 'Basurero cilíndrico de malla metálica, color negro',
        ];
        $escritorio = [
            'marca' => 'desconocida',
            'descripcion' => 'Escritorio melamina color blanco con mampara acrílica y patas metálicas grises',
        ];
        $mouse = [
            'marca' => 'Lenovo',
            'descripcion' => 'Mouse óptico alámbrico Lenovo de dos botones con rueda, color negro',
        ];
        $pc = [
            'marca' => 'Lenovo',
            'descripcion' => 'Computador all-in-one Lenovo, pantalla fina con cámara integrada y soporte tubular negro',
        ];
        $sillaOficina = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija con asiento tapizado color azul, respaldo de malla negro y apoyabrazos negros',
        ];
        $sillaErgonomica = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla giratoria tapizada color negro, respaldo alto acolchado y base cromada de cinco ruedas',
        ];
        $teclado = [
            'marca' => 'Lenovo',
            'descripcion' => 'Teclado alámbrico Lenovo con layout español y pad numérico, color negro',
        ];
        $ventilador = [
            'marca' => 'Magefesa',
            'descripcion' => 'Ventilador de pedestal Magefesa, aspas azules y estructura blanca',
        ];

        return [
            'basurero1.jpeg' => $basurero,
            'basurero2.jpeg' => $basurero,
            'basurero3.jpeg' => $basurero,
            'corechetera.jpeg' => [
                'marca' => 'Maped',
                'descripcion' => 'Corchetera de escritorio Maped Office modelo E-3543, color negro',
            ],
            'escritorio1.jpeg' => $escritorio,
            'escritorio2.jpeg' => $escritorio,
            'escritorio3.jpeg' => $escritorio,
            'estante alto.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario melamina de dos puertas color gris claro, manillas plateadas y cerradura',
            ],
            'estanteria 4 butacas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina de cuatro niveles, estructura blanca y fondo gris',
            ],
            'estanteria 4 butacas1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina de cuatro niveles, estructura blanca y tapa gris',
            ],
            'estanteria 5 butacas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina de cinco niveles, estructura blanca y fondo gris antracita',
            ],
            'estanteria con puerta 4 butacas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario melamina de dos puertas color gris claro, manillas horizontales plateadas',
            ],
            'estanteria pequeña.jpeg' => [
                'marca' => 'Timaukel',
                'descripcion' => 'Cajonera melamina madera clara de tres cajones, manillas plateadas',
            ],
            'estufa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estufa a gas tipo gabinete color negro, panel infrarrojo y rejilla metálica',
            ],
            'impresora.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Multifuncional inkjet Brother MFC-T4500DW con tanque de tinta y ADF, color negro',
            ],
            'mesa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa auxiliar melamina con tablero blanco y estructura metálica negra',
            ],
            'mouse1.jpeg' => $mouse,
            'mouse2.jpeg' => $mouse,
            'mouse3.jpeg' => $mouse,
            'pc all in one 1.jpeg' => $pc,
            'pc all in one 2.jpeg' => $pc,
            'pc all in one 3.jpeg' => $pc,
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora de dos orificios Isofit, color negro y gris',
            ],
            'pizarra.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Pizarra blanca magnética de pared con marco de aluminio',
            ],
            'scanner.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Escáner de documentos Brother ADS-3100 con alimentador automático, color blanco y negro',
            ],
            'silla de oficina1.jpeg' => $sillaOficina,
            'silla de oficina2.jpeg' => $sillaOficina,
            'silla de oficina3.jpeg' => $sillaOficina,
            'silla ergonomica1.jpeg' => $sillaErgonomica,
            'silla ergonomica2.jpeg' => $sillaErgonomica,
            'silla ergonomica3.jpeg' => $sillaErgonomica,
            'teclado1.jpeg' => $teclado,
            'teclado2.jpeg' => $teclado,
            'teclado3.jpeg' => $teclado,
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein con pantalla LCD, color negro',
            ],
            'ventilador1.jpeg' => $ventilador,
            'ventilador2.jpeg' => $ventilador,
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasOficinaMedioAmbiente(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero plástico con pedal, tapa basculante, color gris oscuro',
            ],
            'escritorio sin mampara.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina rectangular sin mampara, color blanco, patas metálicas grises',
            ],
            'estanteria con 4 butacas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina de tres niveles, color blanco',
            ],
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Multifuncional inkjet HP OfficeJet Pro 9010 con ADF y pantalla táctil, color blanco y gris',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP de dos botones con rueda, color negro',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP con procesador Intel vPRO, pantalla fina y base plateada, color negro',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento tapizado color naranja, respaldo de malla negro y patas metálicas',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con respaldo de malla y asiento negro, apoyabrazos y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP con layout español y pad numérico, color negro',
            ],
            'telefono Ip.jpeg' => [
                'marca' => 'Yealink',
                'descripcion' => 'Teléfono IP de escritorio Yealink con pantalla digital y teclado numérico, color negro',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Magefesa',
                'descripcion' => 'Ventilador de mesa Magefesa con tres aspas, rejilla metálica, color blanco y azul',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string}>
     */
    private function resolverFichasOficinaEmergencias(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero plástico rectangular con pedal, tapa basculante, color negro',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio en L melamina color blanco con patas metálicas grises y módulo de cajones',
            ],
            'estante 2 puertas 4 butacas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble melamina alto de dos puertas, color madera clara, manillas plateadas',
            ],
            'estanteria 4 butacas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina de cinco niveles, color blanco',
            ],
            'impresora HP OficeJet PRO 8600.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Multifuncional inkjet HP OfficeJet Pro 8600 Plus con ADF y pantalla táctil, color gris oscuro',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse alámbrico estándar con rueda central, color blanco',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP con AMD Ryzen 5000 Series, pantalla fina y base plateada, color blanco',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento tapizado color naranja, respaldo de malla negro y patas metálicas',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con respaldo de malla y asiento negro, base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico con layout español y pad numérico, color blanco',
            ],
            'walkie talkie.jpeg' => [
                'marca' => 'Motorola',
                'descripcion' => 'Radio portátil Motorola XTS 2250 con antena, pantalla y teclado, color negro',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasControlInterno(): array
    {
        $basureroMalla = [
            'marca' => 'desconocida',
            'descripcion' => 'Basurero cilíndrico de malla metálica negra con borde y base sólidos',
        ];

        $sillaTrineo = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de visita tipo trineo: asiento y respaldo en ecocuero negro, apoyabrazos plásticos y estructura tubular cromada',
        ];

        return [
            'basuero.jpeg' => $basureroMalla,
            'basurero 2.jpeg' => $basureroMalla,
            'basurero 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero plástico cuadrado blanco/gris con tapa y pedal frontal',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MX-12B de 12 dígitos negra con marco plateado y panel solar',
            ],
            'calculadora 2.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio GX-14B de 14 dígitos negra con teclas grises y botón C naranja',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Bostitch',
                'descripcion' => 'Grapadora de escritorio Bostitch negra con mecanismo metálico cromado',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'Colon',
                'descripcion' => 'Grapadora de escritorio Colon negra con cuerpo plástico ergonómico',
            ],
            'corchetera 3.jpeg' => [
                'marca' => 'Rapid',
                'descripcion' => 'Grapadora de escritorio Rapid FM 14 negra con base antideslizante',
            ],
            'escritorio 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina color madera con faldón frontal hasta el piso',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular superficie madera clara con panel metálico gris',
            ],
            'escritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio en L melamina madera clara con estructura metálica gris',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Librero melamina madera clara: tres repisas abiertas superiores y gabinete inferior de dos puertas con tiradores verticales',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Librero melamina madera clara: tres repisas abiertas superiores y gabinete inferior con puertas correderas',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Credenza baja melamina color madera con cuatro puertas batientes y tiradores metálicos horizontales',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Credenza baja melamina color madera clara con cuatro puertas y tiradores metálicos horizontales',
            ],
            'estante 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto melamina madera clara de dos puertas con tiradores verticales plateados y cerradura',
            ],
            'estante 7.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera móvil melamina madera clara de tres cajones con tiradores curvos plateados y cerradura lateral',
            ],
            'estufa.jpeg' => [
                'marca' => 'elko',
                'descripcion' => 'Estufa a gas de gabinete elko roja con tres paneles cerámicos, rejilla frontal y perilla de control',
            ],
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora láser multifuncional HP LaserJet M1212nf MFP negra con ADF y panel LCD',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro mate con rueda de desplazamiento y logo HP',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico negro simétrico con rueda de desplazamiento',
            ],
            'mouse 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico blanco con rueda de desplazamiento',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con base metálica plateada y sticker Intel vPro',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'Dell',
                'descripcion' => 'Computador all-in-one Dell gris/plateado con pantalla de bordes delgados y base metálica',
            ],
            'pc all in one 3.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP blanco con stickers AMD Ryzen y AMD Radeon Graphics, base metálica en U',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora Isofit PM-40 negra de dos orificios con agarre gris y bandeja recolectora',
            ],
            'perforadora 3.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora Isofit beige/gris de dos orificios con agarre goma y etiqueta CONTROL INTERNO',
            ],
            'scanner.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Escáner de documentos Epson negro con alimentador automático ADF y bandeja de salida extensible',
            ],
            'silla de oficina.jpeg' => $sillaTrineo,
            'silla de oficina 2.jpeg' => $sillaTrineo,
            'silla de oficina 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija de visita: asiento y respaldo tapizados en tela negra, apoyabrazos grises y estructura tubular negra',
            ],
            'silla de oficina 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de visita tipo trineo: asiento y respaldo en ecocuero gris oscuro, apoyabrazos plásticos y base tubular cromada',
            ],
            'silla ergonomica 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ejecutiva giratoria en ecocuero negro acanalado, apoyabrazos cromados y base de cinco ruedas',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra: respaldo de malla con soporte lumbar, asiento acolchado, apoyabrazos y base de cinco ruedas',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra: respaldo de malla con soporte lumbar, asiento acolchado, apoyabrazos y base de cinco ruedas',
            ],
            'teclado 1.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP negro layout español con pad numérico y perfil bajo',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico negro layout español con pad numérico y teclas de volumen',
            ],
            'teclado 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico blanco/gris layout español con pad numérico y botones multimedia',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Yealink',
                'descripcion' => 'Teléfono IP de escritorio Yealink negro/gris con pantalla LCD, teclado y auricular HD; etiqueta Control 227',
            ],
            'telefono ip 2.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, teclado, botones L1/L2 y auricular HD',
            ],
            'trituradora de papel(mala).jpeg' => [
                'marca' => 'Jinpex',
                'descripcion' => 'Destructora de papel Jinpex JP-880C tipo gabinete negra/gris con ruedas y manilla cromada',
                'estado_fisico' => 'malo',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasTallerDisenoGrafico(): array
    {
        return [
            'basurero 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico plástico negro liso',
            ],
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica negra con borde y base sólidos',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Bostitch',
                'descripcion' => 'Grapadora de escritorio Bostitch negra con mecanismo metálico',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio en L melamina madera clara con estructura metálica gris',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Guillotina/cortadora de papel con riel deslizante y base de corte',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Organizador de madera a niveles para papel y material gráfico',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Credenza melamina madera clara de tres puertas con laterales oscuros',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera melamina madera clara de tres cajones con laterales gris',
            ],
            'estante 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica gris de cinco niveles',
            ],
            'guillotina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Guillotina de papel de palanca con sticker Dideco 1.016; sobre caja Kendal',
            ],
            'impresora.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Impresora multifuncional Epson EcoTank L8180 negra con sistema de tanques de tinta',
            ],
            'monitor.jpeg' => [
                'marca' => 'ASUS',
                'descripcion' => 'Monitor ASUS negro de pantalla plana con base y logo ASUS',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse gamer alámbrico negro con carcasa honeycomb y acentos rojos',
            ],
            'notebook.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP Victus negra con logo V iluminado en tapa',
            ],
            'perforadora.jpeg' => [
                'marca' => 'AUCA',
                'descripcion' => 'Perforadora AUCA de dos orificios con etiqueta Taller Gráfico',
            ],
            'scanner de imagenes.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Escáner plano Epson Perfection V550 Photo negro',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija: asiento azul en ecocuero, respaldo de malla y estructura metálica',
            ],
            'silla de oficina 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija: asiento y respaldo tapizados en tela azul con estructura negra',
            ],
            'silla ergonomcia.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria tapizada en tela turquesa con base de cinco ruedas',
            ],
            'tapete de cortes.jpeg' => [
                'marca' => 'OLFA',
                'descripcion' => 'Tapete de corte OLFA RM-IC-M de 60×90 cm con cuadrícula',
            ],
            'teclado.jpeg' => [
                'marca' => 'Genius',
                'descripcion' => 'Teclado alámbrico Genius negro layout español con pad numérico',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD; etiqueta GRAFICA 251',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Kendal',
                'descripcion' => 'Ventilador de pedestal Kendal KF-12B3 (identificado por caja del equipo)',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasCaja(): array
    {
        return [
            'cajonera.jpeg' => [
                'marca' => 'Güler',
                'descripcion' => 'Cajonera móvil melamina color madera de tres cajones con tiradores rectangulares plateados, cerradura superior y ruedas negras',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio GX-120S de 12 dígitos plateada/azul con panel solar Two Way Power',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Bostitch',
                'descripcion' => 'Grapadora de escritorio Bostitch negra con mecanismo metálico cromado',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular cubierta blanca con estructura metálica gris y módulo lateral abierto color madera',
            ],
            'estanteria.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina blanca de cuatro niveles con tapa superior color madera clara',
            ],
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora láser monocromática HP LaserJet P1102w negra con bandejas plegables y Wi-Fi',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro mate simétrico con rueda de desplazamiento',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con sticker Intel vPro y base integrada',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Colón',
                'descripcion' => 'Perforadora Colón de dos orificios negra con base gris; rotulada CAJA',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija de visita: asiento azul en ecocuero, respaldo de malla negra, apoyabrazos y estructura metálica negra',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra: respaldo de malla con soporte lumbar, asiento acolchado, apoyabrazos y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP negro layout español con pad numérico y teclas de función multimedia',
            ],
            'telefono ip 1.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono de escritorio Scharfstein negro con auricular, teclado y memorias M1-M5; extensión anotada 265',
            ],
            'telefono ip 2.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, teclado, botones L1/L2 y auricular HD; muestra 265: Caja',
            ],
            'ventilador.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Ventilador de pedestal blanco con rejilla metálica, tres aspas y base en cruz de cuatro patas',
            ],
            'ventilador 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Ventilador de pedestal negro con rejilla metálica, tres aspas translúcidas, botones de velocidad y base circular',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasConcejoMunicipal(): array
    {
        $microfonoDelegado = [
            'marca' => 'beyerdynamic',
            'descripcion' => 'Unidad de micrófono de conferencia beyerdynamic Quinta negra con cuello de ganso, parlante integrado y botón mic',
        ];

        $sillaFija = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija de visita negra: asiento en ecocuero texturado, respaldo de malla, apoyabrazos y cuatro patas',
        ];

        $sillaCromo = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla giratoria de conferencia: asiento y respaldo de malla negra continua, estructura y apoyabrazos cromados, base de cinco ruedas',
        ];

        $fichas = [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero plástico rectangular alto amarillo con pedal y varilla metálica; sin tapa',
            ],
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero/balde plástico azul cónico con respaldo plano',
            ],
            'baul.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Baúl/flight case blanco con refuerzos de aluminio, cierres metálicos y ruedas giratorias',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina color madera con laterales macizos y faldón frontal',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica blanca/crema de tres niveles',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario melamina color madera de dos puertas con cerradura y pasador metálico',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble/cajonera antigua de madera oscura con cuatro cajones superiores, puerta inferior y marco superior con listones',
            ],
            'estufa.jpeg' => [
                'marca' => 'elko',
                'descripcion' => 'Estufa a gas de gabinete elko roja con tres paneles cerámicos y rejilla frontal',
            ],
            'gas de 15 kilos.jpeg' => [
                'marca' => 'Gas de Chile',
                'descripcion' => 'Cilindro de gas 15 kg rosa Gas de Chile, instalado en gabinete metálico rojo móvil con manguera naranja',
            ],
            'gas de 15 kilos 2.jpeg' => [
                'marca' => 'Gasco',
                'descripcion' => 'Cilindro de gas rosa ~15 kg (35,7 dm³) con marca Gasco/propia, certificación SEC CESVEC y norma NCh 78',
            ],
            'gas de 5 kilos.jpeg' => [
                'marca' => 'Gasco',
                'descripcion' => 'Cilindro de gas 5 kg naranja Gasco con rotulado Combustible y marca OS en cuello',
            ],
            'gas de 5 kilos 2.jpeg' => [
                'marca' => 'Abastible',
                'descripcion' => 'Cilindro de gas 5 kg naranja Abastible (11,9 dm³), tara 6,45 kg',
            ],
            'mesa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa de conferencia rectangular larga de madera clara brillante con patas tipo panel',
            ],
            'mesa 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa auxiliar rectangular melamina madera clara con estructura tubular oscura y ganchos bajo el frente',
            ],
            'microfono 1.jpeg' => [
                'marca' => 'beyerdynamic',
                'descripcion' => 'Unidad de micrófono de conferencia beyerdynamic Quinta negra (presidente/delegado) con cuello de ganso, parlante y botones clear/mic/func',
            ],
            'monitor.jpeg' => [
                'marca' => 'LG',
                'descripcion' => 'Monitor LG LED negro con base ovalada y controles en bisel inferior',
            ],
            'pc.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Torre PC de escritorio negra con puertos USB/HDMI/VGA, Ethernet y fuente con selector de voltaje',
            ],
            'receptor de microfonos modelo Beyerdynamic Quinta CU.jpeg' => [
                'marca' => 'beyerdynamic',
                'descripcion' => 'Receptor/unidad central beyerdynamic Quinta CU negra rack 1U con display, control de volumen y USB',
            ],
            'telon (marca quartet).jpeg' => [
                'marca' => 'Quartet',
                'descripcion' => 'Telón/pantalla de proyección Quartet con superficie blanca, marco negro y carcasa superior gris',
            ],
            'tripode.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Trípode telescópico de aluminio plateado con cierres de palanca negros, nivel de burbuja y placa de montaje',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Thomas',
                'descripcion' => 'Ventilador de pedestal Thomas gris/negro con rejilla circular, aspas translúcidas y base en cruz',
            ],
            'ventilador 2.jpeg' => [
                'marca' => 'Airolite',
                'descripcion' => 'Ventilador industrial de piso Airolite negro con tres aspas metálicas, rejilla perimetral y soporte tubular en U',
            ],
            'ventilador 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Ventilador industrial de piso negro con tres aspas metálicas, rejilla circular y soporte tubular',
            ],
            'camara.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cámara fotográfica de uso institucional en sala de Concejo Municipal (ingreso sin foto)',
            ],
            'estandarte.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estandarte ceremonial institucional para sala de Concejo Municipal (ingreso sin foto)',
            ],
            'estandarte 2.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estandarte ceremonial institucional para sala de Concejo Municipal (ingreso sin foto)',
            ],
            'podio.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Podio/atril de orador para sala de Concejo Municipal (ingreso sin foto)',
            ],
        ];

        for ($i = 2; $i <= 10; $i++) {
            $fichas["microfono {$i}.jpeg"] = $microfonoDelegado;
        }

        for ($i = 1; $i <= 17; $i++) {
            $fichas["silla de oficina {$i}.jpeg"] = $sillaFija;
        }

        for ($i = 18; $i <= 35; $i++) {
            $fichas["silla de oficina {$i}.jpeg"] = $sillaCromo;
        }

        return $fichas;
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasEntradaFinanzas(): array
    {
        return [
            'aire acondicionado.jpeg' => [
                'marca' => 'AIRSYS',
                'descripcion' => 'Unidad interior de aire acondicionado split AIRSYS blanca inverter con rejilla inferior',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica negra con borde y base sólidos',
            ],
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico gris perforado con borde superior reforzado',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MX-12S de 12 dígitos negra con Two Way Power',
            ],
            'corchetera.jpeg' => [
                'marca' => "Fullon's",
                'descripcion' => "Grapadora de escritorio Fullon's Office negra con mecanismo metálico",
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular blanco con cajonera lateral integrada y pata metálica plateada',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina madera clara con laterales macizos',
            ],
            'escritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina madera clara con faldón frontal',
            ],
            'estante (pequeño).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Credenza baja gris de dos puertas con tiradores plateados empotrados y cerradura',
            ],
            'estante (pequeño) 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Credenza baja gris de dos puertas con tiradores plateados horizontales, cerradura y zócalo blanco',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario de oficina gris claro de dos puertas con tiradores metálicos horizontales plateados y cerradura',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto estrecho blanco de dos puertas con cerradura a media altura',
            ],
            'extintor.jpeg' => [
                'marca' => 'Seal Fire',
                'descripcion' => 'Extintor PQS multipropósito rojo (clases A-B-C) con manguera y manómetro; mantención Seal Fire SpA 2024',
            ],
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifuncional HP PageWide Pro MFP 477dw blanca/negra con ADF y pantalla táctil',
            ],
            'monitor.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo ThinkCentre negro modelo 10DQ0003SP, serie MJ0B9E8P (nota PC-ENT-FIN-01)',
            ],
            'mouse.jpeg' => [
                'marca' => 'Philips',
                'descripcion' => 'Mouse óptico Philips negro (sin cable visible en foto) con rueda de desplazamiento',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo negro con rueda de desplazamiento naranja/roja',
            ],
            'mouse 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico negro brillante con rueda de desplazamiento',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Computador all-in-one blanco con stickers AMD Ryzen y AMD Radeon Graphics',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'Compaq',
                'descripcion' => 'Computador all-in-one Compaq 18.5" blanco/negro con base metálica en U y webcam integrada',
            ],
            'perforadora.jpeg' => [
                'marca' => 'HAND',
                'descripcion' => 'Perforadora HAND de dos orificios negra con guía lateral ajustable',
            ],
            'perforadora 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de dos orificios con palanca negra y base metálica gris clara',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija de visita: asiento azul en ecocuero, respaldo de malla negra, apoyabrazos y cuatro patas',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra: respaldo de malla con soporte lumbar, asiento acolchado, apoyabrazos y base de cinco ruedas',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra tapizada en tela, apoyabrazos en T y base cromada de cinco ruedas',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra: respaldo de malla, asiento acolchado texturado, apoyabrazos y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'Philips',
                'descripcion' => 'Teclado alámbrico Philips negro layout español con pad numérico',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP negro con franja superior plateada y pad numérico',
            ],
            'telefono IP.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, botones L1/L2 y auricular HD; muestra 271:AtencionFin',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasDirectoraFinanzas(): array
    {
        $sillaVisita = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija de visita: asiento azul en ecocuero, respaldo de malla negra, apoyabrazos y cuatro patas',
        ];

        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico plástico gris perforado con borde sólido',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MZ-12S de 12 dígitos negra con Two Way Power; rotulada MCPD',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio en L blanco con módulo lateral de puerta azul, cerradura y estructura metálica blanca',
            ],
            'estante (pequeño).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Credenza/armario bajo gris de dos puertas con tiradores plateados horizontales y cerradura',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina blanca de cuatro niveles abiertos',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario de oficina gris claro de dos puertas con tiradores metálicos horizontales plateados y cerradura',
            ],
            'monitor.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Monitor de pantalla plana negro con bisel y base; sin marca legible en frente',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico inalámbrico HP blanco con rueda de desplazamiento y logo HP',
            ],
            'notebook.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP Victus gaming gris oscuro: AMD Ryzen 7 5000, NVIDIA GeForce RTX, pantalla 144Hz y audio B&O',
            ],
            'silla de oficina.jpeg' => $sillaVisita,
            'silla de oficina 2.jpeg' => $sillaVisita,
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra tapizada, apoyabrazos en T, soporte lumbar adicional y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP blanco layout español con pad numérico y teclas multimedia',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, botones L1/L2 y auricular HD; muestra DAF 261',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Oster',
                'descripcion' => 'Ventilador de pedestal Oster negro con rejilla circular, tres aspas y base redonda',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasRecursosHumanos(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica negra con borde y base sólidos',
            ],
            'cajonera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Archivador vertical melamina color madera clara de cuatro cajones con tiradores curvos plateados y cerradura superior',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio negra mate de diseño compacto con bisagra metálica',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina blanca con patas cuadradas',
            ],
            'estante (pequeño)  2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario bajo melamina color madera clara de dos puertas con tirador metálico curvo plateado y cerradura',
            ],
            'estante (pequeño).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario bajo melamina blanca de dos puertas con tiradores verticales plateados curvos',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario de oficina gris claro de dos puertas con tiradores metálicos horizontales plateados y cerradura',
            ],
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Multifuncional láser color HP Color LaserJet Pro MFP M479fdw blanca con escáner superior y panel lateral',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico negro mate simétrico con rueda de desplazamiento',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP con stickers AMD Ryzen y AMD Radeon Graphics, bisel delgado y base metálica en V',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora metálica Isofit PM-40 de dos orificios gris plata con agarre antideslizante',
            ],
            'reloj.jpeg' => [
                'marca' => 'Roxisal',
                'descripcion' => 'Reloj de pared Roxisal quartz con marco octogonal plateado, esfera oval oscura y números romanos dorados',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija de visita: asiento azul acolchado, respaldo de malla negra, apoyabrazos y estructura metálica negra',
            ],
            'silla ergonomcia.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con apoyabrazos regulables, respaldo alto y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico negro layout español con pad numérico y botones de volumen dedicados',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, botones L1/L2 y auricular HD; muestra RRHH 269',
            ],
            'ventilador.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Ventilador de mesa negro con rejilla circular, perilla plateada en la base y pin de oscilación',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasInspectoresTransito(): array
    {
        $tecladoNegroUnido = [
            'marca' => 'desconocida',
            'descripcion' => 'Teclado alámbrico negro layout estándar; inventariado desde foto compartida de tres teclados unidos en el piso',
        ];

        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero plástico beige con tapa articulada y pedal frontal gris; etiqueta Household Goods',
                'estado_fisico' => 'regular',
            ],
            'cajonera 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera metálica gris/verde oliva de tres cajones con tapa melamina madera clara, tiradores negros curvos y cerradura',
            ],
            'cajonera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera melamina color madera clara de dos frentes con cerradura superior; canto superior delaminado',
                'estado_fisico' => 'regular',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Kenkar',
                'descripcion' => 'Calculadora de escritorio Kenkar KK-9633B negra/plateada Two Way Power con tecla ON/AC magenta',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'Bostitch',
                'descripcion' => 'Grapadora de escritorio Bostitch negra con riel metálico; rotulada a mano en el mango',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio plateada con agarre negro/gris ergonómico y base negra',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina blanca',
            ],
            'escritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina color madera clara',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina blanca con patas metálicas cuadradas plateadas',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Giratorio/estante triangular de madera clara de tres niveles para archivadores',
            ],
            'impresora.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Multifuncional inkjet Brother MFC-J6730DW Business Smart Pro negra con pantalla táctil y teclado numérico',
            ],
            'mesa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa auxiliar rectangular blanca con canto multilaminar y rejilla metálica inferior con divisores',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico negro brillante simétrico con rueda de desplazamiento',
            ],
            'mouse.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo blanco con rueda negra y cable blanco',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con stickers Intel inside y ENERGY STAR',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con base metálica en V y bisel grueso; notas adhesivas en marco superior',
            ],
            'pc all in one 3.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Computador all-in-one de escritorio (ingreso sin foto)',
            ],
            'perforadora 2.jpeg' => [
                'marca' => 'Adetec',
                'descripcion' => 'Perforadora Adetec PP-35 de dos orificios beige/gris con etiqueta TRANSITO',
            ],
            'perforadora.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de dos orificios negra con base gris clara y ventana ovalada en el mango',
            ],
            'scanner 2.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Escáner Epson DS-1630 (J411B) blanco/negro con ADF; serie X2VV082545',
            ],
            'scanner.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Escáner Epson DS-1630 (J411B) blanco/negro con ADF; serie XZVV036553',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con respaldo de malla, asiento acolchado, apoyabrazos y base de cinco ruedas',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria tapizada en verde oscuro, apoyabrazos negros y base de cinco ruedas',
            ],
            'silla ergonomica 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra tapizada, respaldo alto, apoyabrazos en T y base de cinco ruedas',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con apoyabrazos, base cromada de cinco ruedas y asiento acolchado',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'Havit',
                'descripcion' => 'Teclado alámbrico Havit negro layout español con pad numérico y teclas multimedia superiores',
            ],
            'teclado 3.jpeg' => $tecladoNegroUnido,
            'teclado 4.jpeg' => $tecladoNegroUnido,
            'teclado 5.jpeg' => $tecladoNegroUnido,
            'teclado.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado alámbrico Lenovo blanco chiclet layout español con pad numérico y cable USB blanco',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, botones L1/L2 y auricular HD',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasSalaDeDocumentos(): array
    {
        $cono = [
            'marca' => 'desconocida',
            'descripcion' => 'Cono de tránsito naranja con dos bandas reflectantes plateadas y base cuadrada',
        ];

        return [
            'conos.jpeg' => $cono,
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto melamina color madera rojiza de dos puertas con tiradores metálicos curvos plateados y cerradura',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto melamina color madera rojiza de dos puertas con tiradores metálicos curvos plateados y cerradura; etiqueta Prohibido Pasar',
            ],
            'impresora (mala) 3.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora láser compacta HP blanca/gris con bandeja frontal abatible y panel de tres botones',
                'estado_fisico' => 'malo',
            ],
            'impresora(mala) 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Multifuncional inkjet HP OfficeJet Pro 8710 negra con pantalla táctil y puerto USB frontal',
                'estado_fisico' => 'malo',
            ],
            'impresora(mala).jpeg' => [
                'marca' => 'Canon',
                'descripcion' => 'Multifuncional inkjet Canon MAXIFY MB5410 negra con panel de control y bandeja inferior',
                'estado_fisico' => 'malo',
            ],
            'sillas unidas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Tándem de 3 sillas unidas: asientos acolchados azul oscuro, respaldos plásticos grises perforados, barra metálica compartida y patas curvas plateadas',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasFinanzas(): array
    {
        $basureroMetal = [
            'marca' => 'desconocida',
            'descripcion' => 'Basurero cilíndrico metálico gris perforado',
            'estado_fisico' => 'regular',
        ];

        $sillaVisita = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija de visita: asiento azul, respaldo de malla negra y apoyabrazos plásticos',
        ];

        $telefonoIp = [
            'marca' => 'Scharfstein',
            'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD y auricular HD',
        ];

        $estantePequeno = [
            'marca' => 'desconocida',
            'descripcion' => 'Armario/gabinete metálico bajo gris claro de dos puertas con cerradura',
            'estado_fisico' => 'regular',
        ];

        return [
            'aire acondicionado.jpeg' => [
                'marca' => 'AIRSYS',
                'descripcion' => 'Aire acondicionado split mural blanco con pantalla digital Inverter',
            ],
            'basurero 2.jpeg' => $basureroMetal,
            'basurero 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico gris con franjas perforadas verticales',
                'estado_fisico' => 'regular',
            ],
            'basurero 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero rectangular plástico gris con pedal y tapa',
                'estado_fisico' => 'regular',
            ],
            'basurero 5.jpeg' => $basureroMetal,
            'basurero 6.jpeg' => $basureroMetal,
            'basurero 7.jpeg' => $basureroMetal,
            'basurero.jpeg' => $basureroMetal,
            'caja fuerte.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Caja fuerte metálica gris de piso con bisagras externas y cerradura',
                'estado_fisico' => 'regular',
            ],
            'cajonera 2.jpeg' => [
                'marca' => 'BASH',
                'descripcion' => 'Cajonera melamina color madera de tres cajones con tiradores metálicos y cerradura',
            ],
            'cajonera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera vertical melamina color madera clara de cuatro cajones con tiradores negros y cerradura',
            ],
            'calculadora 2.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MX-12B de 12 dígitos con panel solar',
            ],
            'calculadora 3.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MS-8S de 8 dígitos Two Way Power con función TAX',
                'estado_fisico' => 'regular',
            ],
            'calculadora 4.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MS-20S de 12 dígitos Two Way Power con función TAX',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MS-8S de 8 dígitos Two Way Power con función TAX',
                'estado_fisico' => 'regular',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora metálica plateada con cubierta plástica negra/gris',
                'estado_fisico' => 'regular',
            ],
            'corchetera 3.jpeg' => [
                'marca' => 'Fulton\'s',
                'descripcion' => 'Grapadora de escritorio Fulton\'s Office negra brillante',
            ],
            'corchetera 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora plástica negra ergonómica de escritorio',
            ],
            'corchetera 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora plástica negra manual',
                'estado_fisico' => 'regular',
            ],
            'corchetera 6.jpeg' => [
                'marca' => 'Rapid',
                'descripcion' => 'Grapadora industrial Rapid HD210 heavy duty con palanca curva gris',
            ],
            'corcheterra.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora metálica plateada con cubierta plástica negra/gris',
                'estado_fisico' => 'regular',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio modular blanco/gris con mampara acrílica superior',
            ],
            'escritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina blanca con pata metálica gris y pedestal lateral',
            ],
            'escritorio 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina blanca con patas metálicas y panel divisor azul',
            ],
            'escritorio 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina blanca con patas metálicas y módulo lateral integrado',
            ],
            'escritorio 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina blanca con retorno lateral tipo pedestal',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina blanca con mampara acrílica y pedestal lateral',
            ],
            'estante (pequeño) 2.jpeg' => $estantePequeno,
            'estante (pequeño) 3.jpeg' => $estantePequeno,
            'estante (pequeño) 4.jpeg' => $estantePequeno,
            'estante (pequeño).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario/gabinete metálico bajo gris claro de dos puertas con cerradura y tiradores embutidos',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica industrial de seis repisas ajustables gris claro',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina blanca de cinco niveles con repisas ajustables',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica de cuatro repisas abiertas con gabinete inferior de dos puertas',
            ],
            'estante 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina/madera blanca de cuatro niveles',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica ranurada de seis niveles con repisas gris claro',
            ],
            'impresora 2.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Multifuncional inkjet Epson WorkForce Pro WF-6590 con panel táctil y ADF',
            ],
            'impresora 3.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora láser monocromática compacta HP LaserJet P1102w',
                'estado_fisico' => 'regular',
            ],
            'impresora.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Multifuncional inkjet Epson WorkForce Pro WF-6590 con ADF',
            ],
            'maquina de escribir.jpeg' => [
                'marca' => 'Olympia',
                'descripcion' => 'Máquina de escribir manual Olympia QWERTY con tecla Ñ y carcasa blanca',
            ],
            'mesa 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa/pupitre blanca con estructura tubular metálica y rejilla inferior',
                'estado_fisico' => 'regular',
            ],
            'mesa 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa auxiliar rectangular de madera marrón con patas cuadradas reforzadas',
            ],
            'mesa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa auxiliar de dos niveles con estructura metálica negra y repisas laminadas madera',
            ],
            'monitor.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Monitor LCD widescreen negro con base rectangular',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro brillante',
            ],
            'mouse 3.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro estándar',
                'estado_fisico' => 'regular',
            ],
            'mouse.jpeg' => [
                'marca' => 'tecti',
                'descripcion' => 'Mouse óptico alámbrico tecti negro/gris con rueda central',
                'estado_fisico' => 'regular',
            ],
            'panel.jpeg' => [
                'marca' => 'ACHS',
                'descripcion' => 'Panel mural informativo con marco metálico, fondo corcho y franja Comité Paritario',
            ],
            'pc 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mini PC HP ProDesk 405 G6 Desktop Mini AMD Ryzen 5 4650GE, 8 GB RAM, 512 GB SSD',
            ],
            'pc.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mini PC HP ProDesk 405 G6 Desktop Mini AMD Ryzen 5 montado en soporte VESA',
                'estado_fisico' => 'regular',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Monitor de pantalla plana widescreen negro HP',
            ],
            'pc all in one 3.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Monitor de pantalla plana widescreen negro HP',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'Dell',
                'descripcion' => 'Computador all-in-one Dell negro de pantalla ancha',
            ],
            'perforadora 2.jpeg' => [
                'marca' => 'Colón',
                'descripcion' => 'Perforadora metálica Colón de dos orificios con palanca negra y base gris',
            ],
            'perforadora 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de dos orificios con palanca plástica negra y base gris',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora metálica Isofit PM-40 de dos orificios',
            ],
            'scanner 2.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Escáner ADF de documentos Brother ADS-3100',
            ],
            'scanner.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Escáner ADF de documentos Brother ADS-3100',
            ],
            'silla de oficina 2.jpeg' => $sillaVisita,
            'silla de oficina.jpeg' => $sillaVisita,
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra: asiento tela, apoyabrazos en T y base de cinco ruedas',
                'estado_fisico' => 'regular',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria: respaldo mesh negro, asiento tela, apoyabrazos ajustables y base cromada de cinco ruedas',
            ],
            'silla ergonomica 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica: respaldo mesh gris con soporte lumbar, asiento tela negra, apoyabrazos en T y base de cinco ruedas',
                'estado_fisico' => 'regular',
            ],
            'silla ergonomica 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra: asiento tela, apoyabrazos ajustables y base de cinco ruedas',
                'estado_fisico' => 'regular',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra: asiento tela, respaldo mesh, apoyabrazos ajustables y base de cinco ruedas',
                'estado_fisico' => 'regular',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado membrana alámbrico negro layout español con pad numérico',
                'estado_fisico' => 'regular',
            ],
            'teclado 3.jpeg' => [
                'marca' => 'nJoy',
                'descripcion' => 'Teclado alámbrico nJoy TECH negro RGB layout español con pad numérico',
                'estado_fisico' => 'regular',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado membrana alámbrico HP negro layout español con pad numérico',
                'estado_fisico' => 'regular',
            ],
            'telefono ip 2.jpeg' => $telefonoIp,
            'telefono ip 3.jpeg' => $telefonoIp,
            'telefono ip 4.jpeg' => $telefonoIp,
            'telefono ip 5.jpeg' => $telefonoIp,
            'telefono ip.jpeg' => $telefonoIp,
            'ventilador (malo).jpeg' => [
                'marca' => 'Orbegozo',
                'descripcion' => 'Ventilador de pedestal Orbegozo con cinco aspas blancas y rejilla metálica',
                'estado_fisico' => 'malo',
            ],
            'ventilador 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Ventilador de pedestal blanco/gris con rejilla metálica y base en cruz',
                'estado_fisico' => 'regular',
            ],
            'ventilador 3.jpeg' => [
                'marca' => 'IRT',
                'descripcion' => 'Ventilador de pedestal IRT negro con rejilla circular y botonera frontal',
            ],
            'ventilador 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Ventilador de pedestal negro con aspas grises, base circular y selector de velocidad',
            ],
            'ventilador.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Ventilador de pedestal negro regulable en altura con base circular',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasRentas(): array
    {
        $sillaVisita = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija de visita: asiento azul en vinilo, respaldo de malla negra y apoyabrazos',
        ];

        $sillaErg = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla ergonómica giratoria negra con apoyabrazos ajustables y base de cinco ruedas',
            'estado_fisico' => 'regular',
        ];

        $telefonoIp = [
            'marca' => 'Scharfstein',
            'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD y auricular HD',
        ];

        return [
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico gris con perforaciones ventiladas',
                'estado_fisico' => 'regular',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico gris perforado con óxido en la base',
                'estado_fisico' => 'malo',
            ],
            'cajonera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Archivador vertical melamina color madera clara de cuatro cajones con cerradura',
            ],
            'calculadora 1.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Calculadora de escritorio (ingreso sin foto)',
            ],
            'calculadora 2.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Calculadora de escritorio (ingreso sin foto)',
            ],
            'corchetera 1.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio (ingreso sin foto)',
            ],
            'corchetera 2.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio (ingreso sin foto)',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio modular en L melamina blanco/gris con cajonera y mampara acrílica',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio modular en L melamina blanca con mampara acrílica',
            ],
            'estante (pequeño) 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Gabinete bajo de dos puertas gris/blanco con cerradura y tiradores metálicos',
            ],
            'estante (pequeño).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Gabinete metálico bajo gris de dos puertas con cerradura',
            ],
            'impresora.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Multifuncional inkjet Epson WorkForce Pro WF-6590',
            ],
            'mesa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa auxiliar de dos niveles con estructura metálica negra y lámina madera clara',
            ],
            'monitor.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Monitor de pantalla plana (ingreso sin foto)',
            ],
            'mouse 1.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico de escritorio (ingreso sin foto)',
            ],
            'mouse 2.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico de escritorio (ingreso sin foto)',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'Dell',
                'descripcion' => 'Computador all-in-one Dell de pantalla plana',
            ],
            'pc.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Computador de escritorio/mini PC (ingreso sin foto)',
            ],
            'perforadora 2.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de dos orificios (ingreso sin foto)',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora Isofit PM-40 de dos orificios',
                'estado_fisico' => 'regular',
            ],
            'scanner.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Escáner de documentos Brother ADS-3100 con ADF',
            ],
            'silla de oficina 2.jpeg' => $sillaVisita,
            'silla de oficina.jpeg' => $sillaVisita,
            'silla ergonomica 2.jpeg' => $sillaErg,
            'silla ergonomica.jpeg' => $sillaErg,
            'teclado 1.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado de escritorio (ingreso sin foto)',
            ],
            'teclado 2.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado de escritorio (ingreso sin foto)',
            ],
            'teclado 3.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado de escritorio (ingreso sin foto)',
            ],
            'telefono ip 2.jpeg' => $telefonoIp,
            'telefono ip.jpeg' => $telefonoIp,
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasContabilidad(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico perforado',
                'estado_fisico' => 'regular',
            ],
            'cajonera.jpeg' => [
                'marca' => 'BASH',
                'descripcion' => 'Cajonera archivadora melamina madera de tres cajones con cerradura',
                'estado_fisico' => 'regular',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Fulton\'s',
                'descripcion' => 'Grapadora de escritorio Fulton\'s metálica negra',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio en L blanco con pedestal lateral integrado',
            ],
            'estante (pequeño).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Gabinete metálico bajo gris de dos puertas',
                'estado_fisico' => 'regular',
            ],
            'impresora.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Multifuncional inkjet Epson WorkForce Pro WF-6590 con ADF',
            ],
            'mouse.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico de oficina (ingreso sin foto)',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP con pantalla integrada',
            ],
            'perforadora.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de documentos (ingreso sin foto)',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica con respaldo de malla y base de ruedas',
                'estado_fisico' => 'regular',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP layout español con pad numérico',
                'estado_fisico' => 'regular',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP VoIP Scharfstein con pantalla LCD',
            ],
            'ventilador.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Ventilador de pedestal de tres aspas con rejilla metálica',
                'estado_fisico' => 'regular',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasTesorera(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico gris perforado',
                'estado_fisico' => 'regular',
            ],
            'caja fuerte.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Caja fuerte metálica de piso con doble cerradura manual',
                'estado_fisico' => 'regular',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'Rapid',
                'descripcion' => 'Grapadora industrial Rapid HD210 de alta resistencia',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio negra con placa metálica superior',
                'estado_fisico' => 'regular',
            ],
            'corchetera.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio (ingreso sin foto)',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco con patas metálicas y panel divisor azul perforado',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina blanca de cuatro niveles',
            ],
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora láser monocromática HP LaserJet P1102w',
            ],
            'maquina de escribir.jpeg' => [
                'marca' => 'Olympia',
                'descripcion' => 'Máquina de escribir mecánica Olympia con carro amplio',
                'estado_fisico' => 'regular',
            ],
            'mesa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa auxiliar lateral de madera marrón de cuatro patas',
            ],
            'monitor.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Monitor LED/LCD de escritorio HP',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro',
                'estado_fisico' => 'regular',
            ],
            'pc.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Computador de escritorio (ingreso sin foto)',
            ],
            'perforadora.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de documentos (ingreso sin foto)',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria ergonómica negra con apoyabrazos y base de cinco ruedas',
                'estado_fisico' => 'regular',
            ],
            'teclado.jpeg' => [
                'marca' => 'nJoy',
                'descripcion' => 'Teclado multimedia nJoy TECH con retroiluminación RGB layout español',
                'estado_fisico' => 'regular',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein con pantalla LCD y auricular HD',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasApoyoRrHh(): array
    {
        return [
            'aire acondicionado.jpeg' => [
                'marca' => 'AIRSYS',
                'descripcion' => 'Aire acondicionado split inverter mural AIRSYS',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero metálico circular perforado',
                'estado_fisico' => 'regular',
            ],
            'calculadora.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Calculadora (ingreso sin foto)',
            ],
            'corchetera.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio (ingreso sin foto)',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco con patas metálicas y módulo cajonera integrado',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario metálico bajo de dos puertas con cerradura',
                'estado_fisico' => 'regular',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica de cuatro niveles con gabinete inferior',
            ],
            'Monitor.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Monitor LCD pantalla plana HP',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP',
            ],
            'pc.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mini PC HP ProDesk 405 G6 en soporte VESA',
            ],
            'perforadora.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora (ingreso sin foto)',
            ],
            'scanner.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Escáner de documentos Brother ADS-3100 con ADF',
            ],
            'silla ergonomica.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica (ingreso sin foto)',
            ],
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico layout español con pad numérico',
                'estado_fisico' => 'regular',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP VoIP Scharfstein con pantalla LCD',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasMesonObras(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica negra',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'Artesco',
                'descripcion' => 'Grapadora metálica de sobremesa negra Artesco',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Fulton\'s',
                'descripcion' => 'Grapadora de escritorio Fulton\'s Office negra con mecanismo metálico',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesón de recepción melamina blanca con repisa y mampara acrílica',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca de cuatro repisas',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mueble escritorio-estantería melamina blanca con repisas inferiores',
            ],
            'extintor.jpeg' => [
                'marca' => 'Extintores Santa Cruz',
                'descripcion' => 'Extintor PQS 10 kg clases A/B/C con manómetro y manguera',
            ],
            'impresora.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Multifuncional inkjet Epson WorkForce Pro WF-C5891',
            ],
            'mouse.jpeg' => [
                'marca' => 'Weibo',
                'descripcion' => 'Mouse óptico alámbrico USB bicolor negro/beige',
                'estado_fisico' => 'regular',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP con pantalla integrada',
            ],
            'perforadora.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora metálica de dos orificios color rojo',
                'estado_fisico' => 'regular',
            ],
            'plotter modelo (HP DesignJet T830 MFP).jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Plotter multifuncional HP DesignJet T830 MFP con escáner y pedestal',
            ],
            'plotter.jpeg' => [
                'marca' => 'Canon',
                'descripcion' => 'Plotter gran formato Canon imagePROGRAF iPF770 con pedestal y cesta',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria estilo Eames en ecocuero negro con base cromada',
                'estado_fisico' => 'malo',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica con respaldo de malla negra, asiento tela y apoyabrazos',
                'estado_fisico' => 'regular',
            ],
            'sillas unidas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Tándem de asientos de espera: vinilo naranja y respaldo plástico perforado',
            ],
            'teclado.jpeg' => [
                'marca' => 'Genius',
                'descripcion' => 'Teclado alámbrico Genius negro layout español con pad numérico',
                'estado_fisico' => 'regular',
            ],
            'ventilador 2.jpeg' => [
                'marca' => 'Midea',
                'descripcion' => 'Ventilador de pedestal Midea metálico cromado con base circular',
                'estado_fisico' => 'regular',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Enerxion',
                'descripcion' => 'Ventilador de pedestal Enerxion plástico blanco con rejilla metálica',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasSecetariasObras(): array
    {
        $tecladoHp = [
            'marca' => 'HP',
            'descripcion' => 'Teclado alámbrico HP negro layout español con pad numérico',
            'estado_fisico' => 'regular',
        ];

        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico plástico gris perforado',
                'estado_fisico' => 'regular',
            ],
            'cajonera.jpeg' => [
                'marca' => 'Guilani',
                'descripcion' => 'Cajonera metálica móvil de tres cajones con cerradura',
                'estado_fisico' => 'regular',
            ],
            'calculadora 2.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio DX-12B de 12 dígitos',
                'estado_fisico' => 'regular',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Aurora',
                'descripcion' => 'Calculadora de escritorio Aurora DT160 dual power',
                'estado_fisico' => 'regular',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'Bostitch',
                'descripcion' => 'Grapadora de escritorio Bostitch negra',
            ],
            'corchetera 3.jpeg' => [
                'marca' => 'Bostitch',
                'descripcion' => 'Grapadora de escritorio Bostitch negra',
            ],
            'corechetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora metálica plateada con empuñadura negra/gris',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio en L melamina blanca con repisa lateral',
            ],
            'escritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina blanca',
                'estado_fisico' => 'regular',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco con repisa inferior',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica gris de cuatro niveles',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica de cuatro niveles',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico blanco',
                'estado_fisico' => 'regular',
            ],
            'mouse 3.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro',
                'estado_fisico' => 'regular',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP blanco con soporte metálico',
            ],
            'pc all in one 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Monitor de pantalla plana negro',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP Intel vPro de pantalla delgada',
            ],
            'perforadora.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora manual de dos orificios mango negro base gris',
            ],
            'scanner.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Escáner HP Scanjet Enterprise Flow 7500 con ADF',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de oficina con respaldo de malla y apoyabrazos regulables',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica de malla con soporte lumbar regulable',
                'estado_fisico' => 'regular',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria negra con soporte lumbar externo',
                'estado_fisico' => 'regular',
            ],
            'teclado 2.jpeg' => $tecladoHp,
            'teclado 3.jpeg' => $tecladoHp,
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP negro layout español con pad numérico',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein con pantalla LCD HD',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasObras(): array
    {
        $casco = [
            'marca' => 'desconocida',
            'descripcion' => 'Casco de seguridad industrial blanco',
        ];
        $sillaVisitaNaranja = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija de visita: asiento naranja y respaldo de malla',
        ];
        $telefonoIp = [
            'marca' => 'Scharfstein',
            'descripcion' => 'Teléfono IP de escritorio Scharfstein con pantalla LCD',
        ];

        return [
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero circular plástico gris perforado',
            ],
            'basurero 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica negra',
            ],
            'basurero 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica negra',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero rectangular plástico gris con pedal',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MZ-12S de 12 dígitos Two Way Power',
                'estado_fisico' => 'regular',
            ],
            'casco de seguridad 2.jpeg' => $casco,
            'casco de seguridad 3.jpeg' => $casco,
            'casco de seguridad 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Casco de seguridad industrial blanco con visera',
                'estado_fisico' => 'regular',
            ],
            'casco de seguridad.jpeg' => $casco,
            'corchetera 2.jpeg' => [
                'marca' => 'Fulton\'s',
                'descripcion' => 'Grapadora negra Fulton\'s Office con etiqueta identificatoria',
            ],
            'corchetera 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora metálica plateada con mango ergonómico negro',
                'estado_fisico' => 'regular',
            ],
            'corchetera 4.jpeg' => [
                'marca' => 'Atlantik',
                'descripcion' => 'Sacagrapas plástico blanco con empuñaduras azules Atlantik',
                'estado_fisico' => 'regular',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Fulton\'s',
                'descripcion' => 'Grapadora negra metálica Fulton\'s Office',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco en L con estructura metálica gris',
            ],
            'escritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco con ala lateral y divisor naranja',
            ],
            'escritorio 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco con panel divisor naranja y ala lateral',
            ],
            'escritorio 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio en L blanco con panel divisor naranja',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio con tapa de vidrio y patas metálicas en X',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario melamina de dos puertas acabado madera clara',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica gris ranurada de cinco niveles',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería metálica gris de cuatro niveles',
            ],
            'estante 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería melamina blanca de cuatro niveles',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario melamina de dos puertas acabado madera clara',
            ],
            'monitor 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Monitor Lenovo negro con base circular',
                'estado_fisico' => 'malo',
            ],
            'monitor 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Monitor negro de bisel delgado con base en V',
            ],
            'monitor.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Monitor de pantalla amplia con defecto horizontal visible',
                'estado_fisico' => 'malo',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'Logitech',
                'descripcion' => 'Mouse óptico inalámbrico Logitech negro ergonómico',
            ],
            'mouse 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse alámbrico blanco de dos botones con scroll',
                'estado_fisico' => 'regular',
            ],
            'mouse 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse alámbrico blanco simétrico',
                'estado_fisico' => 'regular',
            ],
            'mouse.jpeg' => [
                'marca' => 'HyperX',
                'descripcion' => 'Mouse gaming alámbrico HyperX honeycomb negro/rojo',
                'estado_fisico' => 'regular',
            ],
            'notebook 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP Victus gaming i7/RTX',
            ],
            'notebook.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP Victus gaming i7/RTX',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP blanco AMD Ryzen con base metálica',
            ],
            'pc all in one(malo).jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP 1155 negro AMD E1 Vision',
                'estado_fisico' => 'malo',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP blanco con base en V',
            ],
            'perforadora 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora metálica de dos orificios mango verde',
                'estado_fisico' => 'regular',
            ],
            'perforadora 3.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora Isofit PM-30 negra metálica',
            ],
            'perforadora 4.jpeg' => [
                'marca' => 'Atlantik',
                'descripcion' => 'Perforadora Atlantik de dos orificios cuerpo blanco base azul',
                'estado_fisico' => 'regular',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Auca',
                'descripcion' => 'Perforadora Auca de dos orificios mango negro base crema',
            ],
            'scanner.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Escáner de documentos Brother ADS-3100 con ADF',
            ],
            'silla de oficina 2.jpeg' => $sillaVisitaNaranja,
            'silla de oficina 3.jpeg' => $sillaVisitaNaranja,
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla giratoria negra con brazos cromados y cojín rojo',
                'estado_fisico' => 'malo',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica de malla negra con base de cinco ruedas',
                'estado_fisico' => 'regular',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica tela negra con brazos ajustables',
                'estado_fisico' => 'regular',
            ],
            'silla ergonomica 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica de malla negra con apoyabrazos',
                'estado_fisico' => 'regular',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica de malla negra con base de cinco ruedas',
            ],
            'tablet.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Tablet Lenovo Yoga con funda folio azul y cámara dual 13MP',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'Philips',
                'descripcion' => 'Teclado alámbrico Philips negro layout español con pad numérico',
            ],
            'teclado 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico negro layout español',
                'estado_fisico' => 'regular',
            ],
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico gris layout español con pad numérico',
                'estado_fisico' => 'regular',
            ],
            'telefono ip 2.jpeg' => $telefonoIp,
            'telefono ip 3.jpeg' => $telefonoIp,
            'telefono ip.jpeg' => $telefonoIp,
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasOficinaExamenes(): array
    {
        $escritorio = [
            'marca' => 'desconocida',
            'descripcion' => 'Escritorio de oficina melamina (estación de exámenes)',
        ];

        return [
            'Sistema de Alimentación Ininterrumpida modelo (APC Back-UPS Pro 1500.).jpeg' => [
                'marca' => 'APC',
                'descripcion' => 'UPS torre APC Back-UPS Pro 1500 con pantalla LCD digital',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico gris con paneles perforados',
                'estado_fisico' => 'regular',
            ],
            'camara 2.jpeg' => [
                'marca' => 'Jabra',
                'descripcion' => 'Cámara web compacta negra Jabra con clip de montaje',
            ],
            'camara.jpeg' => [
                'marca' => 'Logitech',
                'descripcion' => 'Cámara web Logitech HD 1080p Carl Zeiss Tessar con micrófonos',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora manual de oficina negra con base metálica',
                'estado_fisico' => 'regular',
            ],
            'escritorio 2.jpeg' => $escritorio,
            'escritorio 3.jpeg' => $escritorio,
            'escritorio 4.jpeg' => $escritorio,
            'escritorio 5.jpeg' => $escritorio,
            'escritorio.jpeg' => $escritorio,
            'foco 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Reflector LED cuadrado de pared con chip COB central',
            ],
            'foco 3.jpeg' => [
                'marca' => 'Philips',
                'descripcion' => 'Proyector/foco LED Philips rectangular con soporte en U',
            ],
            'foco.jpeg' => [
                'marca' => 'Philips',
                'descripcion' => 'Proyector/foco LED Philips rectangular con soporte en U',
            ],
            'impresora.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Multifuncional Brother MFC-T4500DW tanque de tinta con ADF y WiFi',
            ],
            'monitor.jpeg' => [
                'marca' => 'LG',
                'descripcion' => 'Monitor LED widescreen LG con soporte estándar',
                'estado_fisico' => 'regular',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro',
            ],
            'mouse 3.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo negro con rueda roja',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse inalámbrico HP blanco',
                'estado_fisico' => 'regular',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo blanco Intel Core i5 con base tubular',
            ],
            'pc all in one 3.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo serie C blanco con cámara web',
                'estado_fisico' => 'regular',
            ],
            'pc all in one 4.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Computador all-in-one Lenovo ThinkCentre Neo con base negra',
            ],
            'pc all in one 5.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP plateado AMD Ryzen',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP con barra de sonido frontal',
                'estado_fisico' => 'regular',
            ],
            'pc all in one 6.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP plateado con rejilla de parlantes frontal, stickers AMD Ryzen y AMD Radeon, base rectangular plateada',
            ],
            'servidor.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Torre HP ProDesk SFF Intel Core i5 con lector óptico DVD',
                'estado_fisico' => 'regular',
            ],
            'silla de oficina 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija tapizada azul, estructura metálica negra sin apoyabrazos',
            ],
            'silla de oficina 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla tapizada azul en cuerina con apoyabrazos plásticos negros',
            ],
            'silla de oficina 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla interlocutora tapizada azul con estructura tubular negra',
            ],
            'silla de oficina 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla interlocutora respaldo malla negra y asiento semicuero',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla interlocutora tapizada azul con apoyabrazos metálicos',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado membrana beige layout español con pad numérico',
                'estado_fisico' => 'regular',
            ],
            'teclado 3.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Teclado alámbrico Lenovo negro low-profile layout español',
            ],
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado chiclet blanco/plata layout español con pad numérico',
                'estado_fisico' => 'regular',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Electron',
                'descripcion' => 'Ventilador de pedestal Electron negro con rejilla metálica',
                'estado_fisico' => 'regular',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasPsicotecnico(): array
    {
        return [
            'audifonos.jpeg' => [
                'marca' => 'SADES',
                'descripcion' => 'Audífonos circumaurales SADES con micrófono boom, negro/azul',
            ],
            'consola psicotécnica modelo (Petrinovic ATS Integrado).jpeg' => [
                'marca' => 'Petrinovic',
                'descripcion' => 'Consola psicotécnica Petrinovic ATS Integrado con monitor, palancas y plataforma de prueba',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio melamina para estación psicotécnica',
            ],
            'impresora.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Multifuncional Epson EcoTank L6171',
            ],
            'mouse.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Mouse óptico alámbrico Lenovo blanco/gris',
                'estado_fisico' => 'regular',
            ],
            'notebook 1.jpeg' => [
                'marca' => 'Dell',
                'descripcion' => 'Notebook Dell negro',
            ],
            'notebook 2.jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'Notebook Lenovo ThinkBook gris',
            ],
            'pedal de reactimetría.jpeg' => [
                'marca' => 'Petrinovic',
                'descripcion' => 'Pedal de reactimetría Petrinovic con botones rojo/verde en base metálica amarilla',
                'estado_fisico' => 'regular',
            ],
            'silla de oficina 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de visita negra metálica',
                'estado_fisico' => 'regular',
            ],
            'silla de oficina 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de oficina tapizado sintético negro, estructura cromada',
                'estado_fisico' => 'malo',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de visita plástica negra con estructura tubular metálica',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica con respaldo de malla negra, soporte lumbar y ruedas',
            ],
            'visiómetro modelo(Petrinovic VAI 2001).jpeg' => [
                'marca' => 'Petrinovic',
                'descripcion' => 'Visiómetro Petrinovic VAI 2001 para evaluación visual psicotécnica',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasTransito(): array
    {
        return [
            'aire acondicionado.jpeg' => [
                'marca' => 'AIRSYS',
                'descripcion' => 'Aire acondicionado de pared marca AIRSYS, unidad interior blanca de forma alargada, con rejilla frontal para salida de aire frío',
            ],
            'basurero 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero metálico cilíndrico gris claro con paneles de orificios redondos en los costados y borde superior reforzado',
            ],
            'basurero 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero metálico cilíndrico gris claro, más angosto hacia la base, con una franja de orificios redondos al frente y borde superior ensanchado',
            ],
            'basurero 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero metálico cilíndrico gris mate con dos paneles laterales perforados y desgaste oxidado en el borde inferior',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero metálico cilíndrico gris oscuro con cuatro paneles verticales de orificios redondos y borde superior redondeado',
            ],
            'cajonera 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera de oficina compacta con varios cajones frontales y ruedas en la base para desplazarla junto al puesto de trabajo',
            ],
            'cajonera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera de oficina de cuerpo bajo con cajones y acabado distinto al de la otra unidad, también con ruedas para moverla',
            ],
            'calculadora 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Calculadora de escritorio oscura de pantalla grande y teclas numéricas completas, de uso diario en oficina',
            ],
            'calculadora 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Calculadora de escritorio oscura distinta a la otra unidad genérica, también con pantalla amplia y teclado numérico completo',
            ],
            'calculadora.jpeg' => [
                'marca' => 'KENKO',
                'descripcion' => 'Calculadora KENKO negra de escritorio, pantalla amplia, teclas grises y botones de encendido y suma en verde, con panel solar arriba',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio plateada con mango negro/gris y una hilera de piedritas de colores pegadas sobre el cuerpo metálico',
            ],
            'corchetera 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio de cuerpo metálico plateado y base negra, tamaño de mano, sin adornos en el mango',
            ],
            'corchetera 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio metálica de color plateado con agarre negro, distinta a las otras unidades por el acabado del mango',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora negra mate con base brillante y etiqueta blanca en el mango con el nombre escrito a mano “LUIS PARRAGUEZ ESPINA”',
            ],
            'esccritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio blanco de atención al público con bandeja corrediza para teclado, superficie amplia y mampara transparente frontal',
            ],
            'escritorio 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio de oficina de superficie lisa en tono madera o claro, con espacio amplio de trabajo y estructura de apoyo firme',
            ],
            'escritorio 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio de oficina de superficie clara distinta a la unidad anterior, también de uso diario con buena área de trabajo',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio de oficina de superficie clara adicional, de forma rectangular y patas estables para estación de trabajo',
            ],
            'escritorio 5.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio de oficina de superficie lisa en tono claro, con espacio amplio de trabajo (ingreso sin foto)',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería de oficina alta con varias repisas abiertas para archivadores, acabado claro o madera',
            ],
            'estante 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería de oficina con repisas abiertas, distinta disposición o tono respecto a la otra unidad alta',
            ],
            'estante 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería de oficina de cuerpo alto con varias bandejas para carpetas y documentos',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería de oficina con repisas abiertas y acabado claro, usada para guardar archivadores',
            ],
            'extintor.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Extintor portátil de color rojo con manguera negra, manilla superior, precinto de seguridad y etiqueta de especificaciones en el cuerpo',
            ],
            'impresora 2.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Impresora Epson negra de oficina con estanques de tinta laterales, pantalla pequeña de control y tapa superior para escanear documentos',
            ],
            'impresora 3.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Impresora Brother negra de oficina con pantalla táctil frontal, teclado numérico y bandeja inferior para hojas',
            ],
            'impresora 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Impresora de oficina compacta de color oscuro, con tapa superior para escanear y botones de control en el frente',
            ],
            'impresora 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Impresora de oficina compacta distinta a la unidad anterior, también con tapa de escáner y panel frontal de botones',
            ],
            'impresora.jpeg' => [
                'marca' => 'Canon',
                'descripcion' => 'Impresora Canon grande de oficina en blanco y negro, con alimentador de hojas en la parte superior, pantalla lateral de control y bandeja inferior de papel',
            ],
            'modulo de llamado.jpeg' => [
                'marca' => 'Micro Pack',
                'descripcion' => 'Pantalla de turnos de pared color negro, con espacios para mostrar el número de atención y el módulo correspondiente, usada para ordenar la fila de público',
            ],
            'mouse 2.jpeg' => [
                'marca' => 'OZXEN',
                'descripcion' => 'Mouse negro mate marca OZXEN con cable negro, rueda central negra y forma simétrica para escritorio',
            ],
            'mouse 3.jpeg' => [
                'marca' => 'OZXEN',
                'descripcion' => 'Mouse negro mate marca OZXEN con cable negro y rueda central, similar al otro OZXEN negro pero de otra unidad',
            ],
            'mouse 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse blanco o crema con cable blanco y rueda central amarillenta por el uso, forma alargada simétrica',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse blanco brillante con cable blanco, rueda clara y rayones visibles en la carcasa superior',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Computador de escritorio todo en uno de color negro, pantalla ancha de bordes delgados y pie de soporte central; equipo completo en un solo cuerpo',
            ],
            'pc all in one 3.jpeg' => [
                'marca' => 'QZXEN',
                'descripcion' => 'Computador de escritorio todo en uno marca QZXEN/OZXEN, pantalla ancha color negro con logo en el borde inferior y base de apoyo estable',
            ],
            'pc all in one 4.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador de escritorio todo en uno HP de color blanco, pantalla ancha, base plateada y etiquetas de procesador en el borde inferior',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'Dell',
                'descripcion' => 'Computador de escritorio todo en uno Dell de color blanco, pantalla ancha con bordes delgados y pie de soporte claro integrado',
            ],
            'perforadora 2.jpeg' => [
                'marca' => 'HAND',
                'descripcion' => 'Perforadora negra marca HAND de dos orificios, mango con ranuras decorativas y bisagra plateada al costado',
            ],
            'perforadora 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de escritorio de dos orificios, cuerpo oscuro distinto a las otras unidades, con mango de presión',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora Isofit PM-40 azul noche casi negra, con tres barras grises antideslizantes en el mango y guía lateral de papel',
            ],
            'silla de oficina 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de oficina negra sin apoyabrazos: asiento y respaldo de plástico negro texturizado, estructura tubular negra de cuatro patas',
            ],
            'silla de oficina 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija de visita con asiento azul acolchado, respaldo de malla negra, apoyabrazos negros fijos y cuatro patas metálicas negras',
            ],
            'silla de oficina 5.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento azul de textura tipo cuero sintético, respaldo de malla negra de trama fina, apoyabrazos negros y patas metálicas',
            ],
            'silla de oficina 6.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento azul real, respaldo de malla negra tipo panal, apoyabrazos negros integrados y base de cuatro patas',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija con asiento azul tapizado, respaldo de malla negra con marco plástico rígido, apoyabrazos negros y patas tubulares negras',
            ],
            'silla ergonomica 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con respaldo alto de malla, asiento acolchado negro, apoyabrazos en T negros y base de cinco ruedas',
            ],
            'silla ergonomica 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con respaldo de malla y barra lumbar horizontal visible, apoyabrazos en T con marcas blancas de altura y base de cinco ruedas',
            ],
            'silla ergonomica 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra de malla con apoyabrazos en T de vástago plateado/gris, asiento de malla negra y base de cinco ruedas',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica negra con cojín púrpura sobre el asiento, soporte lumbar de malla con diseño floral y base giratoria de cinco ruedas',
            ],
            'silla unida 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Banca de espera de cuatro asientos unidos: asientos azules acolchados, respaldos plásticos grises con perforaciones y estructura metálica plateada',
            ],
            'sillas unidas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Banca de espera de tres asientos unidos: asientos azules acolchados, respaldos plásticos grises con perforaciones y estructura metálica plateada',
            ],
            'smart tv.jpeg' => [
                'marca' => 'Samsung',
                'descripcion' => 'Televisor Samsung de pared con pantalla plana grande, marco negro delgado y acabado moderno para visualización en sala de atención',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'OZXEN',
                'descripcion' => 'Teclado negro mate marca OZXEN con cable negro, teclas blancas en español (incluye Ñ) y bloque numérico a la derecha',
            ],
            'teclado 3.jpeg' => [
                'marca' => 'OZXEN',
                'descripcion' => 'Teclado negro mate marca OZXEN con logo morado/blanco sobre las flechas, cable negro y teclado completo en español',
            ],
            'teclado 4.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado blanco o crema con cable, bloque numérico y una calcomanía de casco de Iron Man en la esquina superior derecha',
            ],
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado blanco o gris claro con cable blanco, bloque numérico y cuatro botones redondos sobre las flechas (uno con dibujo de luna)',
            ],
            'telefono ip 2.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono de escritorio Scharfstein negro con pantalla pequeña azulada, auricular con cable y botones de línea L1/L2',
            ],
            'telefono ip 3.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono de escritorio Scharfstein negro de otra unidad, con pantalla, teclado numérico y auricular HD',
            ],
            'telefono ip 4.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono de escritorio Scharfstein negro adicional, mismo modelo de oficina con pantalla y botones de llamada',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono de escritorio Scharfstein negro de la cuarta unidad, con pantalla, auricular y teclado numérico completo',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasDirectorObras(): array
    {
        $radioKenwood = [
            'marca' => 'Kenwood',
            'descripcion' => 'Radio portátil Kenwood negra con antena, selector de canal 1-16 y base cargadora KSC-35S para batería de litio; luz verde de carga completa',
        ];

        $sillaVisitaNaranja = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija de visita con asiento acolchado naranja tipo cuerina, respaldo de malla negra, apoyabrazos negros integrados y cuatro patas metálicas negras',
        ];

        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico plateado con cuerpo de orificios redondos densos, borde y base negros; presenta puntos de óxido por el uso',
                'estado_fisico' => 'regular',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Fulton\'s',
                'descripcion' => 'Grapadora de escritorio Fulton\'s Office negra mate, de tamaño de mano, con mecanismo metálico frontal y logo blanco en el mango',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio de oficina blanco de superficie amplia, estructura metálica clara y módulo lateral con cajón de frente naranja',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca de cuatro niveles abiertos para archivadores y planos, de cuerpo alto y acabado liso',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto de dos puertas en melamina color madera clara, con tiradores metálicos horizontales plateados y cerradura con llaves',
            ],
            'gps.jpeg' => [
                'marca' => 'Garmin',
                'descripcion' => 'GPS portátil Garmin GPSmap 76CS gris/plateado con pantalla, botones ENTER/QUIT/MENU/FIND/PAGE, cruceta de navegación, zoom IN/OUT, botón de encendido rojo y cordón; etiqueta municipal de Obras',
            ],
            'impresora 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifuncional HP LaserJet M1005 MFP gris/negra con escáner de tapa superior, pantalla pequeña y bandeja de papel frontal',
            ],
            'impresora.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Impresora multifuncional Brother MFC-T4500DW negra con sistema de tanques de tinta recargables, pantalla táctil, teclado numérico, Wi-Fi y alimentador automático de documentos; soporte hasta formato A3',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador de escritorio todo en uno HP negro de pantalla ancha con biseles delgados y base de soporte; equipo completo en un solo cuerpo',
            ],
            'perforadora.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de escritorio metálica plateada de dos orificios, mango con calado ovalado central, base gris oscura y guía lateral negra',
            ],
            'radio 2.jpeg' => $radioKenwood,
            'radio 3.jpeg' => $radioKenwood,
            'radio 4.jpeg' => $radioKenwood,
            'radio 5.jpeg' => $radioKenwood,
            'radio 6.jpeg' => $radioKenwood,
            'radio 7.jpeg' => $radioKenwood,
            'radio.jpeg' => $radioKenwood,
            'silla de oficina 2.jpeg' => $sillaVisitaNaranja,
            'silla de oficina 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija de visita con asiento acolchado naranja/terracota texturado, respaldo de malla negra contorneado, apoyabrazos negros y cuatro patas metálicas',
            ],
            'silla de oficina.jpeg' => $sillaVisitaNaranja,
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con asiento y respaldo tapizados, apoyabrazos laterales negros y base de cinco ruedas',
            ],
            'smartphone.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Smartphone de carcasa oscura con pantalla grande apagada, cámara frontal tipo orificio centrada arriba y botones de volumen/encendido en el costado derecho',
            ],
            'taquillera.jpeg' => [
                'marca' => 'Maletek',
                'descripcion' => 'Taquillera metálica Maletek de una puerta, acabado gris texturizado tipo martelé, manilla vertical crema empotrada a la izquierda y cerradura plateada; equipamiento de oficina',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD azulada, auricular HD con cable, teclado numérico, botones L1/L2 y controles de volumen y manos libres',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasDirectorTransito(): array
    {
        $sillaVisitaAzul = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija de visita con asiento y respaldo acolchados tapizados en azul texturado, estructura metálica negra de cuatro patas',
        ];

        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico metálico gris con bandas de orificios redondos, borde superior reforzado y base sólida',
            ],
            'cajonera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cajonera de melamina madera clara con dos cajones, tiradores negros curvos y cerradura lateral; etiqueta DPTO DE TRANSITO 2.352',
            ],
            'calculadora.jpeg' => [
                'marca' => 'KENKO',
                'descripcion' => 'Calculadora de escritorio KENKO KK-8585-12 negra de 12 dígitos, doble alimentación solar/batería y teclado con memoria múltiple',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Bostitch',
                'descripcion' => 'Grapadora de escritorio Bostitch negra con cuerpo plástico, base metálica y logo vertical en el mango',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio de oficina blanco en L con estructura metálica blanca y módulo lateral abierto de almacenamiento',
            ],
            'estante 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario alto de dos puertas grises con laterales blancos, tiradores metálicos horizontales plateados y cerradura',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería blanca abierta de cuatro niveles para archivadores, de melamina lisa',
            ],
            'impresora.jpeg' => [
                'marca' => 'Epson',
                'descripcion' => 'Impresora multifuncional Epson EcoTank L5590 negra con tanques de tinta frontales, panel de control inclinable, teclado numérico y Wi-Fi',
            ],
            'impresora 2.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Impresora de oficina (ingreso sin foto)',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico cableado HP negro simétrico con rueda de desplazamiento central y logo circular en la carcasa',
            ],
            'notebook.txt' => [
                'marca' => 'desconocida',
                'descripcion' => 'Notebook portátil de oficina (ingreso sin foto)',
            ],
            'odometro de rueda.jpeg' => [
                'marca' => 'SONLON',
                'descripcion' => 'Odómetro de rueda SONLON Distance Measuring Wheel 99999.9M, rueda amarilla de radios con borde de goma negra y mango telescópico',
            ],
            'parlante(malo).jpeg' => [
                'marca' => 'Divoom',
                'descripcion' => 'Subwoofer de escritorio Divoom negro con parlante circular protegido por rejilla plateada de cuatro radios y cables de alimentación',
                'estado_fisico' => 'malo',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador de escritorio todo en uno HP negro de pantalla ancha, biseles delgados, base plateada y logos Energy Star e Intel vPro',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora de escritorio Isofit PM-30 negra de dos orificios, mango con calado ovalado y cinta adhesiva marcada TRANSITO',
            ],
            'pizarra.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Pizarra blanca rectangular de oficina con marco metálico plateado y bandeja inferior para plumón y borrador',
            ],
            'radio.jpeg' => [
                'marca' => 'Kenwood',
                'descripcion' => 'Kit de radio portátil Kenwood en caja con unidad, antena, micrófono MIC-140K-2/TYT y base cargadora KSC-35S; etiqueta DPTO DE TRANSITO 1.328',
            ],
            'scanner.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Laminadora PL-1310 de 340 mm (formato hasta A3), en caja Laminator blanca/azul con gráfico del equipo',
            ],
            'silla de oficina 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla fija de visita con asiento y respaldo acolchados tapizados en azul texturado, apoyabrazos negros y cuatro patas metálicas negras',
            ],
            'silla de oficina.jpeg' => $sillaVisitaAzul,
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con respaldo y apoyacabezas de malla, asiento tapizado, apoyabrazos y base cromada de cinco ruedas',
            ],
            'tablet.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Tablet negra con pantalla apagada, cámara frontal en el borde y funda protectora con esquineros y solapa interior beige',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado de escritorio HP negro cableado, distribución española con Ñ, teclado numérico y logo circular superior',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD azulada mostrando TRANSITO 23, auricular HD, teclado numérico y botones L1/L2',
            ],
            'ventilador.jpeg' => [
                'marca' => 'Electron',
                'descripcion' => 'Ventilador de pedestal Electron negro con rejilla circular, columna telescópica, panel de cuatro botones y etiqueta DEPTO. TRÁNSITO en la base',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasCasino(): array
    {
        $sillaAmarilla = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de comedor de plástico amarillo moldeado de una pieza, recorte rectangular en la unión respaldo-asiento y patas metálicas cromadas con tapas negras',
        ];

        $sillaCafeteria = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de cafetería de plástico de colores (naranja, verde o rojo) con asiento y respaldo tapizados rígidos y estructura tubular negra de cuatro patas',
        ];

        $mesaRectangular = [
            'marca' => 'desconocida',
            'descripcion' => 'Mesa de comedor rectangular de cubierta laminada color madera clara, con pedestal cilíndrico gris y base circular metálica',
        ];

        $fichas = [
            'basuero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero rectangular alto de plástico gris claro, esquinas redondeadas y bolsa negra; etiqueta adhesiva en el costado',
            ],
            'batidora.jpeg' => [
                'marca' => 'Ventus',
                'descripcion' => 'Batidora industrial de pie Ventus Corp. blanca, jaula de seguridad metálica, base en U con prensas para bowl y sticker de peligro en el cuerpo',
            ],
            'cocina modular.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Cocina modular en L de gabinetes gris oscuro con manillas plateadas, cubierta jaspeada, salpicadero de cerámica blanca y encimera con cocina a gas de cuatro quemadores',
            ],
            'escritorio 1.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa/escritorio largo blanco de cubierta lisa, patas cuadradas blancas y pasacables rectangular en el tablero',
            ],
            'hervidor.jpeg' => [
                'marca' => 'Coex',
                'descripcion' => 'Hervidor/dispensador de agua caliente Coex Chile de acero inoxidable, nivel visible, llave inferior negra, perilla de temperatura y interruptor en la base',
            ],
            'mesa 10.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa redonda de comedor con cubierta laminada café, pedestal cilíndrico gris y base circular metálica',
            ],
            'mesa 2.jpeg' => $mesaRectangular,
            'mesa 3.jpeg' => $mesaRectangular,
            'mesa 4.jpeg' => $mesaRectangular,
            'mesa 5.jpeg' => $mesaRectangular,
            'mesa 6.jpeg' => $mesaRectangular,
            'mesa 7.jpeg' => $mesaRectangular,
            'mesa 8.jpeg' => $mesaRectangular,
            'mesa 9.jpeg' => $mesaRectangular,
            'mesa.jpeg' => $mesaRectangular,
            'microondas 1.jpeg' => [
                'marca' => 'Thomas',
                'descripcion' => 'Microondas Thomas TH-20DM plateado de 16 L y 600 W, puerta espejada, manilla vertical cromada y panel negro con dial',
            ],
            'microondas 2.jpeg' => [
                'marca' => 'Sindelen',
                'descripcion' => 'Microondas Sindelen EuroCook II MD-2100NG plateado/negro con panel digital de presets y teclado numérico',
            ],
            'microondas 3.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Microondas blanco de controles analógicos: dial de reloj/temporizador y dial de potencia de baja a alta',
            ],
            'microondas 4.jpeg' => [
                'marca' => 'LG',
                'descripcion' => 'Microondas LG plateado/negro con panel digital, teclado numérico, botón Open y display LED',
            ],
            'refrigerador.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Refrigerador de dos puertas plateado (congelador arriba), etiqueta de eficiencia energética y sticker Reciclar en la puerta superior',
            ],
            'silla comedor 2.jpeg' => $sillaAmarilla,
            'silla comedor 3.jpeg' => $sillaAmarilla,
            'silla comedor 4.jpeg' => $sillaAmarilla,
            'silla comedor 5.jpeg' => $sillaAmarilla,
            'silla comedor.jpeg' => $sillaAmarilla,
            'silla de oficina 10.jpeg' => $sillaCafeteria,
            'silla de oficina 11.jpeg' => $sillaCafeteria,
            'silla de oficina 12.jpeg' => $sillaCafeteria,
            'silla de oficina 2.jpeg' => $sillaCafeteria,
            'silla de oficina 3.jpeg' => $sillaCafeteria,
            'silla de oficina 4.jpeg' => $sillaCafeteria,
            'silla de oficina 5.jpeg' => $sillaCafeteria,
            'silla de oficina 6.jpeg' => $sillaCafeteria,
            'silla de oficina 7.jpeg' => $sillaCafeteria,
            'silla de oficina 8.jpeg' => $sillaCafeteria,
            'silla de oficina 9.jpeg' => $sillaCafeteria,
            'silla de oficina.jpeg' => $sillaCafeteria,
            'televisor.jpeg' => [
                'marca' => 'LG',
                'descripcion' => 'Televisor plano LG negro de pared, pantalla apagada, logo inferior y cables RCA/alimentación colgando al costado',
            ],
        ];

        for ($i = 6; $i <= 29; $i++) {
            $fichas["silla comedor {$i}.txt"] = [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de comedor de plástico amarillo moldeado de una pieza, recorte rectangular en la unión respaldo-asiento y patas metálicas cromadas (ingreso sin foto)',
            ];
        }

        return $fichas;
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasConcejales(): array
    {
        $basureroMalla = [
            'marca' => 'desconocida',
            'descripcion' => 'Basurero cilíndrico de malla metálica negra con borde y base sólidos',
        ];

        $sillaAzulFija = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla fija sin apoyabrazos: asiento y respaldo acolchados tapizados en azul, estructura tubular negra de cuatro patas',
        ];

        $sillaEames = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de visita monocasco de polipropileno negro con patas de madera clara y refuerzo metálico bajo el asiento',
        ];

        $sillaMalla = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla ergonómica giratoria negra con respaldo de malla, asiento acolchado, apoyabrazos y base cromada de cinco ruedas',
        ];

        return [
            'basurero.jpeg' => $basureroMalla,
            'basurero 02.jpeg' => $basureroMalla,
            'basurero 03.jpeg' => $basureroMalla,
            'cajon.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Urna de votación de madera clara con ventana frontal de acrílico y esquinas reforzadas con tachas negras',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Fullon\'s',
                'descripcion' => 'Grapadora de escritorio Fullon\'s Office negra con mecanismo metálico',
            ],
            'escritorio 01.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina color madera con pedestal derecho de tres cajones y tiradores metálicos curvos',
            ],
            'escritorio 02.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina color miel con pedestal derecho de tres cajones y tiradores metálicos curvos',
            ],
            'escritorio 03.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina blanca con patas metálicas blancas, módulo lateral de almacenamiento y pasacables plateado',
            ],
            'escritorio 04.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina blanca con patas metálicas blancas y módulo lateral de repisa',
            ],
            'escritorio 05.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina blanca con patas metálicas blancas, módulo lateral abierto y mampara acrílica transparente',
            ],
            'estante 01.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería vertical de madera terciada con repisas asimétricas escalonadas y ranuras horizontales en el panel posterior',
            ],
            'estufa.jpeg' => [
                'marca' => 'Ursus Trotter',
                'descripcion' => 'Estufa a gas portátil Ursus Trotter GR6200-ET roja con paneles cerámicos, rejilla frontal y ruedas',
            ],
            'impresora (mala).jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifuncional HP OfficeJet Pro 8720 blanca/gris con pantalla táctil, ADF y funciones print/fax/scan/copy',
                'estado_fisico' => 'malo',
            ],
            'impresora 01.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifuncional HP OfficeJet Pro 8720 blanca/gris con pantalla táctil, ADF y funciones print/fax/scan/copy',
            ],
            'monitor (malo).jpeg' => [
                'marca' => 'Samsung',
                'descripcion' => 'Monitor Samsung negro con base circular y etiquetas de inventario en el bisel inferior',
                'estado_fisico' => 'malo',
            ],
            'notebook.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Notebook HP negra con teclado numérico, stickers Intel Core i5 y NVIDIA GeForce GTX, audio Bang & Olufsen',
            ],
            'pc (malo).jpeg' => [
                'marca' => 'Lenovo',
                'descripcion' => 'CPU de escritorio Lenovo ThinkCentre negra formato SFF con unidad óptica, puertos USB frontales y audio',
                'estado_fisico' => 'malo',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora de papel Isofit negra con agarre gris texturizado',
            ],
            'silla de oficina 01.jpeg' => $sillaAzulFija,
            'silla de oficina 02.jpeg' => $sillaEames,
            'silla de oficina 03.jpeg' => $sillaAzulFija,
            'silla de oficina 04.jpeg' => $sillaAzulFija,
            'silla de oficina 05.jpeg' => $sillaEames,
            'silla de oficina 06 (mala).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla desarmada: asiento/respaldo monocasco negro y piezas de estructura de madera clara',
                'estado_fisico' => 'malo',
            ],
            'silla ergonomica 01.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria tapizada en tela turquesa, apoyabrazos negros y base de cinco ruedas',
            ],
            'silla ergonomica 02 (regular).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra tapizada en tela, base cromada de cinco ruedas; falta almohadilla del apoyabrazos izquierdo',
                'estado_fisico' => 'regular',
            ],
            'silla ergonomica 03 (regular).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria con respaldo de malla negra, asiento acolchado y base cromada de cinco ruedas; falta un apoyabrazos',
                'estado_fisico' => 'regular',
            ],
            'silla ergonomica 04.jpeg' => $sillaMalla,
            'silla ergonomica 05.jpeg' => $sillaMalla,
            'teclado (malo).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico negro layout español con pad numérico y perfil bajo',
                'estado_fisico' => 'malo',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Yealink',
                'descripcion' => 'Teléfono IP de escritorio Yealink negro/gris con pantalla LCD, teclado, teclas de función y auricular HD; etiqueta 224_CONCEJO',
            ],
            'trituradora de papel (mala).jpeg' => [
                'marca' => 'Rexel',
                'descripcion' => 'Destructora de papel Rexel Silencio negra con ranura superior e interruptor de modos',
                'estado_fisico' => 'malo',
            ],
            'ventilador (malo).jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Ventilador de pedestal blanco desarmado con rejilla metálica y aro plástico celeste',
                'estado_fisico' => 'malo',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasAlcalde(): array
    {
        $sillaVisita = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de visita tipo trineo negra: asiento acolchado segmentado, respaldo de malla, apoyabrazos con pad plástico y base tubular continua sin ruedas',
        ];

        return [
            'aire acondicionado.jpeg' => [
                'marca' => 'AIRSYS',
                'descripcion' => 'Aire acondicionado split de pared AIRSYS blanco inverter con panel de display lateral y rejilla inferior',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero metálico cilíndrico gris/plateado con paneles de perforaciones circulares',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio en L de melamina color madera clara con estantes inferiores abiertos',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Armario de dos puertas melamina color madera clara, manillas horizontales plateadas y cerradura con llave',
            ],
            'mesa.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mesa de reunión rectangular melamina color madera clara con canaleta central de cableado y patas tipo panel',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro mate con rueda de desplazamiento y logo HP',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con parlante inferior, logo HP, sticker Intel vPro y base metálica plateada',
            ],
            'pc all in one 2.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con logo HP frontal y sticker Intel; unidad aparte con adhesivo Mami Sandra',
            ],
            'silla de oficina.jpeg' => $sillaVisita,
            'silla de oficina 2.jpeg' => $sillaVisita,
            'silla de oficina 3.jpeg' => $sillaVisita,
            'silla de oficina 4.jpeg' => $sillaVisita,
            'silla de oficina 5.jpeg' => $sillaVisita,
            'silla de oficina 6.jpeg' => $sillaVisita,
            'silla de oficina 7.jpeg' => $sillaVisita,
            'silla de oficina 9.jpeg' => $sillaVisita,
            'silla de oficina 10.jpeg' => $sillaVisita,
            'silla de oficina 11.jpeg' => $sillaVisita,
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con respaldo alto de malla, apoyabrazos y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP negro layout español con pad numérico y teclas tipo chiclet',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, auricular HD, teclado y botones de línea L1/L2',
            ],
            'telefono ip 2.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono de escritorio analógico Scharfstein gris oscuro con directorio de papel, memorias M1-M5 y teclas FLASH/SILENCIAR/REM',
            ],
            'televisor.jpeg' => [
                'marca' => 'LG',
                'descripcion' => 'Televisor LG de pantalla plana montado en pared, marco plateado con logo LG inferior',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasAdministradora(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero metálico cilíndrico gris/plateado con paneles de perforaciones circulares',
            ],
            'calculadora.jpeg' => [
                'marca' => 'Casio',
                'descripcion' => 'Calculadora de escritorio Casio MX-120B de 12 dígitos, carcasa negra con panel plateado y tecla C/AC naranja; inscripción JEFA ADM',
            ],
            'corchetera.jpeg' => [
                'marca' => 'Fulton',
                'descripcion' => 'Grapadora de escritorio Fulton Office negra con mecanismo metálico plateado',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio en L de melamina color madera clara con estructura metálica blanca y pedestal lateral blanco',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería abierta de melamina blanca de cuatro niveles',
            ],
            'mouse.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Mouse óptico alámbrico HP negro mate con rueda de desplazamiento y logo HP',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con parlante inferior, logo HP, sticker Intel vPro y base metálica plateada cuadrada',
            ],
            'pizarra.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Pizarra blanca rectangular con marco metálico plateado, montada en pared',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con respaldo, apoyabrazos y base de cinco ruedas',
            ],
            'silla oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de visita fija negra: asiento acolchado sintético, respaldo de malla, apoyabrazos integrados y patas tubulares de cuatro puntos',
            ],
            'teclado.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Teclado alámbrico HP negro layout español con pad numérico y logo HP',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, auricular HD, teclado y botones de línea L1/L2',
            ],
            'telefono ip 2.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono de escritorio analógico Scharfstein gris oscuro con directorio de papel, memorias M1-M5 y teclas FLASH/SILENCIAR/REM',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasJefeGabinete(): array
    {
        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero metálico cilíndrico gris claro con paneles de perforaciones circulares; marcas de óxido en el borde',
                'estado_fisico' => 'regular',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio gris y negra con empuñadura ergonómica y base plástica negra',
            ],
            'corchetera 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio negra con mecanismo metálico plateado y base antideslizante',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular melamina color madera clara con estructura blanca y pedestal lateral de almacenamiento',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería abierta de melamina blanca de cinco niveles',
            ],
            'mouse.jpeg' => [
                'marca' => 'Kensington',
                'descripcion' => 'Mouse óptico alámbrico Kensington negro ergonómico con rueda gris, botón central y botones laterales',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP negro con logo HP frontal, cámara superior y sticker Intel',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Isofit',
                'descripcion' => 'Perforadora de dos orificios Isofit PP-30 negra con agarre gris antideslizante, base clara y guía lateral',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de visita fija negra: asiento acolchado, respaldo de malla, apoyabrazos integrados y patas tubulares de cuatro puntos',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con respaldo alto de malla, soporte lumbar, apoyabrazos en T y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'Philips',
                'descripcion' => 'Teclado alámbrico Philips negro layout español con pad numérico',
            ],
            'teclado 2.jpeg' => [
                'marca' => 'Ultra Technology',
                'descripcion' => 'Teclado alámbrico Ultra Technology negro layout español con pad numérico y fila de teclas multimedia circulares',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono de escritorio analógico Scharfstein negro con auricular, memorias M1-M5 y teclas FLASH/SILENCIAR/REM',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasPasilloFinanzasYJuez(): array
    {
        return [
            'extintor.jpeg' => [
                'marca' => 'Ayr Presto',
                'descripcion' => 'Extintor rojo de polvo químico seco multipropósito ABC 10 kg, manguera negra, manómetro y soporte de pared',
            ],
            'paneles movibles.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Biombo informativo móvil de dos paneles con superficie azul, marco metálico plateado, bisagras y ruedas',
            ],
            'scanner huella dactilar-biometrico.jpeg' => [
                'marca' => 'ZKTeco',
                'descripcion' => 'Terminal biométrico de control de acceso/asistencia con pantalla LCD, lector de huella y cámara de reconocimiento facial, carcasa plateada',
            ],
            'silla de oficina.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla de visita fija con asiento y respaldo de plástico texturizado naranja y estructura metálica negra de cuatro patas',
            ],
            'sillas unidas.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Tándem de 4 sillas unidas: asientos acolchados azul oscuro, respaldos plásticos grises perforados, barra metálica compartida y patas curvas plateadas',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasLobbyAlcaldia(): array
    {
        $sillonDosCuerpos = [
            'marca' => 'desconocida',
            'descripcion' => 'Sillón de dos cuerpos tapizado en ecocuero negro, respaldos y asientos acolchados, apoyabrazos rectos y patas metálicas cilíndricas plateadas',
        ];

        return [
            'basurero.jpeg' => [
                'marca' => 'Household Goods',
                'descripcion' => 'Basurero rectangular de plástico gris oscuro con tapa y pedal gris claro',
            ],
            'maqueta.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Maqueta arquitectónica de edificio con vegetación en miniatura, urna acrílica sobre base de madera y soporte metálico negro ornamental',
            ],
            'paneles movibles.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Biombo informativo móvil de dos paneles con superficie azul, marco metálico blanco, bisagras y ruedas',
            ],
            'sillon.jpeg' => $sillonDosCuerpos,
            'sillon 2.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Sillón de tres cuerpos tapizado en ecocuero negro, respaldo y apoyabrazos integrados a misma altura, tres asientos y patas metálicas plateadas',
            ],
            'sillon 3.jpeg' => $sillonDosCuerpos,
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasMesonAlcaldia(): array
    {
        $armario = [
            'marca' => 'desconocida',
            'descripcion' => 'Armario alto de dos puertas melamina color madera clara, manillas horizontales plateadas y cerradura con llave',
        ];

        return [
            'aire acondicionado.jpeg' => [
                'marca' => 'AIRSYS',
                'descripcion' => 'Aire acondicionado split de pared AIRSYS blanco con display digital y rejilla de salida inferior',
            ],
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero cilíndrico de malla metálica negra con borde reforzado y base sólida',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio negra mate con yunque metálico plateado',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio/mesón en L de melamina color madera clara con estructura metálica blanca y tramo elevado tipo mostrador',
            ],
            'estante.jpeg' => $armario,
            'estante 2.jpeg' => $armario,
            'extintor.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Extintor rojo de polvo químico seco multipropósito (A/B/C), manguera negra, manómetro y precinto; cinta con leyenda ALCALDIA',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico blanco con rueda de desplazamiento y dos botones',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Computador all-in-one blanco de bordes delgados, parlante inferior, base metálica en V y stickers AMD Ryzen/Radeon',
            ],
            'perforadora.jpeg' => [
                'marca' => 'Colón',
                'descripcion' => 'Perforadora de dos orificios Colón con palanca negra y base gris',
            ],
            'scanner.jpeg' => [
                'marca' => 'Brother',
                'descripcion' => 'Escáner de documentos Brother ADS-3100 blanco/negro con ADF y bandeja de salida',
            ],
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con respaldo alto de malla, asiento acolchado, apoyabrazos en T y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico blanco/beige layout español con pad numérico; marcas de uso en teclas',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, auricular HD, teclado y botones de línea L1/L2',
            ],
        ];
    }

    /**
     * @return array<string, array{marca: string, descripcion: string, estado_fisico?: string}>
     */
    private function resolverFichasAbogadoA(): array
    {
        $sillaVisita = [
            'marca' => 'desconocida',
            'descripcion' => 'Silla de visita fija negra: asiento acolchado sintético texturizado, respaldo de malla, apoyabrazos integrados y patas tubulares de cuatro puntos',
        ];

        return [
            'basurero.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Basurero metálico cilíndrico gris claro con borde reforzado y paneles de perforaciones circulares',
            ],
            'corchetera.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Grapadora de escritorio con cuerpo metálico plateado, empuñadura negra y base plástica negra',
            ],
            'escritorio.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Escritorio rectangular de melamina color madera clara con estructura y patas metálicas blancas',
            ],
            'estante.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Estantería abierta de melamina blanca de cuatro niveles',
            ],
            'estufa.jpeg' => [
                'marca' => 'Mademsa',
                'descripcion' => 'Estufa a gas portátil Mademsa Vittale 7 CP negra con paneles cerámicos, reja frontal y perilla de control',
            ],
            'impresora.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Impresora multifunción HP Officejet Pro 8620 gris/negra con pantalla táctil, ADF y bandeja frontal',
            ],
            'mouse.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Mouse óptico alámbrico blanco con rueda de desplazamiento y dos botones',
            ],
            'pc all in one.jpeg' => [
                'marca' => 'HP',
                'descripcion' => 'Computador all-in-one HP blanco con pantalla negra, parlante inferior, soporte metálico plateado y stickers AMD Ryzen/Radeon',
            ],
            'perforadora.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Perforadora de dos orificios con palanca negra brillante y base gris; etiqueta Dideco en la guía interna',
            ],
            'silla de oficina.jpeg' => $sillaVisita,
            'silla de oficina 2.jpeg' => $sillaVisita,
            'silla ergonomica.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Silla ergonómica giratoria negra con respaldo alto de malla, soporte lumbar, apoyabrazos en T y base de cinco ruedas',
            ],
            'teclado.jpeg' => [
                'marca' => 'desconocida',
                'descripcion' => 'Teclado alámbrico blanco layout español con pad numérico y cable blanco',
            ],
            'telefono ip.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono de escritorio analógico Scharfstein gris oscuro con auricular, directorio de papel, memorias M1-M5 y teclas FLASH/SILENCIAR/REM',
            ],
            'telefono ip 2.jpeg' => [
                'marca' => 'Scharfstein',
                'descripcion' => 'Teléfono IP de escritorio Scharfstein negro con pantalla LCD, auricular HD, teclado y botones de línea L1/L2',
            ],
            'trituradora de papel.jpeg' => [
                'marca' => 'Rexel',
                'descripcion' => 'Trituradora de papel Rexel Silencio gris/negra con interruptores de potencia y sentido, ranura superior y depósito inferior',
                'estado_fisico' => 'bueno',
            ],
        ];
    }

    private function normalizarClaveTexto(string $texto): string
    {
        $texto = Str::ascii(mb_strtolower(trim($texto)));
        $texto = (string) preg_replace('/^oficina\s+/', '', $texto);
        $texto = (string) preg_replace('/\s+/', ' ', $texto);

        return trim($texto);
    }
}
