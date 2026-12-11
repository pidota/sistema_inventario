@extends('layouts.app')

@section('title', 'Seleccionar Rol')

@section('content')
<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="card role-wrapper border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h4 mb-1 fw-semibold text-dark">Selecciona tu rol de trabajo</h1>
                        <p class="text-muted mb-0">Hola, {{ auth()->user()->name }}. Elige el rol con el que deseas continuar.</p>
                    </div>

                    <div class="row g-3">
                        @foreach(auth()->user()->roles()->wherePivot('estado', 'activo')->get() as $role)
                            <div class="col-md-6">
                                <button
                                    type="button"
                                    class="role-card w-100 h-100 text-start"
                                    onclick="selectRole('{{ $role->nombre }}')"
                                >
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="role-icon">
                                            <i class="{{ $role->icono }}"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h2 class="h6 mb-1 fw-semibold text-dark">
                                                {{ $role->etiqueta() }}
                                            </h2>
                                            <p class="text-muted mb-2 small">
                                                {{ $role->descripcion }}
                                            </p>
                                            <span class="role-action">Entrar con este rol</span>
                                        </div>
                                    </div>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <div class="text-center mt-4 pt-1">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="fas fa-sign-out-alt me-1"></i>
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Formulario oculto para enviar el rol seleccionado -->
<form id="roleForm" method="POST" action="{{ route('role.select') }}" style="display: none;">
    @csrf
    <input type="hidden" name="selected_role" id="selectedRole">
</form>
@endsection

@section('scripts')
<script>
function selectRole(roleName) {
    document.getElementById('selectedRole').value = roleName;
    document.getElementById('roleForm').submit();
}
</script>

<style>
body {
    background: #f8fafc !important;
}

.role-wrapper {
    border-radius: 14px;
    background: #ffffff;
}

.role-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #ffffff;
    padding: 14px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

.role-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    transform: translateY(-1px);
}

.role-card:focus-visible {
    outline: 2px solid #94a3b8;
    outline-offset: 2px;
}

.role-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    background: #f8fafc;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #334155;
    font-size: 0.95rem;
}

.role-action {
    display: inline-block;
    font-size: 0.78rem;
    font-weight: 600;
    color: #475569;
}
</style>
@endsection
