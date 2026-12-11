<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Producto;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class ProductoImagenService
{
    public function guardar(Producto $producto, UploadedFile $archivo): Producto
    {
        $this->validarArchivo($archivo);

        $rutaAntigua = filled($producto->imagen) ? (string) $producto->imagen : null;
        $rutaRelativa = $this->procesarYGuardar($producto, $archivo);

        $producto->update(['imagen' => $rutaRelativa]);

        if ($rutaAntigua !== null && $rutaAntigua !== $rutaRelativa) {
            $this->eliminarArchivoSiNadieLoUsa($rutaAntigua, [$producto->id]);
        }

        return $producto->fresh();
    }

    /**
     * Propaga la misma imagen solo a las unidades creadas en un mismo ingreso (ej. cantidad 5 en el formulario).
     *
     * @param  iterable<int, Producto|int>  $unidades
     */
    public function guardarParaUnidadesDelMismoIngreso(
        Producto $productoReferencia,
        UploadedFile $archivo,
        iterable $unidades,
    ): Producto {
        $this->validarArchivo($archivo);

        $ids = $this->normalizarIdsUnidades($unidades);
        if ($ids->isEmpty()) {
            return $this->guardar($productoReferencia, $archivo);
        }

        $productos = Producto::query()->whereIn('id', $ids)->get();
        $rutasAntiguas = $productos->pluck('imagen')->filter()->unique()->values();

        $subdirectorio = 'ingreso/'.Str::uuid()->toString();
        $rutaRelativa = $this->procesarYGuardar($productoReferencia, $archivo, $subdirectorio);

        Producto::query()
            ->whereIn('id', $ids)
            ->update(['imagen' => $rutaRelativa]);

        foreach ($rutasAntiguas as $rutaAntigua) {
            if ((string) $rutaAntigua !== $rutaRelativa) {
                $this->eliminarArchivoSiNadieLoUsa((string) $rutaAntigua, $ids->all());
            }
        }

        return $productoReferencia->fresh();
    }

    public function eliminar(Producto $producto): Producto
    {
        $rutaAntigua = filled($producto->imagen) ? (string) $producto->imagen : null;

        $producto->update(['imagen' => null]);

        if ($rutaAntigua !== null) {
            $this->eliminarArchivoSiNadieLoUsa($rutaAntigua, [$producto->id]);
        }

        return $producto->fresh();
    }

    /**
     * Guarda una imagen desde ruta local (importación desde fotos, restauración, etc.) en WebP optimizado.
     */
    public function guardarDesdeArchivoLocal(
        Producto $producto,
        string $rutaAbsoluta,
        ?string $nombreSinExtension = null,
    ): Producto {
        if (! is_file($rutaAbsoluta)) {
            throw new \RuntimeException('No se encontró el archivo de imagen: '.$rutaAbsoluta);
        }

        $this->validarExtensionArchivo($rutaAbsoluta);
        $this->validarTamanoBytes((int) filesize($rutaAbsoluta));

        $rutaAntigua = filled($producto->imagen) ? (string) $producto->imagen : null;
        $rutaRelativa = $this->procesarArchivoLocalYGuardar($producto, $rutaAbsoluta, $nombreSinExtension);

        $producto->update(['imagen' => $rutaRelativa]);

        if ($rutaAntigua !== null && $rutaAntigua !== $rutaRelativa) {
            $this->eliminarArchivoSiNadieLoUsa($rutaAntigua, [$producto->id]);
        }

        return $producto->fresh();
    }

    /**
     * Extensión de salida optimizada (webp si PHP lo soporta).
     */
    public function extensionSalidaOptimizada(): string
    {
        return function_exists('imagewebp') ? 'webp' : 'jpg';
    }

    /**
     * Convierte un archivo ya guardado en disco a WebP optimizado (misma carpeta, mismo nombre base).
     *
     * @return array{convertido: bool, ruta_nueva: string, bytes_antes: int, bytes_despues: int}
     */
    public function convertirRutaRelativaAWebp(string $rutaRelativa): array
    {
        $rutaRelativa = ltrim($rutaRelativa, '/');
        $extensionSalida = $this->extensionSalidaOptimizada();

        if (str_ends_with(strtolower($rutaRelativa), '.'.$extensionSalida)) {
            $disco = $this->discoImagen();
            $bytes = $disco->exists($rutaRelativa) ? (int) $disco->size($rutaRelativa) : 0;

            return [
                'convertido' => false,
                'ruta_nueva' => $rutaRelativa,
                'bytes_antes' => $bytes,
                'bytes_despues' => $bytes,
            ];
        }

        $disco = $this->discoImagen();
        if (! $disco->exists($rutaRelativa)) {
            throw new \RuntimeException('Archivo no encontrado en disco: '.$rutaRelativa);
        }

        $bytesAntes = (int) $disco->size($rutaRelativa);
        $rutaAbsoluta = $disco->path($rutaRelativa);

        $carpetaBase = trim((string) config('producto_imagen.carpeta', 'productos/imagenes'), '/');
        $prefijo = $carpetaBase.'/';
        if (! str_starts_with($rutaRelativa, $prefijo)) {
            throw new \RuntimeException('Ruta fuera de la carpeta de imágenes: '.$rutaRelativa);
        }

        $resto = substr($rutaRelativa, strlen($prefijo));
        $directorioRelativo = dirname($resto);
        if ($directorioRelativo === '.') {
            $directorioRelativo = '';
        }

        $nombreSinExtension = pathinfo($resto, PATHINFO_FILENAME);
        $rutaNueva = $this->procesarArchivoLocalYGuardarEnDirectorio(
            $rutaAbsoluta,
            $directorioRelativo,
            $nombreSinExtension,
        );

        if ($rutaNueva !== $rutaRelativa && $disco->exists($rutaRelativa)) {
            $disco->delete($rutaRelativa);
        }

        $bytesDespues = (int) $disco->size($rutaNueva);

        return [
            'convertido' => true,
            'ruta_nueva' => $rutaNueva,
            'bytes_antes' => $bytesAntes,
            'bytes_despues' => $bytesDespues,
        ];
    }

    public function urlPublica(?string $rutaRelativa): ?string
    {
        if (! filled($rutaRelativa)) {
            return null;
        }

        $path = '/storage/'.ltrim($rutaRelativa, '/');

        if (request()->hasHeader('Host')) {
            $basePath = str_replace('\\', '/', (string) request()->getBasePath());
            $basePath = preg_replace('#/index\.php$#i', '', $basePath) ?? $basePath;
            $basePath = rtrim($basePath, '/');

            return $basePath.$path;
        }

        $url = $this->discoImagen()->url($rutaRelativa);

        return preg_replace('#/index\.php(?=/storage/)#i', '', $url) ?? $url;
    }

    /**
     * Devuelve la ruta de imagen que realmente existe en disco.
     * Si la BD apunta a un archivo inexistente, intenta usar restaurada_{id}.* del producto.
     */
    public function resolverRutaEfectiva(Producto $producto, bool $repararBd = true): ?string
    {
        $rutaBd = filled($producto->imagen) ? (string) $producto->imagen : null;
        $disco = $this->discoImagen();

        if ($rutaBd !== null && $disco->exists($rutaBd)) {
            return $rutaBd;
        }

        $rutaRespaldo = $this->buscarArchivoRestauradoEnDisco($producto->id);
        if ($rutaRespaldo === null) {
            return $rutaBd;
        }

        if ($repararBd && $rutaBd !== $rutaRespaldo) {
            $producto->update(['imagen' => $rutaRespaldo]);
        }

        return $rutaRespaldo;
    }

    public function rutaExisteEnDisco(?string $rutaRelativa): bool
    {
        return filled($rutaRelativa) && $this->discoImagen()->exists($rutaRelativa);
    }

    private function buscarArchivoRestauradoEnDisco(int $productoId): ?string
    {
        $carpetaBase = trim((string) config('producto_imagen.carpeta', 'productos/imagenes'), '/');
        $directorio = $carpetaBase.'/'.$productoId;
        $disco = $this->discoImagen();

        if (! $disco->exists($directorio)) {
            return null;
        }

        $archivos = collect($disco->files($directorio))
            ->filter(fn (string $ruta) => str_starts_with(basename($ruta), 'restaurada_'))
            ->sortDesc()
            ->values();

        return $archivos->first();
    }

    private function discoImagen(): FilesystemAdapter
    {
        $disco = Storage::disk((string) config('producto_imagen.disco', 'public'));

        if (! $disco instanceof FilesystemAdapter) {
            throw new \RuntimeException('El disco de imágenes no soporta URLs públicas.');
        }

        return $disco;
    }

    private function validarArchivo(UploadedFile $archivo): void
    {
        $this->validarTamanoBytes((int) $archivo->getSize());
        $extension = strtolower($archivo->getClientOriginalExtension() ?: $archivo->extension() ?: '');
        $this->validarExtension($extension);
    }

    private function validarExtensionArchivo(string $rutaAbsoluta): void
    {
        $extension = strtolower(pathinfo($rutaAbsoluta, PATHINFO_EXTENSION));
        $this->validarExtension($extension);
    }

    private function validarExtension(string $extension): void
    {
        $mimes = config('producto_imagen.mimes', ['jpg', 'jpeg', 'png', 'webp']);
        if (! in_array($extension, $mimes, true)) {
            throw new \RuntimeException('Formato no permitido. Usa JPG, PNG o WebP.');
        }
    }

    private function validarTamanoBytes(int $bytes): void
    {
        $maxKb = (int) config('producto_imagen.max_kb', 10240);
        if ($bytes > $maxKb * 1024) {
            throw new \RuntimeException('La imagen supera el tamaño máximo permitido ('.$maxKb.' KB).');
        }
    }

    private function procesarArchivoLocalYGuardar(
        Producto $producto,
        string $rutaAbsoluta,
        ?string $nombreSinExtension,
    ): string {
        $contenido = file_get_contents($rutaAbsoluta);
        if ($contenido === false) {
            throw new \RuntimeException('No se pudo leer la imagen: '.$rutaAbsoluta);
        }

        $imagen = @imagecreatefromstring($contenido);
        if ($imagen === false) {
            throw new \RuntimeException('El archivo no es una imagen válida.');
        }

        $imagen = $this->corregirOrientacionExifDesdeRuta($imagen, $rutaAbsoluta);

        return $this->guardarImagenProcesada(
            $imagen,
            (string) $producto->id,
            $nombreSinExtension,
        );
    }

    private function procesarArchivoLocalYGuardarEnDirectorio(
        string $rutaAbsoluta,
        string $directorioRelativo,
        string $nombreSinExtension,
    ): string {
        $contenido = file_get_contents($rutaAbsoluta);
        if ($contenido === false) {
            throw new \RuntimeException('No se pudo leer la imagen: '.$rutaAbsoluta);
        }

        $imagen = @imagecreatefromstring($contenido);
        if ($imagen === false) {
            throw new \RuntimeException('El archivo no es una imagen válida.');
        }

        $imagen = $this->corregirOrientacionExifDesdeRuta($imagen, $rutaAbsoluta);

        return $this->guardarImagenProcesada(
            $imagen,
            $directorioRelativo,
            $nombreSinExtension,
        );
    }

    private function procesarYGuardar(Producto $producto, UploadedFile $archivo, ?string $directorioRelativo = null): string
    {
        $contenido = file_get_contents($archivo->getRealPath());
        if ($contenido === false) {
            throw new \RuntimeException('No se pudo leer la imagen subida.');
        }

        $imagen = @imagecreatefromstring($contenido);
        if ($imagen === false) {
            throw new \RuntimeException('El archivo no es una imagen válida.');
        }

        $rutaExif = $archivo->getRealPath();
        if ($rutaExif !== false) {
            $imagen = $this->corregirOrientacionExifDesdeRuta($imagen, $rutaExif);
        }

        return $this->guardarImagenProcesada(
            $imagen,
            $directorioRelativo ?? (string) $producto->id,
            null,
        );
    }

    /**
     * @param  \GdImage  $imagen
     */
    private function guardarImagenProcesada(
        $imagen,
        string $directorioRelativo,
        ?string $nombreSinExtension,
    ): string {
        $imagen = $this->redimensionarSiExcede($imagen);

        $carpeta = trim((string) config('producto_imagen.carpeta', 'productos/imagenes'), '/');
        $nombre = $nombreSinExtension ?? Str::uuid()->toString();
        $directorio = $carpeta.'/'.ltrim($directorioRelativo, '/');

        $filesystem = $this->discoImagen();
        $filesystem->makeDirectory($directorio);

        $extension = $this->extensionSalidaOptimizada();
        $rutaRelativa = $directorio.'/'.$nombre.'.'.$extension;
        $rutaAbsoluta = $filesystem->path($rutaRelativa);

        $guardado = false;
        if ($extension === 'webp') {
            $calidad = (int) config('producto_imagen.webp_calidad', 85);
            $guardado = imagewebp($imagen, $rutaAbsoluta, $calidad);
        } else {
            $calidad = (int) config('producto_imagen.jpeg_calidad', 88);
            $guardado = imagejpeg($imagen, $rutaAbsoluta, $calidad);
        }

        imagedestroy($imagen);

        if (! $guardado) {
            throw new \RuntimeException('No se pudo guardar la imagen optimizada.');
        }

        return $rutaRelativa;
    }

    /**
     * @param  \GdImage  $imagen
     * @return \GdImage
     */
    private function corregirOrientacionExifDesdeRuta($imagen, string $rutaAbsoluta)
    {
        if (! function_exists('exif_read_data')) {
            return $imagen;
        }

        try {
            $exif = @exif_read_data($rutaAbsoluta);
        } catch (\Throwable) {
            return $imagen;
        }

        if (! is_array($exif) || ! isset($exif['Orientation'])) {
            return $imagen;
        }

        return match ((int) $exif['Orientation']) {
            3 => imagerotate($imagen, 180, 0) ?: $imagen,
            6 => imagerotate($imagen, -90, 0) ?: $imagen,
            8 => imagerotate($imagen, 90, 0) ?: $imagen,
            default => $imagen,
        };
    }

    /**
     * @param  \GdImage  $imagen
     * @return \GdImage
     */
    private function redimensionarSiExcede($imagen)
    {
        $maxLado = (int) config('producto_imagen.max_lado_px', 1600);
        $ancho = imagesx($imagen);
        $alto = imagesy($imagen);
        $ladoMayor = max($ancho, $alto);

        if ($ladoMayor <= $maxLado) {
            return $imagen;
        }

        $ratio = $maxLado / $ladoMayor;
        $nuevoAncho = (int) round($ancho * $ratio);
        $nuevoAlto = (int) round($alto * $ratio);

        $redimensionada = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
        if ($redimensionada === false) {
            return $imagen;
        }

        imagealphablending($redimensionada, false);
        imagesavealpha($redimensionada, true);
        imagecopyresampled($redimensionada, $imagen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
        imagedestroy($imagen);

        return $redimensionada;
    }

    /**
     * @param  iterable<int, Producto|int>  $unidades
     * @return Collection<int, int>
     */
    private function normalizarIdsUnidades(iterable $unidades): Collection
    {
        return collect($unidades)
            ->map(fn ($unidad) => $unidad instanceof Producto ? $unidad->id : (int) $unidad)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->values();
    }

    /**
     * @param  array<int, int>  $idsExcluir
     */
    private function eliminarArchivoSiNadieLoUsa(string $rutaRelativa, array $idsExcluir = []): void
    {
        $query = Producto::query()->where('imagen', $rutaRelativa);

        if ($idsExcluir !== []) {
            $query->whereNotIn('id', $idsExcluir);
        }

        if ($query->exists()) {
            return;
        }

        $this->eliminarArchivoSiExiste($rutaRelativa);
    }

    private function eliminarArchivoSiExiste(string $rutaRelativa): void
    {
        $filesystem = $this->discoImagen();
        if ($filesystem->exists($rutaRelativa)) {
            $filesystem->delete($rutaRelativa);
        }
    }
}
