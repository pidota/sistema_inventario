@php
    use App\Support\ProductoEstado;

    $estadoValor = (string) ($estado ?? '');
    $clases = match ($estadoValor) {
        'disponible' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        'asignado' => 'bg-amber-100 text-amber-900 ring-amber-200',
        'reingresado' => 'bg-cyan-100 text-cyan-900 ring-cyan-200',
        'pendiente_decreto_alta' => 'bg-sky-100 text-sky-900 ring-sky-200',
        'pendiente_decreto_baja' => 'bg-orange-100 text-orange-900 ring-orange-200',
        'dado_de_baja' => 'bg-red-100 text-red-800 ring-red-200',
        'donado' => 'bg-violet-100 text-violet-900 ring-violet-200',
        'rematado' => 'bg-fuchsia-100 text-fuchsia-900 ring-fuchsia-200',
        default => 'bg-slate-100 text-slate-700 ring-slate-200',
    };
    $etiqueta = ProductoEstado::label($estadoValor);
    $titulo = ProductoEstado::title($estadoValor);
@endphp
<span title="{{ $titulo }}"
      class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $clases }}">
    {{ $etiqueta }}
</span>
