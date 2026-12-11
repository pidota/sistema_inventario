@php
    $inputClass = 'w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20';
    $labelClass = 'mb-1 flex items-center gap-1.5 text-xs font-semibold text-slate-700';
    $submitLabel = $submitLabel ?? 'Registrar orden';
    $mostrarNotaLote = $mostrarNotaLote ?? false;
@endphp
<form action="{{ $storeRoute }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    {{-- Sección datos --}}
    <section>
        <div class="mb-4 flex items-center gap-3">
            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                <i class="fas fa-clipboard-list text-sm" aria-hidden="true"></i>
            </span>
            <div>
                <h3 class="text-sm font-semibold text-slate-900">Datos de la orden</h3>
                <p class="text-xs text-slate-500">Número, fecha, proveedor y fuente de financiamiento.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="numero_orden" class="{{ $labelClass }}">
                    <i class="fas fa-hashtag w-3.5 text-center text-[10px] text-slate-400"></i>
                    Número de orden <span class="text-red-500">*</span>
                </label>
                <input type="text" id="numero_orden" name="numero_orden" value="{{ old('numero_orden') }}" required placeholder="Ej: OC-2026-001" class="{{ $inputClass }} @error('numero_orden') border-red-400 @enderror">
                @error('numero_orden')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="fecha_orden" class="{{ $labelClass }}">
                    <i class="fas fa-calendar-day w-3.5 text-center text-[10px] text-slate-400"></i>
                    Fecha orden <span class="text-red-500">*</span>
                </label>
                <input type="date" id="fecha_orden" name="fecha_orden" value="{{ old('fecha_orden', date('Y-m-d')) }}" required class="{{ $inputClass }} @error('fecha_orden') border-red-400 @enderror">
                @error('fecha_orden')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="md:col-span-2">
                <label for="proveedor_id" class="{{ $labelClass }}">
                    <i class="fas fa-truck w-3.5 text-center text-[10px] text-slate-400"></i>
                    Proveedor <span class="text-red-500">*</span>
                </label>
                <div class="flex gap-2">
                    <select id="proveedor_id" name="proveedor_id" required class="{{ $inputClass }} flex-1 @error('proveedor_id') border-red-400 @enderror">
                        <option value="">Seleccione proveedor</option>
                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}" {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>{{ $proveedor->razon_social }} ({{ $proveedor->rut }})</option>
                        @endforeach
                    </select>
                    <button type="button" onclick="abrirModalProveedor()" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800" title="Nuevo proveedor">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                @error('proveedor_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="md:col-span-2">
                <label for="fuente_financiamiento" class="{{ $labelClass }}">
                    <i class="fas fa-coins w-3.5 text-center text-[10px] text-slate-400"></i>
                    Fuente de financiamiento <span class="font-normal text-slate-400">(opcional)</span>
                </label>
                <input type="number" id="fuente_financiamiento" name="fuente_financiamiento" value="{{ old('fuente_financiamiento') }}" placeholder="Ej: 12345" class="{{ $inputClass }} @error('fuente_financiamiento') border-red-400 @enderror">
                @error('fuente_financiamiento')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    @isset($solicitudesDisponibles)
        @include('ordenes-compra-portal.partials.vinculo-solicitudes')
    @endisset

    {{-- Sección documentos --}}
    <section>
        <div class="mb-4 flex items-center gap-3">
            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-500 text-white shadow-sm">
                <i class="fas fa-file-invoice-dollar text-sm" aria-hidden="true"></i>
            </span>
            <div>
                <h3 class="text-sm font-semibold text-slate-900">Documentos</h3>
                <p class="text-xs text-slate-500">Opcionales al registrar; puede completarlos después.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="numero_factura" class="{{ $labelClass }}">
                    <i class="fas fa-file-invoice w-3.5 text-center text-[10px] text-amber-600"></i>
                    Número de factura <span class="font-normal text-slate-400">(folio proveedor)</span>
                </label>
                <input type="text" id="numero_factura" name="numero_factura" value="{{ old('numero_factura') }}" placeholder="Ej: 123456" class="{{ $inputClass }} @error('numero_factura') border-red-400 @enderror">
                @error('numero_factura')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                <p class="mt-1.5 text-[11px] text-slate-500">Se autocompleta en el alta de bienes al seleccionar el lote de esta orden.</p>
            </div>
            <div class="rounded-xl border border-amber-100 bg-amber-50/40 p-4">
                <label for="documento_factura" class="{{ $labelClass }}">
                    <i class="fas fa-file-pdf w-3.5 text-center text-[10px] text-amber-600"></i>
                    Factura
                </label>
                <input type="file" id="documento_factura" name="documento_factura" accept=".pdf,.jpg,.jpeg,.png"
                       class="mt-1 w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                <p class="mt-2 text-[11px] text-slate-500">PDF o imagen. También puede subirla en el detalle.</p>
            </div>
            <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-4">
                <label for="documento_boleta" class="{{ $labelClass }}">
                    <i class="fas fa-receipt w-3.5 text-center text-[10px] text-blue-600"></i>
                    Boleta (anexo)
                </label>
                <input type="file" id="documento_boleta" name="documento_boleta" accept=".pdf,.jpg,.jpeg,.png"
                       class="mt-1 w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                <p class="mt-2 text-[11px] text-slate-500">Se guardará como anexo tipo boleta.</p>
            </div>
        </div>
    </section>

    @if($mostrarNotaLote)
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/80 px-4 py-3 text-xs leading-relaxed text-emerald-900 ring-1 ring-emerald-100">
            <p class="font-semibold text-emerald-950">
                <i class="fas fa-boxes-stacked mr-1.5 text-emerald-700"></i>
                Lote de recepción automático
            </p>
            <p class="mt-1 text-emerald-800">
                Al guardar se creará el lote <span class="font-mono text-[11px]">LOTE-OC-…</span> vinculado a esta orden.
                Luego registre los bienes en <strong>Registrar bien municipal</strong> seleccionando ese lote.
            </p>
        </div>
    @endif

    <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
        <a href="{{ $cancelRoute }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            <i class="fas fa-times text-[10px]"></i>
            Cancelar
        </a>
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800">
            <i class="fas fa-save"></i>
            {{ $submitLabel }}
        </button>
    </div>
</form>
