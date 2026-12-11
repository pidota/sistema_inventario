<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>QR Oficina - {{ $oficina->nombre }}</title>
    <style>
        @media print {
            body {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                height: 100% !important;
                page-break-after: avoid !important;
                page-break-inside: avoid !important;
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
            }
            .no-print {
                display: none !important;
            }
            .container {
                border: none !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 20px !important;
                width: 100% !important;
                max-width: 500px !important;
                text-align: center !important;
                display: flex !important;
                flex-direction: column !important;
                justify-content: center !important;
                align-items: center !important;
            }
            .info {
                width: 100% !important;
                text-align: center !important;
                margin-bottom: 30px !important;
            }
            .info-item {
                font-size: 20px !important;
                text-align: center !important;
                margin: 10px 0 !important;
            }
            .qr-section {
                width: 100% !important;
                text-align: center !important;
                margin: 0 !important;
            }
            .qr-image {
                width: 350px !important;
                height: 350px !important;
                margin: 0 auto !important;
                display: block !important;
            }
            .qr-label {
                font-size: 48px !important;
                font-weight: bold !important;
                margin-top: 40px !important;
                text-align: center !important;
            }
        }

        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: white;
            min-height: 100vh;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            border: 2px solid #333;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background: white;
            text-align: center;
        }

        .info {
            margin: 20px 0;
        }

        .info-item {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .qr-section {
            margin: 30px 0;
        }

        .qr-image {
            width: 300px;
            height: 300px;
            border: 2px solid #333;
            margin: 20px auto;
            display: block;
        }

        .qr-label {
            font-size: 36px;
            font-weight: bold;
            color: #2c3e50;
            margin-top: 30px;
            text-align: center;
        }

        .print-btn {
            background: #007bff;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 20px 0;
            font-size: 16px;
            font-weight: bold;
        }

        .print-btn:hover {
            background: #0056b3;
        }

        .back-btn {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px 10px 10px 0;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .back-btn:hover {
            background: #545b62;
            color: white;
            text-decoration: none;
        }

        .controls {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="controls no-print">
        <a href="{{ route('inventario.productos.en-oficinas.detalle', $oficina) }}" class="back-btn">
            ← Volver
        </a>
        <button class="print-btn" type="button" onclick="window.print()">
            🖨️ Imprimir
        </button>
    </div>

    <div class="container">
        <div class="info">
            <div class="info-item">Oficina: {{ $oficina->nombre }}</div>
            <div class="info-item">Departamento: {{ $oficina->departamento->nombre ?? 'Sin departamento' }}</div>
        </div>

        <div class="qr-section">
            <img src="{{ $qrOficina->imagen_qr_url }}" alt="QR Code" class="qr-image">
            <div class="qr-label">Inventario</div>
        </div>
    </div>
</body>
</html>
