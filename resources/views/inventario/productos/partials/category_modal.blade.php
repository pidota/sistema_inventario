@once
    @push('modals')
        <div id="crearCategoriaModal" class="fixed inset-0 z-50 hidden">
            <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeCategoriaModal()"></div>
            <div class="relative max-w-md mx-auto mt-24 bg-white/95 border border-white/60 shadow-[0_50px_120px_-60px_rgba(15,23,42,0.6)] rounded-3xl overflow-hidden">
                <div class="px-7 py-6 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold">Nueva categoría</h3>
                        <p class="text-sm text-slate-200/80 mt-1">Registra una categoría para completar el formulario.</p>
                    </div>
                    <button type="button" class="w-9 h-9 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center transition-colors" onclick="closeCategoriaModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="px-7 pt-6 pb-2 space-y-5 bg-gradient-to-b from-white to-white/90">
                    <form id="crearCategoriaForm" class="space-y-5">
                        @csrf
                        <div class="space-y-2">
                            <label for="categoria_nombre" class="form-label text-xs tracking-[0.3em] text-slate-500">Nombre</label>
                            <input type="text" id="categoria_nombre" name="nombre" class="form-input" placeholder="Ej: Equipos de cómputo" required>
                        </div>
                        <div class="space-y-2">
                            <label for="categoria_descripcion" class="form-label text-xs tracking-[0.3em] text-slate-500">Descripción</label>
                            <textarea id="categoria_descripcion" name="descripcion" class="form-textarea" rows="3" placeholder="Describe brevemente el tipo de activos"></textarea>
                        </div>
                        <div class="space-y-2">
                            <label for="categoria_vida_util_meses" class="form-label text-xs tracking-[0.3em] text-slate-500">Vida útil (meses, opcional)</label>
                            <input type="number" id="categoria_vida_util_meses" name="vida_util_meses" class="form-input" min="0" max="1200" step="1" placeholder="Ej: 60">
                        </div>
                        <div class="space-y-2">
                            <label class="form-label text-xs tracking-[0.3em] text-slate-500">Modo de control</label>
                            <input type="hidden" name="es_inventariable" value="0">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                <input type="checkbox" id="categoria_es_inventariable" name="es_inventariable" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-slate-500" checked>
                                Inventariable patrimonial
                            </label>
                            <div id="categoria_estado_badge" class="inline-flex w-fit items-center rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-900 ring-1 ring-emerald-200">
                                Inventariable: se permite Alta de Inventario
                            </div>
                            <p class="text-xs text-slate-500">Si lo desmarcas, quedará como <strong>solo trazabilidad/consumo</strong> y no podrá ingresar por Alta de Inventario (Art. 10).</p>
                        </div>
                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200 mt-6">
                            <button type="button" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors" onclick="closeCategoriaModal()">Cancelar</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-900 hover:bg-slate-700 shadow">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endpush

    @push('scripts')
        <script>
            function openCategoriaModal() {
                const modal = document.getElementById('crearCategoriaModal');
                if (modal) {
                    modal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                    setTimeout(() => document.getElementById('categoria_nombre')?.focus(), 50);
                }
            }

            function closeCategoriaModal() {
                const modal = document.getElementById('crearCategoriaModal');
                if (modal) {
                    modal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                    document.getElementById('crearCategoriaForm')?.reset();
                    const badge = document.getElementById('categoria_estado_badge');
                    if (badge) {
                        badge.className = 'inline-flex w-fit items-center rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-900 ring-1 ring-emerald-200';
                        badge.textContent = 'Inventariable: se permite Alta de Inventario';
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('crearCategoriaForm');
                if (!form || form.dataset.listenerAttached) return;

                form.dataset.listenerAttached = 'true';
                const inventariableCheckbox = document.getElementById('categoria_es_inventariable');
                const estadoBadge = document.getElementById('categoria_estado_badge');

                const actualizarBadgeInventariable = () => {
                    if (!inventariableCheckbox || !estadoBadge) return;

                    if (inventariableCheckbox.checked) {
                        estadoBadge.className = 'inline-flex w-fit items-center rounded-full bg-emerald-100 px-2.5 py-1 text-[11px] font-semibold text-emerald-900 ring-1 ring-emerald-200';
                        estadoBadge.textContent = 'Inventariable: se permite Alta de Inventario';
                        return;
                    }

                    estadoBadge.className = 'inline-flex w-fit items-center rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-semibold text-amber-900 ring-1 ring-amber-200';
                    estadoBadge.textContent = 'No inventariable: solo trazabilidad/consumo';
                };

                actualizarBadgeInventariable();
                inventariableCheckbox?.addEventListener('change', actualizarBadgeInventariable);

                form.addEventListener('submit', function (event) {
                    event.preventDefault();

                    const formData = new FormData(this);
                    console.log('enviando nueva categoría...', Object.fromEntries(formData));

                    fetch('{{ route('inventario.categorias.store') }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    })
                        .then(async response => {
                            const data = await response.json();
                            console.log('respuesta crear categoria', response.status, data);
                            if (!response.ok) {
                                const errores = data?.errors;
                                const mensajeDetalle = errores ? Object.values(errores).flat().join('\n') : null;
                                const mensaje = mensajeDetalle || data?.message || 'No se pudo crear la categoría.';
                                alert(mensaje);
                                return;
                            }

                            if (data.success && data.categoria) {
                                const selects = document.querySelectorAll('select#categoria_id, select[name="categoria_id"]');
                                selects.forEach(select => {
                                    const option = document.createElement('option');
                                    option.value = data.categoria.id;
                                    const inventariable = Boolean(data.categoria.es_inventariable);
                                    option.textContent = inventariable ? data.categoria.nombre : `${data.categoria.nombre} (No inventariable)`;
                                    option.dataset.esInventariable = inventariable ? '1' : '0';
                                    option.dataset.vidaUtilMeses = data.categoria.vida_util_meses ?? '';
                                    option.selected = true;
                                    select.appendChild(option);
                                    if (window.jQuery && $(select).hasClass('select2-hidden-accessible')) {
                                        $(select).trigger('change');
                                    } else {
                                        select.value = data.categoria.id;
                                        select.dispatchEvent(new Event('change'));
                                    }
                                });
                                if (!selects.length) {
                                    window.location.reload();
                                }
                                closeCategoriaModal();
                            } else {
                                alert(data.message || 'No se pudo crear la categoría.');
                            }
                        })
                        .catch(error => {
                            console.error('Error al crear categoría', error);
                            alert('Ocurrió un error al crear la categoría.');
                        });
                });
            });
        </script>
    @endpush
@endonce
