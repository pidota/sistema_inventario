@extends('layouts.inventario')

@section('title', 'Detalles del Producto')
@section('page-title', 'Detalles del Producto')
@section('page-description', 'Información completa del producto y sus unidades relacionadas')

@section('content')
    @php
        $urlConsultaPublicaQr = route('qr.producto.publico.corto', [
            'producto' => $producto->id,
            'firma' => $producto->firmaQrPublica(),
        ]);
        $estaAsignado = $asignacionActiva !== null;
        $estaVencido = false;
        $tipoProducto = ($producto->tipo ?? 'tangible');
        if ($tipoProducto === 'intangible') {
            $fechaVencimiento = $producto->fecha_vencimiento_licencia;
        } else {
            $fechaVencimiento = $producto->fecha_vencimiento;
        }
        if ($fechaVencimiento && \Carbon\Carbon::parse($fechaVencimiento)->isPast()) {
            $estaVencido = true;
        }
        $estadosSinEtiquetaQr = ['dado_de_baja', 'pendiente_decreto_baja', 'donado', 'rematado'];
        $puedeImprimirEtiquetaQr = ! in_array((string) ($producto->estado ?? ''), $estadosSinEtiquetaQr, true);

        if ($producto->estado === 'pendiente_decreto_alta') {
            $estadoReal = 'pendiente_decreto_alta';
            $badgeClass = 'bg-sky-100 text-sky-700 ring-1 ring-sky-200';
            $estadoTexto = 'Pendiente decreto alta';
            $iconoEstado = 'file-signature';
        } elseif ($producto->estado === 'donado') {
            $estadoReal = 'donado';
            $badgeClass = 'bg-purple-100 text-purple-700 ring-1 ring-purple-200';
            $estadoTexto = 'Donado';
            $iconoEstado = 'hand-holding-heart';
        } elseif ($producto->estado === 'rematado') {
            $estadoReal = 'rematado';
            $badgeClass = 'bg-fuchsia-100 text-fuchsia-700 ring-1 ring-fuchsia-200';
            $estadoTexto = 'Rematado';
            $iconoEstado = 'gavel';
        } elseif ($producto->estado === 'pendiente_decreto_baja') {
            $estadoReal = 'pendiente_decreto_baja';
            $badgeClass = 'bg-orange-100 text-orange-900 ring-1 ring-orange-200';
            $estadoTexto = 'Pendiente decreto de baja';
            $iconoEstado = 'file-signature';
        } elseif ($producto->estado === 'dado_de_baja') {
            $estadoReal = 'dado_de_baja';
            $badgeClass = 'bg-red-100 text-red-700 ring-1 ring-red-200';
            $estadoTexto = 'Dado de baja (con decreto)';
            $iconoEstado = 'times-circle';
        } elseif ($producto->estado === 'reingresado') {
            $estadoReal = 'reingresado';
            $badgeClass = 'bg-cyan-100 text-cyan-800 ring-1 ring-cyan-200';
            $estadoTexto = 'Reingresado';
            $iconoEstado = 'redo';
        } elseif ($estaVencido) {
            $estadoReal = 'vencido';
            $badgeClass = 'bg-amber-100 text-amber-700 ring-1 ring-amber-200';
            $estadoTexto = 'Vencido';
            $iconoEstado = 'exclamation-triangle';
        } elseif ($estaAsignado) {
            $estadoReal = 'asignado';
            $badgeClass = 'bg-yellow-100 text-yellow-700 ring-1 ring-yellow-200';
            $estadoTexto = 'Asignado';
            $iconoEstado = 'user';
        } else {
            $estadoReal = 'disponible';
            $badgeClass = 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200';
            $estadoTexto = 'Disponible';
            $iconoEstado = 'check-circle';
        }
    @endphp

    @if(($producto->tipo ?? 'tangible') === 'intangible')
        <div class="mb-4">
            @include('inventario.productos.partials.resumen_asignacion', [
                'asignacionActiva' => $asignacionActiva ?? null,
                'variante' => 'tarjeta_clara',
            ])
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 lg:items-start gap-4">
        <!-- Información Principal -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4">
                <div class="flex items-start justify-center gap-3">
                    <div class="min-w-0 text-center">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Unidad en inventario</p>
                        <h1 class="mt-0.5 text-xl font-bold leading-tight text-slate-900 sm:text-2xl">{{ $producto->nombre }}</h1>
                        <div class="mt-2 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-xs text-slate-600">
                            <span class="inline-flex items-center gap-1 font-mono text-slate-700">
                                <i class="fas fa-hashtag opacity-70"></i>ID {{ $producto->id }}
                            </span>
                            <span class="hidden sm:inline text-slate-300">·</span>
                            <span class="inline-flex items-center gap-1">
                                <i class="fas fa-layer-group opacity-70"></i>
                                @if ($stock_info['total_unidades'] > 1)
                                    {{ $stock_info['total_unidades'] }} unidades con el mismo identificador
                                @else
                                    Unidad individual (una sola pieza)
                                @endif
                            </span>
                        </div>
                        <div class="mt-3 flex flex-wrap justify-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-slate-200">
                                <i class="fas fa-{{ ($producto->es_vehiculo ?? false) ? 'truck' : (($producto->tipo ?? 'tangible') == 'tangible' ? 'box' : 'cloud') }} mr-1.5 opacity-90"></i>
                                @if(($producto->es_vehiculo ?? false))
                                    Vehículo municipal
                                @else
                                    {{ ($producto->tipo ?? 'tangible') == 'tangible' ? 'Bien tangible' : 'Bien intangible' }}
                                @endif
                            </span>
                            @if(($producto->tipo ?? 'tangible') === 'tangible' && !($producto->es_vehiculo ?? false))
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ ($producto->es_fungible ?? false) ? 'bg-amber-100 text-amber-800 ring-1 ring-amber-200' : 'bg-cyan-100 text-cyan-800 ring-1 ring-cyan-200' }}">
                                    <i class="fas fa-{{ ($producto->es_fungible ?? false) ? 'droplet' : 'archive' }} mr-1.5"></i>
                                    {{ ($producto->es_fungible ?? false) ? 'Fungible' : 'No fungible' }}
                                </span>
                            @endif
                            @if(($producto->tipo ?? 'tangible') === 'tangible' && (bool) ($producto->es_hechizo ?? false))
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold bg-violet-100 text-violet-900 ring-1 ring-violet-200">
                                    <i class="fas fa-hammer mr-1.5"></i>
                                    Bien hechizo
                                </span>
                            @endif
                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClass }}">
                                <i class="fas fa-{{ $iconoEstado }} mr-1.5"></i>{{ $estadoTexto }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Información Básica del Producto -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4">
                <!-- Header de la Card -->
                <div class="flex items-center mb-3">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-2">
                        <i class="fas fa-info-circle text-white text-sm"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Información del Producto</h3>
                </div>

                <!-- Contenido de la Card -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <!-- Columna 1 -->
                    <div class="space-y-2">
                            <!-- ID del Producto -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-hashtag text-blue-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-blue-600">ID</span>
                                </div>
                            <div
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-800 text-white">
                                {{ $producto->id }}
                            </div>
                            </div>
                            
                            <!-- Código de Barras o Licencia -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i
                                    class="fas fa-{{ ($producto->tipo ?? 'tangible') == 'intangible' ? 'key' : 'barcode' }} text-green-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-green-600">
                                    @if (($producto->tipo ?? 'tangible') == 'intangible')
                                            Licencia
                                        @else
                                        Código
                                        @endif
                                    </span>
                                </div>
                            @if (($producto->tipo ?? 'tangible') == 'intangible')
                                <div
                                    class="font-mono text-xs bg-white border border-gray-200 rounded px-2 py-1 text-gray-800">
                                    {{ $producto->nro_licencia ?? 'Sin licencia' }}
                                </div>
                                @else
                                <div
                                    class="font-mono text-xs bg-white border border-gray-200 rounded px-2 py-1 text-gray-800">
                                    {{ $producto->codigo_barras ?? 'Sin Código' }}
                                </div>
                                @endif
                            </div>
                            
                        @if (($producto->tipo ?? 'tangible') == 'tangible')
                            <!-- Número de Serie -->
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-tag text-blue-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-blue-600">Serie</span>
                                </div>
                                @if ($producto->tieneNumeroSerieRealVisible())
                                    <div
                                        class="font-mono text-xs bg-white border border-gray-200 rounded px-2 py-1 text-gray-800">
                                        {{ $producto->numeroSerieParaMostrar() }}
                                    </div>
                                @else
                                    <div class="text-xs text-gray-500 italic">Sin serie</div>
                                @endif
                            </div>

                            @if(($producto->es_vehiculo ?? false))
                                <div class="bg-emerald-50 rounded-lg p-2 border border-emerald-100">
                                    <div class="flex items-center mb-1">
                                        <i class="fas fa-truck text-emerald-600 mr-1 text-xs"></i>
                                        <span class="text-xs font-medium text-emerald-700">Datos vehículo</span>
                                    </div>
                                    <div class="text-xs text-emerald-900 space-y-0.5">
                                        <div><strong>Patente:</strong> {{ $producto->patente ?? '—' }}</div>
                                        <div><strong>Tipo:</strong> {{ $producto->tipo_vehiculo ?? '—' }}</div>
                                        <div><strong>Año:</strong> {{ $producto->anio_fabricacion ?? '—' }}</div>
                                        <div><strong>Motor:</strong> {{ $producto->numero_motor ?? '—' }}</div>
                                        <div><strong>Chasis:</strong> {{ $producto->numero_chasis ?? '—' }}</div>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Número de Orden -->
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-receipt text-indigo-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-indigo-600">Orden</span>
                                </div>
                                @if ($producto->orden_compra_id && $producto->ordenCompra)
                                    <div
                                        class="font-mono text-xs bg-white border border-gray-200 rounded px-2 py-1 text-gray-800">
                                        {{ $producto->ordenCompra->numero_orden }}
                                    </div>
                                @else
                                    <div class="text-xs text-gray-500 italic">No asignada</div>
                                @endif
                            </div>
                            @endif
                        </div>
                        
                    <!-- Columna 2 -->
                    <div class="space-y-2">
                            <!-- Nombre del Producto -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-box text-yellow-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-yellow-600">Nombre</span>
                                </div>
                            <div class="font-semibold text-xs text-gray-900">{{ $producto->nombre }}</div>
                            </div>
                            
                            <!-- Descripción -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-align-left text-teal-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-teal-600">Descripción</span>
                                </div>
                            <div class="text-xs text-gray-700">{{ $producto->descripcion ?: 'Sin Descripción' }}</div>
                            </div>
                            
                            <!-- Marca -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-award text-red-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-red-600">Marca</span>
                                </div>
                            <div class="text-xs text-gray-700">{{ $producto->marca ?: 'Sin marca' }}</div>
                            </div>
                            
                        @if (filled($producto->lote))
                            <!-- Lote / acta (cualquier tipo) -->
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center justify-between gap-2 mb-1 flex-wrap">
                                    <div class="flex items-center">
                                        <i class="fas fa-layer-group text-gray-500 mr-1 text-xs"></i>
                                        <span class="text-xs font-medium text-gray-600">Lote / recepción</span>
                                    </div>
                                    <a href="{{ route('inventario.productos.ver-lote', $producto->lote) }}"
                                       class="inline-flex items-center gap-1 rounded-md bg-sky-600 px-2 py-0.5 text-[10px] font-semibold text-white hover:bg-sky-700">
                                        <i class="fas fa-file-signature text-[9px]"></i> Lote
                                    </a>
                                </div>
                                <div
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-500 text-white font-mono">
                                    {{ $producto->lote }}
                                </div>
                            </div>
                            @endif

                            @php
                                $depreciacionLineal = $producto->porcentajeYValorResidualLineal();
                                $mesesTranscurridosDep = $producto->mesesDesdeAdquisicion();
                                $precioCompraDep = is_numeric($producto->precio_compra) ? (float) $producto->precio_compra : null;
                                $valorResidualDep = is_array($depreciacionLineal) ? (float) ($depreciacionLineal['valor_residual'] ?? 0.0) : null;
                                $depreciacionAcumuladaDep = ($precioCompraDep !== null && $valorResidualDep !== null)
                                    ? max(0.0, $precioCompraDep - $valorResidualDep)
                                    : null;
                                $vidaMesesEfectivaDep = $producto->vidaUtilMesesEfectiva();
                            @endphp
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-calculator text-emerald-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-emerald-600">Depreciación (lineal)</span>
                                </div>
                                @if($depreciacionLineal && $precioCompraDep !== null)
                                    <div class="space-y-1">
                                        <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                            Residual: ${{ number_format($valorResidualDep ?? 0, 0, ',', '.') }}
                                        </div>
                                        <div class="text-[11px] text-gray-700">
                                            Deprec. acumulada: <strong>${{ number_format($depreciacionAcumuladaDep ?? 0, 0, ',', '.') }}</strong>
                                        </div>
                                        <div class="text-[11px] text-gray-600">
                                            {{ $mesesTranscurridosDep ?? 0 }}/{{ $vidaMesesEfectivaDep ?? 0 }} meses
                                        </div>
                                    </div>
                                @else
                                    <div class="text-xs text-gray-500 italic">
                                        N/A (tangible, precio, vida útil en meses y fecha de adquisición o del lote)
                                    </div>
                                @endif
                            </div>

                            @if(($producto->tipo ?? 'tangible') === 'tangible')
                                @include('inventario.productos.partials.ficha-imagen-thumb', ['producto' => $producto])
                            @endif
                        </div>
                        
                    <!-- Columna 3 -->
                    <div class="space-y-2">
                            <!-- Precio de Compra -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-dollar-sign text-green-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-green-600">Precio</span>
                                </div>
                            @if ($producto->precio_compra)
                                <div
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-500 text-white">
                                    ${{ number_format($producto->precio_compra, 0, ',', '.') }}
                                </div>
                                @else
                                <div class="text-xs text-gray-500 italic">Sin precio</div>
                                @endif
                            </div>
                            
                            <!-- Fecha de Creación -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-calendar-plus text-purple-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-purple-600">Creado</span>
                                </div>
                            <div
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-500 text-white">
                                {{ $producto->created_at->format('d/m/Y') }}
                            </div>
                            </div>
                            
                            <!-- Última Actualización -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-clock text-blue-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-blue-600">Actualizado</span>
                                </div>
                            <div
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-500 text-white">
                                {{ $producto->updated_at->format('d/m/Y') }}
                            </div>
                            </div>
                            
                            @if($producto->fecha_vencimiento)
                            <!-- Fecha de Vencimiento -->
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-calendar-times text-red-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-red-600">Vencimiento</span>
                                </div>
                                <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-500 text-white">
                                    {{ $producto->fecha_vencimiento->format('d/m/Y') }}
                                </div>
                                @php
                                    $diasRestantes = (int) floor(now()->diffInDays($producto->fecha_vencimiento, false));
                                @endphp
                                @if($producto->fecha_vencimiento->isPast())
                                    <div class="mt-1">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-exclamation-triangle mr-0.5"></i>Vencido {{ abs($diasRestantes) }}d
                                        </span>
                                    </div>
                                @elseif($diasRestantes <= 7)
                                    <div class="mt-1">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-0.5"></i>{{ $diasRestantes }}d
                                        </span>
                                    </div>
                                @elseif($diasRestantes <= 30)
                                    <div class="mt-1">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-info-circle mr-0.5"></i>{{ $diasRestantes }}d
                                        </span>
                                    </div>
                                @else
                                    <div class="mt-1">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-0.5"></i>{{ $diasRestantes }}d
                                        </span>
                            </div>
                            @endif
                        </div>
                            @endif
                            
                            @php
                                $vidaMesesEfectiva = $producto->vidaUtilMesesEfectiva();
                            @endphp
                            @if($vidaMesesEfectiva !== null)
                            <!-- Vida útil (categoría o producto) -->
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-hourglass-half text-orange-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-orange-600">Vida útil (referencia)</span>
                    </div>
                                <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-orange-500 text-white">
                                    {{ $vidaMesesEfectiva }} {{ $vidaMesesEfectiva === 1 ? 'mes' : 'meses' }}
                                </div>
                                <p class="text-[10px] text-gray-500 mt-1 leading-tight">
                                    @if($producto->categoria && $producto->categoria->vida_util_meses !== null && $producto->categoria->vida_util_meses === $vidaMesesEfectiva)
                                        Según categoría «{{ $producto->categoria->nombre }}».
                                    @elseif($producto->vida_util)
                                        Valor registrado en el producto (histórico).
                                    @endif
                                </p>
                            </div>
                            @endif

                        </div>

                        @if(($producto->tipo ?? 'tangible') === 'tangible' && (bool) ($producto->es_hechizo ?? false))
                        <div class="md:col-span-3 mt-1 flex flex-col gap-2 rounded-xl border border-violet-300 bg-gradient-to-r from-violet-50 to-white p-3 sm:flex-row sm:items-center sm:gap-3">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-violet-600 text-white shadow-sm">
                                <i class="fas fa-hammer text-lg" aria-hidden="true"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-violet-950">Bien hechizo</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-violet-900/90">
                                    Este bien fue confeccionado en taller o maestranza (municipal o externa), según el procedimiento de inventario.
                                    Revisa la <strong>descripción</strong> y las <strong>observaciones</strong> para el detalle del origen.
                                </p>
                            </div>
                        </div>
                        @endif
                </div>
            </div>

            <!-- Información específica para productos intangibles -->
            @if (($producto->tipo ?? 'tangible') == 'intangible')
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4">
                    <!-- Header de la Card -->
                    <div class="flex items-center mb-3">
                        <div
                            class="w-8 h-8 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-cloud text-white text-sm"></i>
                </div>
                        <h3 class="text-lg font-semibold text-gray-900">Información de Licencia</h3>
                    </div>

                    <!-- Contenido de la Card -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                            <!-- Tipo de Licencia -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-key text-purple-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-purple-600">Tipo</span>
                                </div>
                            @if ($producto->tipo_licencia)
                                    @switch($producto->tipo_licencia)
                                        @case('named_user')
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Named User</span>
                                            @break

                                        @case('concurrente')
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Concurrente</span>
                                            @break

                                        @case('dispositivo')
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Por Dispositivo</span>
                                            @break

                                        @default
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">{{ $producto->tipo_licencia }}</span>
                                    @endswitch
                                @else
                                <div class="text-xs text-gray-500 italic">No especificado</div>
                                @endif
                        </div>
                        
                        @if ($producto->tipo_licencia === 'concurrente')
                            <!-- Usuarios Concurrentes -->
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-users text-teal-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-teal-600">Concurrentes</span>
                                </div>
                                <div class="flex items-center gap-1 mb-0.5">
                                    <span
                                        class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">{{ $producto->usuarios_asignados ?? 0 }}</span>
                                    <span class="text-gray-400 text-xs">/</span>
                                    <span
                                        class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $producto->usuarios_permitidos }}</span>
                                </div>
                                <div class="text-xs text-gray-500">Asig./Perm.</div>
                        </div>
                        @endif
                        
                            <!-- Fecha de Adquisición -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-calendar-plus text-yellow-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-yellow-600">Adquisición</span>
                                </div>
                            @if ($producto->fecha_adquisicion)
                                <div
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    {{ $producto->fecha_adquisicion->format('d/m/Y') }}
                                </div>
                                @else
                                <div class="text-xs text-gray-500 italic">No especificada</div>
                                @endif
                        </div>
                        
                            <!-- Fecha de Vencimiento -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-1">
                                <i class="fas fa-calendar-times text-red-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-red-600">Vencimiento</span>
                                </div>
                            @if ($producto->fecha_vencimiento_licencia)
                                <div class="mb-1">
                                    <div
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        {{ $producto->fecha_vencimiento_licencia->format('d/m/Y') }}
                                    </div>
                                    </div>
                                    @php
                                        $tiempoRestante = $producto->tiempoRestanteLicencia();
                                    @endphp
                                @if ($tiempoRestante)
                                    <div class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
                                        id="tiempo-restante-licencia-detalle"
                                        data-fecha-vencimiento="{{ $producto->fecha_vencimiento_licencia->format('Y-m-d H:i:s') }}">
                                            {{ $tiempoRestante }}
            </div>
                                    @endif
                                @else
                                <div class="text-xs text-gray-500 italic">No especificada</div>
                                @endif
                            </div>
                        </div>
                                </div>
                                @endif

            <!-- Información de Ubicación (solo para productos tangibles) -->
            @if (($producto->tipo ?? 'tangible') == 'tangible')
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4">
                    <!-- Header de la Card -->
                    <div class="flex items-center mb-3">
                        <div
                            class="w-8 h-8 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-map-marker-alt text-white text-sm"></i>
                </div>
                        <h3 class="text-lg font-semibold text-gray-900">Ubicación y Asignación</h3>
            </div>

                    <!-- Contenido de la Card -->
                    @if (in_array($producto->estado, ['dado_de_baja', 'pendiente_decreto_baja', 'rematado'], true))
                        <!-- Producto fuera de circulación, rematado o pendiente de decreto de baja -->
                        <div class="{{ $producto->estado === 'rematado' ? 'bg-fuchsia-50 border-fuchsia-400' : ($producto->estado === 'pendiente_decreto_baja' ? 'bg-orange-50 border-orange-400' : 'bg-red-50 border-red-400') }} border-l-4 p-2 mb-3 rounded-r-lg">
                            <div class="flex items-center">
                                <i class="fas {{ $producto->estado === 'rematado' ? 'fa-gavel text-fuchsia-600' : ($producto->estado === 'pendiente_decreto_baja' ? 'fa-file-signature text-orange-600' : 'fa-ban text-red-600') }} mr-1 text-xs"></i>
                                <span class="{{ $producto->estado === 'rematado' ? 'text-fuchsia-900' : ($producto->estado === 'pendiente_decreto_baja' ? 'text-orange-900' : 'text-red-800') }} font-medium text-xs">
                                    @if ($producto->estado === 'rematado')
                                        Producto en remate público - no disponible para asignación
                                    @elseif ($producto->estado === 'pendiente_decreto_baja')
                                        Baja registrada en inventario — pendiente formalización con decreto de baja
                                    @else
                                        Producto no disponible - Dado de baja (decreto registrado)
                                    @endif
                                </span>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-2">
                            <!-- Estado del Producto -->
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-info-circle {{ $producto->estado === 'rematado' ? 'text-fuchsia-500' : ($producto->estado === 'pendiente_decreto_baja' ? 'text-orange-500' : 'text-red-500') }} mr-1 text-xs"></i>
                                    <span class="text-xs font-medium {{ $producto->estado === 'rematado' ? 'text-fuchsia-700' : ($producto->estado === 'pendiente_decreto_baja' ? 'text-orange-700' : 'text-red-600') }}">Estado</span>
                                </div>
                                @if ($producto->estado === 'rematado')
                                    <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-fuchsia-100 text-fuchsia-800">
                                        <i class="fas fa-gavel mr-0.5"></i>Rematado
                                    </div>
                                @elseif ($producto->estado === 'pendiente_decreto_baja')
                                    <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-900">
                                        <i class="fas fa-file-signature mr-0.5"></i>Pendiente decreto de baja
                                    </div>
                                @else
                                    <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-ban mr-0.5"></i>Dado de Baja
                                    </div>
                                @endif
                            </div>
                        </div>
                    @elseif ($asignacionActiva && $asignacionActiva->oficina)
                        <!-- Producto asignado a oficina -->
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-2 mb-3 rounded-r-lg">
                            <div class="flex items-center">
                                <i class="fas fa-building text-yellow-600 mr-1 text-xs"></i>
                                <span class="text-yellow-800 font-medium text-xs">Asignado a oficina: {{ $asignacionActiva->oficina->nombre }}</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-user-tie text-green-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-green-600">Encargado</span>
                                </div>
                                <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-user mr-0.5"></i>{{ $asignacionActiva->oficina->encargado->name ?? '—' }}
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-sitemap text-violet-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-violet-600">Departamento</span>
                                </div>
                                @if ($asignacionActiva->oficina->departamento)
                                    <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-violet-100 text-violet-800">
                                        {{ $asignacionActiva->oficina->departamento->nombre }}
                                    </div>
                                @else
                                    <div class="text-xs text-gray-500 italic">Sin departamento</div>
                                @endif
                            </div>
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-building text-blue-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-blue-600">Oficina</span>
                                </div>
                                <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-building mr-0.5"></i>{{ $asignacionActiva->oficina->nombre }}
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Producto No Asignado -->
                        @php
                            // Verificar si está vencido
                            $tipoProducto = ($producto->tipo ?? 'tangible');
                            $fechaVencimiento = null;
                            if ($tipoProducto === 'intangible') {
                                $fechaVencimiento = $producto->fecha_vencimiento_licencia;
                            } else {
                                $fechaVencimiento = $producto->fecha_vencimiento;
                            }
                            $estaVencido = $fechaVencimiento && \Carbon\Carbon::parse($fechaVencimiento)->isPast();
                        @endphp
                        
                        @if($estaVencido)
                            <div class="bg-orange-50 border-l-4 border-orange-400 p-2 mb-3 rounded-r-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-orange-600 mr-1 text-xs"></i>
                                    <span class="text-orange-800 font-medium text-xs">Producto vencido - No se puede asignar</span>
                                </div>
                            </div>
                        @elseif(($producto->estado ?? null) === 'pendiente_decreto_alta')
                            <div class="bg-sky-50 border-l-4 border-sky-400 p-2 mb-3 rounded-r-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-file-signature text-sky-600 mr-1 text-xs"></i>
                                    <span class="text-sky-800 font-medium text-xs">Pendiente decreto de alta - Debe decretarse antes de asignar</span>
                                </div>
                            </div>
                        @else
                            <div class="bg-green-50 border-l-4 border-green-400 p-2 mb-3 rounded-r-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-600 mr-1 text-xs"></i>
                                    <span class="text-green-800 font-medium text-xs">Producto disponible - No asignado</span>
                                </div>
                            </div>
                        @endif
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                <!-- Ubicación Física -->
                            <div class="bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-map-marker-alt text-gray-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-gray-600">Ubicación Física</span>
                                    </div>
                                @if ($producto->ubicacion_fisica)
                                    <div
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        <i class="fas fa-map-marker-alt mr-0.5"></i>{{ $producto->ubicacion_fisica }}
                                        </div>
                                    @else
                                    <div class="text-xs text-gray-500 italic">Sin ubicación</div>
                                    @endif
                            </div>
                            @if($producto->departamento)
                                <div class="bg-gray-50 rounded-lg p-2">
                                    <div class="flex items-center mb-1">
                                        <i class="fas fa-sitemap text-gray-500 mr-1 text-xs"></i>
                                        <span class="text-xs font-medium text-gray-600">Departamento (bien)</span>
                                    </div>
                                    <div class="text-xs font-medium text-gray-800">{{ $producto->departamento->nombre }}</div>
                                </div>
                            @endif
                            @if($producto->oficina)
                                <div class="bg-gray-50 rounded-lg p-2 md:col-span-2">
                                    <div class="flex items-center mb-1">
                                        <i class="fas fa-building text-gray-500 mr-1 text-xs"></i>
                                        <span class="text-xs font-medium text-gray-600">Oficina (bien)</span>
                                    </div>
                                    <div class="text-xs font-medium text-gray-800">{{ $producto->oficina->nombre }}</div>
                                </div>
                            @endif
                        </div>
                    @endif
            </div>
            @endif


            <!-- Observaciones Individuales -->
            @if ($producto->observaciones_individual)
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4">
                    <!-- Header de la Card -->
                    <div class="flex items-center mb-3">
                        <div
                            class="w-8 h-8 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-sticky-note text-white text-sm"></i>
                </div>
                        <h3 class="text-lg font-semibold text-gray-900">Observaciones</h3>
                        </div>

                    <!-- Contenido de la Card -->
                    <div class="bg-gray-50 rounded-lg p-2">
                        <div class="flex items-center mb-1">
                            <i class="fas fa-comment-alt text-gray-500 mr-1 text-xs"></i>
                            <span class="text-xs font-medium text-gray-600">Notas</span>
                    </div>
                        <div class="text-xs text-gray-700 italic leading-relaxed">{{ $producto->observaciones_individual }}</div>
                </div>
            </div>
            @endif
        </div>

        <!-- Panel Lateral -->
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4">
                <h3 class="text-sm font-semibold text-gray-700 mb-3 uppercase tracking-wide">Acciones</h3>
                <div class="grid w-full grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-1">
                    <a href="{{ route('inventario.productos.edit', [$producto, 'individual']) }}?retorno={{ urlencode(request()->fullUrl()) }}"
                        class="inline-flex min-h-[2.25rem] w-full items-center justify-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-2 text-xs font-semibold text-blue-700 shadow-sm transition hover:bg-blue-100 [&_i]:text-blue-700">
                        <i class="fas fa-edit"></i>Editar
                    </a>
                    <a href="{{ $urlConsultaPublicaQr }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex min-h-[2.25rem] w-full items-center justify-center gap-1.5 rounded-lg border border-violet-200 bg-violet-50 px-2.5 py-2 text-xs font-semibold text-violet-800 shadow-sm transition hover:bg-violet-100 [&_i]:text-violet-800">
                        <i class="fas fa-qrcode"></i>Vista pública (QR)
                    </a>
                    @if($puedeImprimirEtiquetaQr)
                        <a href="{{ route('inventario.productos.imprimir-qr-bien', $producto) }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex min-h-[2.25rem] w-full items-center justify-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-2 text-xs font-semibold text-emerald-800 shadow-sm transition hover:bg-emerald-100 [&_i]:text-emerald-800">
                            <i class="fas fa-print"></i>Imprimir etiqueta QR
                        </a>
                    @endif
                    @if(filled($producto->lote))
                        <a href="{{ route('inventario.productos.ver-lote', $producto->lote) }}"
                            class="inline-flex min-h-[2.25rem] w-full items-center justify-center gap-1.5 rounded-lg border border-cyan-200 bg-cyan-50 px-2.5 py-2 text-xs font-semibold text-cyan-700 shadow-sm transition hover:bg-cyan-100 [&_i]:text-cyan-700">
                            <i class="fas fa-file-signature"></i>Ver lote
                        </a>
                    @endif
                    <button type="button" onclick="history.back()"
                        class="inline-flex min-h-[2.25rem] w-full cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100 [&_i]:text-slate-700">
                        <i class="fas fa-arrow-left"></i>Volver
                    </button>
                </div>
                @if($puedeImprimirEtiquetaQr)
                    <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-gray-100 pt-3">
                        <span class="text-[10px] font-semibold uppercase tracking-wide text-gray-500">Etiqueta física</span>
                        <x-etiqueta-qr-estado-badge :producto="$producto" size="md" />
                    </div>
                @endif
            </div>

            <!-- Información de Stock -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4">
                <!-- Header de la Card -->
                <div class="flex items-center mb-3">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center mr-2">
                        <i
                            class="fas fa-{{ ($producto->tipo ?? 'tangible') == 'tangible' ? 'warehouse' : 'cloud' }} text-white text-sm"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">
                        @if (($producto->tipo ?? 'tangible') == 'intangible')
                            Licencia
                        @else
                            @if ($stock_info['total_unidades'] > 1)
                                Stock
                            @else
                                Stock
                            @endif
                        @endif
                    </h3>
                </div>

                <!-- Contenido de la Card -->
                @if (($producto->tipo ?? 'tangible') == 'intangible')
                        <!-- Información para productos intangibles -->
                        <div class="text-center">
                        @if ($producto->tipo_licencia === 'concurrente')
                            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-3">
                                <div
                                    class="w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-users text-white text-lg"></i>
                                </div>
                                <div class="text-xl font-bold text-yellow-800 mb-1">
                                    {{ $producto->usuarios_asignados ?? 0 }}/{{ $producto->usuarios_permitidos }}</div>
                                <div class="text-xs font-medium text-yellow-700 mb-2">Concurrentes</div>
                                @php
                                    $disponibles =
                                        $producto->usuarios_permitidos - ($producto->usuarios_asignados ?? 0);
                                        @endphp
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $disponibles > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $disponibles }} disp.
                                        </span>
                                </div>
                            @elseif($producto->tipo_licencia === 'named_user')
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-3">
                                <div
                                    class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-user text-white text-lg"></i>
                                    </div>
                                <div class="text-xl font-bold text-blue-800 mb-1">1</div>
                                <div class="text-xs font-medium text-blue-700">Usuario Específico</div>
                                </div>
                            @elseif($producto->tipo_licencia === 'dispositivo')
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-3">
                                <div
                                    class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-desktop text-white text-lg"></i>
                                    </div>
                                <div class="text-xl font-bold text-purple-800 mb-1">1</div>
                                <div class="text-xs font-medium text-purple-700">Por Dispositivo</div>
                                </div>
                            @else
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-3">
                                <div
                                    class="w-10 h-10 bg-gray-500 rounded-full flex items-center justify-center mx-auto mb-2">
                                    <i class="fas fa-question text-white text-lg"></i>
                                    </div>
                                <div class="text-xl font-bold text-gray-800 mb-1">-</div>
                                <div class="text-xs font-medium text-gray-700">Sin tipo</div>
                                </div>
                            @endif
                            
                        @if ($producto->fecha_vencimiento_licencia)
                            <div class="mt-3 bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-calendar-times text-red-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-red-600">Vencimiento</span>
                                    </div>
                                <div class="text-sm font-bold text-gray-900 mb-1">
                                    {{ $producto->fecha_vencimiento_licencia->format('d/m/Y') }}</div>
                                    @php
                                        $diasRestantes = $producto->diasRestantesLicencia();
                                    @endphp
                                @if ($diasRestantes !== null)
                                    @if ($diasRestantes < 0)
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Vencida</span>
                                        @elseif($diasRestantes <= 7)
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Crítica</span>
                                        @elseif($diasRestantes <= 30)
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Por vencer</span>
                                        @else
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Vigente</span>
                                        @endif
                                    @endif
                                </div>
                            @endif
                            
                        @if ($producto->fecha_adquisicion)
                            <div class="mt-2 bg-gray-50 rounded-lg p-2">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-calendar-plus text-green-500 mr-1 text-xs"></i>
                                    <span class="text-xs font-medium text-green-600">Adquisición</span>
                                </div>
                                <div class="text-sm font-bold text-gray-900">
                                    {{ $producto->fecha_adquisicion->format('d/m/Y') }}</div>
                            </div>
                            @endif
                        </div>
                    @else
                    <!-- Información para productos tangibles -->
                        <div class="text-center">
                        @if ($stock_info['total_unidades'] > 1)
                            <!-- Estadísticas totales de todos los productos con el mismo Código de barras -->
                            <div class="bg-blue-50 border-l-4 border-blue-400 p-2 mb-2 rounded-r-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-barcode text-blue-600 mr-1 text-xs"></i>
                                    <span class="text-blue-800 font-medium text-xs">
                                        <strong>{{ $stock_info['total_unidades'] }} unidades</strong> - Código:
                                        <span class="font-mono">{{ $producto->codigo_barras }}</span>
                                    </span>
                                </div>
                                    </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-2 text-center">
                                    <div
                                        class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-1">
                                        <i class="fas fa-boxes text-white text-xs"></i>
                                </div>
                                    <div class="text-lg font-bold text-blue-800 mb-0.5">{{ $stock_info['total_unidades'] }}
                                </div>
                                    <div class="text-xs font-medium text-blue-700">Total</div>
                            </div>
                                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-2 text-center">
                                    <div
                                        class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-1">
                                        <i class="fas fa-check-circle text-white text-xs"></i>
                                    </div>
                                    <div class="text-lg font-bold text-green-800 mb-0.5">{{ $stock_info['disponibles'] }}
                                        </div>
                                    <div class="text-xs font-medium text-green-700">Disp.</div>
                                </div>
                                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-2 text-center">
                                    <div
                                        class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-1">
                                        <i class="fas fa-user-check text-white text-xs"></i>
                                </div>
                                    <div class="text-lg font-bold text-yellow-800 mb-0.5">{{ $stock_info['asignados'] }}
                            </div>
                                    <div class="text-xs font-medium text-yellow-700">Asig.</div>
                            </div>
                                <div class="rounded-lg p-2 text-center" style="background: linear-gradient(145deg, #ecfeff 0%, #cffafe 100%); border: 1px solid #67e8f9;">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center mx-auto mb-1" style="background: linear-gradient(145deg, #0891b2 0%, #0e7490 100%);">
                                        <i class="fas fa-redo text-white text-xs"></i>
                                    </div>
                                    <div class="text-lg font-bold mb-0.5" style="color:#0e7490;">{{ $stock_info['reingresados'] ?? 0 }}</div>
                                    <div class="text-xs font-medium" style="color:#155e75;">Reing.</div>
                                </div>
                                <div class="rounded-lg p-2 text-center" style="background: linear-gradient(145deg, #e0f2fe 0%, #bae6fd 100%); border: 1px solid #7dd3fc;">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center mx-auto mb-1" style="background: linear-gradient(145deg, #0284c7 0%, #0369a1 100%);">
                                        <i class="fas fa-file-signature text-white text-xs"></i>
                                    </div>
                                    <div class="text-lg font-bold mb-0.5" style="color:#075985;">{{ $stock_info['pendientes_decreto_alta'] ?? 0 }}</div>
                                    <div class="text-xs font-medium" style="color:#0369a1;">Pend. dec. alta</div>
                                </div>
                                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-2 text-center">
                                    <div
                                        class="w-8 h-8 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-1">
                                        <i class="fas fa-file-signature text-white text-xs"></i>
                                </div>
                                    <div class="text-lg font-bold text-orange-900 mb-0.5">{{ $stock_info['pendientes_decreto_baja'] ?? 0 }}
                            </div>
                                    <div class="text-xs font-medium text-orange-800">Pend.dec. baja</div>
                        </div>
                                <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-2 text-center">
                                    <div
                                        class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center mx-auto mb-1">
                                        <i class="fas fa-times-circle text-white text-xs"></i>
                                </div>
                                    <div class="text-lg font-bold text-red-800 mb-0.5">{{ $stock_info['dados_de_baja'] ?? 0 }}
                            </div>
                                    <div class="text-xs font-medium text-red-700">Baja def.</div>
                        </div>
                                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-2 text-center">
                                    <div
                                        class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-1">
                                        <i class="fas fa-hand-holding-heart text-white text-xs"></i>
            </div>
                                    <div class="text-lg font-bold text-purple-800 mb-0.5">{{ $stock_info['donados'] ?? 0 }}
                </div>
                                    <div class="text-xs font-medium text-purple-700">Don.</div>
                                        </div>
                                <div class="rounded-lg p-2 text-center" style="background: linear-gradient(145deg, #fce7f3 0%, #fbcfe8 100%); border: 1px solid #f9a8d4;">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center mx-auto mb-1" style="background: linear-gradient(145deg, #db2777 0%, #be185d 100%);">
                                        <i class="fas fa-gavel text-white text-xs"></i>
                                    </div>
                                    <div class="text-lg font-bold mb-0.5" style="color:#9d174d;">{{ $stock_info['rematados'] ?? 0 }}</div>
                                    <div class="text-xs font-medium" style="color:#be185d;">Rem.</div>
                                </div>
                                    </div>
                                @else
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mb-2">
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-2 text-center">
                                    <div class="text-lg font-bold text-blue-800">1</div>
                                    <div class="text-xs font-medium text-blue-700">Total</div>
                                </div>
                                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-2 text-center">
                                    <div class="text-lg font-bold text-green-800">{{ $stock_info['disponibles'] }}</div>
                                    <div class="text-xs font-medium text-green-700">Disp.</div>
                                </div>
                                <div class="rounded-lg p-2 text-center" style="background: linear-gradient(145deg, #ecfeff 0%, #cffafe 100%); border: 1px solid #67e8f9;">
                                    <div class="text-lg font-bold" style="color:#0e7490;">{{ $stock_info['reingresados'] ?? 0 }}</div>
                                    <div class="text-xs font-medium" style="color:#155e75;">Reing.</div>
                                </div>
                                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-2 text-center">
                                    <div class="text-lg font-bold text-yellow-800">{{ $stock_info['asignados'] }}</div>
                                    <div class="text-xs font-medium text-yellow-700">Asig.</div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Estado del producto actual (esta unidad específica) -->
                        <div class="bg-gray-50 rounded-lg p-2">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-info-circle text-blue-500 mr-1 text-xs"></i>
                                <span class="text-xs font-medium text-blue-600">Estado</span>
                                </div>
                            @php
                                // Usar el estado calculado anteriormente
                                $estadoActual = $estadoReal ?? 'disponible';
                                $badgeColor = '';
                                $iconoEstadoActual = '';

                                switch ($estadoActual) {
                                    case 'pendiente_decreto_alta':
                                        $badgeColor = 'bg-sky-100 text-sky-800';
                                        $iconoEstadoActual = 'file-signature';
                                        break;
                                    case 'donado':
                                        $badgeColor = 'bg-purple-100 text-purple-800';
                                        $iconoEstadoActual = 'hand-holding-heart';
                                        break;
                                    case 'rematado':
                                        $badgeColor = 'bg-fuchsia-100 text-fuchsia-800';
                                        $iconoEstadoActual = 'gavel';
                                        break;
                                    case 'dado_de_baja':
                                        $badgeColor = 'bg-red-100 text-red-800';
                                        $iconoEstadoActual = 'times-circle';
                                        break;
                                    case 'pendiente_decreto_baja':
                                        $badgeColor = 'bg-orange-100 text-orange-900';
                                        $iconoEstadoActual = 'file-signature';
                                        break;
                                    case 'vencido':
                                        $badgeColor = 'bg-orange-100 text-orange-800';
                                        $iconoEstadoActual = 'exclamation-triangle';
                                        break;
                                    case 'reingresado':
                                        $badgeColor = 'bg-cyan-100 text-cyan-800';
                                        $iconoEstadoActual = 'redo';
                                        break;
                                    case 'asignado':
                                        $badgeColor = 'bg-yellow-100 text-yellow-800';
                                        $iconoEstadoActual = 'user';
                                        break;
                                    default:
                                        $badgeColor = 'bg-green-100 text-green-800';
                                        $iconoEstadoActual = 'check-circle';
                                                }
                                            @endphp
                            <div class="space-y-1">
                                <!-- Estado del Producto -->
                                <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $badgeColor }}">
                                    <i class="fas fa-{{ $iconoEstadoActual }} mr-1"></i>
                                    {{ ucfirst(str_replace('_', ' ', $estadoActual)) }}
                                </div>
                                
                                <!-- Estado Físico (solo para productos tangibles) -->
                                @if(($producto->tipo ?? 'tangible') == 'tangible' && $producto->estado_fisico)
                                    @php
                                        $estadoFisicoColor = '';
                                        $estadoFisicoIcono = '';
                                        
                                        switch ($producto->estado_fisico) {
                                            case 'excelente':
                                                $estadoFisicoColor = 'bg-green-100 text-green-800';
                                                $estadoFisicoIcono = 'check-circle';
                                                break;
                                            case 'bueno':
                                                $estadoFisicoColor = 'bg-blue-100 text-blue-800';
                                                $estadoFisicoIcono = 'thumbs-up';
                                                break;
                                            case 'regular':
                                                $estadoFisicoColor = 'bg-yellow-100 text-yellow-800';
                                                $estadoFisicoIcono = 'exclamation-triangle';
                                                break;
                                            case 'malo':
                                                $estadoFisicoColor = 'bg-red-100 text-red-800';
                                                $estadoFisicoIcono = 'times-circle';
                                                break;
                                            default:
                                                $estadoFisicoColor = 'bg-gray-100 text-gray-800';
                                                $estadoFisicoIcono = 'question-circle';
                                        }
                                    @endphp
                                    <div class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $estadoFisicoColor }}">
                                        <i class="fas fa-{{ $estadoFisicoIcono }} mr-1"></i>
                                        Físico: {{ ucfirst($producto->estado_fisico) }}
                                    </div>
                                @endif
                            </div>
                                            </div>
                                            </div>
                                        @endif
            </div>

            <!-- Categoría y Proveedor (debajo de Stock, misma columna que Stock) -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4">
                <div class="flex items-center mb-3">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-teal-500 to-teal-600 rounded-lg flex items-center justify-center mr-2">
                        <i class="fas fa-tags text-white text-sm"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Categoría y Proveedor</h3>
                </div>
                <div class="grid grid-cols-1 gap-3">
                    <div class="bg-gray-50 rounded-lg p-2">
                        <div class="flex items-center mb-1">
                            <i class="fas fa-folder text-teal-500 mr-1 text-xs"></i>
                            <span class="text-xs font-medium text-teal-600">Categoría</span>
                        </div>
                        @if ($producto->categoria)
                            <div
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800">
                                <i class="fas fa-folder mr-0.5"></i>{{ $producto->categoria->nombre }}
                            </div>
                        @else
                            <div class="text-xs text-gray-500 italic">Sin categoría</div>
                        @endif
                    </div>
                    <div class="bg-gray-50 rounded-lg p-2">
                        <div class="flex items-center mb-1">
                            <i class="fas fa-truck text-teal-500 mr-1 text-xs"></i>
                            <span class="text-xs font-medium text-teal-600">Proveedor</span>
                        </div>
                        @php
                            $proveedorOrdenCompra = null;
                            if ($producto->orden_compra_id && $producto->ordenCompra && $producto->ordenCompra->proveedor) {
                                $proveedorOrdenCompra = $producto->ordenCompra->proveedor;
                            }
                        @endphp
                        @if ($proveedorOrdenCompra)
                            <div
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800">
                                <i class="fas fa-truck mr-0.5"></i>{{ $proveedorOrdenCompra->razon_social ?? 'Sin nombre' }}
                            </div>
                        @elseif ($producto->proveedor)
                            <div
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-800">
                                <i class="fas fa-truck mr-0.5"></i>{{ $producto->proveedor->razon_social }}
                            </div>
                        @else
                            <div class="text-xs text-gray-500 italic">Sin proveedor</div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
@endsection

@push('scripts')
    @include('components.etiqueta-qr-producto-script')
@endpush

