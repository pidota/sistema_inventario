<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Oficina - {{ $oficina->nombre }}</title>
    
    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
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
            .print-container { 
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
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 p-6">
    <!-- Controls -->
    <div class="no-print flex justify-center gap-4 mb-8">
        <a href="{{ route('director.qr.generar-qr-oficina') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 hover:shadow-lg hover:-translate-y-1 flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>
            Volver
        </a>
        <button onclick="window.print()" 
                class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 hover:shadow-lg hover:-translate-y-1 flex items-center">
            <i class="fas fa-print mr-2"></i>
            Imprimir QR
        </button>
    </div>
    
    <!-- QR Container -->
    <div class="print-container bg-white rounded-3xl shadow-2xl border border-gray-200 overflow-hidden max-w-2xl mx-auto">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8">
            <div class="text-center">
                <h1 class="text-2xl font-bold mb-2">{{ $oficina->nombre }}</h1>
                <p class="text-indigo-100">{{ $oficina->departamento->nombre ?? 'Sin departamento' }}</p>
            </div>
        </div>
        
        <!-- QR Section -->
        <div class="p-8 text-center">
            <div class="mb-6">
                <div class="inline-block bg-white p-6 rounded-2xl shadow-lg border border-gray-200">
                    <img src="{{ $qrOficina->imagen_qr_url }}" 
                         alt="QR Code" 
                         class="w-80 h-80 mx-auto border-4 border-gray-100 rounded-xl">
                </div>
            </div>
            
            <!-- Label -->
            <div class="bg-gradient-to-r from-gray-100 to-gray-200 rounded-xl p-4 inline-block">
                <h2 class="text-3xl font-bold text-gray-800 flex items-center justify-center">
                    <i class="fas fa-boxes mr-3 text-indigo-600"></i>
                    Inventario
                </h2>
            </div>
            
            <!-- Footer Info -->
            <div class="mt-8 text-sm text-gray-600">
                <p class="flex items-center justify-center">
                    <i class="fas fa-qrcode mr-2"></i>
                    Escanea este código para ver los productos de la oficina
                </p>
            </div>
        </div>
    </div>
</body>
</html>






