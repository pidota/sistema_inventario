<?php

namespace App\Actions\Inventario;

use App\Models\Decreto;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\FontMetrics;
use Illuminate\Http\Response;

final class GenerarPdfDecretoAction
{
    public function execute(Decreto $decreto, bool $descargar = false): Response
    {
        $decreto->loadMissing(['creador:id,name']);

        $pdf = Pdf::loadView('inventario.decreto.pdf.decreto', [
            'decreto' => $decreto,
            'filas_bienes_pdf' => $this->filasBienesObservacionSinLoteParaPdf($decreto->filas_bienes),
            'escudo_data_uri' => $this->imagenDataUri('img/municipalidad-chepica/escudo_chepica_sin_fondo.png', 130),
            'logo_marca_data_uri' => $this->imagenDataUri(
                'img/municipalidad-chepica/imagen-chepica-juntos-crecemos.png',
                82,
                rgbMuyOscuroATransparente: false,
            ),
        ])
            ->setPaper('letter', 'portrait');

        $pdf->getDomPDF()->setCallbacks([
            [
                'event' => 'end_document',
                'f' => function (int $pageNumber, int $_pageCount, $canvas, FontMetrics $fontMetrics): void {
                    $font = $fontMetrics->getFont('helvetica', 'normal')
                        ?? $fontMetrics->getFont('dejavu sans', 'normal');
                    if ($font === null) {
                        return;
                    }

                    $size = 10.0;
                    $text = (string) $pageNumber;
                    $anchoTexto = $fontMetrics->getTextWidth($text, $font, $size);
                    $anchoPagina = $canvas->get_width();
                    $altoPagina = $canvas->get_height();
                    $margenDerechoPt = 24.0;
                    $margenInferiorPt = 18.0;
                    $x = $anchoPagina - $margenDerechoPt - $anchoTexto;
                    $y = $altoPagina - $margenInferiorPt;

                    $canvas->text($x, $y, $text, $font, $size, [0, 0, 0]);
                },
            ],
        ]);

        $slugNumero = filled($decreto->numero_decreto)
            ? preg_replace('/[^a-zA-Z0-9_-]/', '_', (string) $decreto->numero_decreto)
            : 'sin-numero-'.$decreto->id;
        $nombreArchivo = 'decreto-'.$slugNumero.'.pdf';

        if ($descargar) {
            return $pdf->download($nombreArchivo);
        }

        return $pdf->stream($nombreArchivo);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function filasBienesObservacionSinLoteParaPdf(mixed $filas): array
    {
        if (! is_array($filas)) {
            return [];
        }

        return array_map(function (array $fila): array {
            $obs = (string) ($fila['observacion'] ?? '');
            $obs = $this->observacionPdfSinBloqueLote($obs);
            $obs = $this->observacionPdfSinCodigoBarras($obs);
            $fila['observacion'] = $obs;

            return $fila;
        }, $filas);
    }

    /**
     * Quita de la observación el bloque "Lote …" / "Lote" + salto + código (no debe figurar en decreto PDF).
     */
    private function observacionPdfSinBloqueLote(string $observacion): string
    {
        $out = trim($observacion);
        if ($out === '') {
            return '';
        }

        $out = preg_replace('/\s*·\s*Lote\s+[\w-]+/u', '', $out) ?? $out;
        $out = preg_replace('/\s*Lote\s*\R+\s*[\w-]+/u', '', $out) ?? $out;
        $out = preg_replace('/\bLote\s+[\w-]+/u', '', $out) ?? $out;

        $out = trim($out, " \t\n\r\0\x0B·");
        $out = preg_replace('/^·\s*/u', '', $out) ?? $out;
        $out = preg_replace('/\s*·$/u', '', $out) ?? $out;

        return trim($out);
    }

    /**
     * Quita el tramo "Cód. barras …" (el PDF no debe listar código de barras en observación; puede quedar solo N° de serie si aplica).
     */
    private function observacionPdfSinCodigoBarras(string $observacion): string
    {
        $out = trim($observacion);
        if ($out === '') {
            return '';
        }

        $out = preg_replace('/\s*·\s*Cód\.\s*barras\s+\S+/iu', '', $out) ?? $out;
        $out = preg_replace('/\s*Cód\.\s*barras\s+\S+/iu', '', $out) ?? $out;

        $out = trim($out, " \t\n\r\0\x0B·");
        $out = preg_replace('/^·\s*/u', '', $out) ?? $out;
        $out = preg_replace('/\s*·$/u', '', $out) ?? $out;

        return trim($out);
    }

    /**
     * Data URI para DomPDF. Opcionalmente redimensiona PNG con GD (menos peso y mejor compatibilidad).
     * Si {@see $rgbMuyOscuroATransparente} es true, los píxeles casi negros pasan a transparente (útil cuando el PNG trae fondo negro opaco en lugar de alfa).
     */
    private function imagenDataUri(
        string $rutaRelativaPublic,
        int $maxAnchoPx = 220,
        bool $rgbMuyOscuroATransparente = false,
    ): ?string {
        $path = public_path($rutaRelativaPublic);
        if (! is_readable($path)) {
            return null;
        }

        $bytes = $this->pngRedimensionadoOOriginal($path, $maxAnchoPx);
        if ($bytes === null) {
            $bytes = file_get_contents($path);
        }
        if ($bytes === false || $bytes === '') {
            return null;
        }

        if ($rgbMuyOscuroATransparente) {
            $procesado = $this->pngBytesRgbMuyOscuroComoTransparente($bytes);
            if ($procesado !== null) {
                $bytes = $procesado;
            }
        }

        $mime = 'image/png';
        if (function_exists('mime_content_type')) {
            $detectado = @mime_content_type($path);
            if (is_string($detectado) && str_starts_with($detectado, 'image/')) {
                $mime = $detectado;
            }
        }

        return 'data:'.$mime.';base64,'.base64_encode($bytes);
    }

    private function pngRedimensionadoOOriginal(string $path, int $maxAnchoPx): ?string
    {
        if (! extension_loaded('gd') || ! function_exists('imagecreatefrompng')) {
            return null;
        }

        if (! str_ends_with(strtolower($path), '.png')) {
            return null;
        }

        $src = @imagecreatefrompng($path);
        if ($src === false) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w < 1 || $h < 1) {
            imagedestroy($src);

            return null;
        }

        $targetW = min($w, $maxAnchoPx);
        $targetH = (int) max(1, round($h * ($targetW / $w)));

        if ($targetW === $w && $targetH === $h) {
            ob_start();
            imagepng($src, null, 7);
            $out = ob_get_clean();
            imagedestroy($src);

            return $out !== false && $out !== '' ? $out : null;
        }

        $dst = imagecreatetruecolor($targetW, $targetH);
        if ($dst === false) {
            imagedestroy($src);

            return null;
        }

        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefill($dst, 0, 0, $transparent);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $w, $h);
        ob_start();
        imagepng($dst, null, 7);
        $out = ob_get_clean();
        imagedestroy($dst);
        imagedestroy($src);

