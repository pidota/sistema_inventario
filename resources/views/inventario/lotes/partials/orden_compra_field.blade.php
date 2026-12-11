{{--
  $fc — clases Tailwind del control
  $ordenes_compra — colección para el <select>
  $ordenes_compra_detalle — array id => datos (JSON-friendly)
  $selectedId — valor seleccionado (old o modelo)
  $theme — 'teal' | 'amber' (colores del panel)
--}}
@php
    $borderPanel = $theme === 'amber' ? 'border-amber-200 bg-amber-50/90' : 'border-teal-200 bg-teal-50/90';
    $linkClass = $theme === 'amber' ? 'text-amber-800 hover:text-amber-950' : 'text-teal-800 hover:text-teal-950';
@endphp
<div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Orden de compra <span class="font-normal text-gray-500">(opcional)</span></label>
    <p class="text-[11px] text-gray-500 mb-1.5 leading-snug">El proveedor del lote será el de la orden elegida.</p>
    <select id="orden_compra_select" name="orden_compra_id" class="{{ $fc }}">
        <option value="">— Sin orden de compra</option>
        @foreach($ordenes_compra as $oc)
            <option value="{{ $oc->id }}" @selected((string) $selectedId === (string) $oc->id)>
                {{ $oc->numero_orden }} @if($oc->proveedor) — {{ $oc->proveedor->razon_social }} @endif
            </option>
        @endforeach
    </select>
    @error('orden_compra_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
</div>

<div id="panel-orden-compra" class="{{ $borderPanel }} hidden rounded-lg border px-3 py-2 mt-2">
    <p class="text-[10px] font-semibold uppercase tracking-wide text-gray-500 mb-1.5">Orden seleccionada</p>
    <dl class="grid grid-cols-2 sm:grid-cols-3 gap-x-2 gap-y-1 text-xs leading-snug">
        <div class="min-w-0">
            <dt class="text-gray-500 text-[10px]">Nº orden</dt>
            <dd id="oc-detalle-numero" class="font-medium text-gray-900 truncate">—</dd>
        </div>
        <div class="min-w-0">
            <dt class="text-gray-500 text-[10px]">Fecha</dt>
            <dd id="oc-detalle-fecha" class="font-medium text-gray-900">—</dd>
        </div>
        <div class="min-w-0">
            <dt class="text-gray-500 text-[10px]">Factura</dt>
            <dd id="oc-detalle-factura" class="font-medium text-gray-900">—</dd>
        </div>
        <div class="min-w-0 col-span-2 sm:col-span-2">
            <dt class="text-gray-500 text-[10px]">Proveedor</dt>
            <dd id="oc-detalle-proveedor" class="font-medium text-gray-900 truncate">—</dd>
        </div>
        <div class="min-w-0 col-span-2 sm:col-span-1">
            <dt class="text-gray-500 text-[10px]">Fuente</dt>
            <dd id="oc-detalle-fuente" class="font-medium text-gray-900 truncate">—</dd>
        </div>
    </dl>
    <a id="oc-detalle-link" href="#" class="inline-flex items-center gap-1 mt-1.5 text-[11px] font-semibold {{ $linkClass }}">
        Ver orden <i class="fas fa-external-link-alt text-[9px]" aria-hidden="true"></i>
    </a>
</div>

<div id="panel-orden-vacio" class="rounded-lg border border-dashed border-gray-200 bg-gray-50/80 px-3 py-2 mt-2 text-[11px] text-gray-600 leading-snug">
    Sin orden: sin proveedor desde OC. Usa <strong>fecha de compra</strong> y notas en la columna derecha.
</div>

@push('scripts')
<script>
(function () {
    var detalle = @json($ordenes_compra_detalle);
    var baseUrl = @json(rtrim(url('/inventario/ordenes-compra'), '/'));
    var sel = document.getElementById('orden_compra_select');
    var panel = document.getElementById('panel-orden-compra');
    var panelVacio = document.getElementById('panel-orden-vacio');
    if (!sel || !panel || !panelVacio) return;

    function actualizar() {
        var id = sel.value;
        var o = id ? detalle[id] : null;
        if (!o) {
            panel.classList.add('hidden');
            panelVacio.classList.remove('hidden');
            return;
        }
        panelVacio.classList.add('hidden');
        panel.classList.remove('hidden');
        document.getElementById('oc-detalle-numero').textContent = o.numero_orden || '—';
        document.getElementById('oc-detalle-fecha').textContent = o.fecha_orden_fmt || '—';
        document.getElementById('oc-detalle-proveedor').textContent = o.proveedor || '—';
        document.getElementById('oc-detalle-fuente').textContent = o.fuente_financiamiento || '—';
        document.getElementById('oc-detalle-factura').textContent = o.tiene_factura ? 'Adjunta' : 'Sin adjunto';
        var link = document.getElementById('oc-detalle-link');
        link.href = baseUrl + '/' + encodeURIComponent(id);
        var fechaCompra = document.getElementById('campo_fecha_compra');
        if (fechaCompra && o.fecha_orden) {
            fechaCompra.value = o.fecha_orden;
        }
    }

    sel.addEventListener('change', actualizar);
    actualizar();
})();
</script>
@endpush
