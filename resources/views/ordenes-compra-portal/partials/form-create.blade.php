@include('ordenes-compra.partials.form-create', [
    'storeRoute' => route($portalConfig['routePrefix'].'.ordenes-compra.store'),
    'cancelRoute' => route($portalConfig['routePrefix'].'.ordenes-compra.index'),
    'submitLabel' => 'Registrar orden',
    'mostrarNotaLote' => false,
    'solicitudesDisponibles' => $solicitudesDisponibles ?? collect(),
])
