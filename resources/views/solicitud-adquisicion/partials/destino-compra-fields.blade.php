        <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-600">
                ¿Dónde se gestiona la compra? <span class="text-red-500">*</span>
            </p>
            <p class="mt-2 text-sm text-slate-700 leading-relaxed">
                Los productos cuyo valor estimado es <strong>mayor a 3 UTM</strong> van a <strong>Adquisiciones</strong>, no a Caja chica.
                Caja chica (Finanzas) es solo para compras menores de <strong>hasta 3 UTM</strong>.
            </p>

            <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm has-[:checked]:border-slate-900 has-[:checked]:ring-1 has-[:checked]:ring-slate-900">
                    <input type="radio" name="destino_compra" value="caja_chica" class="mt-1"
                           {{ old('destino_compra', 'caja_chica') === 'caja_chica' ? 'checked' : '' }} required>
                    <span>
                        <span class="block font-semibold text-slate-900">Caja chica (Finanzas)</span>
                        <span class="mt-0.5 block text-[11px] text-slate-500">Hasta 3 UTM. Compras menores.</span>
                    </span>
                </label>
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm has-[:checked]:border-slate-900 has-[:checked]:ring-1 has-[:checked]:ring-slate-900">
                    <input type="radio" name="destino_compra" value="adquisiciones" class="mt-1"
                           {{ old('destino_compra') === 'adquisiciones' ? 'checked' : '' }} required>
                    <span>
                        <span class="block font-semibold text-slate-900">Adquisiciones</span>
                        <span class="mt-0.5 block text-[11px] text-slate-500">Más de 3 UTM. Compra formal.</span>
                    </span>
                </label>
            </div>
            @error('destino_compra')
                <p class="mt-2 text-[11px] text-red-600">{{ $message }}</p>
            @enderror
        </div>
