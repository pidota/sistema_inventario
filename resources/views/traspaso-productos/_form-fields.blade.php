@php
    $formAction = $formAction ?? '#';
    $misSolicitudesRoute = $misSolicitudesRoute ?? '#';
    $variant = $variant ?? 'rose';
    $isSlate = $variant === 'slate';
    $hideMisSolicitudesLink = $hideMisSolicitudesLink ?? false;
    $enableSelect2 = $enableSelect2 ?? true;

    $labelClass = $isSlate
        ? 'mb-1 block text-[11px] font-medium text-slate-600'
        : 'mb-1 block text-xs font-bold uppercase tracking-wide text-slate-600';

    $fieldBaseClass = 'w-full rounded-xl border bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-1';

    $oficinasOrigen = $enableSelect2
        ? $asignaciones
            ->map(fn ($a) => $a->oficina)
            ->filter()
            ->unique('id')
            ->sortBy('nombre', SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
        : collect();
@endphp
{{-- Mensajes flash: el layout ya los muestra arriba del contenido --}}

@if(! $hideMisSolicitudesLink)
    <div class="mb-4 flex flex-wrap gap-2">
        <a href="{{ $misSolicitudesRoute }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            <i class="fas fa-list text-slate-500" aria-hidden="true"></i>
            Mis solicitudes
        </a>
    </div>
@endif

@if(($asignacionesBloqueadasPendienteDecreto ?? 0) > 0)
    <div class="mb-4 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900">
        <i class="fas fa-file-signature mr-1.5"></i>
        {{ $asignacionesBloqueadasPendienteDecreto }} asignación(es) no están disponibles para traspaso porque el producto sigue pendiente de decreto de alta.
    </div>
@endif

@if($asignaciones->isEmpty())
    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-4 text-sm text-amber-950">
        @if($esEncargado ?? false)
            No tienes asignaciones activas en oficinas bajo tu cargo para solicitar un traspaso.
        @else
            No hay productos activos en tu oficina para solicitar un traspaso. Verifica que tengas una oficina asignada.
        @endif
    </div>
@else
    <form method="POST" action="{{ $formAction }}" id="form-traspaso-producto" class="space-y-5">
        @csrf

        @if($enableSelect2)
            <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs font-semibold text-slate-700 uppercase tracking-wide">Filtros de búsqueda</p>
                    <span class="text-[11px] text-slate-500 tabular-nums">{{ $asignaciones->count() }} asignación(es) disponible(s)</span>
                </div>
                <div>
                    <label for="filtro_oficina_origen_traspaso" class="{{ $labelClass }}">Oficina origen</label>
                    <select id="filtro_oficina_origen_traspaso" class="w-full">
                        <option value="">Todas las oficinas</option>
                        @foreach($oficinasOrigen as $oficinaOrigen)
                            <option value="{{ $oficinaOrigen->id }}">{{ $oficinaOrigen->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endif

        <div>
            <label for="producto_oficina_id" class="{{ $labelClass }}">Asignación en oficina a traspasar</label>
            <p class="mb-1.5 text-[11px] text-slate-500">Usa el <span class="font-semibold text-slate-700">ID unidad</span> (etiqueta QR) o la serie para distinguir productos iguales.</p>
            <select name="producto_oficina_id" id="producto_oficina_id" required
                    @class([
                        'select2-traspaso-asignacion w-full' => $enableSelect2,
                        $fieldBaseClass => ! $enableSelect2,
                        'border-red-300 focus:border-red-400 focus:ring-red-200' => ! $enableSelect2 && $errors->has('producto_oficina_id'),
                        'border-slate-200 focus:border-slate-400 focus:ring-slate-200' => ! $enableSelect2 && $isSlate && ! $errors->has('producto_oficina_id'),
                        'border-slate-200 focus:ring-rose-500/35' => ! $enableSelect2 && ! $isSlate && ! $errors->has('producto_oficina_id'),
                    ])>
                <option value="">— Selecciona una asignación —</option>
                @foreach($asignaciones as $a)
                    @php
                        $p = $a->producto;
                        $nombreProducto = $p->nombre ?? 'Producto';
                        $idUnidad = $p->identificadorUnicoUnidad();
                        $codigoCatalogo = filled($p->codigo_barras) ? trim((string) $p->codigo_barras) : '';
                        $numeroSerie = filled($p->numero_serie) ? trim((string) $p->numero_serie) : 'S/N';
                        $tieneSerie = $numeroSerie !== 'S/N';
                        $marcaVisible = $p->marcaParaMostrar() ?? '';
                        $imagenUrl = $p->imagenUrl() ?? '';
                        $oficinaNombre = $a->oficina->nombre ?? '—';
                        $categoria = $p->categoria->nombre ?? '';
                        $partesEtiqueta = array_filter([
                            $nombreProducto,
                            $marcaVisible !== '' ? $marcaVisible : null,
                            'ID #'.$idUnidad,
                            $codigoCatalogo !== '' ? 'Cat. '.$codigoCatalogo : null,
                            'Serie: '.$numeroSerie,
                            'Oficina: '.$oficinaNombre,
                        ]);
                        $textoBusqueda = mb_strtolower(trim(implode(' ', array_filter([
                            $nombreProducto,
                            $marcaVisible,
                            $idUnidad,
                            $codigoCatalogo,
                            $tieneSerie ? $numeroSerie : '',
                            $oficinaNombre,
                            $categoria,
                        ]))));
                    @endphp
                    <option value="{{ $a->id }}"
                            @selected(old('producto_oficina_id') == $a->id)
                            data-nombre="{{ $nombreProducto }}"
                            data-id-unidad="{{ $idUnidad }}"
                            data-codigo="{{ $codigoCatalogo }}"
                            data-numero-serie="{{ $numeroSerie }}"
                            data-marca="{{ $marcaVisible }}"
                            data-imagen="{{ $imagenUrl }}"
                            data-oficina="{{ $oficinaNombre }}"
                            data-oficina-id="{{ $a->oficina_id }}"
                            data-categoria="{{ $categoria }}"
                            data-search="{{ $textoBusqueda }}">
                        {{ implode(' · ', $partesEtiqueta) }}
                    </option>
                @endforeach
            </select>
            @error('producto_oficina_id')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="oficina_destino_id" class="{{ $labelClass }}">Oficina destino</label>
            <p class="mb-1.5 text-[11px] text-slate-500">Escribe para buscar por nombre, código, departamento o encargado.</p>
            <select name="oficina_destino_id" id="oficina_destino_id" required
                    @class([
                        'select2-traspaso-destino w-full',
                        $fieldBaseClass => ! $enableSelect2,
                        'border-red-300 focus:border-red-400 focus:ring-red-200' => ! $enableSelect2 && $errors->has('oficina_destino_id'),
                        'border-slate-200 focus:border-slate-400 focus:ring-slate-200' => ! $enableSelect2 && $isSlate && ! $errors->has('oficina_destino_id'),
                        'border-slate-200 focus:ring-rose-500/35' => ! $enableSelect2 && ! $isSlate && ! $errors->has('oficina_destino_id'),
                    ])>
                <option value="">— Selecciona oficina —</option>
                @foreach($destinatarios->sortBy([
                    fn ($oficina) => mb_strtolower((string) ($oficina->departamento->nombre ?? 'zzz')),
                    fn ($oficina) => mb_strtolower((string) $oficina->nombre),
                ]) as $o)
                    @php
                        $codigoOficina = filled($o->codigo) ? trim((string) $o->codigo) : '';
                        $nombreDepartamento = $o->departamento->nombre ?? 'Sin departamento';
                        $nombreEncargado = $o->encargado->name ?? '';
                        $textoBusqueda = mb_strtolower(trim(implode(' ', array_filter([
                            $o->nombre,
                            $codigoOficina,
                            $nombreDepartamento,
                            $nombreEncargado,
                            $o->etiqueta(),
                        ]))));
                    @endphp
                    <option value="{{ $o->id }}"
                            @selected(old('oficina_destino_id') == $o->id)
                            data-nombre="{{ $o->nombre }}"
                            data-codigo="{{ $codigoOficina }}"
                            data-departamento="{{ $nombreDepartamento }}"
                            data-encargado="{{ $nombreEncargado }}"
                            data-search="{{ $textoBusqueda }}">
                        {{ $o->etiqueta() }} — {{ $nombreDepartamento }}
                    </option>
                @endforeach
            </select>
            @error('oficina_destino_id')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="motivo" class="{{ $labelClass }}">Motivo (opcional)</label>
            <textarea name="motivo" id="motivo" rows="3" maxlength="1000"
                      @class([
                          $fieldBaseClass,
                          'min-h-[5rem] placeholder:text-slate-400',
                          'border-red-300 focus:border-red-400 focus:ring-red-200' => $errors->has('motivo'),
                          'border-slate-200 focus:border-slate-400 focus:ring-slate-200' => $isSlate && ! $errors->has('motivo'),
                          'border-slate-200 focus:ring-rose-500/35' => ! $isSlate && ! $errors->has('motivo'),
                      ])
                      placeholder="Ej.: cambio de dependencia, reorganización…">{{ old('motivo') }}</textarea>
            @error('motivo')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        @if($isSlate)
            <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-800 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:opacity-95 sm:w-auto"
                    style="background-color:#0f172a;color:#ffffff;">
                <i class="fas fa-paper-plane" aria-hidden="true"></i>
                Enviar solicitud
            </button>
        @else
            <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rose-700 bg-rose-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700 sm:w-auto">
                <i class="fas fa-paper-plane" aria-hidden="true"></i>
                @if($esEncargado ?? false)
                    Enviar a administración municipal
                @else
                    Enviar al encargado de mi oficina
                @endif
            </button>
        @endif
    </form>
@endif
