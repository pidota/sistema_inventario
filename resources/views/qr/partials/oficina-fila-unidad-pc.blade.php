@php
    /** @var array<string, mixed> $item */
@endphp
<tr class="hover:bg-gray-50 transition-all duration-200">
    <td class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center align-middle">
        <div class="flex justify-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gray-200 text-gray-800 border border-gray-300">
                {{ $item['cantidad'] }}
            </span>
        </div>
    </td>
    <td class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center align-middle">
        <div class="flex justify-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800 border border-gray-300">
                {{ $item['categoria'] }}
            </span>
        </div>
    </td>
    <td class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center align-middle">
        <div class="flex justify-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-mono bg-gray-100 text-gray-800 border border-gray-300">
                {{ $item['codigo'] }}
            </span>
        </div>
    </td>
    <td class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 align-top">
        <div class="flex justify-center">
            @include('qr.partials.producto-nombre-descripcion', [
                'nombre' => $item['producto'],
                'descripcion' => $item['descripcion'] ?? null,
                'variante' => 'tabla',
            ])
        </div>
    </td>
    <td class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center align-middle">
        <div class="flex justify-center">
            @include('qr.partials.producto-imagen-inline', [
                'imagenUrl' => $item['imagen_url'] ?? null,
                'nombre' => $item['producto'],
            ])
        </div>
    </td>
    <td class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center align-middle">
        <div class="flex justify-center">
            @if($item['_qr_numero_orden'] !== '-' && $item['_qr_numero_orden'] !== 'N/A' && $item['_qr_orden_id'])
                <a href="{{ route('orden-compra-id.ver-documento', $item['_qr_orden_id']) }}"
                   class="inline-flex items-center px-3 py-1 rounded-full text-xs font-mono bg-gray-200 text-gray-800 hover:bg-gray-300 transition-colors duration-200"
                   target="_blank">
                    {{ $item['_qr_numero_orden'] }}
                </a>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 italic">
                    No asignada
                </span>
            @endif
        </div>
    </td>
    <td class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center align-middle">
        <div class="flex justify-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800 border border-gray-300">
                {{ $item['estado'] }}
            </span>
        </div>
    </td>
    <td class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center align-middle">
        <div class="flex justify-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $item['_qr_revision_class'] }}">
                @if($item['_qr_revision_vencido'])
                    <svg class="w-3 h-3 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                @endif
                {{ $item['_qr_revision_texto'] }}
            </span>
        </div>
    </td>
    <td class="px-2 py-2 sm:px-4 sm:py-3 lg:px-6 lg:py-4 text-center align-middle">
        <div class="flex flex-col items-center justify-center gap-1.5 sm:flex-row sm:gap-2">
            @if($item['_qr_folio_sin_factura'])
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 italic">
                    Sin factura
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-mono bg-gray-100 text-gray-800 border border-gray-300">
                    {{ $item['_qr_folio_mostrar'] }}
                </span>
            @endif
            <span class="inline-flex items-center rounded-full border border-slate-300 bg-slate-50 px-2.5 py-1 font-mono text-xs font-semibold tabular-nums text-slate-900" title="ID único de la unidad">
                {{ $item['_qr_id_mostrar'] }}
            </span>
        </div>
    </td>
</tr>
