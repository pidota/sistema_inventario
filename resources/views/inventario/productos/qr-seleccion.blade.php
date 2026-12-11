@extends('layouts.inventario')

@section('title', 'Seleccionar etiquetas QR')
@section('page-title', 'Seleccionar etiquetas QR')
@section('page-description', 'Elige los productos que deseas imprimir en etiquetas')

@section('content')
    <div class="space-y-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="space-y-1">
                    <h2 class="text-lg font-bold text-slate-900">Selecciona productos para imprimir etiquetas QR</h2>
                    <p class="text-sm text-slate-600">Marca los productos y luego usa “Imprimir seleccionados”. Las filas en <span class="font-semibold text-emerald-700">verde</span> ya tienen etiqueta QR impresa.</p>
                    <div class="pt-1 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                            Total vigentes: {{ $totalVigentes }}
                        </span>
                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                            Mostrados en página: {{ $totalMostrados }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span> Etiqueta QR impresa
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-600">
                            <span class="h-2 w-2 rounded-full bg-slate-300"></span> Pendiente de imprimir
                        </span>
                    </div>
                </div>
                <a href="{{ $backUrl ?? route('inventario.productos.catalogo') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-arrow-left"></i> {{ $backText ?? 'Volver al catálogo' }}
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('inventario.productos.etiquetas-qr.imprimir') }}" target="_blank" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @csrf
            <div class="sticky top-0 z-10 border-b border-slate-200 bg-slate-50 px-4 py-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <input id="seleccionar-todos" type="checkbox" class="rounded border-slate-300 text-slate-700 focus:ring-slate-500">
                        <label for="seleccionar-todos" class="text-sm font-medium text-slate-700">Seleccionar todos (lista actual)</label>
                        <label class="ml-2 inline-flex items-center gap-1.5 text-xs font-medium text-slate-600">
                            <input id="filtro-solo-pendientes" type="checkbox" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            Solo pendientes de QR
                        </label>
                    </div>
                    <div class="flex items-center gap-3">
                        <label for="formato-impresion" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Formato</label>
                        <select id="formato-impresion" name="formato" class="rounded-md border border-slate-300 bg-white px-2 py-1.5 text-xs font-semibold text-slate-700 focus:border-slate-500 focus:ring-slate-500">
                            <option value="1">1 por hoja</option>
                            <option value="2">2 por hoja</option>
                            <option value="4">4 por hoja</option>
                            <option value="8" selected>8 por hoja (recomendado)</option>
                            <option value="12">12 por hoja</option>
                            <option value="16">16 por hoja</option>
                            <option value="20">20 por hoja (tope)</option>
                        </select>
                        <p class="text-xs text-slate-500">Total visibles: <span id="contador-visibles" class="font-semibold text-slate-700">{{ $productos->count() }}</span></p>
                        <p class="text-sm text-slate-600">Seleccionados: <span id="contador-seleccionados" class="font-bold text-slate-900">0</span></p>
                        <button id="btn-imprimir" type="submit" disabled
                                class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-50 hover:bg-slate-800">
                            <i class="fas fa-print"></i> Imprimir seleccionados
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-800 text-white">
                        <tr>
                            <th class="w-10 px-3 py-2.5 text-left"></th>
                            <th class="px-3 py-2.5 text-left">ID</th>
                            <th class="px-3 py-2.5 text-left">Producto</th>
                            <th class="px-3 py-2.5 text-left">Categoría</th>
                            <th class="px-3 py-2.5 text-left">Oficina</th>
                            <th class="px-3 py-2.5 text-left">Identificador</th>
                            <th class="px-3 py-2.5 text-left">Serie</th>
                            <th class="px-3 py-2.5 text-left">Etiqueta QR</th>
                        </tr>
                        <tr class="bg-slate-100 text-slate-800">
                            <th class="px-3 py-2 text-left">
                                <button id="limpiar-filtros-tabla" type="button" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-semibold text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition-colors">
                                    Limpiar
                                </button>
                            </th>
                            <th class="px-3 py-2">
                                <input id="filtro-id" type="text" placeholder="ID"
                                       class="w-full rounded border border-slate-300 px-2 py-1 text-xs text-slate-900 focus:border-slate-500 focus:ring-slate-500">
                            </th>
                            <th class="px-3 py-2">
                                <input id="filtro-producto" type="text" placeholder="Nombre"
                                       class="w-full rounded border border-slate-300 px-2 py-1 text-xs text-slate-900 focus:border-slate-500 focus:ring-slate-500">
                            </th>
                            <th class="px-3 py-2">
                                <input id="filtro-categoria" type="text" placeholder="Categoría"
                                       class="w-full rounded border border-slate-300 px-2 py-1 text-xs text-slate-900 focus:border-slate-500 focus:ring-slate-500">
                            </th>
                            <th class="px-3 py-2">
                                <input id="filtro-oficina" type="text" placeholder="Oficina"
                                       class="w-full rounded border border-slate-300 px-2 py-1 text-xs text-slate-900 focus:border-slate-500 focus:ring-slate-500">
                            </th>
                            <th class="px-3 py-2">
                                <input id="filtro-identificador" type="text" placeholder="Identificador"
                                       class="w-full rounded border border-slate-300 px-2 py-1 text-xs text-slate-900 focus:border-slate-500 focus:ring-slate-500">
                            </th>
                            <th class="px-3 py-2">
                                <input id="filtro-serie" type="text" placeholder="Serie"
                                       class="w-full rounded border border-slate-300 px-2 py-1 text-xs text-slate-900 focus:border-slate-500 focus:ring-slate-500">
                            </th>
                            <th class="px-3 py-2"></th>
                        </tr>
                    </thead>
                    <tbody id="tbody-productos-qr" class="divide-y divide-slate-100">
                        @forelse($productos as $producto)
                            @php
                                $esIntangible = ($producto->tipo ?? 'tangible') === 'intangible';
                                $identificador = $esIntangible
                                    ? ($producto->nro_licencia ?: null)
                                    : ($producto->codigo_barras ?: null);
                                $serie = $producto->numero_serie ?: null;
                                $asignacionActiva = $producto->asignaciones->first();
                                $oficinaEtiqueta = $asignacionActiva?->oficina?->nombre ?? $producto->oficina->nombre ?? 'Sin oficina';
                                $qrImpreso = filled($producto->etiqueta_qr_impresa_at);
                            @endphp
                            <tr class="transition-colors {{ $qrImpreso ? 'qr-impreso bg-emerald-50 hover:bg-emerald-100/70 border-l-4 border-emerald-500' : 'hover:bg-slate-50' }}"
                                data-producto-id="{{ $producto->id }}"
                                data-id="{{ strtolower((string) $producto->id) }}"
                                data-producto="{{ strtolower((string) $producto->nombre) }}"
                                data-categoria="{{ strtolower((string) ($producto->categoria->nombre ?? 'sin categoría')) }}"
                                data-oficina="{{ strtolower((string) $oficinaEtiqueta) }}"
                                data-identificador="{{ strtolower((string) ($identificador ?? '')) }}"
                                data-serie="{{ strtolower((string) ($serie ?? '')) }}"
                                data-qr-impreso="{{ $qrImpreso ? '1' : '0' }}">
                                <td class="px-3 py-2.5 align-top">
                                    <input type="checkbox" name="ids[]" value="{{ $producto->id }}" class="qr-item rounded border-slate-300 accent-slate-600 text-slate-700 focus:ring-slate-500">
                                </td>
                                <td class="px-3 py-2.5 align-top font-mono font-semibold text-slate-900">{{ $producto->id }}</td>
                                <td class="px-3 py-2.5 align-top">
                                    <div class="font-semibold text-slate-900">{{ $producto->nombre }}</div>
                                    <a href="{{ route('inventario.productos.show-individual', $producto) }}" class="text-xs text-slate-700 hover:text-slate-900 hover:underline">Ver ficha</a>
                                </td>
                                <td class="px-3 py-2.5 align-top">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</td>
                                <td class="px-3 py-2.5 align-top">
                                    {{ $oficinaEtiqueta }}
                                    @if($asignacionActiva)
                                        <div class="text-[11px] text-slate-500">custodia activa</div>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 align-top">
                                    @if($identificador)
                                        <code class="block rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $identificador }}</code>
                                    @else
                                        <span class="text-slate-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 align-top">
                                    @if($serie)
                                        <code class="block rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $serie }}</code>
                                    @else
                                        <span class="text-slate-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 align-top" data-qr-status>
                                    @if($qrImpreso)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-800">
                                            <i class="fas fa-check"></i> Impresa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-500">
                                            Pendiente
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr id="fila-sin-resultados">
                                <td colspan="8" class="px-3 py-8 text-center text-slate-500">No hay productos para mostrar con los filtros actuales.</td>
                            </tr>
                        @endforelse
                        <tr id="fila-sin-coincidencias" class="hidden">
                            <td colspan="8" class="px-3 py-8 text-center text-slate-500">No hay coincidencias con los filtros en esta página.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 bg-white px-4 py-3">
                @if($productos->hasPages())
                    <div class="flex flex-wrap items-center justify-center gap-2 text-sm">
                        @if($productos->onFirstPage())
                            <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-100 px-3 py-1.5 text-slate-400 cursor-not-allowed">Anterior</span>
                        @else
                            <a href="{{ $productos->previousPageUrl() }}" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 font-semibold text-slate-700 hover:bg-slate-50">Anterior</a>
                        @endif

                        @foreach($productos->getUrlRange(1, $productos->lastPage()) as $page => $url)
                            @if($page == $productos->currentPage())
                                <span class="inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-md border border-slate-900 bg-slate-900 px-2 text-white font-bold">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="inline-flex h-9 min-w-[2.25rem] items-center justify-center rounded-md border border-slate-300 bg-white px-2 font-semibold text-slate-700 hover:bg-slate-50">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($productos->hasMorePages())
                            <a href="{{ $productos->nextPageUrl() }}" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-1.5 font-semibold text-slate-700 hover:bg-slate-50">Siguiente</a>
                        @else
                            <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-100 px-3 py-1.5 text-slate-400 cursor-not-allowed">Siguiente</span>
                        @endif
                    </div>
                @else
                    <p class="text-center text-xs text-slate-500">Solo hay una página de resultados.</p>
                @endif
            </div>

        </form>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const selectAll = document.getElementById('seleccionar-todos');
        const checkboxes = Array.from(document.querySelectorAll('.qr-item'));
        const contador = document.getElementById('contador-seleccionados');
        const contadorVisibles = document.getElementById('contador-visibles');
        const btn = document.getElementById('btn-imprimir');
        const tbody = document.getElementById('tbody-productos-qr');
        const emptyMatchesRow = document.getElementById('fila-sin-coincidencias');
        const rows = tbody ? Array.from(tbody.querySelectorAll('tr[data-id]')) : [];
        const filtros = {
            id: document.getElementById('filtro-id'),
            producto: document.getElementById('filtro-producto'),
            categoria: document.getElementById('filtro-categoria'),
            oficina: document.getElementById('filtro-oficina'),
            identificador: document.getElementById('filtro-identificador'),
            serie: document.getElementById('filtro-serie'),
        };
        const clearFiltersBtn = document.getElementById('limpiar-filtros-tabla');
        const filtroSoloPendientes = document.getElementById('filtro-solo-pendientes');
        const form = document.querySelector('form[action*="etiquetas-qr/imprimir"]');

        function badgeHtmlImpresa() {
            return '<span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[11px] font-semibold text-emerald-800"><i class="fas fa-check"></i> Impresa</span>';
        }

        function marcarFilaComoImpresa(row) {
            if (!row) {
                return;
            }
            row.dataset.qrImpreso = '1';
            row.classList.add('qr-impreso', 'bg-emerald-50', 'hover:bg-emerald-100/70', 'border-l-4', 'border-emerald-500');
            row.classList.remove('hover:bg-slate-50');
            const statusCell = row.querySelector('[data-qr-status]');
            if (statusCell) {
                statusCell.innerHTML = badgeHtmlImpresa();
            }
        }

        function refresh() {
            const selected = checkboxes.filter(c => c.checked).length;
            contador.textContent = String(selected);
            btn.disabled = selected === 0;
            const visibleCheckboxes = checkboxes.filter(c => c.closest('tr') && c.closest('tr').style.display !== 'none');
            if (selectAll) {
                const visibleSelected = visibleCheckboxes.filter(c => c.checked).length;
                selectAll.checked = visibleCheckboxes.length > 0 && visibleSelected === visibleCheckboxes.length;
                selectAll.indeterminate = visibleSelected > 0 && visibleSelected < visibleCheckboxes.length;
            }
        }

        function normalize(value) {
            return (value || '').toString().trim().toLowerCase();
        }

        function aplicarFiltrosEnTabla() {
            const f = {
                id: normalize(filtros.id?.value),
                producto: normalize(filtros.producto?.value),
                categoria: normalize(filtros.categoria?.value),
                oficina: normalize(filtros.oficina?.value),
                identificador: normalize(filtros.identificador?.value),
                serie: normalize(filtros.serie?.value),
            };

            let visibles = 0;
            const soloPendientes = Boolean(filtroSoloPendientes?.checked);
            rows.forEach((row) => {
                const match = (!f.id || row.dataset.id.includes(f.id))
                    && (!f.producto || row.dataset.producto.includes(f.producto))
                    && (!f.categoria || row.dataset.categoria.includes(f.categoria))
                    && (!f.oficina || row.dataset.oficina.includes(f.oficina))
                    && (!f.identificador || row.dataset.identificador.includes(f.identificador))
                    && (!f.serie || row.dataset.serie.includes(f.serie))
                    && (!soloPendientes || row.dataset.qrImpreso !== '1');

                row.style.display = match ? '' : 'none';
                if (match) visibles += 1;
            });

            if (emptyMatchesRow) {
                emptyMatchesRow.classList.toggle('hidden', visibles !== 0 || rows.length === 0);
            }
            if (contadorVisibles) {
                contadorVisibles.textContent = String(visibles);
            }
            refresh();
        }

        if (selectAll) {
            selectAll.addEventListener('change', () => {
                checkboxes
                    .filter(c => c.closest('tr') && c.closest('tr').style.display !== 'none')
                    .forEach(c => c.checked = selectAll.checked);
                refresh();
            });
        }

        Object.values(filtros).forEach((input) => {
            if (input) {
                input.addEventListener('input', aplicarFiltrosEnTabla);
            }
        });
        if (clearFiltersBtn) {
            clearFiltersBtn.addEventListener('click', () => {
                Object.values(filtros).forEach((input) => {
                    if (input) input.value = '';
                });
                if (filtroSoloPendientes) {
                    filtroSoloPendientes.checked = false;
                }
                aplicarFiltrosEnTabla();
            });
        }

        if (filtroSoloPendientes) {
            filtroSoloPendientes.addEventListener('change', aplicarFiltrosEnTabla);
        }

        if (form) {
            form.addEventListener('submit', (event) => {
                event.preventDefault();

                const seleccionados = checkboxes.filter((checkbox) => checkbox.checked);
                if (seleccionados.length === 0) {
                    return;
                }

                const ids = seleccionados.map((checkbox) => checkbox.value);
                const formato = document.getElementById('formato-impresion')?.value ?? '8';
                const csrf = form.querySelector('input[name="_token"]')?.value ?? '';

                const tempForm = document.createElement('form');
                tempForm.method = 'POST';
                tempForm.action = form.action;
                tempForm.target = '_blank';
                tempForm.style.display = 'none';

                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = csrf;
                tempForm.appendChild(tokenInput);

                ids.forEach((id) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = id;
                    tempForm.appendChild(input);
                });

                const formatoInput = document.createElement('input');
                formatoInput.type = 'hidden';
                formatoInput.name = 'formato';
                formatoInput.value = formato;
                tempForm.appendChild(formatoInput);

                document.body.appendChild(tempForm);
                tempForm.submit();
                tempForm.remove();

                seleccionados.forEach((checkbox) => {
                    marcarFilaComoImpresa(checkbox.closest('tr'));
                    checkbox.checked = false;
                });
                refresh();
            });
        }

        checkboxes.forEach(c => c.addEventListener('change', refresh));
        aplicarFiltrosEnTabla();
        refresh();
    })();
</script>
@endpush