        return $out !== false && $out !== '' ? $out : null;
    }

    /**
     * Convierte píxeles con R,G,B por debajo del umbral a totalmente transparentes.
     * Pensado para logos con “fondo negro” grabado como RGB (0,0,0) sin canal alfa.
     */
    private function pngBytesRgbMuyOscuroComoTransparente(string $pngBytes, int $umbralRgb = 32): ?string
    {
        if (! extension_loaded('gd') || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $src = @imagecreatefromstring($pngBytes);
        if ($src === false) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w < 1 || $h < 1) {
            imagedestroy($src);

            return null;
        }

        $dst = imagecreatetruecolor($w, $h);
        if ($dst === false) {
            imagedestroy($src);

            return null;
        }

        imagesavealpha($dst, true);
        imagealphablending($dst, false);
        $transparente = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefill($dst, 0, 0, $transparente);

        imagealphablending($src, false);
        imagesavealpha($src, true);

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $c = imagecolorat($src, $x, $y);
                $aSrc = ($c >> 24) & 0x7F;
                $r = ($c >> 16) & 0xFF;
                $g = ($c >> 8) & 0xFF;
                $b = $c & 0xFF;

                if ($aSrc >= 127) {
                    continue;
                }

                if ($r < $umbralRgb && $g < $umbralRgb && $b < $umbralRgb) {
                    continue;
                }

                $pixel = (($aSrc & 0x7F) << 24) | (($r & 0xFF) << 16) | (($g & 0xFF) << 8) | ($b & 0xFF);
                imagesetpixel($dst, $x, $y, $pixel);
            }
        }

        imagedestroy($src);

        ob_start();
        imagepng($dst, null, 7);
        $out = ob_get_clean();
        imagedestroy($dst);

        return $out !== false && $out !== '' ? $out : null;
    }
}
