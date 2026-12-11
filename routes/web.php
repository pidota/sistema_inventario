<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RoleSelectionController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProductoImagenController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\DirectorController;
use App\Http\Controllers\SolicitudTraspasoProductoController;
use App\Http\Controllers\ProductoConsultaPublicaController;
use App\Http\Controllers\TomaInventarioController;
use App\Http\Controllers\IncidenciaInventarioController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\SalidaTemporalProductoController;
use App\Http\Controllers\SolicitudesBajaRevisorController;
use App\Actions\Inventario\ObtenerProductosPorOficinasParaVistaAction;

// --------------------------------------------------
// Ruta pública inicial → redirige al login
// --------------------------------------------------
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');



// --------------------------------------------------
// Login
// --------------------------------------------------
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

// Logout seguro con POST
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --------------------------------------------------
// Rutas protegidas por auth
// --------------------------------------------------
Route::middleware('auth')->group(function () {

    // Panel resumen del sistema: solo administrador del sistema (no confundir con administración municipal)
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->middleware('role:admin')
        ->name('dashboard');
    
    // Selección de rol para usuarios con múltiples roles
    Route::get('/select-role', [RoleSelectionController::class, 'showRoleSelection'])->name('role.selection');
    
    // API para búsqueda de productos (accesible para usuarios autenticados)
    Route::get('/inventario/productos/buscar', [InventarioController::class, 'buscarProductos'])->name('inventario.productos.buscar');
    
    Route::post('/select-role', [RoleSelectionController::class, 'selectRole'])->name('role.select');
    Route::get('/change-role', [RoleSelectionController::class, 'changeRole'])->name('role.change');

    // Perfil (todos los usuarios autenticados)
    Route::post('/cambiar-password', [AdminController::class, 'cambiarPassword'])->name('cambiar.password');
    Route::post('/perfil/firma', [AdminController::class, 'actualizarFirmaPerfil'])->name('perfil.firma');

    Route::post('/productos/{producto}/etiqueta-qr-estado', [InventarioController::class, 'actualizarEstadoEtiquetaQrProducto'])
        ->name('productos.etiqueta-qr.estado');

    // Solicitudes de baja — revisión administrativa (previo a inventario)
    Route::middleware(['role:directora_finanzas'])->group(function (): void {
        Route::get('/finanzas/solicitudes-baja', [SolicitudesBajaRevisorController::class, 'indexFinanzas'])->name('finanzas.solicitudes-baja.index');
        Route::post('/finanzas/solicitudes-baja/{id}/aprobar', [SolicitudesBajaRevisorController::class, 'aprobarFinanzas'])->name('finanzas.solicitudes-baja.aprobar');
        Route::post('/finanzas/solicitudes-baja/{id}/rechazar', [SolicitudesBajaRevisorController::class, 'rechazarFinanzas'])->name('finanzas.solicitudes-baja.rechazar');
    });

    // Órdenes de compra — Adquisiciones
    Route::middleware(['role:adquisiciones'])->prefix('adquisiciones')->name('adquisiciones.')->group(function (): void {
        Route::get('/ordenes-compra', [\App\Http\Controllers\OrdenCompraPortalController::class, 'index'])->name('ordenes-compra.index');
        Route::get('/ordenes-compra/create', [\App\Http\Controllers\OrdenCompraPortalController::class, 'create'])->name('ordenes-compra.create');
        Route::post('/ordenes-compra', [\App\Http\Controllers\OrdenCompraPortalController::class, 'store'])->name('ordenes-compra.store');
        Route::get('/ordenes-compra/{orden}', [\App\Http\Controllers\OrdenCompraPortalController::class, 'show'])->name('ordenes-compra.show');
        Route::post('/proveedores', [InventarioController::class, 'storeProveedor'])->name('proveedores.store');
        Route::post('/ordenes-compra/{orden}/subir-documento', [InventarioController::class, 'subirDocumento'])->name('ordenes-compra.subir-documento');
        Route::post('/ordenes-compra/{orden}/subir-anexos', [InventarioController::class, 'subirAnexos'])->name('ordenes-compra.subir-anexos');
        Route::get('/ordenes-compra/{orden}/ver-documento', [InventarioController::class, 'verDocumento'])->name('ordenes-compra.ver-documento');
        Route::get('/ordenes-compra/{orden}/descargar-documento', [InventarioController::class, 'descargarDocumento'])->name('ordenes-compra.descargar-documento');
        Route::get('/anexos/{anexo}/descargar', [InventarioController::class, 'descargarAnexo'])->name('anexos.descargar');
        Route::get('/solicitudes-producto', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'indexAdquisiciones'])->name('solicitud-adquisicion.index');
        Route::get('/solicitudes-producto/{solicitud_adquisicion}', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'showAdquisiciones'])->name('solicitud-adquisicion.show');
        Route::get('/solicitudes-producto/{solicitud_adquisicion}/memo/ver', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'verMemo'])->name('solicitud-adquisicion.memo.ver');
        Route::get('/solicitudes-producto/{solicitud_adquisicion}/memo', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'descargarMemo'])->name('solicitud-adquisicion.memo');
    });

    // Órdenes de compra — Adquisiciones Finanzas
    Route::middleware(['role:adquisiciones_finanzas'])->prefix('adquisiciones-finanzas')->name('adquisiciones-finanzas.')->group(function (): void {
        Route::get('/ordenes-compra', [\App\Http\Controllers\OrdenCompraPortalController::class, 'index'])->name('ordenes-compra.index');
        Route::get('/ordenes-compra/create', [\App\Http\Controllers\OrdenCompraPortalController::class, 'create'])->name('ordenes-compra.create');
        Route::post('/ordenes-compra', [\App\Http\Controllers\OrdenCompraPortalController::class, 'store'])->name('ordenes-compra.store');
        Route::get('/ordenes-compra/{orden}', [\App\Http\Controllers\OrdenCompraPortalController::class, 'show'])->name('ordenes-compra.show');
        Route::post('/proveedores', [InventarioController::class, 'storeProveedor'])->name('proveedores.store');
        Route::post('/ordenes-compra/{orden}/subir-documento', [InventarioController::class, 'subirDocumento'])->name('ordenes-compra.subir-documento');
        Route::post('/ordenes-compra/{orden}/subir-anexos', [InventarioController::class, 'subirAnexos'])->name('ordenes-compra.subir-anexos');
        Route::get('/ordenes-compra/{orden}/ver-documento', [InventarioController::class, 'verDocumento'])->name('ordenes-compra.ver-documento');
        Route::get('/ordenes-compra/{orden}/descargar-documento', [InventarioController::class, 'descargarDocumento'])->name('ordenes-compra.descargar-documento');
        Route::get('/anexos/{anexo}/descargar', [InventarioController::class, 'descargarAnexo'])->name('anexos.descargar');
        Route::get('/solicitudes-producto', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'indexAdquisiciones'])->name('solicitud-adquisicion.index');
        Route::get('/solicitudes-producto/{solicitud_adquisicion}', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'showAdquisiciones'])->name('solicitud-adquisicion.show');
        Route::get('/solicitudes-producto/{solicitud_adquisicion}/memo/ver', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'verMemo'])->name('solicitud-adquisicion.memo.ver');
        Route::get('/solicitudes-producto/{solicitud_adquisicion}/memo', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'descargarMemo'])->name('solicitud-adquisicion.memo');
    });

    Route::middleware(['role:control_interno'])->group(function (): void {
        Route::get('/control-interno/solicitudes-baja', [SolicitudesBajaRevisorController::class, 'indexControlInterno'])->name('control-interno.solicitudes-baja.index');
        Route::post('/control-interno/solicitudes-baja/{id}/aprobar', [SolicitudesBajaRevisorController::class, 'aprobarControlInterno'])->name('control-interno.solicitudes-baja.aprobar');
        Route::post('/control-interno/solicitudes-baja/{id}/rechazar', [SolicitudesBajaRevisorController::class, 'rechazarControlInterno'])->name('control-interno.solicitudes-baja.rechazar');
    });

    Route::middleware(['municipal_traspaso'])->group(function (): void {
        Route::get('/administrador-municipal/traspaso-productos', [SolicitudTraspasoProductoController::class, 'indexAdministradorMunicipal'])->name('admin-municipal.traspaso-productos.index');
        Route::post('/administrador-municipal/traspaso-productos/{solicitud_traspaso_producto}/aprobar', [SolicitudTraspasoProductoController::class, 'aprobar'])->name('admin-municipal.traspaso-productos.aprobar');
        Route::post('/administrador-municipal/traspaso-productos/{solicitud_traspaso_producto}/rechazar', [SolicitudTraspasoProductoController::class, 'rechazar'])->name('admin-municipal.traspaso-productos.rechazar');
    });

    // --------------------------------------------------
    // Dashboards específicos por rol
    // --------------------------------------------------
    
    // Dashboard para Encargado de Inventario
    Route::get('/inventario/dashboard', [InventarioController::class, 'dashboard'])->name('inventario.dashboard');
    
    // --------------------------------------------------
    // Rutas para Encargado de Inventario
    // --------------------------------------------------
    Route::middleware(['role:encargado_inventario'])->group(function () {

        Route::get('/inventario/api/alertas-navbar', [InventarioController::class, 'alertasNavbar'])->name('inventario.api.alertas-navbar');
        
        // Productos
        Route::get('/inventario/productos', [InventarioController::class, 'index'])->name('inventario.productos.index');
        
        // AJAX - Debe estar ANTES de rutas con parámetros
        Route::get('/inventario/productos/verificar-existente', [InventarioController::class, 'verificarProductoExistente'])->name('inventario.productos.verificar-existente');
        Route::get('/inventario/productos/preview-series-oficina', [InventarioController::class, 'previewSeriesOficina'])->name('inventario.productos.preview-series-oficina');
        
        Route::get('/inventario/productos/lotes', [InventarioController::class, 'lista'])->name('inventario.productos.lotes');
        Route::get('/inventario/productos/lista', static function (\Illuminate\Http\Request $request) {
            return redirect()
                ->route('inventario.productos.lotes', $request->query())
                ->setStatusCode(301);
        });
        Route::get('/inventario/productos/catalogo', [InventarioController::class, 'catalogoProductos'])->name('inventario.productos.catalogo');
        Route::get('/inventario/productos/identificadores', [InventarioController::class, 'identificadoresCatalogo'])->name('inventario.productos.identificadores.index');
        Route::get('/inventario/productos/identificadores/editar', [InventarioController::class, 'editIdentificadorCatalogo'])->name('inventario.productos.identificadores.edit');
        Route::put('/inventario/productos/identificadores', [InventarioController::class, 'updateIdentificadorCatalogo'])->name('inventario.productos.identificadores.update');
        Route::post('/inventario/productos/identificadores/fusionar', [InventarioController::class, 'fusionarIdentificadorCatalogo'])->name('inventario.productos.identificadores.fusionar');
        Route::get('/inventario/productos/identificadores/vista-previa-fusion', [InventarioController::class, 'vistaPreviaFusionIdentificador'])->name('inventario.productos.identificadores.vista-previa-fusion');
        Route::get('/inventario/productos/en-oficinas', [InventarioController::class, 'productosEnOficinas'])->name('inventario.productos.en-oficinas');
        Route::get('/inventario/productos/en-oficinas/bodega', [InventarioController::class, 'productosEnBodegaDetalle'])->name('inventario.productos.en-oficinas.bodega');
        Route::get('/inventario/productos/en-oficinas/{oficina}', [InventarioController::class, 'productosEnOficinaDetalle'])->name('inventario.productos.en-oficinas.detalle')->whereNumber('oficina');
        Route::get('/inventario/productos/oficinas/{oficina}/imprimir-qr', [InventarioController::class, 'imprimirQrOficina'])->name('inventario.productos.oficina.imprimir-qr');
        Route::get('/inventario/productos/por-categoria', [InventarioController::class, 'productosIndividuales'])->name('inventario.productos.individuales');
        Route::redirect('/inventario/productos/individuales', '/inventario/productos/por-categoria', 301);
        Route::post('/inventario/productos/etiquetas-qr/imprimir', [InventarioController::class, 'imprimirEtiquetasQrSeleccionadas'])->name('inventario.productos.etiquetas-qr.imprimir');
        Route::get('/inventario/productos/categoria/{categoria_id?}', [InventarioController::class, 'productosPorCategoria'])->name('inventario.productos.por-categoria');
        Route::get('/inventario/productos/individual/{producto}', [InventarioController::class, 'showIndividual'])->name('inventario.productos.show-individual');
        Route::get('/inventario/productos/individual/{producto}/imprimir-qr', [InventarioController::class, 'imprimirEtiquetaQrBien'])->name('inventario.productos.imprimir-qr-bien');
        Route::get('/inventario/productos/create', [InventarioController::class, 'create'])->name('inventario.productos.create');
        Route::get('/inventario/lotes', [LoteController::class, 'index'])->name('inventario.lotes.index');
        Route::get('/inventario/lotes/create', [LoteController::class, 'create'])->name('inventario.lotes.create');
        Route::post('/inventario/lotes', [LoteController::class, 'store'])->name('inventario.lotes.store');
        Route::get('/inventario/lotes/{lote}/edit', [LoteController::class, 'edit'])->name('inventario.lotes.edit');
        Route::put('/inventario/lotes/{lote}', [LoteController::class, 'update'])->name('inventario.lotes.update');
        Route::delete('/inventario/lotes/{lote}', [LoteController::class, 'destroy'])->name('inventario.lotes.destroy');
        Route::get('/inventario/productos/create/bien-municipal', [InventarioController::class, 'createBienMunicipal'])->name('inventario.productos.create-bien');
        Route::get('/inventario/productos/create/lote', [InventarioController::class, 'createLote'])->name('inventario.productos.create-lote');
        Route::get('/inventario/productos/create/individual', [InventarioController::class, 'createIndividual'])->name('inventario.productos.create-individual');
        Route::get('/inventario/productos/create/licencia', [InventarioController::class, 'createLicencia'])->name('inventario.productos.create-licencia');
        Route::get('/inventario/productos/create/vehiculo', [InventarioController::class, 'createVehiculo'])->name('inventario.productos.create-vehiculo');
        Route::post('/inventario/productos', [InventarioController::class, 'store'])->name('inventario.productos.store');
        Route::post('/inventario/productos/vehiculo', [InventarioController::class, 'storeVehiculo'])->name('inventario.productos.store-vehiculo');
        Route::get('/inventario/productos/ver-lote/{lote}', [InventarioController::class, 'verLote'])->name('inventario.productos.ver-lote');
        Route::get('/inventario/productos/{producto}', [InventarioController::class, 'show'])->name('inventario.productos.show');
        Route::get('/inventario/productos/{producto}/edit/{tipo?}', [InventarioController::class, 'edit'])->name('inventario.productos.edit');
        Route::put('/inventario/productos/{producto}', [InventarioController::class, 'update'])->name('inventario.productos.update');
        Route::post('/inventario/productos/{producto}/imagen', [ProductoImagenController::class, 'store'])->name('inventario.productos.imagen.store');
        Route::delete('/inventario/productos/{producto}', [InventarioController::class, 'destroy'])->name('inventario.productos.destroy');
        Route::post('/inventario/productos/bulk-delete', [InventarioController::class, 'bulkDelete'])->name('inventario.productos.bulk-delete');
        Route::delete('/inventario/productos/eliminar-lote/{codigo_barras}', [InventarioController::class, 'eliminarLote'])->name('inventario.productos.eliminar-lote');
        
        // Nuevas rutas para mejoras de categorías
        Route::get('/inventario/productos/exportar/{categoria_id?}', [InventarioController::class, 'exportarProductosCategoria'])->name('inventario.productos.exportar');
        Route::get('/inventario/productos/detalles-rapidos/{producto}', [InventarioController::class, 'detallesRapidos'])->name('inventario.productos.detalles-rapidos');
        
        // Categorías
        Route::get('/inventario/categorias', [InventarioController::class, 'categorias'])->name('inventario.categorias.index');
        Route::get('/inventario/categorias/create', [InventarioController::class, 'createCategoria'])->name('inventario.categorias.create');
        Route::post('/inventario/categorias', [InventarioController::class, 'storeCategoria'])->name('inventario.categorias.store');
        Route::get('/inventario/categorias/{categoria}', [InventarioController::class, 'showCategoria'])->name('inventario.categorias.show');
        Route::get('/inventario/categorias/{categoria}/edit', [InventarioController::class, 'editCategoria'])->name('inventario.categorias.edit');
        Route::put('/inventario/categorias/{categoria}', [InventarioController::class, 'updateCategoria'])->name('inventario.categorias.update');
        Route::post('/inventario/categorias/{categoria}/toggle-inventariable', [InventarioController::class, 'toggleInventariableCategoria'])->name('inventario.categorias.toggle-inventariable');
        Route::delete('/inventario/categorias/{categoria}', [InventarioController::class, 'destroyCategoria'])->name('inventario.categorias.destroy');
        
        // Proveedores
        Route::get('/inventario/proveedores', [InventarioController::class, 'proveedores'])->name('inventario.proveedores.index');
        Route::get('/inventario/proveedores/create', [InventarioController::class, 'createProveedor'])->name('inventario.proveedores.create');
        Route::post('/inventario/proveedores', [InventarioController::class, 'storeProveedor'])->name('inventario.proveedores.store');
        Route::get('/inventario/proveedores/{proveedor}', [InventarioController::class, 'showProveedor'])->name('inventario.proveedores.show');
        Route::get('/inventario/proveedores/{proveedor}/edit', [InventarioController::class, 'editProveedor'])->name('inventario.proveedores.edit');
        Route::put('/inventario/proveedores/{proveedor}', [InventarioController::class, 'updateProveedor'])->name('inventario.proveedores.update');
        Route::delete('/inventario/proveedores/{proveedor}', [InventarioController::class, 'destroyProveedor'])->name('inventario.proveedores.destroy');

        // Reportes
        Route::get('/inventario/reportes', [\App\Http\Controllers\ReporteInventarioController::class, 'index'])->name('inventario.reportes');
        Route::get('/inventario/reportes/folios-facturas', [\App\Http\Controllers\ReporteInventarioController::class, 'buscarFoliosFacturas'])->name('inventario.reportes.folios-facturas');
        Route::get('/inventario/reportes/pdf', [\App\Http\Controllers\ReporteInventarioController::class, 'exportarPdf'])->name('inventario.reportes.pdf');
        Route::get('/inventario/reportes/excel/vista', [\App\Http\Controllers\ReporteInventarioController::class, 'vistaPreviaExcel'])->name('inventario.reportes.excel.vista');
        Route::get('/inventario/reportes/excel', [\App\Http\Controllers\ReporteInventarioController::class, 'exportarExcel'])->name('inventario.reportes.excel');
        
        // AJAX para obtener oficinas por departamento
        Route::get('/inventario/oficinas-por-departamento/{departamento_id}', [InventarioController::class, 'getOficinasPorDepartamento'])->name('inventario.oficinas.por.departamento');
        
        // Órdenes de Compra
        Route::get('/inventario/ordenes-compra', [InventarioController::class, 'indexOrdenesCompra'])->name('inventario.ordenes-compra.index');
        Route::get('/inventario/ordenes-compra/create', [InventarioController::class, 'createOrdenCompra'])->name('inventario.ordenes-compra.create');
        Route::post('/inventario/ordenes-compra', [InventarioController::class, 'storeOrdenCompra'])->name('inventario.ordenes-compra.store');
        Route::get('/inventario/ordenes-compra/{orden}/lote-recepcion', [InventarioController::class, 'loteRecepcionPorOrden'])->name('inventario.ordenes-compra.lote-recepcion');
        Route::get('/inventario/ordenes-compra/{orden}', [InventarioController::class, 'showOrdenCompra'])->name('inventario.ordenes-compra.show');
        
        // Solicitudes de Baja
        Route::get('/inventario/solicitudes-baja/historial', [InventarioController::class, 'historialSolicitudesBaja'])->name('inventario.solicitudes-baja.historial'); // redirige al index
        Route::get('/inventario/solicitudes-baja', [InventarioController::class, 'gestionarSolicitudesBaja'])->name('inventario.solicitudes-baja.index');
        Route::post('/inventario/solicitudes-baja/{id}/aprobar', [InventarioController::class, 'aprobarSolicitudBaja'])->name('inventario.solicitudes-baja.aprobar');
        Route::post('/inventario/solicitudes-baja/{id}/rechazar', [InventarioController::class, 'rechazarSolicitudBaja'])->name('inventario.solicitudes-baja.rechazar');

        // Traspaso entre oficinas: consulta informativa (autorización = administrador municipal)
        Route::get('/inventario/traspaso-productos', [SolicitudTraspasoProductoController::class, 'indexEncargado'])->name('inventario.traspaso-productos.index');
        Route::post('/inventario/traspaso-productos/{solicitud_traspaso_producto}/realizado', [SolicitudTraspasoProductoController::class, 'marcarTraspasoFisicoRealizado'])->name('inventario.traspaso-productos.realizado');
        Route::get('/inventario/traspaso-productos/historial', [SolicitudTraspasoProductoController::class, 'historialTraspasosAprobados'])->name('inventario.traspaso-productos.historial');
        Route::get('/inventario/solicitudes-producto', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'indexInventario'])->name('inventario.solicitud-adquisicion.index');
        Route::get('/inventario/solicitudes-producto/{solicitud_adquisicion}', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'showInventario'])->name('inventario.solicitud-adquisicion.show');
        Route::post('/inventario/solicitudes-producto/{solicitud_adquisicion}/ingresada', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'marcarIngresadaInventario'])->name('inventario.solicitud-adquisicion.ingresada');
        Route::get('/inventario/salidas-temporales', [SalidaTemporalProductoController::class, 'indexEncargado'])->name('inventario.salidas-temporales.index');
        Route::post('/inventario/salidas-temporales/{salida_temporal_producto}/aprobar', [SalidaTemporalProductoController::class, 'aprobar'])->name('inventario.salidas-temporales.aprobar');
        Route::post('/inventario/salidas-temporales/{salida_temporal_producto}/rechazar', [SalidaTemporalProductoController::class, 'rechazar'])->name('inventario.salidas-temporales.rechazar');
        Route::post('/inventario/salidas-temporales/{salida_temporal_producto}/retornar', [SalidaTemporalProductoController::class, 'retornar'])->name('inventario.salidas-temporales.retornar');

        Route::get('/inventario/decreto', [InventarioController::class, 'decreto'])->name('inventario.decreto');
        Route::get('/inventario/decreto/historial', [InventarioController::class, 'historialDecretos'])->name('inventario.decreto.historial');
        Route::patch('/inventario/decreto/{decreto}/identificacion', [InventarioController::class, 'actualizarIdentificacionDecreto'])->name('inventario.decreto.update-identificacion');
        Route::get('/inventario/decreto/{decreto}/pdf', [InventarioController::class, 'decretoPdf'])->name('inventario.decreto.pdf');
        Route::post('/inventario/decreto', [InventarioController::class, 'guardarDecreto'])->name('inventario.decreto.store');

        Route::get('/inventario/tomas', [TomaInventarioController::class, 'index'])->name('inventario.tomas.index');
        Route::post('/inventario/tomas', [TomaInventarioController::class, 'store'])->name('inventario.tomas.store');
        Route::get('/inventario/tomas/{toma}', [TomaInventarioController::class, 'show'])->name('inventario.tomas.show');
        Route::get('/inventario/tomas/{toma}/oficinas/{tomaOficina}', [TomaInventarioController::class, 'showOficina'])->name('inventario.tomas.oficinas.show');
        Route::put('/inventario/tomas/{toma}/oficinas/{tomaOficina}', [TomaInventarioController::class, 'updateOficina'])->name('inventario.tomas.oficinas.update');
        Route::post('/inventario/tomas/{toma}/oficinas/{tomaOficina}/cerrar', [TomaInventarioController::class, 'closeOficina'])->name('inventario.tomas.oficinas.close');
        Route::post('/inventario/tomas/{toma}/cerrar', [TomaInventarioController::class, 'closeToma'])->name('inventario.tomas.close');
        Route::get('/inventario/tomas/{toma}/pdf', [TomaInventarioController::class, 'exportPdf'])->name('inventario.tomas.pdf');
        Route::get('/inventario/incidencias', [IncidenciaInventarioController::class, 'index'])->name('inventario.incidencias.index');
        Route::post('/inventario/incidencias/siniestro', [IncidenciaInventarioController::class, 'storeSiniestro'])->name('inventario.incidencias.siniestro.store');
        Route::post('/inventario/incidencias/{incidencia}/estado', [IncidenciaInventarioController::class, 'updateEstado'])->name('inventario.incidencias.estado');

        Route::get('/inventario/ordenes-compra/{orden}/edit', [InventarioController::class, 'editOrdenCompra'])->name('inventario.ordenes-compra.edit');
        Route::put('/inventario/ordenes-compra/{orden}', [InventarioController::class, 'updateOrdenCompra'])->name('inventario.ordenes-compra.update');
        Route::delete('/inventario/ordenes-compra/{orden}', [InventarioController::class, 'destroyOrdenCompra'])->name('inventario.ordenes-compra.destroy');
        
        // Gestión de estados de órdenes
        Route::post('/inventario/ordenes-compra/{orden}/cambiar-estado', [InventarioController::class, 'cambiarEstadoOrden'])->name('inventario.ordenes-compra.cambiar-estado');
        
        // Generar PDF de orden de compra
        Route::get('/inventario/ordenes-compra/{orden}/pdf', [InventarioController::class, 'generarPdfOrdenCompra'])->name('inventario.ordenes-compra.pdf');
        
        // Gestión de documentos de órdenes
        Route::post('/inventario/ordenes-compra/{orden}/subir-documento', [InventarioController::class, 'subirDocumento'])->name('inventario.ordenes-compra.subir-documento');
        Route::get('/inventario/ordenes-compra/{orden}/ver-documento', [InventarioController::class, 'verDocumento'])->name('inventario.ordenes-compra.ver-documento');
        Route::get('/inventario/ordenes-compra/{orden}/descargar-documento', [InventarioController::class, 'descargarDocumento'])->name('inventario.ordenes-compra.descargar-documento');
        Route::delete('/inventario/ordenes-compra/{orden}/eliminar-documento', [InventarioController::class, 'eliminarDocumento'])->name('inventario.ordenes-compra.eliminar-documento');
        
        // Gestión de anexos de órdenes
        Route::post('/inventario/ordenes-compra/{orden}/subir-anexos', [InventarioController::class, 'subirAnexos'])->name('inventario.ordenes-compra.subir-anexos');
        Route::get('/inventario/anexos/{anexo}/descargar', [InventarioController::class, 'descargarAnexo'])->name('inventario.anexos.descargar');
        Route::delete('/inventario/anexos/{anexo}/eliminar', [InventarioController::class, 'eliminarAnexo'])->name('inventario.anexos.eliminar');
        
        // Asignaciones de Productos (solo encargado de inventario)
        Route::get('/inventario/asignaciones', [InventarioController::class, 'verAsignaciones'])->name('inventario.asignaciones.index');
        Route::get('/inventario/asignaciones/asignar', [InventarioController::class, 'asignarProductos'])->name('inventario.asignaciones.asignar');
        Route::post('/inventario/asignaciones/asignar', [InventarioController::class, 'guardarAsignacion'])->name('inventario.asignaciones.asignar.guardar');
        Route::post('/inventario/asignaciones/asignar-masivo', [InventarioController::class, 'guardarAsignacionMasiva'])->name('inventario.asignaciones.asignar.masivo');
        Route::post('/inventario/asignaciones/verificar', [InventarioController::class, 'verificarAsignacionExistente'])->name('inventario.asignaciones.verificar');
        Route::post('/inventario/asignaciones/{asignacion}/revisar', [InventarioController::class, 'revisarAsignacion'])->name('inventario.asignaciones.revisar');
        Route::delete('/inventario/asignaciones/{asignacion}', [InventarioController::class, 'eliminarAsignacion'])->name('inventario.asignaciones.eliminar');
        
        // Vida Útil de Productos (solo encargado de inventario) - Nueva ruta
        Route::get('/inventario/vida-util', [InventarioController::class, 'vidaUtilProductos'])->name('inventario.vida-util');
        
        // Donaciones (solo encargado de inventario)
        Route::get('/inventario/donaciones', [InventarioController::class, 'indexDonaciones'])->name('inventario.donaciones.index');
        Route::get('/inventario/donaciones/crear', [InventarioController::class, 'createDonacion'])->name('inventario.donaciones.create');
        Route::post('/inventario/donaciones', [InventarioController::class, 'storeDonacion'])->name('inventario.donaciones.store');
        Route::get('/inventario/donaciones/{donacion}', [InventarioController::class, 'showDonacion'])->name('inventario.donaciones.show');
        Route::get('/inventario/donaciones/{donacion}/editar', [InventarioController::class, 'editDonacion'])->name('inventario.donaciones.edit');
        Route::put('/inventario/donaciones/{donacion}', [InventarioController::class, 'updateDonacion'])->name('inventario.donaciones.update');
        Route::delete('/inventario/donaciones/{donacion}', [InventarioController::class, 'destroyDonacion'])->name('inventario.donaciones.destroy');
        Route::post('/inventario/donaciones/{donacion}/entregar', [InventarioController::class, 'entregarDonacion'])->name('inventario.donaciones.entregar');
        Route::get('/inventario/donaciones/{donacion}/acta-pdf', [InventarioController::class, 'generarActaPDF'])->name('inventario.donaciones.acta-pdf');

        // Remates (solo encargado de inventario)
        Route::get('/inventario/remates', [InventarioController::class, 'indexRemates'])->name('inventario.remates.index');
        Route::get('/inventario/remates/crear', [InventarioController::class, 'createRemate'])->name('inventario.remates.create');
        Route::post('/inventario/remates', [InventarioController::class, 'storeRemate'])->name('inventario.remates.store');
        Route::get('/inventario/remates/{remate}', [InventarioController::class, 'showRemate'])->name('inventario.remates.show');
        Route::put('/inventario/remates/{remate}', [InventarioController::class, 'updateRemate'])->name('inventario.remates.update');
        Route::delete('/inventario/remates/{remate}', [InventarioController::class, 'destroyRemate'])->name('inventario.remates.destroy');
        Route::post('/inventario/remates/{remate}/finalizar', [InventarioController::class, 'finalizarRemate'])->name('inventario.remates.finalizar');

        // Revisión de Productos Vencidos (alias legacy -> pantalla unificada de vida útil)
        Route::redirect('/inventario/revision', '/inventario/vida-util', 301)->name('inventario.revision.index');
        
        // Rutas específicas primero (deben ir ANTES de las rutas con parámetros)
        Route::post('/inventario/revision/extender', [InventarioController::class, 'extenderFecha'])->name('inventario.revision.extender');
        Route::post('/inventario/revision/solicitar-baja', [InventarioController::class, 'solicitarBajaDesdeVidaUtil'])->name('inventario.revision.solicitar-baja');
        Route::post('/inventario/revision/desechar', [InventarioController::class, 'desecharProducto'])->name('inventario.revision.desechar');
        Route::post('/inventario/revision/extender-masivo', [InventarioController::class, 'extenderFechaMasivo'])->name('inventario.revision.extender-masivo');
        Route::post('/inventario/revision/desechar-masivo', [InventarioController::class, 'desecharProductoMasivo'])->name('inventario.revision.desechar-masivo');
        
        // Ruta con parámetro al final
        Route::post('/inventario/revision/{asignacion}', [InventarioController::class, 'procesarRevision'])->name('inventario.revision.procesar');
    });

    // Dashboard para Director
    Route::get('/director/dashboard', [DirectorController::class, 'dashboardDirector'])
        ->middleware('role:director')
        ->name('director.dashboard');
    
    // --------------------------------------------------
    // Rutas para Directores
    // --------------------------------------------------
    Route::middleware(['role:director'])->group(function () {
        Route::redirect('/director/mis-productos', '/director/productos-oficina', 301)->name('director.productos.mis-productos');
        Route::redirect('/director/generar-qr', '/director/generar-qr-oficina', 301)->name('director.qr.generar');
        // Solicitar baja (igual que funcionario)
        Route::get('/director/solicitar-baja', [DirectorController::class, 'solicitarBajaProductosDirector'])->name('director.productos.solicitar-baja');
        Route::post('/director/solicitar-baja', [DirectorController::class, 'procesarSolicitudBajaDirector'])->name('director.productos.procesar-solicitud-baja');
        Route::get('/director/api/alertas-navbar', [DirectorController::class, 'alertasNavbarDirector'])->name('director.api.alertas-navbar');
        Route::get('/director/solicitudes-baja', [DirectorController::class, 'gestionarSolicitudesBajaDirector'])->name('director.solicitudes-baja.index');
        Route::post('/director/solicitudes-baja/{id}/aprobar', [DirectorController::class, 'aprobarSolicitudBajaDirector'])->name('director.solicitudes-baja.aprobar');
        Route::post('/director/solicitudes-baja/{id}/rechazar', [DirectorController::class, 'rechazarSolicitudBajaDirector'])->name('director.solicitudes-baja.rechazar');

        Route::get('/director/traspaso-productos/solicitar', [SolicitudTraspasoProductoController::class, 'createDirector'])->name('director.traspaso-productos.solicitar');
        Route::post('/director/traspaso-productos', [SolicitudTraspasoProductoController::class, 'store'])->name('director.traspaso-productos.store');
        Route::get('/director/traspaso-productos', [SolicitudTraspasoProductoController::class, 'misSolicitudesDirector'])->name('director.traspaso-productos.mis-solicitudes');
        Route::get('/director/traspaso-productos/revision', [SolicitudTraspasoProductoController::class, 'indexRevisionEncargadoDirector'])->name('director.traspaso-productos.revision');
        Route::post('/director/traspaso-productos/{solicitud_traspaso_producto}/aprobar-encargado', [SolicitudTraspasoProductoController::class, 'aprobarEncargadoOrigen'])->name('director.traspaso-productos.aprobar-encargado');
        Route::post('/director/traspaso-productos/{solicitud_traspaso_producto}/rechazar-encargado', [SolicitudTraspasoProductoController::class, 'rechazarEncargadoOrigen'])->name('director.traspaso-productos.rechazar-encargado');
        Route::get('/director/incidencias/siniestro', [IncidenciaInventarioController::class, 'createSiniestroDirector'])->name('director.incidencias.siniestro');
        Route::post('/director/incidencias/siniestro', [IncidenciaInventarioController::class, 'storeSiniestroDirector'])->name('director.incidencias.siniestro.store');
        Route::get('/director/salidas-temporales/solicitar', [SalidaTemporalProductoController::class, 'createDirector'])->name('director.salidas-temporales.solicitar');
        Route::post('/director/salidas-temporales', [SalidaTemporalProductoController::class, 'store'])->name('director.salidas-temporales.store');
        Route::get('/director/salidas-temporales', [SalidaTemporalProductoController::class, 'misSolicitudesDirector'])->name('director.salidas-temporales.mis-solicitudes');
        
        // Productos de Oficina (igual que funcionario si es encargado)
        Route::get('/director/productos-oficina', [DirectorController::class, 'productosOficinaDirector'])->name('director.productos.productos-oficina');
        Route::get('/director/generar-qr-oficina', [DirectorController::class, 'generarQrOficinaDirector'])->name('director.qr.generar-qr-oficina');
        Route::post('/director/generar-qr-oficina', [DirectorController::class, 'procesarGenerarQrOficinaDirector'])->name('director.qr.procesar-generar-qr-oficina');
        Route::get('/director/qr-oficina/imprimir/{oficina}', [DirectorController::class, 'mostrarImprimibleQrOficinaDirector'])->name('director.qr.imprimir-oficina');

        Route::get('/director/solicitudes-producto', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'indexDirector'])->name('director.solicitud-adquisicion.index');
        Route::get('/director/solicitudes-producto/historial', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'historialDirector'])->name('director.solicitud-adquisicion.historial');
        Route::get('/director/solicitudes-producto/{solicitud_adquisicion}/memo', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'descargarMemoDirector'])->name('director.solicitud-adquisicion.memo');
        Route::post('/director/solicitudes-producto/{id}/aprobar', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'aprobarDirector'])->name('director.solicitud-adquisicion.aprobar');
        Route::post('/director/solicitudes-producto/{id}/rechazar', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'rechazarDirector'])->name('director.solicitud-adquisicion.rechazar');
        Route::get('/director/solicitar-producto', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'createDirector'])->name('director.solicitud-adquisicion.solicitar');
        Route::post('/director/solicitar-producto', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'storeDirector'])->name('director.solicitud-adquisicion.store');
        Route::get('/director/mis-solicitudes-producto', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'misSolicitudesDirector'])->name('director.solicitud-adquisicion.mis-solicitudes');
        Route::post('/director/mis-solicitudes-producto/{solicitud_adquisicion}/recibido', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'marcarRecibidoDirector'])->name('director.solicitud-adquisicion.recibido');
    });
    
    // --------------------------------------------------
    // Rutas para Directores
    // --------------------------------------------------
    
    // --------------------------------------------------
    // Rutas solo para administradores
    // --------------------------------------------------
    Route::middleware(['role:admin'])->group(function () {

        // Ruta de prueba para verificar middleware
        Route::get('/test-admin', function() {
            return 'Middleware funcionando correctamente - Eres administrador';
        })->name('test.admin');

        // ----------------- Departamentos -----------------
        Route::get('/departamentos', [AdminController::class, 'departamentos'])->name('departamentos.index');
        Route::get('/departamentos/create', [AdminController::class, 'createDepartamento'])->name('departamentos.create');
        Route::post('/departamentos', [AdminController::class, 'storeDepartamento'])->name('departamentos.store');
        Route::get('/departamentos/{departamento}', [AdminController::class, 'showDepartamento'])->name('departamentos.show');
        Route::get('/departamentos/{departamento}/edit', [AdminController::class, 'editDepartamento'])->name('departamentos.edit');
        Route::put('/departamentos/{departamento}', [AdminController::class, 'updateDepartamento'])->name('departamentos.update');
        Route::delete('/departamentos/{departamento}', [AdminController::class, 'destroyDepartamento'])->name('departamentos.destroy');

        // Rutas para Oficinas
        Route::get('/oficinas', [AdminController::class, 'oficinas'])->name('oficinas.index');
        Route::get('/oficinas/create', [AdminController::class, 'createOficina'])->name('oficinas.create');
        Route::post('/oficinas', [AdminController::class, 'storeOficina'])->name('oficinas.store');
        Route::get('/oficinas/{oficina}', [AdminController::class, 'showOficina'])->name('oficinas.show');
        Route::get('/oficinas/{oficina}/edit', [AdminController::class, 'editOficina'])->name('oficinas.edit');
        Route::put('/oficinas/{oficina}', [AdminController::class, 'updateOficina'])->name('oficinas.update');
        Route::delete('/oficinas/{oficina}', [AdminController::class, 'destroyOficina'])->name('oficinas.destroy');

        // Rutas para Usuarios
        Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('users.index');
        Route::get('/usuarios/create', [AdminController::class, 'createUsuario'])->name('users.create');
        Route::post('/usuarios', [AdminController::class, 'storeUsuario'])->name('users.store');
        Route::get('/usuarios/{usuario}', [AdminController::class, 'showUsuario'])->name('users.show');
        Route::get('/usuarios/{usuario}/edit', [AdminController::class, 'editUsuario'])->name('users.edit');
        Route::put('/usuarios/{usuario}', [AdminController::class, 'updateUsuario'])->name('users.update');
        Route::delete('/usuarios/{usuario}', [AdminController::class, 'destroyUsuario'])->name('users.destroy');
        
        // Rutas para Respaldos de Base de Datos
        Route::get('/admin/backups', [AdminController::class, 'backups'])->name('admin.backups.index');
        Route::post('/admin/backups/create', [AdminController::class, 'createBackup'])->name('admin.backups.create');
        Route::get('/admin/backups/download/{filename}', [AdminController::class, 'downloadBackup'])->name('admin.backups.download');
        Route::post('/admin/backups/upload', [AdminController::class, 'uploadBackup'])->name('admin.backups.upload');
        Route::delete('/admin/backups/{filename}', [AdminController::class, 'deleteBackup'])->name('admin.backups.delete');
        Route::post('/admin/backups/restore/{filename}', [AdminController::class, 'restoreBackup'])->name('admin.backups.restore');

    });

    // --------------------------------------------------
    // Rutas para Funcionarios
    // --------------------------------------------------
    Route::middleware(['role:funcionario'])->group(function () {
        Route::get('/funcionario/dashboard', [FuncionarioController::class, 'dashboardFuncionario'])->name('funcionario.dashboard');
        Route::redirect('/funcionario/mis-productos', '/funcionario/productos-oficina', 301);
        Route::get('/funcionario/productos-oficina', [FuncionarioController::class, 'productosOficinaFuncionario'])->name('funcionario.productos.productos-oficina');
        Route::post('/funcionario/productos/{producto}/imagen', [ProductoImagenController::class, 'store'])->name('funcionario.productos.imagen.store');
        Route::post('/funcionario/productos/etiquetas-qr/imprimir', [InventarioController::class, 'imprimirEtiquetasQrSeleccionadas'])->name('funcionario.productos.etiquetas-qr.imprimir');
        Route::get('/funcionario/traspaso-productos/solicitar', [SolicitudTraspasoProductoController::class, 'createFuncionario'])->name('funcionario.traspaso-productos.solicitar');
        Route::post('/funcionario/traspaso-productos', [SolicitudTraspasoProductoController::class, 'store'])->name('funcionario.traspaso-productos.store');
        Route::get('/funcionario/traspaso-productos', [SolicitudTraspasoProductoController::class, 'misSolicitudesFuncionario'])->name('funcionario.traspaso-productos.mis-solicitudes');
        Route::get('/funcionario/traspaso-productos/revision', [SolicitudTraspasoProductoController::class, 'indexRevisionEncargadoFuncionario'])->name('funcionario.traspaso-productos.revision');
        Route::post('/funcionario/traspaso-productos/{solicitud_traspaso_producto}/aprobar-encargado', [SolicitudTraspasoProductoController::class, 'aprobarEncargadoOrigen'])->name('funcionario.traspaso-productos.aprobar-encargado');
        Route::post('/funcionario/traspaso-productos/{solicitud_traspaso_producto}/rechazar-encargado', [SolicitudTraspasoProductoController::class, 'rechazarEncargadoOrigen'])->name('funcionario.traspaso-productos.rechazar-encargado');
        Route::get('/funcionario/incidencias/siniestro', [IncidenciaInventarioController::class, 'createSiniestroFuncionario'])->name('funcionario.incidencias.siniestro');
        Route::post('/funcionario/incidencias/siniestro', [IncidenciaInventarioController::class, 'storeSiniestroFuncionario'])->name('funcionario.incidencias.siniestro.store');
        Route::get('/funcionario/salidas-temporales/solicitar', [SalidaTemporalProductoController::class, 'createFuncionario'])->name('funcionario.salidas-temporales.solicitar');
        Route::post('/funcionario/salidas-temporales', [SalidaTemporalProductoController::class, 'store'])->name('funcionario.salidas-temporales.store');
        Route::get('/funcionario/salidas-temporales', [SalidaTemporalProductoController::class, 'misSolicitudesFuncionario'])->name('funcionario.salidas-temporales.mis-solicitudes');
        Route::get('/funcionario/generar-qr', [FuncionarioController::class, 'generarQR'])->name('funcionario.qr.generar');
        Route::get('/funcionario/dar-de-baja', [FuncionarioController::class, 'darDeBajaProductos'])->name('funcionario.productos.dar-de-baja');
        Route::post('/funcionario/dar-de-baja', [FuncionarioController::class, 'procesarDarDeBaja'])->name('funcionario.productos.procesar-dar-de-baja');
        
        // Rutas para encargados de oficina
        Route::get('/funcionario/inventario-oficinas', [FuncionarioController::class, 'inventarioOficinasEncargado'])->name('funcionario.productos.inventario-oficinas');
        Route::get('/funcionario/generar-qr-oficina', [FuncionarioController::class, 'generarQrOficina'])->name('funcionario.qr.generar-qr-oficina');
        Route::post('/funcionario/generar-qr-oficina', [FuncionarioController::class, 'procesarGenerarQrOficina'])->name('funcionario.qr.procesar-generar-qr-oficina');
        Route::get('/funcionario/qr-oficina/imprimir/{oficina}', [FuncionarioController::class, 'mostrarImprimibleQrOficina'])->name('funcionario.qr.imprimir-oficina');
        Route::get('/funcionario/solicitar-producto', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'createFuncionario'])->name('funcionario.solicitud-adquisicion.solicitar');
        Route::post('/funcionario/solicitar-producto', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'storeFuncionario'])->name('funcionario.solicitud-adquisicion.store');
        Route::get('/funcionario/solicitudes-producto', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'misSolicitudesFuncionario'])->name('funcionario.solicitud-adquisicion.mis-solicitudes');
        Route::post('/funcionario/solicitudes-producto/{solicitud_adquisicion}/recibido', [\App\Http\Controllers\SolicitudAdquisicionController::class, 'marcarRecibidoFuncionario'])->name('funcionario.solicitud-adquisicion.recibido');
    });

});

