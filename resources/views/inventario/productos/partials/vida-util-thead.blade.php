<thead>
    <tr class="text-left text-[11px] font-bold uppercase tracking-wider text-slate-600">
        <th class="px-4 py-3.5 whitespace-nowrap w-[1%]"><i class="fas fa-layer-group mr-1.5 text-slate-400"></i>Situación</th>
        <th class="px-2 py-3.5 text-center whitespace-nowrap w-[1%]" title="{{ !empty($hayRevision ?? false) ? 'Selección para extender vencimiento en lote' : '' }}">
            @if(!empty($hayRevision ?? false))
                <input type="checkbox" id="vu-seleccionarTodos" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" aria-label="Seleccionar todos los revisables">
            @else
                <span class="text-slate-300 select-none" aria-hidden="true">—</span>
            @endif
        </th>
        <th class="px-5 py-3.5 whitespace-nowrap"><i class="fas fa-box mr-1.5 text-slate-400"></i>Producto</th>
        <th class="px-5 py-3.5 whitespace-nowrap min-w-[7rem]"><i class="fas fa-user mr-1.5 text-slate-400"></i>Asignado</th>
        <th class="px-5 py-3.5 whitespace-nowrap"><i class="fas fa-tag mr-1.5 text-slate-400"></i>Categoría</th>
        <th class="px-5 py-3.5 text-center whitespace-nowrap"><i class="fas fa-shapes mr-1.5 text-slate-400"></i>Tipo</th>
        <th class="px-5 py-3.5 whitespace-nowrap"><i class="fas fa-calendar-plus mr-1.5 text-slate-400"></i>Adquisición</th>
        <th class="px-5 py-3.5 whitespace-nowrap"><i class="fas fa-calendar-day mr-1.5 text-slate-400"></i>Fin vida útil</th>
        <th class="px-5 py-3.5 text-center whitespace-nowrap"><i class="fas fa-chart-line mr-1.5 text-slate-400"></i>Restante</th>
        <th class="px-5 py-3.5 text-right whitespace-nowrap"><i class="fas fa-calculator mr-1.5 text-slate-400"></i>Depreciación</th>
        <th class="px-5 py-3.5 text-right whitespace-nowrap"><i class="fas fa-gear mr-1.5 text-slate-400"></i>Acciones</th>
    </tr>
</thead>
