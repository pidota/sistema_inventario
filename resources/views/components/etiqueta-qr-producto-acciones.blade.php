@props([
    'producto',
    'imprimirRoute',
    'formato' => '1',
])

<div class="etiqueta-qr-acciones flex flex-col items-start gap-1.5" data-producto-id="{{ $producto->id }}">
    <span data-qr-status>
        <x-etiqueta-qr-estado-badge :producto="$producto" />
    </span>
    <button type="button"
            class="btn-etiqueta-qr-producto inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-1 text-[10px] font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
            data-producto-id="{{ $producto->id }}"
            data-imprimir-route="{{ $imprimirRoute }}"
            data-formato="{{ $formato }}"
            data-csrf="{{ csrf_token() }}"
            title="Imprimir etiqueta QR de este bien">
        <i class="fas fa-qrcode text-[10px]"></i>
        Imprimir QR
    </button>
</div>
