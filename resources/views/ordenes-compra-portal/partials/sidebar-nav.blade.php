@php
    $rp = $portalConfig['routePrefix'];
    $navClass = fn (bool $active) => 'w-full flex items-center gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-opacity-40 '
        . ($active
            ? 'bg-white bg-opacity-20 border-white text-white shadow-xl'
            : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90');
@endphp
<a href="{{ route($rp.'.ordenes-compra.index') }}"
   class="{{ $navClass(request()->routeIs($rp.'.ordenes-compra.index') || request()->routeIs($rp.'.ordenes-compra.show')) }}">
    <span class="font-bold uppercase tracking-wider text-xs flex items-center min-w-0">
        <i class="fas fa-file-invoice mr-2 text-white shrink-0" aria-hidden="true"></i>
        Mis órdenes de compra
    </span>
</a>
@if($rp === 'adquisiciones' || $rp === 'adquisiciones-finanzas')
    <a href="{{ route($rp.'.solicitud-adquisicion.index') }}"
       class="{{ $navClass(request()->routeIs($rp.'.solicitud-adquisicion.*')) }}">
        <span class="font-bold uppercase tracking-wider text-xs flex items-center min-w-0">
            <i class="fas fa-clipboard-list mr-2 text-white shrink-0" aria-hidden="true"></i>
            Solicitudes de producto
        </span>
    </a>
@endif
