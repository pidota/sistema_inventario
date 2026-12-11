@php
    /** @var string $icon */
    /** @var string $label */
    /** @var string $valor */
    /** @var string $iconBg */
    /** @var string $iconColor */
    $iconBg = $iconBg ?? 'bg-slate-100 ring-slate-200/80';
    $iconColor = $iconColor ?? 'text-slate-600';
@endphp
<div class="oc-dato">
    <span class="oc-dato-icon {{ $iconBg }} ring-1 {{ $iconColor }}">
        <i class="fas {{ $icon }}" aria-hidden="true"></i>
    </span>
    <div class="min-w-0 flex-1">
        <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">{{ $label }}</p>
        <p class="mt-0.5 text-sm font-medium text-slate-900 break-words">{{ $valor }}</p>
    </div>
</div>
