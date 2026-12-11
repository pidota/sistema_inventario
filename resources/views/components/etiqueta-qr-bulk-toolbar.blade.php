@props([
    'imprimirRoute',
    'targetTableId',
    'formatoDefault' => '8',
])

<div class="etiqueta-qr-bulk-toolbar border-b border-slate-200 bg-slate-50 px-3 py-3 sm:px-4"
     data-target-table="{{ $targetTableId }}"
     data-imprimir-route="{{ $imprimirRoute }}"
     data-csrf="{{ csrf_token() }}">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="checkbox" class="qr-bulk-select-all rounded border-slate-300 text-slate-700 focus:ring-slate-500">
                Seleccionar todos
            </label>
            <label class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600">
                <input type="checkbox" class="qr-bulk-solo-pendientes rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                Solo pendientes de QR
            </label>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-800">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Ya impresa
            </span>
        </div>
        <div class="flex flex-wrap items-center gap-2 sm:gap-3">
            <label class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500">
                Formato
                <select class="qr-bulk-formato rounded-md border border-slate-300 bg-white px-2 py-1 text-xs font-semibold text-slate-700 focus:border-slate-500 focus:ring-slate-500">
                    <option value="1">1 por hoja</option>
                    <option value="2">2 por hoja</option>
                    <option value="4">4 por hoja</option>
                    <option value="8" {{ $formatoDefault === '8' ? 'selected' : '' }}>8 por hoja</option>
                    <option value="12">12 por hoja</option>
                    <option value="16">16 por hoja</option>
                    <option value="20">20 por hoja</option>
                </select>
            </label>
            <p class="text-xs text-slate-600">
                Seleccionados:
                <span class="qr-bulk-contador font-bold text-slate-900">0</span>
            </p>
            <button type="button"
                    class="qr-bulk-imprimir inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white disabled:cursor-not-allowed disabled:opacity-50 hover:bg-slate-800"
                    disabled>
                <i class="fas fa-print text-[10px]"></i>
                Imprimir seleccionados
            </button>
        </div>
    </div>
</div>
