<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiqueta QR — {{ $producto->nombre }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            margin: 0;
            padding: 1.5rem;
            background: #f3f4f6;
            color: #111827;
        }
        .sheet {
            max-width: 420px;
            margin: 0 auto;
            background: #fff;
            border: 2px solid #1e293b;
            border-radius: 12px;
            padding: 1.25rem 1.5rem 1.5rem;
            text-align: center;
        }
        .logo-wrap {
            margin-bottom: 0.75rem;
        }
        .logo-wrap img {
            max-height: 64px;
            width: auto;
            max-width: 220px;
            object-fit: contain;
        }
        .logo-placeholder {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: #fff;
            font-weight: 800;
            font-size: 0.65rem;
            letter-spacing: 0.05em;
            line-height: 1.1;
            padding: 0.35rem;
        }
        h1.identificador-line {
            font-family: ui-monospace, monospace;
            font-size: 0.95rem;
            font-weight: 800;
            margin: 0.5rem 0 0.25rem;
            line-height: 1.35;
            color: #0f172a;
            letter-spacing: 0.02em;
            word-break: break-word;
        }
        .id-line {
            font-family: ui-monospace, monospace;
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0.35rem 0 1rem;
            letter-spacing: 0.02em;
            word-break: break-word;
        }
        .qr-wrap {
            display: flex;
            justify-content: center;
            margin: 0.5rem 0 1rem;
        }
        .qr-wrap svg {
            display: block;
            max-width: 100%;
            height: auto;
        }
        .hint {
            font-size: 0.7rem;
            color: #64748b;
            line-height: 1.4;
            margin-top: 0.75rem;
        }
        .actions {
            text-align: center;
            margin-top: 1.25rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #fff;
            background: #2563eb;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn:hover { background: #1d4ed8; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none !important; }
            .sheet {
                border: none;
                border-radius: 0;
                max-width: none;
                margin: 0;
                padding: 0.75rem;
            }
        }
    </style>
</head>
@php
    $logoRel = null;
    foreach ([
        'img/municipalidad-chepica/escudo_chepica_sin_fondo.png',
        'img/municipalidad-chepica/escudo.png',
        'img/municipalidad-chepica/logo-marca.png',
        'images/logo-municipalidad.png',
    ] as $candidate) {
        if (is_readable(public_path($candidate))) {
            $logoRel = $candidate;
            break;
        }
    }
    $logoUrl = $logoRel ? asset($logoRel) : null;
@endphp
<body>
    <div class="sheet">
        <div class="logo-wrap">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="Municipalidad">
            @else
                <span class="logo-placeholder">MUNICIPALIDAD</span>
            @endif
        </div>
        <div class="qr-wrap">
            @if(filled($qrSvg))
                {!! $qrSvg !!}
            @else
                <p style="color:#b91c1c;font-size:0.85rem;">No se pudo generar el código QR en este servidor.</p>
            @endif
        </div>
        @if($producto->numeroSerieEtiquetaImpresion())
            <div class="id-line">Nro serie {{ $producto->numeroSerieEtiquetaImpresion() }}</div>
        @endif
        <p class="hint">Escanee el código para ver la ficha pública del bien. Conserve esta etiqueta adherida al patrimonio.</p>
    </div>
    <div class="actions no-print">
        <button type="button" class="btn" onclick="window.print()">Imprimir</button>
    </div>
</body>
</html>
