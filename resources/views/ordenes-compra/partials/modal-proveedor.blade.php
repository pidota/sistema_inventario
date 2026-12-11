<div id="crearProveedorModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50">
    <div class="flex min-h-screen items-center justify-center p-4" onclick="cerrarModalProveedor(event)">
        <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-slate-100 bg-slate-900 px-5 py-4">
                <h3 class="text-sm font-semibold text-white"><i class="fas fa-plus mr-2"></i>Nuevo proveedor</h3>
                <button type="button" onclick="cerrarModalProveedor(event)" class="text-white/80 hover:text-white"><i class="fas fa-times"></i></button>
            </div>
            <form id="crearProveedorForm">
                @csrf
                <div class="space-y-3 p-5">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Razón social *</label>
                        <input type="text" name="razon_social" id="proveedor_razon_social" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">RUT *</label>
                        <input type="text" name="rut" id="proveedor_rut" required placeholder="12.345.678-9" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                        <p id="rut-error" class="mt-1 hidden text-xs text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>RUT inválido</p>
                        <p id="rut-success" class="mt-1 hidden text-xs text-emerald-600"><i class="fas fa-check-circle mr-1"></i>RUT válido</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Dirección *</label>
                        <input type="text" name="direccion" id="proveedor_direccion" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Teléfono *</label>
                        <input type="text" name="telefono" id="proveedor_telefono" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Correo *</label>
                        <input type="email" name="correo" id="proveedor_correo" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4">
                    <button type="button" onclick="cerrarModalProveedor(event)" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Cancelar</button>
                    <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Crear proveedor</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
function abrirModalProveedor() {
    document.getElementById('crearProveedorModal').classList.remove('hidden');
}
function cerrarModalProveedor(e) {
    if (e) e.preventDefault();
    document.getElementById('crearProveedorModal').classList.add('hidden');
    document.getElementById('crearProveedorForm').reset();
}
function validarRUT(rut) {
    if (!rut || typeof rut !== 'string') return false;
    return /^(\d{1,2})\.(\d{3})\.(\d{3})-([0-9kK])$/.test(rut.trim());
}
function formatearRUT(rut) {
    rut = rut.replace(/[^0-9kK]/g, '');
    if (rut.length <= 1) return rut;
    let numero = rut.slice(0, -1);
    let dv = rut.slice(-1);
    return numero.replace(/\B(?=(\d{3})+(?!\d))/g, '.') + '-' + dv;
}
const rutInput = document.getElementById('proveedor_rut');
if (rutInput) {
    rutInput.addEventListener('input', function() {
        const valorFormateado = formatearRUT(this.value);
        this.value = valorFormateado;
        const completo = /^(\d{1,2})\.(\d{3})\.(\d{3})-[\dkK]$/.test(valorFormateado);
        const err = document.getElementById('rut-error');
        const ok = document.getElementById('rut-success');
        if (completo) {
            const valido = validarRUT(valorFormateado);
            err.classList.toggle('hidden', valido);
            ok.classList.toggle('hidden', !valido);
        } else {
            err.classList.add('hidden');
            ok.classList.add('hidden');
        }
    });
}
const crearProveedorForm = document.getElementById('crearProveedorForm');
if (crearProveedorForm) {
    crearProveedorForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const rut = document.getElementById('proveedor_rut').value;
        if (!validarRUT(rut)) {
            alert('Ingrese un RUT válido (formato 12.345.678-9)');
            return;
        }
        fetch(@json(route($proveedorStoreRoute)), {
            method: 'POST',
            body: new FormData(this),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const sel = document.getElementById('proveedor_id');
                const opt = document.createElement('option');
                opt.value = data.proveedor.id;
                opt.textContent = data.proveedor.razon_social + ' (' + data.proveedor.rut + ')';
                opt.selected = true;
                sel.appendChild(opt);
                cerrarModalProveedor();
            } else {
                alert(data.message || 'Error al crear proveedor');
            }
        })
        .catch(() => alert('Error al crear proveedor'));
    });
}
</script>
@endpush
