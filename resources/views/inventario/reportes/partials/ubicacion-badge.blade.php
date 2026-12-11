@php
    $oficina = (string) ($oficina ?? '—');
    $esBodega = in_array(mb_strtolower($oficina), ['bodega', '—'], true);
@endphp
@if($esBodega)
    <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 px-2 py-0.5 text-[10px] font-medium text-amber-900 ring-1 ring-inset ring-amber-200">
        <i class="fas fa-warehouse text-[9px]"></i> Bodega
    </span>
@else
    <span class="inline-flex items-center gap-1 rounded-md bg-blue-50 px-2 py-0.5 text-[10px] font-medium text-blue-900 ring-1 ring-inset ring-blue-200" title="{{ $oficina }}">
        <i class="fas fa-building text-[9px]"></i>
        <span class="max-w-[8rem] truncate">{{ $oficina }}</span>
    </span>
@endif
