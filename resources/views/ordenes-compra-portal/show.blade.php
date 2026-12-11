@extends('layouts.revisor-bajas')

@push('styles')
    @include('ordenes-compra-portal.partials.page-styles')
@endpush

@section('title', 'Orden ' . $orden->numero_orden)
@section('revisor-brand-title', $portalConfig['titulo'])
@section('revisor-brand-subtitle', $portalConfig['subtitulo'])
@section('page-heading', 'Orden ' . $orden->numero_orden)

@section('revisor-sidebar-nav')
    @include('ordenes-compra-portal.partials.sidebar-nav')
@endsection

@section('content')
@php
    $rp = $portalConfig['routePrefix'];
    $tieneFactura = $orden->tieneDocumento();
@endphp
<div class="oc-portal min-w-0 space-y-4 pb-2">
    {{-- Cabecera orden --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-4 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-start sm:justify-between sm:px-5">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route($rp.'.ordenes-compra.index') }}"
                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                        <i class="fas fa-arrow-left text-[10px]"></i>
                        Volver al listado
                    </a>
                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600 ring-1 ring-slate-200">
                        <i class="fas fa-lock text-[9px] text-slate-500"></i>
                        Solo lectura
                    </span>
                </div>
                <div class="mt-3 inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-file-invoice mr-1.5 text-slate-500 text-[10px]"></i>
                    {{ $portalConfig['titulo'] }}
                </div>
                <h2 class="mt-2 font-mono text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">{{ $orden->numero_orden }}</h2>
                <p class="mt-1 text-xs text-slate-600 sm:text-sm">
                    {{ $orden->proveedor->razon_social }} · {{ $orden->fecha_orden->format('d/m/Y') }}
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                @if(filled($orden->numero_factura))
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-900 ring-1 ring-emerald-200/80">
                        <i class="fas fa-file-invoice text-[10px]"></i>
                        Folio {{ $orden->numero_factura }}
                    </span>
                @endif
                @if($tieneFactura)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200/80">
                        <i class="fas fa-file-pdf text-[10px]"></i>
                        Factura adjunta
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-900 ring-1 ring-amber-200/80">
                        <i class="fas fa-exclamation-circle text-[10px]"></i>
                        {{ filled($orden->numero_factura) ? 'Sin archivo PDF' : 'Sin factura' }}
                    </span>
                @endif
                @if($orden->loteRecepcion)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                        <i class="fas fa-boxes-stacked text-[10px]"></i>
                        {{ $orden->loteRecepcion->codigo }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="space-y-4 lg:col-span-2">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="flex items-center gap-3 border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                        <i class="fas fa-clipboard-list text-sm" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Datos de la orden</h3>
                        <p class="text-xs text-slate-500">Información registrada al crear la orden.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 sm:p-5">
                    @include('ordenes-compra-portal.partials.dato-campo', [
                        'icon' => 'fa-hashtag',
                        'label' => 'N° orden',
                        'valor' => $orden->numero_orden,
                        'iconBg' => 'bg-slate-100',
                        'iconColor' => 'text-slate-600',
                    ])
                    @include('ordenes-compra-portal.partials.dato-campo', [
                        'icon' => 'fa-calendar-day',
                        'label' => 'Fecha',
                        'valor' => $orden->fecha_orden->format('d/m/Y'),
                        'iconBg' => 'bg-blue-50',
                        'iconColor' => 'text-blue-600',
                    ])
                    @include('ordenes-compra-portal.partials.dato-campo', [
                        'icon' => 'fa-truck',
                        'label' => 'Proveedor',
                        'valor' => $orden->proveedor->razon_social,
                        'iconBg' => 'bg-violet-50',
                        'iconColor' => 'text-violet-600',
                    ])
                    @include('ordenes-compra-portal.partials.dato-campo', [
                        'icon' => 'fa-coins',
                        'label' => 'Fuente financiamiento',
                        'valor' => $orden->fuente_financiamiento ?? '—',
                        'iconBg' => 'bg-amber-50',
                        'iconColor' => 'text-amber-700',
                    ])
                    @include('ordenes-compra-portal.partials.dato-campo', [
                        'icon' => 'fa-file-invoice',
                        'label' => 'N° factura (folio)',
                        'valor' => filled($orden->numero_factura) ? $orden->numero_factura : '—',
                        'iconBg' => 'bg-emerald-50',
                        'iconColor' => 'text-emerald-700',
                    ])
                    @include('ordenes-compra-portal.partials.dato-campo', [
                        'icon' => 'fa-user',
                        'label' => 'Registrado por',
                        'valor' => $orden->usuario->name ?? '—',
                        'iconBg' => 'bg-slate-100',
                        'iconColor' => 'text-slate-600',
                    ])
                    @include('ordenes-compra-portal.partials.dato-campo', [
                        'icon' => 'fa-building',
                        'label' => 'Área',
                        'valor' => $orden->etiquetaOrigenCreador(),
                        'iconBg' => 'bg-indigo-50',
                        'iconColor' => 'text-indigo-600',
                    ])
                </div>
                @if($orden->loteRecepcion)
                    <div class="border-t border-slate-100 bg-emerald-50/50 px-4 py-3 sm:px-5">
                        <div class="flex items-center gap-3 rounded-xl border border-emerald-200/80 bg-white px-3 py-2.5 shadow-sm">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-600 text-white">
                                <i class="fas fa-boxes-stacked text-xs"></i>
                            </span>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wide text-emerald-800">Lote de recepción municipal</p>
                                <p class="font-mono text-sm font-semibold text-emerald-900">{{ $orden->loteRecepcion->codigo }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </article>

            @if($orden->solicitudesAdquisicion->isNotEmpty())
                <article class="overflow-hidden rounded-2xl border border-emerald-200 bg-white shadow-sm ring-1 ring-emerald-100">
                    <div class="flex items-center gap-3 border-b border-emerald-100 bg-emerald-50/70 px-4 py-3 sm:px-5">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-600 text-white">
                            <i class="fas fa-cart-shopping text-sm" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Solicitudes asociadas</h3>
                            <p class="text-xs text-slate-500">Productos pedidos por usuarios cubiertos por esta orden.</p>
                        </div>
                    </div>
                    <ul class="divide-y divide-emerald-100">
                        @foreach($orden->solicitudesAdquisicion as $solicitud)
                            <li class="px-4 py-3 sm:px-5">
                                <p class="font-mono text-[11px] text-slate-500">{{ $solicitud->numero }}</p>
                                <p class="font-semibold text-slate-900">{{ $solicitud->descripcion_producto }}</p>
                                <p class="text-xs text-slate-600">
                                    {{ $solicitud->cantidadEtiqueta() }}
                                    · {{ $solicitud->usuarioSolicitante->name ?? '—' }}
                                    · {{ $solicitud->oficina?->nombre ?? 'Sin oficina' }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endif
        </div>

        <div class="space-y-4">
            {{-- Factura --}}
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="flex items-center gap-3 border-b border-amber-100 bg-amber-50/60 px-4 py-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-500 text-white shadow-sm">
                        <i class="fas fa-file-invoice-dollar text-sm" aria-hidden="true"></i>
                    </span>
                    <h3 class="text-sm font-semibold text-slate-900">Factura</h3>
                </div>
                <div class="p-4 text-center">
                    @if(filled($orden->numero_factura))
                        <p class="mb-3 rounded-xl border border-emerald-200 bg-emerald-50/80 px-3 py-2.5 text-left">
                            <span class="block text-[10px] font-bold uppercase tracking-wide text-emerald-800">N° factura (folio)</span>
                            <span class="mt-0.5 block font-mono text-sm font-semibold text-emerald-950">{{ $orden->numero_factura }}</span>
                        </p>
                    @endif
                    @if($tieneFactura)
                        <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-red-50 ring-1 ring-red-100">
                            <i class="fas fa-file-pdf text-2xl text-red-600" aria-hidden="true"></i>
                        </div>
                        <p class="mb-1 text-[10px] font-bold uppercase tracking-wide text-slate-500">Archivo</p>
                        <p class="mb-4 truncate px-2 text-xs font-medium text-slate-800" title="{{ $orden->documento_nombre }}">{{ $orden->documento_nombre }}</p>
                        <a href="{{ route($rp.'.ordenes-compra.ver-documento', $orden) }}" target="_blank"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-slate-800">
                            <i class="fas fa-eye"></i>
                            Ver factura
                        </a>
                    @else
                        <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <i class="fas fa-cloud-upload-alt text-2xl" aria-hidden="true"></i>
                        </div>
                        <p class="mb-4 text-xs text-slate-500">Aún no hay factura asociada a esta orden.</p>
                        <button type="button"
                                onclick="document.getElementById('modal-factura').classList.remove('hidden')"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                            <i class="fas fa-upload"></i>
                            Subir factura
                        </button>
                    @endif
                </div>
            </article>

            {{-- Anexos --}}
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="flex items-center justify-between gap-2 border-b border-blue-100 bg-blue-50/60 px-4 py-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-white shadow-sm">
                            <i class="fas fa-paperclip text-sm" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-slate-900">Anexos</h3>
                            <p class="text-[10px] text-slate-500">{{ $orden->cantidadAnexos() }} de 5 archivos</p>
                        </div>
                    </div>
                    @if($orden->cantidadAnexos() < 5)
                        <button type="button"
                                onclick="document.getElementById('modal-anexos').classList.remove('hidden')"
                                class="inline-flex shrink-0 items-center gap-1 rounded-lg bg-white px-2.5 py-1.5 text-xs font-semibold text-blue-700 ring-1 ring-blue-200 hover:bg-blue-50">
                            <i class="fas fa-plus text-[10px]"></i>
                            Agregar
                        </button>
                    @endif
                </div>
                <div class="space-y-2 p-4">
                    @forelse($orden->anexos as $anexo)
                        @php
                            [$iconoAnexo, $clasesAnexo] = match($anexo->tipo_documento) {
                                'boleta' => ['fa-receipt', 'text-emerald-600 bg-emerald-50 ring-emerald-100'],
                                'cotizacion' => ['fa-file-lines', 'text-violet-600 bg-violet-50 ring-violet-100'],
                                'comprobante' => ['fa-money-check', 'text-blue-600 bg-blue-50 ring-blue-100'],
                                default => ['fa-file', 'text-slate-600 bg-slate-100 ring-slate-200'],
                            };
                        @endphp
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-3 py-2.5 transition-colors hover:bg-white hover:shadow-sm">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg ring-1 {{ $clasesAnexo }}">
                                <i class="fas {{ $iconoAnexo }} text-xs"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-900" title="{{ $anexo->nombre_archivo }}">{{ $anexo->nombre_archivo }}</p>
                                <p class="text-[10px] text-slate-500">{{ ucfirst($anexo->tipo_documento) }} · {{ $anexo->tamanio_formateado }}</p>
                            </div>
                            <a href="{{ route($rp.'.anexos.descargar', $anexo->id) }}"
                               class="oc-action-btn shrink-0"
                               title="Descargar">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    @empty
                        <div class="py-6 text-center">
                            <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                                <i class="fas fa-folder-open text-lg"></i>
                            </span>
                            <p class="mt-2 text-xs font-medium text-slate-700">Sin anexos</p>
                            <p class="mt-0.5 text-[10px] text-slate-500">Puede subir boleta u otros documentos.</p>
                        </div>
                    @endforelse
                </div>
            </article>
        </div>
    </div>
</div>

{{-- Modal factura --}}
<div id="modal-factura" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-slate-200">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-amber-50/80 px-5 py-4">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-amber-500 text-white">
                    <i class="fas fa-upload text-sm"></i>
                </span>
                <h4 class="text-sm font-semibold text-slate-900">Subir factura</h4>
            </div>
            <form action="{{ route($rp.'.ordenes-compra.subir-documento', $orden) }}" method="POST" enctype="multipart/form-data" class="p-5">
                @csrf
                <label class="mb-1 block text-xs font-semibold text-slate-700">Número de factura</label>
                <input type="text" name="numero_factura" value="{{ old('numero_factura', $orden->numero_factura) }}"
                       placeholder="Ej: 123456"
                       class="mb-4 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm">
                <label class="mb-1 block text-xs font-semibold text-slate-700">Archivo (PDF o imagen)</label>
                <input type="file" name="documento_factura" accept=".pdf,.jpg,.jpeg,.png" required
                       class="mb-4 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-factura').classList.add('hidden')"
                            class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Cancelar</button>
                    <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                        <i class="fas fa-check mr-1"></i> Subir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal anexos --}}
<div id="modal-anexos" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl ring-1 ring-slate-200">
            <div class="flex items-center gap-3 border-b border-slate-100 bg-blue-50/80 px-5 py-4">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-white">
                    <i class="fas fa-paperclip text-sm"></i>
                </span>
                <h4 class="text-sm font-semibold text-slate-900">Subir anexos</h4>
            </div>
            <form action="{{ route($rp.'.ordenes-compra.subir-anexos', $orden) }}" method="POST" enctype="multipart/form-data" class="p-5">
                @csrf
                <div class="mb-4 space-y-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Tipo de documento</label>
                        <select name="tipo_documento" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                            <option value="boleta">Boleta</option>
                            <option value="anexo">Anexo general</option>
                            <option value="cotizacion">Cotización</option>
                            <option value="comprobante">Comprobante de pago</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Archivos</label>
                        <input type="file" name="anexos[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" required
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    </div>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-anexos').classList.add('hidden')"
                            class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Cancelar</button>
                    <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                        <i class="fas fa-check mr-1"></i> Subir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
