{{-- Modal fuera de main-content (@stack modals) para que quede por encima del thead sticky. JS en @push scripts. --}}
@if(!empty($hayRevision))
    @push('modals')
        {{-- z-[10050] no está en el CSS de producción si no se recompila Vite; z-[9999] ya existe (perfil/nav). --}}
        <div id="vu-modal-extender" class="fixed inset-0 z-[9999] hidden overflow-y-auto bg-slate-900/50" role="dialog" aria-modal="true" aria-labelledby="vu-modal-extender-title">
            <div class="flex min-h-screen items-center justify-center p-4" data-vu-modal-backdrop>
                <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
                    <div class="flex items-center justify-between bg-gradient-to-r from-emerald-600 to-teal-600 px-5 py-4">
                        <h3 id="vu-modal-extender-title" class="text-base font-semibold text-white">
                            <i class="fas fa-calendar-plus mr-2"></i>Extender vencimiento del bien
                        </h3>
                        <button type="button" class="text-white/90 hover:text-white" data-vu-close-extender aria-label="Cerrar">
                            <i class="fas fa-times text-lg"></i>
                        </button>
                    </div>
                    <form id="vu-form-extender">
                        @csrf
                        <input type="hidden" id="vu-producto-id-extender" name="producto_id">
                        <div class="space-y-4 p-5">
                            <div>
                                <label for="vu-meses-extension" class="mb-1.5 block text-xs font-semibold text-slate-700">Meses a extender</label>
                                <input type="number" id="vu-meses-extension" name="meses_extension" min="1" max="120" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" placeholder="Ej: 6">
                            </div>
                            <div>
                                <label for="vu-nuevo-valor" class="mb-1.5 block text-xs font-semibold text-slate-700">Valor actualizado del bien</label>
                                <input type="number" id="vu-nuevo-valor" name="nuevo_valor" min="0" step="0.01" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" placeholder="Ej: 2000">
                                <p id="vu-nuevo-valor-ayuda" class="mt-1 text-[11px] text-slate-500 leading-snug">
                                    Reemplaza el <strong class="font-semibold text-slate-600">precio de compra</strong> del producto en inventario.
                                    Si antes valía $3.000 y registra $2.000, el bien quedará valorizado en $2.000.
                                </p>
                            </div>
                            <div>
                                <label for="vu-estado-fisico-extender" class="mb-1.5 block text-xs font-semibold text-slate-700">Estado físico</label>
                                <select id="vu-estado-fisico-extender" name="estado_fisico" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                    <option value="">Seleccionar…</option>
                                    <option value="bueno">Bueno</option>
                                    <option value="regular">Regular</option>
                                    <option value="malo">Malo</option>
                                </select>
                            </div>
                            <div>
                                <label for="vu-observaciones-extender" class="mb-1.5 block text-xs font-semibold text-slate-700">Observaciones</label>
                                <textarea id="vu-observaciones-extender" name="observaciones" rows="3" class="w-full resize-none rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20" placeholder="Motivo de la extensión…"></textarea>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4">
                            <button type="button" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" data-vu-close-extender>Cancelar</button>
                            <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                <i class="fas fa-calendar-plus mr-2"></i>Extender
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endpush
@endif

@push('modals')
    <div id="vu-modal-baja" class="fixed inset-0 z-[9999] hidden overflow-y-auto bg-slate-900/50" role="dialog" aria-modal="true" aria-labelledby="vu-modal-baja-title">
        <div class="flex min-h-screen items-center justify-center p-4" data-vu-baja-backdrop>
            <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
                <div class="flex items-center justify-between bg-slate-900 px-5 py-4">
                    <h3 id="vu-modal-baja-title" class="text-base font-semibold text-white">
                        <i class="fas fa-file-circle-minus mr-2"></i>Solicitar baja del bien
                    </h3>
                    <button type="button" class="text-white/90 hover:text-white" data-vu-close-baja aria-label="Cerrar">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                <form id="vu-form-baja" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="vu-producto-id-baja" name="producto_id">
                    <input type="hidden" id="vu-oficina-id-baja" name="oficina_id">
                    <div class="space-y-4 p-5">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                            <p><span class="font-semibold text-slate-900">Producto:</span> <span id="vu-baja-producto-nombre">—</span></p>
                            <p class="mt-1"><span class="font-semibold text-slate-900">Categoría:</span> <span id="vu-baja-categoria-nombre">—</span></p>
                            <p class="mt-1" id="vu-baja-oficina-linea"><span class="font-semibold text-slate-900">Oficina:</span> <span id="vu-baja-oficina-nombre">—</span></p>
                        </div>
                        @if(! Auth::user()->firma)
                            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                                Debe registrar su firma digital en <strong>Mi Perfil</strong> antes de solicitar bajas.
                            </div>
                        @endif
                        <div>
                            <label for="vu-motivo-baja" class="mb-1.5 block text-xs font-semibold text-slate-700">Motivo de la solicitud <span class="text-rose-600">*</span></label>
                            <textarea id="vu-motivo-baja" name="motivo_solicitud" rows="3" required maxlength="500" class="w-full resize-none rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/20" placeholder="Indique por qué solicita la baja (vida útil cumplida, obsolescencia, etc.)"></textarea>
                        </div>
                        <div>
                            <label for="vu-fecha-baja" class="mb-1.5 block text-xs font-semibold text-slate-700">Fecha de solicitud <span class="text-rose-600">*</span></label>
                            <input type="date" id="vu-fecha-baja" name="fecha_solicitud" required max="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/20">
                        </div>
                        <div>
                            <label for="vu-adjunto-baja" class="mb-1.5 block text-xs font-semibold text-slate-700">Adjunto informe <span class="font-normal text-slate-500">(opcional)</span></label>
                            <input type="file" id="vu-adjunto-baja" name="adjunto_informe" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.xls,.xlsx" class="w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-slate-700">
                        </div>
                        <p class="text-[11px] text-slate-500 leading-snug">La solicitud pasará por Finanzas y Control interno antes del registro patrimonial.</p>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4">
                        <button type="button" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50" data-vu-close-baja>Cancelar</button>
                        <button type="submit" id="vu-btn-enviar-baja" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 disabled:cursor-not-allowed disabled:opacity-50" @disabled(! Auth::user()->firma)>
                            <i class="fas fa-paper-plane mr-2"></i>Enviar solicitud
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush

