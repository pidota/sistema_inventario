@php
    $estadoNorm = is_string($estado ?? null) ? $estado : '';
    $clases = match ($estadoNorm) {
        'pendiente' => 'border-amber-200 bg-amber-50 text-amber-800',
        'autorizada' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'vencida' => 'border-red-200 bg-red-50 text-red-800',
        'rechazada' => 'border-red-200 bg-red-50 text-red-800',
        'retornada' => 'border-slate-200 bg-slate-100 text-slate-800',
        default => 'border-slate-200 bg-slate-50 text-slate-700',
    };
    $icono = match ($estadoNorm) {
        'pendiente' => 'fa-clock',
        'autorizada' => 'fa-check',
        'vencida' => 'fa-calendar-xmark',
        'rechazada' => 'fa-times',
        'retornada' => 'fa-rotate-left',
        default => 'fa-circle',
    };
@endphp
<span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-semibold capitalize {{ $clases }}">
    <i class="fas {{ $icono }} mr-1 text-[9px]"></i>
    {{ str_replace('_', ' ', $estadoNorm) }}
</span>