// Ruta pública para mostrar información del QR
Route::get('/qr/{codigo}', function ($codigo) {
    try {
        // Buscar el QR en la base de datos
        $qrCode = \App\Models\QrCode::where('codigo', $codigo)
                                    ->where('activo', true)
                                    ->first();
        
        if (!$qrCode) {
            abort(404, 'Código QR no encontrado o inactivo');
        }
        
        // Registrar el acceso
        $qrCode->registrarAcceso();
        
        // Obtener los datos del QR
        $datos = $qrCode->datos_qr;
        
        return view('qr.publico', compact('datos'));
    } catch (\Exception $e) {
        abort(404, 'Error al procesar el código QR');
    }
})->name('qr.publico');

// Ruta pública para mostrar información del QR de Oficina
Route::get('/qr-oficina/{codigo}', function ($codigo) {
    try {
        // Buscar el QR de oficina en la base de datos
        $qrOficina = \App\Models\QrOficina::where('codigo', $codigo)
                                    ->where('activo', true)
                                    ->with(['oficina.departamento', 'oficina.encargado'])
                                    ->first();
        
        if (!$qrOficina) {
            abort(404, 'Código QR de oficina no encontrado o inactivo');
        }

        $oficina = $qrOficina->oficina;
        $qrOficina = app(\App\Services\InventarioQrService::class)->sincronizarEstadoQrOficina((int) $oficina->id);

        if (! $qrOficina) {
            abort(404, 'Este código QR ya no tiene inventario asociado en la oficina.');
        }

        // Registrar el acceso
        $qrOficina->registrarAcceso();

        // Obtener los datos del QR (sincronizados con inventario real)
        $datos = $qrOficina->datos_qr;

        $detalleQr = app(ObtenerProductosPorOficinasParaVistaAction::class)->executeDetalle($oficina, agrupar: false);

        return view('qr.qr-oficina-publico', [
            'datos' => $datos,
            'oficina' => $oficina,
            'qrOficina' => $qrOficina,
            'asignacionesActivasOficina' => $detalleQr['asignaciones'],
            'totalesOficinaQr' => $detalleQr['totales'],
        ]);
    } catch (\Exception $e) {
        abort(404, 'Error al procesar el código QR de oficina: ' . $e->getMessage());
    }
})->name('qr.oficina.publico');

