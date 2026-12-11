@php

    use App\Support\ProductoEstado;



    /** @var \Illuminate\Support\Collection<int, \App\Models\Producto>|null $productosColeccion */

    $productosColeccion = $productosColeccion ?? collect();



    $estilosColumna = [

        'pendiente_decreto_alta' => 'background-color:#e0f2fe;color:#075985;',

        'disponible' => 'background-color:#dcfce7;color:#166534;',

        'asignado' => 'background-color:#fef3c7;color:#92400e;',

        'reingresado' => 'background-color:#cffafe;color:#0e7490;',

        'pendiente_decreto_baja' => 'background-color:#ffedd5;color:#9a3412;',

        'dado_de_baja' => 'background-color:#fee2e2;color:#991b1b;',

        'donado' => 'background-color:#f3e8ff;color:#6b21a8;',

        'rematado' => 'background-color:#fae8ff;color:#86198f;',

    ];



    $estadosColumnaInventario = [];

    foreach (ProductoEstado::opciones() as $opcion) {

        $estadosColumnaInventario[] = [

            'key' => $opcion['value'],

            'abbr' => $opcion['abbr'],

            'title' => $opcion['title'],

            'style' => $estilosColumna[$opcion['value']] ?? 'background-color:#f1f5f9;color:#334155;',

        ];

    }



    $conteosEstadoColumna = \App\Models\Producto::conteosColumnaInventario($productosColeccion);

@endphp



@if(($modo ?? 'header') === 'header')

    <div class="flex flex-wrap items-center justify-center gap-x-1 gap-y-0.5 normal-case tracking-normal text-[10px] font-semibold text-slate-600 max-w-[14rem] mx-auto">

        @foreach($estadosColumnaInventario as $i => $def)

            @if($i > 0)<span class="text-slate-300">/</span>@endif

            <span title="{{ $def['title'] }}">{{ $def['abbr'] }}</span>

        @endforeach

    </div>

@else

    <div class="inline-flex flex-wrap items-center justify-center gap-1 max-w-[18rem]">

        @foreach($estadosColumnaInventario as $def)

            @php $n = $conteosEstadoColumna[$def['key']] ?? 0; @endphp

            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-semibold ring-1 ring-black/5"

                  style="{{ $def['style'] }}"

                  title="{{ $def['title'] }}">

                {{ $def['abbr'] }} {{ $n }}

            </span>

        @endforeach

    </div>

@endif

