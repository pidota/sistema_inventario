<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Oficina - {{ $oficina->nombre }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .qr-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        
        .header {
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #2c3e50;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .header h2 {
            color: #7f8c8d;
            font-size: 16px;
            font-weight: normal;
        }
        
        .qr-section {
            margin: 30px 0;
        }
        
        .qr-image-container {
            background: white;
            border: 3px solid #2c3e50;
            border-radius: 15px;
            padding: 20px;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .qr-image-container img {
            width: 300px;
            height: 300px;
            display: block;
        }
        
        .qr-title {
            color: #2c3e50;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .qr-subtitle {
            color: #7f8c8d;
            font-size: 16px;
            margin-bottom: 20px;
        }
        
        .info-section {
            background: #ecf0f1;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .info-item {
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .info-label {
            color: #2c3e50;
            font-weight: bold;
            font-size: 14px;
        }
        
        .info-value {
            color: #34495e;
            font-size: 14px;
        }
        
        .url-section {
            background: #3498db;
            color: white;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
        }
        
        .url-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .url-text {
            font-size: 12px;
            word-break: break-all;
            font-family: 'Courier New', monospace;
        }
        
        .footer {
            margin-top: 20px;
            color: #7f8c8d;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="qr-container">
        <div class="header">
            <h1>INFORMÁTICA Y TRANSPARENCIA</h1>
            <h2>Secretaría Municipal</h2>
        </div>
        
        <div class="qr-section">
            <div class="qr-image-container">
                <img src="{{ $qrImageUrl }}" alt="Código QR de la Oficina" />
            </div>
            <div class="qr-title">CÓDIGO QR DE OFICINA</div>
            <div class="qr-subtitle">Escanea con tu dispositivo móvil</div>
        </div>
        
        <div class="info-section">
            <div class="info-item">
                <span class="info-label">Oficina:</span>
                <span class="info-value">{{ $oficina->nombre }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Departamento:</span>
                <span class="info-value">{{ $oficina->departamento->nombre ?? 'Sin departamento' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Encargado:</span>
                <span class="info-value">{{ $oficina->encargado->name ?? 'Sin encargado' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Generado:</span>
                <span class="info-value">{{ $qrOficina->fecha_generacion->format('d/m/Y H:i') }}</span>
            </div>
        </div>
        
        <div class="url-section">
            <div class="url-title">URL para acceso manual:</div>
            <div class="url-text">{{ $qrOficina->url_publica }}</div>
        </div>
        
        <div class="footer">
            Este documento contiene información oficial del inventario de la oficina
        </div>
    </div>
</body>
</html>














