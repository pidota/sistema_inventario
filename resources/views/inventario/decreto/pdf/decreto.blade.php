<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Decreto {{ $decreto->numero_decreto ?: 'sin número' }}</title>
    <style>
        /* Márgenes: superior > altura cabecera fija para que no tape el cuerpo. */
        @page {
            margin: 132pt 24pt 38pt 26pt;
        }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10pt; color: #111; margin: 0; padding: 0; }
        /* Cabecera con logos en todas las hojas (Dompdf: position fixed + desplazamiento al margen superior). */
        #pdf-cabecera-fija-decreto {
            position: fixed;
            left: -26pt;
            right: -24pt;
            top: -132pt;
            margin: 0;
            box-sizing: border-box;
            padding: 14pt 0 6pt 0;
            height: 112pt;
            background: #fff;
            overflow: hidden;
        }
        table.header-logos {
            width: 100%;
            border-collapse: collapse;
            margin: 0 0 4px 0;
        }
        table.header-logos td { vertical-align: middle; }
        .header-logo-cell {
            width: 24%;
            text-align: center;
            vertical-align: middle;
            padding: 6pt 8pt 2pt 8pt;
        }
        .header-logo-cell-izq {
            padding: 6pt 4pt 2pt 14pt;
        }
        .header-logo-cell-der {
            text-align: right;
            padding: 6pt 0 2pt 6pt;
        }
        .header-centro-cell {
            width: 52%;
            text-align: center;
            vertical-align: middle;
            padding: 6pt 0 2pt 30pt;
        }
        .img-logo-cabecera {
            display: block;
            width: auto;
            border: 0;
        }
        .img-logo-escudo {
            height: 58pt;
            max-width: 82pt;
            margin: 0 auto 0 16pt;
        }
        .img-logo-marca {
            height: 50pt;
            max-width: 58pt;
            margin: 0 0 0 auto;
        }
        .texto-centro-institucion {
            font-size: 9.5pt;
            color: #5a5a5a;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            line-height: 1.25;
        }
        .texto-centro-secretaria {
            font-size: 9pt;
            color: #5a5a5a;
            margin-top: 4px;
        }
        .cabecera-decreto-pdf { position: relative; width: 100%; margin: 0; overflow: visible; }
        /* Helvetica (PDF base 14) ≈ Arial institucional; solo cabecera. Cuerpo en DejaVu Sans. */
        .cabecera-decreto-pdf .cabecera-texto-principal,
        .cabecera-decreto-pdf .cabecera-texto-secretaria {
            font-family: Helvetica, Arial, sans-serif;
        }
        #pdf-cuerpo-decreto {
            padding-top: 10pt;
        }
        .meta {
            text-align: right;
            margin: 0 0 5px 0;
            padding: 0 2pt 0 0;
            line-height: 1.35;
            font-size: 9.5pt;
        }
        .meta strong { font-size: inherit; font-weight: bold; }
        .meta .meta-hoy { display: block; margin: 2px 0 0 0; padding: 0; }
        h2 { font-size: 10pt; margin: 7px 0 3px 0; text-transform: uppercase; }
        .meta + h2 { margin-top: 4px; }
        .bloque { text-align: justify; line-height: 1.28; margin-bottom: 5px; }
        table.detalle { width: 100%; border-collapse: collapse; margin-top: 4px; font-size: 8.5pt; line-height: 1.15; }
        table.detalle th, table.detalle td { border: 1px solid #333; padding: 2px 4px; vertical-align: top; line-height: 1.15; }
        table.detalle th { text-align: center; font-weight: bold; text-transform: uppercase; padding: 2px 4px; font-size: 7.5pt; }
        .cierre { margin-top: 10px; text-align: center; font-weight: bold; font-size: 9.5pt; }
        .firmas { width: 100%; margin-top: 18px; }
        .firmas td { width: 50%; text-align: center; vertical-align: top; padding-top: 4px; }
        .firma-nombre { font-weight: bold; margin-top: 14px; font-size: 9.5pt; }
        .distribucion { margin-top: 14px; font-size: 8.5pt; line-height: 1.3; }
        .distribucion strong { display: block; margin-bottom: 2px; }
    </style>
</head>
<body>
    <div id="pdf-cabecera-fija-decreto" class="cabecera-decreto-pdf">
        <table class="header-logos" width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td class="header-logo-cell header-logo-cell-izq" align="center" valign="middle">
                    @if(! empty($escudo_data_uri))
                        <img src="{!! $escudo_data_uri !!}" alt="" class="img-logo-cabecera img-logo-escudo">
                    @endif
                </td>
                <td class="header-centro-cell" align="center" valign="middle">
                    <div class="cabecera-texto-principal" style="font-size:9.5pt;color:#6e7074;font-weight:bold;text-transform:uppercase;letter-spacing:0.04em;line-height:1.25;">ILUSTRE MUNICIPALIDAD DE CH&Eacute;PICA</div>
                    <div class="cabecera-texto-secretaria" style="font-size:9pt;color:#6e7074;margin-top:4px;">Secretar&iacute;a Municipal</div>
                </td>
                <td class="header-logo-cell header-logo-cell-der" align="right" valign="middle">
                    @if(! empty($logo_marca_data_uri))
                        <img src="{!! $logo_marca_data_uri !!}" alt="" class="img-logo-cabecera img-logo-marca">
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div id="pdf-cuerpo-decreto">
    <div class="meta">
        <strong>DECRETO ALCALDICIO N° {{ $decreto->numero_decreto ?: 'Por asignar' }}</strong><br>
        <strong>CH&Eacute;PICA,</strong> {{ $decreto->fecha_decreto?->format('d/m/Y') ?? 'Fecha por asignar' }}<br>
        <span class="meta-hoy"><strong>Hoy se decretó lo que sigue:</strong></span>
    </div>

    <h2>Considerando:</h2>
    <div class="bloque">{!! nl2br(e($decreto->considerando ?? '')) !!}</div>

    <h2>Vistos:</h2>
    <div class="bloque">{!! nl2br(e($decreto->vistos ?? '')) !!}</div>

    @php
        $filas = is_array($filas_bienes_pdf ?? null) ? $filas_bienes_pdf : (is_array($decreto->filas_bienes) ? $decreto->filas_bienes : []);
        usort($filas, fn ($a, $b) => ((int) ($a['orden'] ?? 0)) <=> ((int) ($b['orden'] ?? 0)));
        $marcadorTablaDecreto = '[[DETALLE_BIENES]]';
        $textoDecretoRaw = (string) ($decreto->decreto ?? '');
        $numFilasBienes = count($filas);
        $decretoInsertaTablaPorMarcador = $numFilasBienes > 0 && str_contains($textoDecretoRaw, $marcadorTablaDecreto);
        if ($decretoInsertaTablaPorMarcador) {
            $partesDecreto = explode($marcadorTablaDecreto, $textoDecretoRaw, 2);
            $decretoAntesTablaPdf = $partesDecreto[0];
            $decretoDespuesTablaPdf = $partesDecreto[1] ?? '';
        } else {
            $decretoAntesTablaPdf = str_replace($marcadorTablaDecreto, '', $textoDecretoRaw);
            $decretoDespuesTablaPdf = '';
        }
    @endphp

    <h2>Decreto:</h2>
    <div class="bloque">
        @if($decretoInsertaTablaPorMarcador)
            {!! nl2br(e($decretoAntesTablaPdf)) !!}
            @include('inventario.decreto.pdf._tabla_filas_bienes', ['filas' => $filas])
            {!! nl2br(e($decretoDespuesTablaPdf)) !!}
        @else
            {!! nl2br(e($decretoAntesTablaPdf)) !!}
            @if($numFilasBienes > 0)
                @include('inventario.decreto.pdf._tabla_filas_bienes', ['filas' => $filas])
            @endif
        @endif
    </div>

    <div class="cierre">{{ $decreto->textoPieCierrePdf() }}</div>

    <table class="firmas">
        <tr>
            <td>
                <div class="firma-nombre">{!! nl2br(e($decreto->textoPieFirmaSecretariaPdf())) !!}</div>
            </td>
            <td>
                <div class="firma-nombre">{!! nl2br(e($decreto->textoPieFirmaAlcaldePdf())) !!}</div>
            </td>
        </tr>
    </table>

    <div class="distribucion">
        <strong>Distribución:</strong><br>
        {!! nl2br(e($decreto->textoPieDistribucionPdf())) !!}
    </div>
    </div>

</body>
</html>