@once
@push('scripts')
<script>
(function () {
    const routes = {
        extender: @json(route('inventario.revision.extender')),
        extenderMasivo: @json(route('inventario.revision.extender-masivo')),
        solicitarBaja: @json(route('inventario.revision.solicitar-baja')),
    };
    const tieneFirma = @json((bool) Auth::user()->firma);

    function csrf() {
        const m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.getAttribute('content') : '';
    }

    function vuCerrarExtender() {
        const el = document.getElementById('vu-modal-extender');
        if (el) { el.classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }
    }

    function vuCerrarBaja() {
        const el = document.getElementById('vu-modal-baja');
        if (el) { el.classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }
    }

    window.vuMostrarModalBaja = function (productoId, oficinaId, productoNombre, categoriaNombre, oficinaNombre) {
        const modal = document.getElementById('vu-modal-baja');
        if (!modal) return;
        document.getElementById('vu-producto-id-baja').value = productoId;
        document.getElementById('vu-oficina-id-baja').value = oficinaId || '';
        document.getElementById('vu-baja-producto-nombre').textContent = productoNombre || '—';
        document.getElementById('vu-baja-categoria-nombre').textContent = categoriaNombre || '—';
        const lineaOf = document.getElementById('vu-baja-oficina-linea');
        const nomOf = document.getElementById('vu-baja-oficina-nombre');
        if (oficinaNombre) {
            lineaOf.classList.remove('hidden');
            nomOf.textContent = oficinaNombre;
        } else {
            lineaOf.classList.add('hidden');
            nomOf.textContent = 'Sin oficina (bodega / disponible)';
        }
        document.getElementById('vu-motivo-baja').value = '';
        document.getElementById('vu-fecha-baja').value = new Date().toISOString().slice(0, 10);
        const adj = document.getElementById('vu-adjunto-baja');
        if (adj) adj.value = '';
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    };

    window.vuMostrarModalExtender = function (productoId, precioActual, estadoFisico) {
        const modal = document.getElementById('vu-modal-extender');
        if (!modal) return;
        document.getElementById('vu-producto-id-extender').value = productoId;
        document.getElementById('vu-meses-extension').value = '';
        const inputValor = document.getElementById('vu-nuevo-valor');
        inputValor.value = precioActual != null && precioActual !== '' ? precioActual : '';
        const ayudaValor = document.getElementById('vu-nuevo-valor-ayuda');
        if (ayudaValor && inputValor.value !== '') {
            const actual = Number(inputValor.value);
            if (!Number.isNaN(actual)) {
                ayudaValor.innerHTML = 'Reemplaza el <strong class="font-semibold text-slate-600">precio de compra</strong> del producto. '
                    + 'Valor actual en inventario: <strong class="font-semibold text-slate-700">$'
                    + actual.toLocaleString('es-CL') + '</strong>. Al guardar, el bien quedará con el monto que indique aquí.';
            }
        }
        document.getElementById('vu-estado-fisico-extender').value = estadoFisico || '';
        document.getElementById('vu-observaciones-extender').value = '';
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    };

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-vu-extender]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const productoId = btn.getAttribute('data-producto-id');
                const precioRaw = btn.getAttribute('data-precio-actual');
                const estadoFisico = btn.getAttribute('data-estado-fisico') || '';
                const precioActual = precioRaw !== null && precioRaw !== '' ? precioRaw : null;
                if (typeof window.vuMostrarModalExtender === 'function') {
                    window.vuMostrarModalExtender(productoId, precioActual, estadoFisico);
                }
            });
        });

        document.querySelectorAll('[data-vu-close-extender]').forEach(function (btn) {
            btn.addEventListener('click', function (e) { e.preventDefault(); vuCerrarExtender(); });
        });
        const mExt = document.getElementById('vu-modal-extender');
        if (mExt) {
            mExt.querySelectorAll('[data-vu-modal-backdrop]').forEach(function (el) {
                el.addEventListener('click', function () { vuCerrarExtender(); });
            });
        }

        const selTodos = document.getElementById('vu-seleccionarTodos');
        if (selTodos) {
            selTodos.addEventListener('change', function () {
                document.querySelectorAll('.vu-revision-checkbox:not(:disabled)').forEach(function (cb) {
                    cb.checked = selTodos.checked;
                });
            });
        }

        const btnMasivo = document.getElementById('vu-aplicar-extender-masivo');
        if (btnMasivo) {
            btnMasivo.addEventListener('click', function () {
                const observaciones = document.getElementById('vu-observaciones-masivas').value;
                const nuevaFecha = document.getElementById('vu-nueva-fecha-masiva').value;
                const estadoFisico = document.getElementById('vu-estado-fisico-masivo').value;
                const checkboxes = document.querySelectorAll('.vu-revision-checkbox:checked');

                if (checkboxes.length === 0) { alert('Selecciona al menos una fila con vencimiento vencido'); return; }
                if (!nuevaFecha) { alert('Indica la nueva fecha de vencimiento'); return; }
                if (!confirm('¿Extender la fecha de vencimiento a ' + nuevaFecha + ' en ' + checkboxes.length + ' producto(s)?')) return;

                const ids = Array.from(checkboxes).map(function (cb) { return cb.value; });
                const payload = { ids: ids, nueva_fecha: nuevaFecha, observaciones: observaciones || '' };
                if (estadoFisico) payload.estado_fisico = estadoFisico;

                fetch(routes.extenderMasivo, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf() },
                    body: JSON.stringify(payload),
                })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data.success) { alert(data.message); location.reload(); }
                        else { alert('Error: ' + (data.message || 'desconocido')); }
                    })
                    .catch(function () { alert('Error al extender en lote'); });
            });
        }

        const formExt = document.getElementById('vu-form-extender');
        if (formExt) {
            formExt.addEventListener('submit', function (e) {
                e.preventDefault();
                const fd = new FormData(formExt);
                fetch(routes.extender, {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-CSRF-TOKEN': csrf() },
                })
                    .then(function (r) { return r.text().then(function (t) { return { ok: r.ok, t: t }; }); })
                    .then(function (x) {
                        try {
                            const data = JSON.parse(x.t);
                            if (data.success) { alert(data.message); location.reload(); }
                            else { alert('Error: ' + (data.message || '')); }
                        } catch (err) {
                            alert('Respuesta no válida del servidor');
                        }
                    })
                    .catch(function () { alert('Error al extender'); });
            });
        }

        document.querySelectorAll('[data-vu-solicitar-baja]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!tieneFirma) {
                    alert('Registre su firma digital en Mi Perfil antes de solicitar bajas.');
                    return;
                }
                window.vuMostrarModalBaja(
                    btn.getAttribute('data-producto-id'),
                    btn.getAttribute('data-oficina-id') || '',
                    btn.getAttribute('data-producto-nombre') || '',
                    btn.getAttribute('data-categoria-nombre') || '',
                    btn.getAttribute('data-oficina-nombre') || ''
                );
            });
        });

        document.querySelectorAll('[data-vu-close-baja]').forEach(function (btn) {
            btn.addEventListener('click', function (e) { e.preventDefault(); vuCerrarBaja(); });
        });
        const mBaja = document.getElementById('vu-modal-baja');
        if (mBaja) {
            mBaja.querySelectorAll('[data-vu-baja-backdrop]').forEach(function (el) {
                el.addEventListener('click', function () { vuCerrarBaja(); });
            });
        }

        const formBaja = document.getElementById('vu-form-baja');
        if (formBaja) {
            formBaja.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!tieneFirma) {
                    alert('Registre su firma digital en Mi Perfil.');
                    return;
                }
                if (!confirm('¿Registrar la solicitud de baja de este bien?')) return;
                const fd = new FormData(formBaja);
                if (!fd.get('oficina_id')) {
                    fd.delete('oficina_id');
                }
                fetch(routes.solicitarBaja, {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-CSRF-TOKEN': csrf(), 'Accept': 'application/json' },
                })
                    .then(function (r) { return r.json().then(function (data) { return { ok: r.ok, data: data }; }); })
                    .then(function (x) {
                        if (x.ok && x.data.success) {
                            alert(x.data.message);
                            location.reload();
                        } else {
                            alert('Error: ' + (x.data.message || 'No se pudo registrar la solicitud'));
                        }
                    })
                    .catch(function () { alert('Error al enviar la solicitud de baja'); });
            });
        }
    });
})();
</script>
@endpush
@endonce
