@extends('layouts.inventario')

@section('title', 'Historial de Decretos')

@push('styles')
    <style>
        .historial-decretos-page .historial-table-scroll {
            max-height: min(70vh, 52rem);
            overflow: auto;
            scrollbar-width: thin;
            scrollbar-color: rgb(148 163 184 / 0.7) transparent;
        }
        .historial-decretos-page .historial-table-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        .historial-decretos-page .historial-table-scroll::-webkit-scrollbar-thumb {
            background-color: rgb(148 163 184 / 0.55);
            border-radius: 9999px;
        }
        .historial-decretos-page table.historial-table {
            border-collapse: separate;
            border-spacing: 0;
        }
        .historial-decretos-page table.historial-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: linear-gradient(to bottom, rgb(248 250 252), rgb(241 245 249));
            box-shadow: 0 1px 0 0 rgb(226 232 240);
            text-align: center;
            vertical-align: middle;
            padding: 0.75rem 0.65rem;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: rgb(71 85 105);
            white-space: nowrap;
        }
        .historial-decretos-page table.historial-table tbody td {
            text-align: center;
            vertical-align: middle;
            padding: 0.85rem 0.65rem;
            border-bottom: 1px solid rgb(241 245 249);
        }
        .historial-decretos-page table.historial-table tbody tr:last-child td {
            border-bottom: none;
        }
        .historial-decretos-page table.historial-table tbody tr {
            transition: background-color 160ms ease;
        }
        .historial-decretos-page table.historial-table tbody tr:hover {
            background-color: rgb(248 250 252 / 0.9);
        }
        .historial-decretos-page table.historial-table tbody tr.fila-pendiente {
            background-color: rgb(255 251 235 / 0.65);
        }
        .historial-decretos-page table.historial-table tbody tr.fila-pendiente:hover {
            background-color: rgb(254 243 199 / 0.45);
        }
        .historial-decretos-page .celda-identificacion {
            min-width: 9.5rem;
        }
        .historial-decretos-page .form-identificacion {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin: 0 auto;
            max-width: 11rem;
        }
        .historial-decretos-page .valor-fijo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 2.25rem;
            padding: 0.35rem 0.5rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: rgb(30 41 59);
        }
        .historial-decretos-page .input-identificacion {
            width: 100%;
            border-radius: 0.5rem;
            border: 1px solid rgb(203 213 225);
            background: white;
            padding: 0.45rem 0.55rem;
            font-size: 0.8125rem;
            text-align: center;
            color: rgb(30 41 59);
            box-shadow: 0 1px 2px rgb(15 23 42 / 0.04);
        }
        .historial-decretos-page .input-identificacion:focus {
            outline: none;
            border-color: rgb(59 130 246);
            box-shadow: 0 0 0 2px rgb(59 130 246 / 0.2);
        }
        .historial-decretos-page .btn-guardar-ident {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            border-radius: 0.5rem;
            background: rgb(15 23 42);
            padding: 0.4rem 0.85rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
            transition: background-color 150ms ease;
        }
        .historial-decretos-page .btn-guardar-ident:hover {
            background: rgb(30 41 59);
        }
        .historial-decretos-page form.form-decreto-row {
            display: contents;
        }
        .historial-decretos-page .acciones-pdf {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }
        .historial-decretos-page .celda-acciones {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        .historial-decretos-page .num-tabular {
            font-variant-numeric: tabular-nums;
        }
    </style>
@endpush

@section('content')
    <div class="historial-decretos-page space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900">Historial de decretos</h2>
                </div>
                <a href="{{ route('inventario.decreto') }}"
                   class="inline-flex shrink-0 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Volver a decretos
                </a>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100 overflow-hidden">
            @if ($decretos->isEmpty())
                <p class="p-8 text-center text-sm text-slate-500">Aún no se registran decretos.</p>
            @else
                <div class="historial-table-scroll">
                    <table class="historial-table min-w-full text-sm">
                        <thead>
                            <tr>
                                <th class="w-[5.5rem]">Tipo</th>
                                <th class="celda-identificacion">N° decreto</th>
                                <th class="celda-identificacion">Fecha</th>
                                <th class="w-[4.5rem]">Filas</th>
                                <th class="w-[4.5rem]">Prod.</th>
                                <th class="min-w-[7rem]">Registrado por</th>
                                <th class="min-w-[10rem]">PDF</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($decretos as $decreto)
                                @php
                                    $nFilas = is_array($decreto->filas_bienes) ? count($decreto->filas_bienes) : 0;
                                    $faltaNumero = blank($decreto->numero_decreto);
                                    $faltaFecha = $decreto->fecha_decreto === null;
                                    $identificacionCompleta = ! $faltaNumero && ! $faltaFecha;
                                    $esFilaEnviada = (int) old('decreto_id') === $decreto->id;
                                    $errorBag = 'decreto_'.$decreto->id;
                                @endphp
                                <tr class="{{ ($faltaNumero || $faltaFecha) ? 'fila-pendiente' : '' }}">
                                    <td>
                                        <div class="flex flex-col items-center justify-center gap-1">
                                            @if($decreto->tipo === 'alta')
                                                <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200/80">Alta</span>
                                            @elseif($decreto->tipo === 'baja')
                                                <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800 ring-1 ring-rose-200/80">Baja</span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-800">Otro</span>
                                            @endif
                                            @if($faltaNumero || $faltaFecha)
                                                <span class="text-[10px] font-medium text-amber-800 leading-tight">Pend. ID</span>
                                            @endif
                                        </div>
                                    </td>

                                    @if($identificacionCompleta)
                                        <td class="celda-identificacion">
                                            <span class="valor-fijo font-mono">{{ $decreto->numero_decreto }}</span>
                                        </td>
                                        <td class="celda-identificacion">
                                            <span class="valor-fijo num-tabular">{{ $decreto->fecha_decreto->format('d/m/Y') }}</span>
                                        </td>
                                    @else
                                        <form method="POST"
                                              id="form-decreto-{{ $decreto->id }}"
                                              action="{{ route('inventario.decreto.update-identificacion', $decreto) }}"
                                              class="form-decreto-row">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="decreto_id" value="{{ $decreto->id }}">
                                                @if(request('page'))
                                                    <input type="hidden" name="page" value="{{ request('page') }}">
                                                @endif

                                            <td class="celda-identificacion">
                                                <div class="form-identificacion">
                                                    @if($faltaNumero)
                                                        <input type="text"
                                                               id="numero_{{ $decreto->id }}"
                                                               name="numero_decreto"
                                                               value="{{ $esFilaEnviada ? old('numero_decreto') : '' }}"
                                                               class="input-identificacion @error('numero_decreto', $errorBag) !border-rose-400 @enderror"
                                                               placeholder="N° ej. 123-2026"
                                                               aria-label="Número de decreto">
                                                        @error('numero_decreto', $errorBag)
                                                            <p class="text-[10px] text-rose-600">{{ $message }}</p>
                                                        @enderror
                                                    @else
                                                        <input type="hidden" name="numero_decreto" value="{{ $decreto->numero_decreto }}">
                                                        <span class="valor-fijo font-mono text-slate-600">{{ $decreto->numero_decreto }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="celda-identificacion">
                                                <div class="form-identificacion">
                                                    @if($faltaFecha)
                                                        <input type="date"
                                                               id="fecha_{{ $decreto->id }}"
                                                               name="fecha_decreto"
                                                               value="{{ $esFilaEnviada ? old('fecha_decreto') : '' }}"
                                                               class="input-identificacion @error('fecha_decreto', $errorBag) !border-rose-400 @enderror"
                                                               aria-label="Fecha del decreto">
                                                        @error('fecha_decreto', $errorBag)
                                                            <p class="text-[10px] text-rose-600">{{ $message }}</p>
                                                        @enderror
                                                    @else
                                                        <input type="hidden" name="fecha_decreto" value="{{ $decreto->fecha_decreto->format('Y-m-d') }}">
                                                        <span class="valor-fijo num-tabular text-slate-600">{{ $decreto->fecha_decreto->format('d/m/Y') }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </form>
                                    @endif

                                    <td>
                                        <span class="inline-flex min-w-[2rem] items-center justify-center rounded-lg bg-slate-100 px-2 py-1 text-sm font-bold text-slate-800 num-tabular">{{ $nFilas }}</span>
                                    </td>
                                    <td>
                                        <span class="inline-flex min-w-[2rem] items-center justify-center rounded-lg bg-slate-100 px-2 py-1 text-sm font-bold text-slate-800 num-tabular">{{ $decreto->productos->count() }}</span>
                                    </td>
                                    <td class="text-slate-700 text-xs sm:text-sm leading-snug">
                                        {{ $decreto->creador?->name ?? 'Sistema' }}
                                    </td>
                                    <td>
                                        <div class="celda-acciones">
                                            @unless($identificacionCompleta)
                                                <button type="submit"
                                                        form="form-decreto-{{ $decreto->id }}"
                                                        class="btn-guardar-ident">
                                                    <i class="fas fa-save" aria-hidden="true"></i>
                                                    Guardar
                                                </button>
                                            @endunless
                                            <div class="acciones-pdf">
                                                <a href="{{ route('inventario.decreto.pdf', $decreto) }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   class="inline-flex items-center rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1.5 text-xs font-semibold text-blue-800 hover:bg-blue-100">
                                                    <i class="fas fa-eye mr-1" aria-hidden="true"></i>
                                                    Ver
                                                </a>
                                                <a href="{{ route('inventario.decreto.pdf', ['decreto' => $decreto, 'descargar' => 1]) }}"
                                                   class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                    <i class="fas fa-download mr-1" aria-hidden="true"></i>
                                                    PDF
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-4 py-3">
                    {{ $decretos->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
