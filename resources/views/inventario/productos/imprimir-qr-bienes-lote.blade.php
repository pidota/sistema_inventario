<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiquetas QR en lote</title>
    @php
        $formatMap = [
            1 => ['cols' => 1, 'rows' => 1, 'per' => 1, 'padding' => 16, 'gap' => 10, 'qrMax' => 62, 'escudoW' => 32, 'escudoMaxH' => 42, 'name' => 18, 'id' => 16, 'labelPad' => 7, 'escudo' => true],
            2 => ['cols' => 1, 'rows' => 2, 'per' => 2, 'padding' => 12, 'gap' => 8, 'qrMax' => 44, 'escudoW' => 26, 'escudoMaxH' => 32, 'name' => 14, 'id' => 13, 'labelPad' => 5, 'escudo' => true],
            4 => ['cols' => 2, 'rows' => 2, 'per' => 4, 'padding' => 10, 'gap' => 7, 'qrMax' => 36, 'escudoW' => 22, 'escudoMaxH' => 28, 'name' => 12, 'id' => 11, 'labelPad' => 4, 'escudo' => true],
            8 => ['cols' => 2, 'rows' => 4, 'per' => 8, 'padding' => 6, 'gap' => 4, 'qrMax' => 34, 'escudoW' => 17, 'escudoMaxH' => 23, 'name' => 11, 'id' => 10, 'labelPad' => 2, 'escudo' => true],
            12 => ['cols' => 3, 'rows' => 4, 'per' => 12, 'padding' => 4, 'gap' => 2.5, 'qrMax' => 26, 'escudoW' => 14, 'escudoMaxH' => 18, 'name' => 9, 'id' => 8, 'labelPad' => 1.5, 'escudo' => true],
            16 => ['cols' => 4, 'rows' => 4, 'per' => 16, 'padding' => 3, 'gap' => 2, 'qrMax' => 22, 'escudoW' => 12, 'escudoMaxH' => 16, 'name' => 8, 'id' => 7.5, 'labelPad' => 1, 'escudo' => true],
            20 => ['cols' => 4, 'rows' => 5, 'per' => 20, 'padding' => 2.5, 'gap' => 1.5, 'qrMax' => 20, 'escudoW' => 11, 'escudoMaxH' => 15, 'name' => 7.5, 'id' => 7, 'labelPad' => 0.8, 'escudo' => true],
        ];
        $fmt = $formatMap[$formato ?? 8] ?? $formatMap[8];
        $porHoja = $fmt['per'];
        $pageW = 210;
        $pageH = 297;
        $cellH = ($pageH - (2 * $fmt['padding']) - (($fmt['rows'] - 1) * $fmt['gap'])) / $fmt['rows'];
        $cellW = ($pageW - (2 * $fmt['padding']) - (($fmt['cols'] - 1) * $fmt['gap'])) / $fmt['cols'];
        $textReserveMm = $porHoja >= 20 ? 12 : ($porHoja >= 16 ? 11.5 : 11);
        $qrMm = min(
            (float) $fmt['qrMax'],
            ($cellW - ($fmt['escudo'] ? (float) $fmt['escudoW'] + 1.5 : 0)) * ($fmt['escudo'] ? 0.92 : 0.82),
            max(16.0, $cellH - $textReserveMm)
        );
        $qrMm = round($qrMm, 1);
        $cellWStr = number_format($cellW, 2, '.', '');
        $cellHStr = number_format($cellH, 2, '.', '');
    @endphp
    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #eceff3;
            color: #0f172a;
        }
        .toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            justify-content: center;
            padding: 12px;
            background: #e2e8f0;
            border-bottom: 1px solid #cbd5e1;
        }
        .toolbar button {
            border: 0;
            background: #1d4ed8;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
        }
        .sheet {
            width: {{ $pageW }}mm;
            height: {{ $pageH }}mm;
            margin: 10px auto;
            padding: {{ $fmt['padding'] }}mm;
            background: #fff;
            box-shadow: 0 6px 20px rgba(15, 23, 42, .12);
            overflow: hidden;
        }
        .sheet-table {
            width: 100%;
            height: 100%;
            border-collapse: separate;
            border-spacing: {{ $fmt['gap'] }}mm;
            table-layout: fixed;
        }
        .sheet-table td {
            width: {{ $cellWStr }}mm;
            height: {{ $cellHStr }}mm;
            padding: {{ $fmt['labelPad'] }}mm;
            vertical-align: middle;
            text-align: center;
            overflow: hidden;
        }
        .label-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            gap: 0.6mm;
        }
        .label-name {
            margin: 0;
            font-size: {{ $fmt['name'] }}px;
            font-weight: 800;
            font-family: ui-monospace, monospace;
            color: #0f172a;
            max-width: 100%;
            text-align: center;
            letter-spacing: .02em;
            line-height: 1.1;
            word-break: break-all;
        }
        .label-id {
            margin: 0;
            font-size: {{ $fmt['id'] }}px;
            font-weight: 800;
            font-family: ui-monospace, monospace;
            letter-spacing: .02em;
            text-align: center;
            line-height: 1.1;
            max-width: 100%;
            word-break: break-all;
        }
        .qr-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1mm;
            width: 100%;
        }
        .qr-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 0;
        }
        .qr-col svg {
            width: {{ $qrMm }}mm !important;
            height: {{ $qrMm }}mm !important;
            display: block;
        }
        .escudo-col {
            flex: 0 0 {{ $fmt['escudoW'] }}mm;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .escudo-col img {
            width: {{ $fmt['escudoW'] }}mm;
            max-height: {{ $fmt['escudoMaxH'] }}mm;
            object-fit: contain;
            display: block;
        }
        .page-break {
            page-break-after: always;
            break-after: page;
        }
        @media print {
            @page {
                size: 210mm 297mm;
                margin: 0;
            }
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .toolbar { display: none !important; }
            .sheet {
                margin: 0 auto !important;
                box-shadow: none !important;
                width: {{ $pageW }}mm !important;
                height: {{ $pageH }}mm !important;
                padding: {{ $fmt['padding'] }}mm !important;
                page-break-after: always;
                break-after: page;
            }
            .page-break { page-break-after: always; break-after: page; }
        }
    </style>
</head>
@php
    $escudoCandidates = [
        public_path('img/municipalidad-chepica/escudo_chepica_sin_fondo.png'),
        public_path('img/municipalidad-chepica/escudo.png'),
        public_path('img/municipalidad-chepica/logo-marca.png'),
        public_path('images/escudo-chepica.png'),
        public_path('images/logo-municipalidad.png'),
    ];
    $escudoDataUri = null;
    foreach ($escudoCandidates as $escudoPath) {
        if (is_string($escudoPath) && is_readable($escudoPath)) {
            $bin = @file_get_contents($escudoPath);
            if ($bin !== false && $bin !== '') {
                $ext = strtolower((string) pathinfo($escudoPath, PATHINFO_EXTENSION));
                $mime = match ($ext) {
                    'jpg', 'jpeg' => 'image/jpeg',
                    'webp' => 'image/webp',
                    'gif' => 'image/gif',
                    default => 'image/png',
                };
                $escudoDataUri = 'data:'.$mime.';base64,'.base64_encode($bin);
                break;
            }
        }
    }

    $renderCelda = function (?array $etiqueta) use ($fmt, $escudoDataUri): string {
        if ($etiqueta === null) {
            return '<td aria-hidden="true"></td>';
        }

        $qrHtml = ! empty($etiqueta['qr_svg'])
            ? $etiqueta['qr_svg']
            : '<span style="font-size:9px;color:#b91c1c;font-weight:700;">Sin QR</span>';

        $serieHtml = ! empty($etiqueta['numero_serie'])
            ? '<div class="label-id">Nro serie '.e($etiqueta['numero_serie']).'</div>'
            : '';

        $escudoHtml = ($fmt['escudo'] && $escudoDataUri)
            ? '<div class="escudo-col"><img src="'.e($escudoDataUri).'" alt="Escudo municipal"></div>'
            : '';

        return '<td><div class="label-inner"><div class="qr-row"><div class="qr-col">'
            .$qrHtml
            .$serieHtml
            .'</div>'.$escudoHtml.'</div></div></td>';
    };
@endphp
<body>
<div class="toolbar">
    <button type="button" onclick="window.print()">Imprimir ({{ $porHoja }} por hoja)</button>
</div>

@foreach($etiquetas->chunk($porHoja) as $chunk)
    <section class="sheet">
        <table class="sheet-table" role="presentation">
            @php
                $filas = $chunk->values()->chunk($fmt['cols']);
                $filasNecesarias = $fmt['rows'];
            @endphp
            @for($r = 0; $r < $filasNecesarias; $r++)
                @php
                    $fila = $filas->get($r, collect());
                    $celdas = $fila->values();
                @endphp
                <tr>
                    @for($c = 0; $c < $fmt['cols']; $c++)
                        {!! $renderCelda($celdas->get($c)) !!}
                    @endfor
                </tr>
            @endfor
        </table>
    </section>
    @if(!$loop->last)
        <div class="page-break"></div>
    @endif
@endforeach
</body>
</html>