// Ficha pública de un producto (URL firmada; el QR codifica esta URL completa, sin guardar códigos en BD)
Route::get('/bien-patrimonial/{producto}', [ProductoConsultaPublicaController::class, 'show'])
    ->middleware('signed')
    ->name('qr.producto.publico');

// Ficha pública con URL corta firmada por HMAC (ideal para QR pequeños).
Route::get('/p/{producto}/{firma}', [ProductoConsultaPublicaController::class, 'showCorto'])
    ->where('firma', '[A-Fa-f0-9]{12}')
    ->name('qr.producto.publico.corto');

// Rutas públicas para acceso a documentos de órdenes de compra (legacy por número -> canónico por ID)
Route::get('/orden-compra/{numero_orden}/ver', function ($numero_orden) {
    $orden = \App\Models\OrdenCompra::where('numero_orden', $numero_orden)->firstOrFail();
    return redirect()->route('orden-compra-id.ver-documento', $orden->id);
})->name('orden-compra.ver-documento');

Route::get('/orden-compra/{numero_orden}/descargar', function ($numero_orden) {
    $orden = \App\Models\OrdenCompra::where('numero_orden', $numero_orden)->firstOrFail();
    return redirect()->route('orden-compra-id.descargar-documento', $orden->id);
})->name('orden-compra.descargar-documento');

