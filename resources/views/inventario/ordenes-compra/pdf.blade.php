<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proceso de Compra - {{ $orden->numero_orden }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .document-title {
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .order-number {
            font-size: 14px;
            font-weight: bold;
        }
        
        .info-section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: bold;
            background-color: #f5f5f5;
            padding: 8px;
            border-left: 4px solid #007bff;
            margin-bottom: 15px;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .info-table td {
            border: 1px solid #ddd;
            padding: 8px;
            vertical-align: top;
        }
        
        .info-label {
            font-weight: bold;
            width: 30%;
            background-color: #f8f9fa;
        }
        
        .info-value {
            width: 70%;
        }
        
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .products-table th,
        .products-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        
        .products-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .products-table .text-right {
            text-align: right;
        }
        
        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .status-pendiente {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-recibida {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .footer {
            margin-top: 40px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        
        .signature-section {
            display: table;
            width: 100%;
            margin-top: 30px;
        }
        
        .signature-box {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            padding: 20px 10px;
            border: 1px solid #ddd;
            margin: 0 5px;
        }
        
        .signature-line {
            border-bottom: 1px solid #333;
            margin: 30px 0 10px 0;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 15px;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="company-name">MUNICIPALIDAD DE CHEPICA</div>
        <div class="document-title">PROCESO DE COMPRA</div>
        <div class="order-number">No. {{ $orden->numero_orden }}</div>
    </div>

    <!-- Información General -->
    <div class="info-section">
        <div class="section-title">INFORMACIÓN GENERAL</div>
        
        <table class="info-table">
            <tr>
                <td class="info-label">Número de Orden:</td>
                <td class="info-value">{{ $orden->numero_orden }}</td>
            </tr>
            <tr>
                <td class="info-label">Proveedor:</td>
                <td class="info-value">{{ $orden->proveedor->razon_social }}</td>
            </tr>
            <tr>
                <td class="info-label">Fecha de Orden:</td>
                <td class="info-value">{{ $orden->fecha_orden->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="info-label">Fecha de Entrega:</td>
                <td class="info-value">{{ $orden->fecha_entrega_esperada->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="info-label">Estado:</td>
                <td class="info-value">
                    <span class="status-badge status-{{ $orden->estado }}">
                        {{ $orden->estado == 'pendiente' ? 'PENDIENTE' : ($orden->estado == 'recibida' ? 'RECIBIDA' : strtoupper($orden->estado)) }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="info-label">Forma de Pago:</td>
                <td class="info-value">{{ $orden->forma_pago_texto }}</td>
            </tr>
            <tr>
                <td class="info-label">Total:</td>
                <td class="info-value"><strong>${{ number_format($orden->total, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td class="info-label">Creado por:</td>
                <td class="info-value">{{ $orden->usuario->name }}</td>
            </tr>
            @if($orden->fecha_aprobacion)
            <tr>
                <td class="info-label">Fecha de Aprobación:</td>
                <td class="info-value">{{ $orden->fecha_aprobacion->format('d/m/Y') }}</td>
            </tr>
            @endif
            @if($orden->direccion_despacho)
            <tr>
                <td class="info-label">Dirección de Despacho:</td>
                <td class="info-value">{{ $orden->direccion_despacho }}</td>
            </tr>
            @endif
            @if($orden->ciudad_despacho)
            <tr>
                <td class="info-label">Ciudad de Despacho:</td>
                <td class="info-value">{{ $orden->ciudad_despacho }}</td>
            </tr>
            @endif
            @if($orden->observaciones)
            <tr>
                <td class="info-label">Observaciones:</td>
                <td class="info-value">{{ $orden->observaciones }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Productos Solicitados -->
    <div class="info-section">
        <div class="section-title">PRODUCTOS SOLICITADOS</div>
        
        <table class="products-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 55%;">Descripción del Producto</th>
                    <th style="width: 10%;">Cantidad</th>
                    <th style="width: 15%;">Precio Unitario</th>
                    <th style="width: 15%;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orden->detalles as $index => $detalle)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $detalle->nombre_producto }}</strong>
                        @if($detalle->descripcion_producto)
                            <br><small>{{ $detalle->descripcion_producto }}</small>
                        @endif
                        @if($detalle->producto && $detalle->producto->codigo_barras)
                            <br><small><strong>Código:</strong> {{ $detalle->producto->codigo_barras }}</small>
                        @endif
                        @if($detalle->observaciones_producto)
                            <br><small><strong>Obs:</strong> {{ $detalle->observaciones_producto }}</small>
                        @endif
                    </td>
                    <td class="text-right">{{ $detalle->cantidad_solicitada }}</td>
                    <td class="text-right">${{ number_format($detalle->precio_unitario, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>${{ number_format($detalle->subtotal, 0, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="4" class="text-right"><strong>TOTAL:</strong></td>
                    <td class="text-right"><strong>${{ number_format($orden->total, 0, ',', '.') }}</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Información del Proveedor -->
    <div class="info-section page-break">
        <div class="section-title">INFORMACIÓN DEL PROVEEDOR</div>
        
        <table class="info-table">
            <tr>
                <td class="info-label">Razón Social:</td>
                <td class="info-value">{{ $orden->proveedor->razon_social }}</td>
            </tr>
            @if($orden->proveedor->rut)
            <tr>
                <td class="info-label">RUT:</td>
                <td class="info-value">{{ $orden->proveedor->rut }}</td>
            </tr>
            @endif
            @if($orden->proveedor->telefono)
            <tr>
                <td class="info-label">Teléfono:</td>
                <td class="info-value">{{ $orden->proveedor->telefono }}</td>
            </tr>
            @endif
            @if($orden->proveedor->email)
            <tr>
                <td class="info-label">Email:</td>
                <td class="info-value">{{ $orden->proveedor->email }}</td>
            </tr>
            @endif
            @if($orden->proveedor->direccion)
            <tr>
                <td class="info-label">Dirección:</td>
                <td class="info-value">{{ $orden->proveedor->direccion }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Footer con firmas -->
    <div class="footer">
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line"></div>
                <div><strong>SOLICITADO POR</strong></div>
                <div>{{ $orden->usuario->name }}</div>
            </div>
            <div class="signature-box">
                <div class="signature-line"></div>
                <div><strong>PROVEEDOR</strong></div>
                <div>{{ $orden->proveedor->razon_social }}</div>
            </div>
        </div>
        
        <div style="margin-top: 30px; text-align: center; font-size: 10px; color: #666;">
            <p>Documento generado el {{ now()->format('d/m/Y H:i') }} - Sistema de Inventario Municipal</p>
        </div>
    </div>
</body>
</html>