// Rutas públicas adicionales para acceso usando ID de orden de compra
Route::get('/orden-compra-id/{id}/ver', function ($id) {
    try {
        // Buscar la orden de compra por ID
        $orden = \App\Models\OrdenCompra::find($id);
        
        if (!$orden) {
            abort(404, 'Orden de compra no encontrada');
        }
        
        // Verificar si tiene documento
        if (!$orden->documento_factura) {
            abort(404, 'No hay documento disponible para esta orden de compra');
        }
        
        // Resolver ruta real del archivo (soporta formato legacy y nuevo)
        $rutaCompleta = $orden->resolverRutaDocumentoFactura();
        if (!$rutaCompleta) {
            abort(404, 'El archivo del documento no existe en el servidor');
        }
        
        // Mostrar el documento
        return response()->file($rutaCompleta);
        
    } catch (\Exception $e) {
        abort(404, 'Error al acceder al documento: ' . $e->getMessage());
    }
})->name('orden-compra-id.ver-documento');

Route::get('/orden-compra-id/{id}/descargar', function ($id) {
    try {
        // Buscar la orden de compra por ID
        $orden = \App\Models\OrdenCompra::find($id);
        
        if (!$orden) {
            abort(404, 'Orden de compra no encontrada');
        }
        
        // Verificar si tiene documento
        if (!$orden->documento_factura) {
            abort(404, 'No hay documento disponible para esta orden de compra');
        }
        
        // Resolver ruta real del archivo (soporta formato legacy y nuevo)
        $rutaCompleta = $orden->resolverRutaDocumentoFactura();
        if (!$rutaCompleta) {
            abort(404, 'El archivo del documento no existe en el servidor');
        }
        
        // Descargar el documento
        return response()->download($rutaCompleta);
        
    } catch (\Exception $e) {
        abort(404, 'Error al descargar el documento: ' . $e->getMessage());
    }
})->name('orden-compra-id.descargar-documento');
