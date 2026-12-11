<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\Departamento;
use App\Models\Oficina;
use App\Models\Role;
use App\Models\User;
use App\Actions\Admin\EliminarDepartamentoAction;
use App\Actions\Admin\EliminarOficinaAction;
use App\Services\InventarioDashboardStatsService;
use Database\Seeders\RolesSeeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;

class AdminController extends Controller
{
    public function __construct(private readonly InventarioDashboardStatsService $dashboardStats)
    {
    }

    // ----------------- Dashboard -----------------
    public function index()
    {
        $diasAvisoVencimiento = $this->dashboardStats->diasAvisoVencimiento();
        $productosPorVencer = $this->dashboardStats->productosPorVencerDisponibles($diasAvisoVencimiento);

        // Estadísticas básicas
        $departamentosCount = Departamento::count();
        $oficinasCount = Oficina::count();
        $usuariosCount = User::count();

        // Estadísticas avanzadas del inventario
        $stats = [
            'total_productos' => \App\Models\Producto::count(),
            'productos_activos' => \App\Models\Producto::where('estado', 'disponible')->count(),
            'productos_asignados' => \App\Models\ProductoOficina::where('estado', 'activa')->count(),
            'productos_bajo_stock' => $this->calcularProductosBajoStock(),
            'solicitudes_pendientes' => \App\Models\SolicitudBajaProducto::where('estado', 'pendiente')->count(),
            'ordenes_compra_mes' => \App\Models\OrdenCompra::whereMonth('fecha_orden', now()->month)->count(),
            'total_categorias' => \App\Models\Categoria::count(),
            'total_proveedores' => \App\Models\Proveedor::count(),
        ];

        // Estadísticas del mes actual
        $statsMes = [
            'usuarios_nuevos_mes' => User::whereMonth('created_at', now()->month)->count(),
            'productos_nuevos_mes' => \App\Models\Producto::whereMonth('created_at', now()->month)->count(),
            'asignaciones_mes' => \App\Models\ProductoOficina::whereMonth('fecha_asignacion', now()->month)->count(),
            'donaciones_mes' => \App\Models\Donacion::whereMonth('fecha_donacion', now()->month)->count(),
            'valor_inventario' => \App\Models\Producto::where('estado', 'disponible')->sum('precio_compra'),
            'productos_por_vencer' => $productosPorVencer,
        ];

        // Alertas importantes
        $alertas = collect();
        
        try {
            // Productos con stock bajo usando la lógica correcta
            $productosStockBajo = $this->calcularProductosBajoStock();
            if ($productosStockBajo > 0) {
                $alertas->push([
                    'tipo' => 'stock_bajo',
                    'titulo' => 'Stock Bajo',
                    'descripcion' => "{$productosStockBajo} productos con stock bajo",
                    'icono' => 'fas fa-exclamation-triangle',
                    'color' => 'text-warning',
                    'prioridad' => 'alta'
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('Error al obtener productos con stock bajo: ' . $e->getMessage());
        }

        try {
            // Solicitudes pendientes
            $solicitudesPendientes = \App\Models\SolicitudBajaProducto::where('estado', 'pendiente')->count();
            if ($solicitudesPendientes > 0) {
                $alertas->push([
                    'tipo' => 'solicitudes_pendientes',
                    'titulo' => 'Solicitudes Pendientes',
                    'descripcion' => "{$solicitudesPendientes} solicitudes de baja pendientes",
                    'icono' => 'fas fa-clock',
                    'color' => 'text-info',
                    'prioridad' => 'media'
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('Error al obtener solicitudes pendientes: ' . $e->getMessage());
        }

        try {
            // Productos próximos a vencer (ventana configurable)
            if ($productosPorVencer > 0) {
                $alertas->push([
                    'tipo' => 'productos_por_vencer',
                    'titulo' => 'Productos por Vencer',
                    'descripcion' => "{$productosPorVencer} productos próximos a vencer ({$diasAvisoVencimiento} días)",
                    'icono' => 'fas fa-calendar-alt',
                    'color' => 'text-warning',
                    'prioridad' => 'media'
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('Error al obtener productos por vencer: ' . $e->getMessage());
        }

        // Datos para gráficos
        $datosGraficos = [
            'productos_por_categoria' => \App\Models\Producto::join('categorias', 'productos.categoria_id', '=', 'categorias.id')
                ->select('categorias.nombre', DB::raw('count(*) as total'))
                ->groupBy('categorias.nombre')
                ->get(),
            'usuarios_por_departamento' => User::join('departamentos', 'users.departamento_id', '=', 'departamentos.id')
                ->select('departamentos.nombre', DB::raw('count(*) as total'))
                ->groupBy('departamentos.nombre')
                ->get(),
            'asignaciones_mes' => \App\Models\ProductoOficina::whereMonth('fecha_asignacion', now()->month)
                ->select(DB::raw('DATE(fecha_asignacion) as fecha'), DB::raw('count(*) as total'))
                ->groupBy('fecha_asignacion')
                ->orderBy('fecha_asignacion')
                ->get()
        ];

        // Obtener actividad reciente más detallada
        $actividadReciente = collect();
        
        // Últimos usuarios creados
        $ultimosUsuarios = User::latest()->take(3)->get();
        foreach ($ultimosUsuarios as $usuario) {
            $actividadReciente->push([
                'tipo' => 'usuario_creado',
                'titulo' => 'Nuevo usuario registrado',
                'descripcion' => "Se ha registrado el usuario: {$usuario->name}",
                'fecha' => $usuario->created_at,
                'icono' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z',
                'color' => 'from-blue-100 to-blue-200'
            ]);
        }

        // Últimos departamentos creados
        $ultimosDepartamentos = Departamento::latest()->take(2)->get();
        foreach ($ultimosDepartamentos as $departamento) {
            $actividadReciente->push([
                'tipo' => 'departamento_creado',
                'titulo' => 'Nuevo departamento creado',
                'descripcion' => "Se ha creado el departamento: {$departamento->nombre}",
                'fecha' => $departamento->created_at,
                'icono' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                'color' => 'from-indigo-100 to-indigo-200'
            ]);
        }

        // Últimas oficinas creadas
        $ultimasOficinas = Oficina::latest()->take(2)->get();
        foreach ($ultimasOficinas as $oficina) {
            $actividadReciente->push([
                'tipo' => 'oficina_creada',
                'titulo' => 'Nueva oficina creada',
                'descripcion' => "Se ha creado la oficina: {$oficina->nombre}",
                'fecha' => $oficina->created_at,
                'icono' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z',
                'color' => 'from-green-100 to-green-200'
            ]);
        }

        // Últimas asignaciones de productos
        try {
            $ultimasAsignaciones = \App\Models\ProductoOficina::with(['producto', 'oficina'])
                ->latest('fecha_asignacion')
                ->take(3)
                ->get();
            foreach ($ultimasAsignaciones as $asignacion) {
                if ($asignacion->producto && $asignacion->oficina) {
                    $actividadReciente->push([
                        'tipo' => 'producto_asignado',
                        'titulo' => 'Producto asignado',
                        'descripcion' => "Se asignó {$asignacion->producto->nombre} a la oficina {$asignacion->oficina->nombre}",
                        'fecha' => $asignacion->fecha_asignacion,
                        'icono' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
                        'color' => 'from-yellow-100 to-yellow-200'
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Si hay error con las asignaciones, continuar sin ellas
            Log::warning('Error al obtener asignaciones recientes: ' . $e->getMessage());
        }

        // Ordenar por fecha más reciente y tomar solo los últimos 10
        $actividadReciente = $actividadReciente->sortByDesc('fecha')->take(10);

        return view('admin.dashboard', compact(
            'departamentosCount', 
            'oficinasCount', 
            'usuariosCount',
            'stats',
            'statsMes',
            'alertas',
            'datosGraficos',
            'actividadReciente'
        ));
    }

    /**
     * Calcular productos con stock bajo usando la lógica correcta
     */
    private function calcularProductosBajoStock(): int
    {
        $inventarioResumenService = app(\App\Services\InventarioResumenService::class);

        return $inventarioResumenService
            ->filtrarProductosBajoStockAgrupados($inventarioResumenService->obtenerProductosAgrupados())
            ->count();
    }

    /**
     * Limpiar actividades antiguas automáticamente
     * Este método se puede llamar desde un comando o tarea programada
     */
    public function limpiarActividadesAntiguas()
    {
        // Obtener todas las actividades recientes (simuladas)
        $actividades = collect();
        
        // Obtener usuarios, departamentos, oficinas y asignaciones
        $usuarios = User::latest()->get();
        $departamentos = Departamento::latest()->get();
        $oficinas = Oficina::latest()->get();
        $asignaciones = \App\Models\ProductoOficina::with(['producto', 'oficina'])
            ->latest('fecha_asignacion')
            ->get();
        
        // Combinar todas las actividades
        foreach ($usuarios as $usuario) {
            $actividades->push([
                'fecha' => $usuario->created_at,
                'tipo' => 'usuario'
            ]);
        }
        
        foreach ($departamentos as $departamento) {
            $actividades->push([
                'fecha' => $departamento->created_at,
                'tipo' => 'departamento'
            ]);
        }
        
        foreach ($oficinas as $oficina) {
            $actividades->push([
                'fecha' => $oficina->created_at,
                'tipo' => 'oficina'
            ]);
        }
        
        foreach ($asignaciones as $asignacion) {
            $actividades->push([
                'fecha' => $asignacion->fecha_asignacion,
                'tipo' => 'asignacion'
            ]);
        }
        
        // Ordenar por fecha y tomar solo las 10 más recientes
        $actividadesRecientes = $actividades->sortByDesc('fecha')->take(10);
        
        // Las actividades más antiguas se "eliminan" automáticamente
        // al no ser incluidas en el resultado
        
        Log::info('Actividades antiguas limpiadas automáticamente', [
            'total_actividades' => $actividades->count(),
            'actividades_mantenidas' => $actividadesRecientes->count(),
            'actividades_eliminadas' => $actividades->count() - $actividadesRecientes->count()
        ]);
        
        return $actividadesRecientes;
    }

    // ----------------- Departamentos -----------------
    public function departamentos(Request $request)
    {
        $query = Departamento::query()
            ->withCount(['oficinas', 'usuarios'])
            ->with([
                'usuarios' => function ($query): void {
                    $query->select('users.id', 'users.name', 'users.departamento_id')
                        ->whereHas('roles', function ($q): void {
                            $q->where('roles.nombre', 'director')
                                ->where('user_roles.estado', 'activo');
                        })
                        ->orderBy('users.id');
                },
            ]);

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where('nombre', 'like', "%{$term}%");
        }

        if ($request->filled('director')) {
            if ((string) $request->input('director') === 'si') {
                $query->whereHas('usuarios', function ($q): void {
                    $q->whereHas('roles', function ($roleQuery): void {
                        $roleQuery->where('roles.nombre', 'director')
                            ->where('user_roles.estado', 'activo');
                    });
                });
            }

            if ((string) $request->input('director') === 'no') {
                $query->whereDoesntHave('usuarios', function ($q): void {
                    $q->whereHas('roles', function ($roleQuery): void {
                        $roleQuery->where('roles.nombre', 'director')
                            ->where('user_roles.estado', 'activo');
                    });
                });
            }
        }

        $departamentos = $query->orderBy('nombre')->get();
        return view('admin.departamentos.index', compact('departamentos'));
    }

    public function showDepartamento(Departamento $departamento)
    {
        // Obtener oficinas del departamento con conteos
        $oficinas = Oficina::where('departamento_id', $departamento->id)
                          ->withCount('users')
                          ->get();
        
        // Obtener usuarios del departamento con relaciones
        $usuarios = User::where('departamento_id', $departamento->id)
                       ->with(['oficina', 'roles'])
                       ->get();
        
        return view('admin.departamentos.show', compact('departamento', 'oficinas', 'usuarios'));
    }

    public function createDepartamento()
    {
        return view('admin.departamentos.create');
    }

    public function storeDepartamento(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
        ]);

        Departamento::create($request->all());
        return redirect()->route('departamentos.index')->with('success', 'Departamento creado correctamente');
    }

    // ----------------- Oficinas -----------------
    public function oficinas(Request $request)
    {
        $query = Oficina::query()
            ->with(['departamento', 'encargado'])
            ->withCount('users');

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($subQuery) use ($term): void {
                $subQuery->where('nombre', 'like', "%{$term}%")
                    ->orWhere('codigo', 'like', "%{$term}%");
            });
        }

        if ($request->filled('departamento_id')) {
            $query->where('departamento_id', (int) $request->input('departamento_id'));
        }

        if ($request->filled('encargado')) {
            if ((string) $request->input('encargado') === 'si') {
                $query->whereNotNull('id_encargado');
            }

            if ((string) $request->input('encargado') === 'no') {
                $query->whereNull('id_encargado');
            }
        }

        $oficinas = $query->orderBy('codigo')->orderBy('nombre')->get();
        $filtrosDepartamentos = Departamento::query()->orderBy('nombre')->get(['id', 'nombre']);

        return view('admin.oficinas.index', compact('oficinas', 'filtrosDepartamentos'));
    }

    public function showOficina(Oficina $oficina)
    {
        $oficina->load(['departamento', 'encargado']);

        $usuarios = User::where('oficina_id', $oficina->id)
            ->with([
                'departamento',
                'roles' => function ($query): void {
                    $query->wherePivot('estado', 'activo');
                },
            ])
            ->get();

        return view('admin.oficinas.show', compact('oficina', 'usuarios'));
    }

    public function createOficina()
    {
        $departamentos = Departamento::orderBy('nombre')->get();
        $usuarios = User::with(['departamento', 'oficina'])->orderBy('name')->get();
        $directoresPorDepartamento = $this->obtenerDirectoresPorDepartamento();

        return view('admin.oficinas.create', compact('departamentos', 'usuarios', 'directoresPorDepartamento'));
    }

    public function storeOficina(Request $request)
    {
        // Establecer idioma español para las validaciones
        app()->setLocale('es');
        
        $request->validate([
            'codigo' => 'required|string|max:20|regex:/^[A-Za-z0-9\-_.]+$/|unique:oficinas,codigo',
            'nombre' => 'required|string|max:150',
            'departamento_id' => 'required|exists:departamentos,id',
            'encargado_mode' => 'nullable|in:auto,manual',
            'id_encargado' => 'nullable|exists:users,id',
        ]);

        $encargadoId = $this->resolverEncargadoOficina(
            (int) $request->input('departamento_id'),
            $request->input('encargado_mode', 'auto'),
            $request->input('id_encargado')
        );

        $oficina = Oficina::create([
            'codigo' => $request->input('codigo'),
            'nombre' => $request->input('nombre'),
            'departamento_id' => (int) $request->input('departamento_id'),
            'id_encargado' => $encargadoId,
        ]);
        
        if ($encargadoId) {
            $encargado = User::find($encargadoId);
            if ($encargado) {
                Log::info('Encargado registrado en la oficina', [
                    'encargado_id' => $encargado->id,
                    'encargado_nombre' => $encargado->name,
                    'oficina_id' => $oficina->id,
                    'oficina_nombre' => $oficina->nombre,
                    'oficina_actual_encargado' => $encargado->oficina_id,
                    'nota' => 'El encargado mantiene su oficina actual; solo se registra como encargado de esta oficina',
                ]);
            }
        }
        
        return redirect()->route('oficinas.index')->with('success', 'Oficina creada correctamente');
    }

    public function editOficina(Oficina $oficina)
    {
        $oficina->load(['departamento', 'encargado']);

        $departamentos = Departamento::all();
        $usuarios = User::with(['departamento', 'oficina'])->orderBy('name')->get();
        $directoresPorDepartamento = $this->obtenerDirectoresPorDepartamento();

        return view('admin.oficinas.edit', compact('oficina', 'departamentos', 'usuarios', 'directoresPorDepartamento'));
    }

    public function updateOficina(Request $request, Oficina $oficina)
    {
        // Establecer idioma español para las validaciones
        app()->setLocale('es');
        
        $request->validate([
            'codigo' => 'required|string|max:20|regex:/^[A-Za-z0-9\-_.]+$/|unique:oficinas,codigo,'.$oficina->id,
            'nombre' => 'required|string|max:150',
            'departamento_id' => 'required|exists:departamentos,id',
            'encargado_mode' => 'nullable|in:auto,manual',
            'id_encargado' => 'nullable|exists:users,id',
        ]);

        $encargadoAnterior = $oficina->id_encargado;
        $nuevoEncargado = $this->resolverEncargadoOficina(
            (int) $request->input('departamento_id'),
            $request->input('encargado_mode', 'auto'),
            $request->input('id_encargado')
        );

        $oficina->update([
            'codigo' => $request->input('codigo'),
            'nombre' => $request->input('nombre'),
            'departamento_id' => (int) $request->input('departamento_id'),
            'id_encargado' => $nuevoEncargado,
        ]);
        
        // Si cambió el encargado, manejar la asignación
        if ($encargadoAnterior != $nuevoEncargado) {
            
            // Si había un encargado anterior, mantenerlo en la oficina pero ya no como encargado
            if ($encargadoAnterior) {
                $encargadoAnteriorUser = User::find($encargadoAnterior);
                if ($encargadoAnteriorUser && $encargadoAnteriorUser->oficina_id == $oficina->id) {
                    // El usuario se mantiene en la oficina, solo se quita como encargado
                    // No se modifica su oficina_id
                    Log::info('Encargado anterior removido del cargo de encargado, pero mantenido en la oficina', [
                        'encargado_id' => $encargadoAnterior,
                        'oficina_id' => $oficina->id,
                        'usuario_mantiene_oficina' => true
                    ]);
                }
            }
            
            // Si se asignó un nuevo encargado, solo se registra como encargado
            // El encargado puede estar en cualquier oficina, no se cambia su oficina_id
            if ($nuevoEncargado) {
                $nuevoEncargadoUser = User::find($nuevoEncargado);
                if ($nuevoEncargadoUser) {
                    Log::info('Nuevo encargado asignado', [
                        'encargado_id' => $nuevoEncargado,
                        'encargado_nombre' => $nuevoEncargadoUser->name,
                        'oficina_id' => $oficina->id,
                        'oficina_nombre' => $oficina->nombre,
                        'oficina_actual_encargado' => $nuevoEncargadoUser->oficina_id,
                        'nota' => 'El encargado mantiene su oficina actual, solo se registra como encargado de esta oficina'
                    ]);
                }
            }
        }
        
        return redirect()->route('oficinas.index')->with('success', 'Oficina actualizada correctamente');
    }

    /**
     * @return array<int, array{id:int, name:string, count:int}>
     */
    private function obtenerDirectoresPorDepartamento(): array
    {
        return User::query()
            ->select('id', 'name', 'departamento_id')
            ->whereNotNull('departamento_id')
            ->whereHas('roles', function ($query): void {
                $query->where('roles.nombre', 'director')
                    ->where('user_roles.estado', 'activo');
            })
            ->orderBy('id')
            ->get()
            ->groupBy('departamento_id')
            ->map(function ($usuarios) {
                /** @var \App\Models\User $directorPrincipal */
                $directorPrincipal = $usuarios->first();

                return [
                    'id' => $directorPrincipal->id,
                    'name' => $directorPrincipal->name,
                    'count' => $usuarios->count(),
                ];
            })
            ->toArray();
    }

    private function resolverEncargadoOficina(int $departamentoId, ?string $encargadoMode, mixed $idEncargadoManual): ?int
    {
        if (($encargadoMode ?? 'auto') === 'manual') {
            return filled($idEncargadoManual) ? (int) $idEncargadoManual : null;
        }

        $director = User::query()
            ->where('departamento_id', $departamentoId)
            ->whereHas('roles', function ($query): void {
                $query->where('roles.nombre', 'director')
                    ->where('user_roles.estado', 'activo');
            })
            ->orderBy('id')
            ->first();

        return $director?->id;
    }

    public function destroyOficina(Oficina $oficina, EliminarOficinaAction $eliminarOficina)
    {
        try {
            $eliminarOficina->execute($oficina);

            return redirect()->route('oficinas.index')->with('success', 'Oficina eliminada correctamente');
        } catch (QueryException $e) {
            Log::warning('Error al eliminar oficina', ['oficina_id' => $oficina->id, 'error' => $e->getMessage()]);

            return redirect()->route('oficinas.index')->with(
                'error',
                'No se pudo eliminar la oficina porque aún tiene registros vinculados en el sistema.'
            );
        }
    }

    // ----------------- Usuarios -----------------
    public function usuarios(Request $request)
    {
        $query = User::query()->with(['roles', 'departamento', 'oficina']);

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('rut', 'like', "%{$term}%");
            });
        }

        if ($request->filled('rol')) {
            $rol = (string) $request->input('rol');
            $query->whereHas('roles', function ($q) use ($rol): void {
                $q->where('roles.nombre', $rol)
                    ->where('user_roles.estado', 'activo');
            });
        }

        if ($request->filled('departamento_id')) {
            $query->where('departamento_id', (int) $request->input('departamento_id'));
        }

        if ($request->filled('tipo_contrato')) {
            $query->where('tipo_contrato', (string) $request->input('tipo_contrato'));
        }

        $usuarios = $query->orderBy('name')->get();
        $filtrosRoles = $this->rolesParaGestionUsuario();
        $filtrosDepartamentos = Departamento::query()->orderBy('nombre')->get(['id', 'nombre']);

        return view('admin.usuarios.index', compact('usuarios', 'filtrosRoles', 'filtrosDepartamentos'));
    }

    public function showUsuario(User $usuario)
    {
        $usuario->load(['departamento', 'oficina', 'roles']);

        return view('admin.usuarios.show', compact('usuario'));
    }

    public function createUsuario()
    {
        $departamentos = Departamento::all();
        $oficinas = Oficina::with('encargado')->get();
        $roles = $this->rolesParaGestionUsuario();

        return view('admin.usuarios.create', compact('departamentos', 'oficinas', 'roles'));
    }

    public function storeUsuario(Request $request)
    {
        try {
            // Establecer idioma español para las validaciones
            app()->setLocale('es');
            
            $request->validate([
                'name' => 'required|string|max:150',
                'rut' => 'required|string|unique:users,rut',
                'email' => 'nullable|email|max:255|unique:users,email',
                'password' => 'required|string|min:6',
                'tipo_contrato' => 'required|in:planta,contrata,honorarios,practica',
                'cargo' => 'nullable|string|max:150',
                'roles' => 'required|array|min:1',
                'roles.*' => 'exists:roles,id',
                'departamento_id' => 'nullable|exists:departamentos,id',
                'oficina_id' => 'nullable|exists:oficinas,id',
                'firma' => 'nullable|file|max:2048',
            ]);

            $data = $request->except(['roles', 'password', 'firma']);
            $data['password'] = bcrypt($request->password);

            if (array_key_exists('email', $data) && $data['email'] === '') {
                $data['email'] = null;
            }
            
            // Validación personalizada para firma
            if ($request->hasFile('firma')) {
                $file = $request->file('firma');
                
                // Verificar si es realmente una imagen usando getimagesize
                $imageInfo = @getimagesize($file->getPathname());
                if ($imageInfo === false) {
                    return redirect()->back()
                        ->withErrors(['firma' => 'El archivo debe ser una imagen válida (JPG, PNG, GIF, BMP, WEBP).'])
                        ->withInput();
                }
                
                // Verificar tipos MIME permitidos
                $allowedTypes = [
                    'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 
                    'image/bmp', 'image/webp', 'image/x-ms-bmp'
                ];
                
                $mimeType = $file->getMimeType();
                if (!in_array($mimeType, $allowedTypes)) {
                    return redirect()->back()
                        ->withErrors(['firma' => 'Tipo de archivo no permitido. Tipos aceptados: JPG, PNG, GIF, BMP, WEBP. Tipo detectado: ' . $mimeType])
                        ->withInput();
                }
            }
            
            // Manejar subida de firma digital
            if ($request->hasFile('firma')) {
                $firma = $request->file('firma');
                $filename = time() . '_' . $firma->getClientOriginalName();
                $firma->storeAs('firmas', $filename, 'public');
                $data['firma'] = $filename;
            }
            
            // Crear el usuario
            $usuario = User::create($data);
            
            // Asignar roles
            $roles = $request->roles;
            foreach ($roles as $roleId) {
                $usuario->roles()->attach($roleId, [
                    'fecha_asignacion' => now()->toDateString(),
                    'estado' => 'activo'
                ]);
            }

            $this->sincronizarEncargaturasAutomaticasParaDirector($usuario);

            return redirect()->route('users.index')->with('success', 'Usuario creado correctamente');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Error de validación al crear usuario', [
                'errors' => $e->errors(),
                'request_data' => $request->except(['password', 'firma'])
            ]);
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
                
        } catch (\Exception $e) {
            Log::error('Error general al crear usuario', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'request_data' => $request->except(['password', 'firma'])
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear usuario: ' . $e->getMessage());
        }
    }

    public function editUsuario(User $usuario)
    {
        $departamentos = Departamento::all();
        $oficinas = Oficina::with('encargado')->get();
        $roles = $this->rolesParaGestionUsuario();
        $usuario->load('roles');

        return view('admin.usuarios.edit', compact('usuario', 'departamentos', 'oficinas', 'roles'));
    }

    /**
     * Roles disponibles al crear/editar usuarios (incluye Adquisiciones y Adquisiciones Finanzas).
     *
     * @return Collection<int, Role>
     */
    private function rolesParaGestionUsuario(): Collection
    {
        RolesSeeder::sincronizar();

        return Role::ordenarParaFormulario(Role::query()->get());
    }

    public function cambiarPassword(Request $request)
    {
        $request->validate([
            'password_actual' => 'required|string',
            'password_nueva' => 'required|string|min:6|confirmed',
        ], [
            'password_actual.required' => 'La contraseña actual es obligatoria',
            'password_nueva.required' => 'La nueva contraseña es obligatoria',
            'password_nueva.min' => 'La nueva contraseña debe tener al menos 6 caracteres',
            'password_nueva.confirmed' => 'La confirmación de la nueva contraseña no coincide',
        ]);

        $usuario = Auth::user();

        // Verificar que la contraseña actual sea correcta
        if (!Hash::check($request->password_actual, $usuario->password)) {
            return response()->json([
                'success' => false,
                'message' => 'La contraseña actual es incorrecta'
            ], 422);
        }

        // Actualizar la contraseña
        DB::table('users')
            ->where('id', $usuario->id)
            ->update(['password' => Hash::make($request->password_nueva)]);

        return response()->json([
            'success' => true,
            'message' => 'Contraseña actualizada correctamente'
        ]);
    }

    /**
     * Subir o reemplazar la firma digital del usuario autenticado (Mi Perfil).
     */
    public function actualizarFirmaPerfil(Request $request)
    {
        app()->setLocale('es');

        try {
            $request->validate([
                'firma' => 'required|file|max:2048',
            ], [
                'firma.required' => 'Debes seleccionar un archivo de imagen para tu firma.',
                'firma.file' => 'El archivo de firma no es válido.',
                'firma.max' => 'La firma no puede superar 2 MB.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?? 'Datos no válidos.',
            ], 422);
        }

        /** @var User $usuario */
        $usuario = Auth::user();
        $file = $request->file('firma');

        $imageInfo = @getimagesize($file->getPathname());
        if ($imageInfo === false) {
            return response()->json([
                'success' => false,
                'message' => 'El archivo debe ser una imagen válida (JPG, PNG, GIF, BMP, WEBP).',
            ], 422);
        }

        $allowedTypes = [
            'image/jpeg', 'image/jpg', 'image/png', 'image/gif',
            'image/bmp', 'image/webp', 'image/x-ms-bmp',
        ];

        $mimeType = $file->getMimeType();
        if (! in_array($mimeType, $allowedTypes, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Tipo de archivo no permitido. Tipos aceptados: JPG, PNG, GIF, BMP, WEBP. Tipo detectado: ' . $mimeType,
            ], 422);
        }

        if ($usuario->firma && Storage::disk('public')->exists('firmas/' . $usuario->firma)) {
            Storage::disk('public')->delete('firmas/' . $usuario->firma);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = 'firma_user_' . $usuario->id . '_' . time() . '.' . $extension;
        $file->storeAs('firmas', $filename, 'public');

        $usuario->firma = $filename;
        $usuario->save();

        return response()->json([
            'success' => true,
            'message' => 'Firma digital actualizada correctamente.',
            'firma' => $filename,
            'firma_url' => asset('storage/firmas/' . $filename),
        ]);
    }

    public function updateUsuario(Request $request, User $usuario)
    {
        // Establecer idioma español para las validaciones
        app()->setLocale('es');
        
        $request->validate([
            'name' => 'required|string|max:150',
            'rut' => 'required|string|unique:users,rut,' . $usuario->id,
            'email' => 'nullable|email|max:255|unique:users,email,' . $usuario->id,
            'tipo_contrato' => 'required|in:planta,contrata,honorarios,practica',
            'cargo' => 'nullable|string|max:150',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,id',
            'departamento_id' => 'nullable|exists:departamentos,id',
            'oficina_id' => 'nullable|exists:oficinas,id',
            'firma' => 'nullable|file|max:2048',
            'remove_signature' => 'nullable|boolean',
        ]);

        $data = $request->except(['roles', 'password', 'firma', 'remove_signature']);

        if (array_key_exists('email', $data) && $data['email'] === '') {
            $data['email'] = null;
        }

        // Solo actualizar password si se proporciona uno nuevo
        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        // Manejar eliminación de firma digital
        if ($request->has('remove_signature') && $request->remove_signature == '1') {
            // Eliminar archivo de firma si existe
            if ($usuario->firma && Storage::disk('public')->exists('firmas/' . $usuario->firma)) {
                Storage::disk('public')->delete('firmas/' . $usuario->firma);
            }
            $data['firma'] = null; // Establecer firma como null en la base de datos
        }
        // Validación personalizada para firma
        elseif ($request->hasFile('firma')) {
            $file = $request->file('firma');
            
            // Verificar si es realmente una imagen usando getimagesize
            $imageInfo = @getimagesize($file->getPathname());
            if ($imageInfo === false) {
                return redirect()->back()
                    ->withErrors(['firma' => 'El archivo debe ser una imagen válida (JPG, PNG, GIF, BMP, WEBP).'])
                    ->withInput();
            }
            
            // Verificar tipos MIME permitidos
            $allowedTypes = [
                'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 
                'image/bmp', 'image/webp', 'image/x-ms-bmp'
            ];
            
            $mimeType = $file->getMimeType();
            if (!in_array($mimeType, $allowedTypes)) {
                return redirect()->back()
                    ->withErrors(['firma' => 'Tipo de archivo no permitido. Tipos aceptados: JPG, PNG, GIF, BMP, WEBP. Tipo detectado: ' . $mimeType])
                    ->withInput();
            }
        }
        
        // Manejar subida de nueva firma digital
        if ($request->hasFile('firma')) {
            // Eliminar firma anterior si existe
            if ($usuario->firma && Storage::disk('public')->exists('firmas/' . $usuario->firma)) {
                Storage::disk('public')->delete('firmas/' . $usuario->firma);
            }
            
            $firma = $request->file('firma');
            $filename = time() . '_' . $firma->getClientOriginalName();
            $firma->storeAs('firmas', $filename, 'public');
            $data['firma'] = $filename;
        }

        $usuario->update($data);
        
        // Actualizar roles
        $usuario->roles()->detach(); // Remover todos los roles actuales
        
        $roles = $request->roles;
        if (is_array($roles) && count($roles) > 0) {
            foreach ($roles as $roleId) {
                $usuario->roles()->attach($roleId, [
                    'fecha_asignacion' => now()->toDateString(),
                    'estado' => 'activo'
                ]);
            }
        }

        $this->sincronizarEncargaturasAutomaticasParaDirector($usuario);
        
        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente');
    }

    private function sincronizarEncargaturasAutomaticasParaDirector(User $usuario): void
    {
        if (! $usuario->departamento_id || ! $usuario->hasRole('director')) {
            return;
        }

        // Evita dependencia circular: si el director se crea después de las oficinas,
        // toma automáticamente como encargado las oficinas del departamento sin encargado definido.
        Oficina::query()
            ->where('departamento_id', $usuario->departamento_id)
            ->whereNull('id_encargado')
            ->update(['id_encargado' => $usuario->id]);
    }

    public function destroyUsuario(User $usuario)
    {
        $usuario->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente');
    }

    // ----------------- Métodos adicionales para Departamentos -----------------
    public function editDepartamento(Departamento $departamento)
    {
        return view('admin.departamentos.edit', compact('departamento'));
    }

    public function updateDepartamento(Request $request, Departamento $departamento)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
        ]);

        $departamento->update($request->all());
        return redirect()->route('departamentos.index')->with('success', 'Departamento actualizado correctamente');
    }

    public function destroyDepartamento(Departamento $departamento, EliminarDepartamentoAction $eliminarDepartamento)
    {
        try {
            $eliminarDepartamento->execute($departamento);

            return redirect()->route('departamentos.index')->with('success', 'Departamento eliminado correctamente');
        } catch (QueryException $e) {
            Log::warning('Error al eliminar departamento', ['departamento_id' => $departamento->id, 'error' => $e->getMessage()]);

            return redirect()->route('departamentos.index')->with(
                'error',
                'No se pudo eliminar el departamento porque aún tiene datos vinculados (oficinas, inventario o usuarios).'
            );
        }
    }

    // ----------------- Respaldos de Base de Datos -----------------
    
    /**
     * Mostrar lista de respaldos
     */
    public function backups()
    {
        $backupsPath = storage_path('app/backups');
        
        // Crear directorio si no existe
        if (!file_exists($backupsPath)) {
            mkdir($backupsPath, 0755, true);
        }
        
        // Obtener todos los archivos de respaldo
        $backups = [];
        if (is_dir($backupsPath)) {
            $files = scandir($backupsPath);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                    $filePath = $backupsPath . '/' . $file;
                    $backups[] = [
                        'nombre' => $file,
                        'ruta' => $filePath,
                        'tamaño' => filesize($filePath),
                        'fecha_creacion' => filectime($filePath),
                        'fecha_modificacion' => filemtime($filePath),
                    ];
                }
            }
        }
        
        // Ordenar por fecha de modificación (más recientes primero)
        usort($backups, function($a, $b) {
            return $b['fecha_modificacion'] - $a['fecha_modificacion'];
        });
        
        return view('admin.backups.index', compact('backups'));
    }
    
    /**
     * Crear nuevo respaldo
     */
    public function createBackup(Request $request)
    {
        try {
            // Validar nombre del respaldo (opcional)
            $request->validate([
                'nombre_respaldo' => 'nullable|string|max:100|regex:/^[a-zA-Z0-9_-]+$/',
            ], [
                'nombre_respaldo.max' => 'El nombre del respaldo no debe exceder 100 caracteres.',
                'nombre_respaldo.regex' => 'El nombre solo puede contener letras, números, guiones y guiones bajos.',
            ]);
            
            $connection = config('database.default');
            $driver = config("database.connections.{$connection}.driver");
            
            // Log para debugging
            Log::info('Iniciando creación de respaldo', [
                'connection' => $connection,
                'driver' => $driver,
                'nombre_personalizado' => $request->nombre_respaldo,
                'user_id' => Auth::id()
            ]);
            
            $backupsPath = storage_path('app/backups');
            
            // Crear directorio si no existe
            if (!file_exists($backupsPath)) {
                mkdir($backupsPath, 0755, true);
            }
            
            // Generar nombre del archivo
            $timestamp = date('Y-m-d_His');
            if ($request->filled('nombre_respaldo')) {
                // Usar nombre personalizado
                $nombreLimpio = preg_replace('/[^a-zA-Z0-9_-]/', '_', $request->nombre_respaldo);
                $filename = "backup_{$nombreLimpio}_{$timestamp}.sql";
            } else {
                // Usar nombre por defecto con timestamp
                $filename = "backup_{$timestamp}.sql";
            }
            
            // Verificar que el nombre no exista, si existe agregar número
            $filepath = $backupsPath . '/' . $filename;
            $counter = 1;
            while (file_exists($filepath)) {
                $pathInfo = pathinfo($filename);
                $nombreBase = $pathInfo['filename'];
                $filename = "{$nombreBase}_{$counter}.sql";
                $filepath = $backupsPath . '/' . $filename;
                $counter++;
            }
            
            // Detectar el driver correctamente (puede ser null si no está definido)
            if (empty($driver)) {
                // Si no hay driver definido, intentar detectarlo por la extensión del archivo
                $databasePath = config("database.connections.{$connection}.database");
                Log::info('Driver no definido, intentando detectar', [
                    'database_path' => $databasePath,
                    'extension' => file_exists($databasePath) ? pathinfo($databasePath, PATHINFO_EXTENSION) : 'no existe'
                ]);
                
                if (file_exists($databasePath)) {
                    $extension = pathinfo($databasePath, PATHINFO_EXTENSION);
                    if ($extension === 'sqlite' || $extension === 'db') {
                        $driver = 'sqlite';
                        Log::info('Driver detectado como SQLite por extensión');
                    }
                }
            }
            
            Log::info('Driver detectado para respaldo', [
                'driver' => $driver,
                'connection' => $connection
            ]);
            
            if ($driver === 'sqlite') {
                // Respaldar SQLite
                $databasePath = config("database.connections.{$connection}.database");
                
                Log::info('Creando respaldo SQLite', [
                    'database_path' => $databasePath,
                    'backup_path' => $filepath
                ]);
                
                if (!file_exists($databasePath)) {
                    Log::error('La base de datos SQLite no existe', ['path' => $databasePath]);
                    return redirect()->route('admin.backups.index')
                        ->with('error', 'La base de datos no existe.');
                }
                
                // Copiar el archivo SQLite
                if (!copy($databasePath, $filepath)) {
                    Log::error('Error al copiar archivo SQLite', [
                        'from' => $databasePath,
                        'to' => $filepath
                    ]);
                    return redirect()->route('admin.backups.index')
                        ->with('error', 'Error al crear el respaldo.');
                }
                
                // Verificar que el archivo se creó correctamente
                if (!file_exists($filepath)) {
                    Log::error('El archivo de respaldo no se creó', ['path' => $filepath]);
                    return redirect()->route('admin.backups.index')
                        ->with('error', 'Error al crear el respaldo: el archivo no se generó correctamente.');
                }
                
                $fileSize = filesize($filepath);
                
                Log::info('Respaldo SQLite creado exitosamente', [
                    'filename' => $filename,
                    'file_size' => $fileSize,
                    'user_id' => Auth::id()
                ]);
                
                // Retornar inmediatamente después de crear el respaldo SQLite
                return redirect()->route('admin.backups.index')
                    ->with('success', 'Respaldo creado exitosamente: ' . $filename);
                
            } elseif ($driver === 'mysql' || $driver === 'mariadb') {
                // Respaldar MySQL/MariaDB
                // Intentar primero con mysqldump, si falla usar método alternativo
                $host = config("database.connections.{$connection}.host");
                $port = config("database.connections.{$connection}.port");
                $database = config("database.connections.{$connection}.database");
                $username = config("database.connections.{$connection}.username");
                $password = config("database.connections.{$connection}.password");
                
                Log::info('Intentando crear respaldo MySQL', [
                    'host' => $host,
                    'database' => $database,
                    'username' => $username
                ]);
                
                // Intentar con mysqldump primero
                $mysqldumpPath = $this->findMysqldumpPath();
                
                if ($mysqldumpPath) {
                    // Construir comando mysqldump con ruta completa
                    $command = sprintf(
                        '%s --host=%s --port=%s --user=%s --password=%s %s > %s 2>&1',
                        escapeshellarg($mysqldumpPath),
                        escapeshellarg($host),
                        escapeshellarg($port),
                        escapeshellarg($username),
                        escapeshellarg($password),
                        escapeshellarg($database),
                        escapeshellarg($filepath)
                    );
                    
                    Log::info('Ejecutando mysqldump', ['command' => str_replace($password, '***', $command)]);
                    
                    // Ejecutar comando
                    exec($command, $output, $returnVar);
                    
                    if ($returnVar === 0 && file_exists($filepath) && filesize($filepath) > 0) {
                        // Éxito con mysqldump
                        Log::info('Respaldo MySQL creado con mysqldump');
                    } else {
                        // Falló mysqldump, usar método alternativo
                        Log::warning('mysqldump falló, usando método alternativo', [
                            'return_var' => $returnVar,
                            'output' => implode("\n", $output)
                        ]);
                        $this->createMysqlBackupAlternative($filepath, $connection);
                    }
                } else {
                    // mysqldump no encontrado, usar método alternativo
                    Log::info('mysqldump no encontrado, usando método alternativo');
                    $this->createMysqlBackupAlternative($filepath, $connection);
                }
                
                // Verificar que el archivo se creó
                if (!file_exists($filepath)) {
                    Log::error('Error: El archivo de respaldo no se creó', ['filepath' => $filepath]);
                    return redirect()->route('admin.backups.index')
                        ->with('error', 'Error al crear el respaldo. No se pudo generar el archivo.');
                }
                
                $fileSize = filesize($filepath);
                if ($fileSize === 0) {
                    Log::error('Error: El archivo de respaldo está vacío', ['filepath' => $filepath]);
                    unlink($filepath); // Eliminar archivo vacío
                    return redirect()->route('admin.backups.index')
                        ->with('error', 'Error al crear el respaldo. El archivo generado está vacío.');
                }
                
                // Verificar que el archivo tiene contenido
                $fileSize = filesize($filepath);
                if ($fileSize === false) {
                    Log::error('No se pudo obtener el tamaño del archivo MySQL', [
                        'filepath' => $filepath
                    ]);
                    return redirect()->route('admin.backups.index')
                        ->with('error', 'Error al verificar el respaldo creado.');
                }
                
                Log::info('Respaldo MySQL creado exitosamente', [
                    'filename' => $filename,
                    'file_size' => $fileSize,
                    'user_id' => Auth::id()
                ]);
                
                // Retornar inmediatamente después de crear el respaldo MySQL
                return redirect()->route('admin.backups.index')
                    ->with('success', 'Respaldo creado exitosamente: ' . $filename);
                    
            } else {
                return redirect()->route('admin.backups.index')
                    ->with('error', 'Tipo de base de datos no soportado para respaldos automáticos.');
            }
                
        } catch (\Exception $e) {
            Log::error('Error al crear respaldo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.backups.index')
                ->with('error', 'Error al crear el respaldo: ' . $e->getMessage());
        }
    }
    
    /**
     * Descargar respaldo
     */
    public function downloadBackup(string $filename)
    {
        try {
            $filepath = storage_path('app/backups/' . $filename);
            
            // Validar que el archivo existe
            if (!file_exists($filepath)) {
                abort(404, 'El archivo de respaldo no existe.');
            }
            
            // Validar que el archivo está dentro del directorio de backups
            $realpath = realpath($filepath);
            $backupsPath = realpath(storage_path('app/backups'));
            
            if (strpos($realpath, $backupsPath) !== 0) {
                abort(403, 'Acceso no autorizado.');
            }
            
            return response()->download($filepath, $filename);
            
        } catch (\Exception $e) {
            Log::error('Error al descargar respaldo', [
                'filename' => $filename,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('admin.backups.index')
                ->with('error', 'Error al descargar el respaldo: ' . $e->getMessage());
        }
    }
    
    /**
     * Subir respaldo
     */
    public function uploadBackup(Request $request)
    {
        try {
            $request->validate([
                'backup_file' => 'required|file|max:51200', // Max 50MB
            ], [
                'backup_file.required' => 'Debe seleccionar un archivo de respaldo.',
                'backup_file.max' => 'El archivo no debe exceder 50MB.',
            ]);
            
            $backupsPath = storage_path('app/backups');
            
            // Crear directorio si no existe
            if (!file_exists($backupsPath)) {
                mkdir($backupsPath, 0755, true);
            }
            
            $file = $request->file('backup_file');
            $originalName = $file->getClientOriginalName();
            
            // Validar extensión del archivo
            $extension = strtolower($file->getClientOriginalExtension());
            if ($extension !== 'sql') {
                Log::warning('Intento de subir archivo con extensión incorrecta', [
                    'filename' => $originalName,
                    'extension' => $extension,
                    'user_id' => Auth::id()
                ]);
                return redirect()->route('admin.backups.index')
                    ->withErrors(['backup_file' => 'El archivo debe tener extensión .sql'])
                    ->with('error', 'Error al validar el archivo: El archivo debe tener extensión .sql');
            }
            
            // Generar nombre único si ya existe
            $filename = $originalName;
            $counter = 1;
            while (file_exists($backupsPath . '/' . $filename)) {
                $pathInfo = pathinfo($originalName);
                $filename = $pathInfo['filename'] . '_' . $counter . '.' . $pathInfo['extension'];
                $counter++;
            }
            
            // Mover el archivo
            $file->move($backupsPath, $filename);
            
            Log::info('Respaldo subido exitosamente', [
                'filename' => $filename,
                'user_id' => Auth::id()
            ]);
            
            return redirect()->route('admin.backups.index')
                ->with('success', 'Respaldo subido exitosamente: ' . $filename);
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('admin.backups.index')
                ->withErrors($e->errors())
                ->with('error', 'Error al validar el archivo.');
                
        } catch (\Exception $e) {
            Log::error('Error al subir respaldo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.backups.index')
                ->with('error', 'Error al subir el respaldo: ' . $e->getMessage());
        }
    }
    
    /**
     * Eliminar respaldo
     */
    public function deleteBackup(string $filename)
    {
        try {
            $filepath = storage_path('app/backups/' . $filename);
            
            // Validar que el archivo existe
            if (!file_exists($filepath)) {
                return redirect()->route('admin.backups.index')
                    ->with('error', 'El archivo de respaldo no existe.');
            }
            
            // Validar que el archivo está dentro del directorio de backups
            $realpath = realpath($filepath);
            $backupsPath = realpath(storage_path('app/backups'));
            
            if (strpos($realpath, $backupsPath) !== 0) {
                abort(403, 'Acceso no autorizado.');
            }
            
            // Eliminar archivo
            unlink($filepath);
            
            Log::info('Respaldo eliminado', [
                'filename' => $filename,
                'user_id' => Auth::id()
            ]);
            
            return redirect()->route('admin.backups.index')
                ->with('success', 'Respaldo eliminado exitosamente.');
                
        } catch (\Exception $e) {
            Log::error('Error al eliminar respaldo', [
                'filename' => $filename,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->route('admin.backups.index')
                ->with('error', 'Error al eliminar el respaldo: ' . $e->getMessage());
        }
    }
    
    /**
     * Restaurar respaldo (con confirmación)
     */
    public function restoreBackup(Request $request, string $filename)
    {
        try {
            // Validar confirmación
            $request->validate([
                'confirmar' => 'required|accepted',
            ], [
                'confirmar.required' => 'Debe confirmar que desea restaurar el respaldo.',
                'confirmar.accepted' => 'Debe confirmar que desea restaurar el respaldo.',
            ]);
            
            $filepath = storage_path('app/backups/' . $filename);
            
            // Validar que el archivo existe
            if (!file_exists($filepath)) {
                return redirect()->route('admin.backups.index')
                    ->with('error', 'El archivo de respaldo no existe.');
            }
            
            // Validar que el archivo está dentro del directorio de backups
            $realpath = realpath($filepath);
            $backupsPath = realpath(storage_path('app/backups'));
            
            if (strpos($realpath, $backupsPath) !== 0) {
                abort(403, 'Acceso no autorizado.');
            }
            
            $connection = config('database.default');
            $driver = config("database.connections.{$connection}.driver");
            
            // Crear respaldo automático antes de restaurar
            $this->crearBackupAutomatico();
            
            if ($driver === 'sqlite') {
                // Restaurar SQLite
                $databasePath = config("database.connections.{$connection}.database");
                
                // Cerrar todas las conexiones activas
                DB::disconnect();
                
                // Copiar el archivo de respaldo a la base de datos
                if (!copy($filepath, $databasePath)) {
                    return redirect()->route('admin.backups.index')
                        ->with('error', 'Error al restaurar el respaldo.');
                }
                
            } elseif ($driver === 'mysql' || $driver === 'mariadb') {
                // Restaurar MySQL/MariaDB
                // Intentar primero con mysql, si falla usar método alternativo
                $host = config("database.connections.{$connection}.host");
                $port = config("database.connections.{$connection}.port");
                $database = config("database.connections.{$connection}.database");
                $username = config("database.connections.{$connection}.username");
                $password = config("database.connections.{$connection}.password");
                
                Log::info('Iniciando restauración MySQL', [
                    'host' => $host,
                    'database' => $database,
                    'filename' => $filename
                ]);
                
                // Buscar mysql en rutas comunes
                $mysqlPath = $this->findMysqlPath();
                
                if ($mysqlPath) {
                    // Intentar con mysql primero
                    $command = sprintf(
                        '%s --host=%s --port=%s --user=%s --password=%s %s < %s',
                        escapeshellarg($mysqlPath),
                        escapeshellarg($host),
                        escapeshellarg($port),
                        escapeshellarg($username),
                        escapeshellarg($password),
                        escapeshellarg($database),
                        escapeshellarg($filepath)
                    );
                    
                    Log::info('Ejecutando comando mysql para restaurar');
                    exec($command . ' 2>&1', $output, $returnVar);
                    
                    if ($returnVar === 0) {
                        // Éxito con mysql
                        Log::info('Respaldo MySQL restaurado con mysql');
                    } else {
                        // Falló mysql, usar método alternativo
                        Log::warning('mysql falló, usando método alternativo', [
                            'return_var' => $returnVar,
                            'output' => implode("\n", $output)
                        ]);
                        $this->restoreMysqlBackupAlternative($filepath, $connection);
                    }
                } else {
                    // mysql no encontrado, usar método alternativo
                    Log::info('mysql no encontrado, usando método alternativo');
                    $this->restoreMysqlBackupAlternative($filepath, $connection);
                }
                
            } else {
                return redirect()->route('admin.backups.index')
                    ->with('error', 'Tipo de base de datos no soportado para restauración automática.');
            }
            
            Log::info('Respaldo restaurado exitosamente', [
                'filename' => $filename,
                'driver' => $driver,
                'user_id' => Auth::id()
            ]);
            
            return redirect()->route('admin.backups.index')
                ->with('success', 'Respaldo restaurado exitosamente. Se creó un respaldo automático antes de la restauración.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('admin.backups.index')
                ->withErrors($e->errors())
                ->with('error', 'Debe confirmar la restauración.');
                
        } catch (\Exception $e) {
            Log::error('Error al restaurar respaldo', [
                'filename' => $filename,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('admin.backups.index')
                ->with('error', 'Error al restaurar el respaldo: ' . $e->getMessage());
        }
    }
    
    /**
     * Crear respaldo automático (método privado sin redirección)
     * Usado internamente antes de restaurar
     */
    private function crearBackupAutomatico()
    {
        try {
            $connection = config('database.default');
            $driver = config("database.connections.{$connection}.driver");
            
            $backupsPath = storage_path('app/backups');
            
            // Crear directorio si no existe
            if (!file_exists($backupsPath)) {
                mkdir($backupsPath, 0755, true);
            }
            
            $timestamp = date('Y-m-d_His');
            $filename = "backup_automatico_{$timestamp}.sql";
            $filepath = $backupsPath . '/' . $filename;
            
            if ($driver === 'sqlite') {
                // Respaldar SQLite
                $databasePath = config("database.connections.{$connection}.database");
                
                if (!file_exists($databasePath)) {
                    Log::warning('No se pudo crear respaldo automático: la base de datos no existe');
                    return false;
                }
                
                // Copiar el archivo SQLite
                if (!copy($databasePath, $filepath)) {
                    Log::warning('No se pudo crear respaldo automático: error al copiar archivo');
                    return false;
                }
            } elseif ($driver === 'mysql' || $driver === 'mariadb') {
                // Respaldar MySQL/MariaDB
                // Intentar primero con mysqldump, si falla usar método alternativo
                $host = config("database.connections.{$connection}.host");
                $port = config("database.connections.{$connection}.port");
                $database = config("database.connections.{$connection}.database");
                $username = config("database.connections.{$connection}.username");
                $password = config("database.connections.{$connection}.password");
                
                Log::info('Creando respaldo automático MySQL antes de restaurar');
                
                // Intentar con mysqldump primero
                $mysqldumpPath = $this->findMysqldumpPath();
                
                if ($mysqldumpPath) {
                    // Construir comando mysqldump con ruta completa
                    $command = sprintf(
                        '%s --host=%s --port=%s --user=%s --password=%s %s > %s 2>&1',
                        escapeshellarg($mysqldumpPath),
                        escapeshellarg($host),
                        escapeshellarg($port),
                        escapeshellarg($username),
                        escapeshellarg($password),
                        escapeshellarg($database),
                        escapeshellarg($filepath)
                    );
                    
                    // Ejecutar comando
                    exec($command, $output, $returnVar);
                    
                    if ($returnVar === 0 && file_exists($filepath) && filesize($filepath) > 0) {
                        // Éxito con mysqldump
                        Log::info('Respaldo automático MySQL creado con mysqldump');
                    } else {
                        // Falló mysqldump, usar método alternativo
                        Log::warning('mysqldump falló en respaldo automático, usando método alternativo', [
                            'return_var' => $returnVar,
                            'output' => implode("\n", $output)
                        ]);
                        $this->createMysqlBackupAlternative($filepath, $connection);
                    }
                } else {
                    // mysqldump no encontrado, usar método alternativo
                    Log::info('mysqldump no encontrado para respaldo automático, usando método alternativo');
                    $this->createMysqlBackupAlternative($filepath, $connection);
                }
                
                // Verificar que el archivo se creó correctamente
                if (!file_exists($filepath)) {
                    Log::error('Error: El respaldo automático no se creó', ['filepath' => $filepath]);
                    return false;
                }
                
                $fileSize = filesize($filepath);
                if ($fileSize === 0 || $fileSize === false) {
                    Log::error('Error: El respaldo automático está vacío', ['filepath' => $filepath]);
                    return false;
                }
                
            } else {
                Log::warning('No se pudo crear respaldo automático: tipo de BD no soportado', ['driver' => $driver]);
                return false;
            }
            
            Log::info('Respaldo automático creado exitosamente antes de restaurar', [
                'filename' => $filename,
                'driver' => $driver,
                'user_id' => Auth::id()
            ]);
            
            return true;
            
        } catch (\Exception $e) {
            Log::error('Error al crear respaldo automático', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
    
    /**
     * Buscar la ruta de mysqldump
     */
    private function findMysqldumpPath()
    {
        // Posibles ubicaciones de mysqldump en Windows (XAMPP)
        $possiblePaths = [
            'mysqldump', // En el PATH
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
            'C:\\Program Files (x86)\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
        ];
        
        foreach ($possiblePaths as $path) {
            if ($path === 'mysqldump') {
                // Verificar si está en el PATH
                exec('where mysqldump 2>&1', $output, $returnVar);
                if ($returnVar === 0 && !empty($output)) {
                    return trim($output[0]);
                }
            } else {
                if (file_exists($path)) {
                    return $path;
                }
            }
        }
        
        return null;
    }
    
    /**
     * Crear respaldo MySQL usando Laravel (método alternativo)
     */
    private function createMysqlBackupAlternative(string $filepath, string $connection): bool
    {
        try {
            Log::info('Creando respaldo MySQL usando método alternativo');
            
            $sqlContent = "-- MySQL Dump usando Laravel\n";
            $sqlContent .= "-- Fecha: " . date('Y-m-d H:i:s') . "\n\n";
            $sqlContent .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
            $sqlContent .= "SET time_zone = \"+00:00\";\n\n";
            
            // Obtener todas las tablas
            $tables = DB::connection($connection)->select("SHOW TABLES");
            $tableKey = 'Tables_in_' . config("database.connections.{$connection}.database");
            
            foreach ($tables as $table) {
                $tableName = $table->$tableKey;
                Log::info("Procesando tabla: {$tableName}");
                
                // Obtener estructura de la tabla
                $createTable = DB::connection($connection)->select("SHOW CREATE TABLE `{$tableName}`");
                $createStatement = $createTable[0]->{'Create Table'};
                
                $sqlContent .= "\n-- Estructura de la tabla `{$tableName}`\n";
                $sqlContent .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sqlContent .= $createStatement . ";\n\n";
                
                // Obtener datos de la tabla
                $rows = DB::connection($connection)->table($tableName)->get();
                
                if ($rows->count() > 0) {
                    $sqlContent .= "-- Datos de la tabla `{$tableName}`\n";
                    $sqlContent .= "LOCK TABLES `{$tableName}` WRITE;\n";
                    $sqlContent .= "/*!40000 ALTER TABLE `{$tableName}` DISABLE KEYS */;\n\n";
                    
                    foreach ($rows as $row) {
                        $columns = array_keys((array)$row);
                        $values = array_values((array)$row);
                        
                        // Escapar valores
                        $escapedValues = array_map(function($value) use ($connection) {
                            if ($value === null) {
                                return 'NULL';
                            }
                            return DB::connection($connection)->getPdo()->quote($value);
                        }, $values);
                        
                        $columnsStr = '`' . implode('`, `', $columns) . '`';
                        $valuesStr = implode(', ', $escapedValues);
                        
                        $sqlContent .= "INSERT INTO `{$tableName}` ({$columnsStr}) VALUES ({$valuesStr});\n";
                    }
                    
                    $sqlContent .= "\n/*!40000 ALTER TABLE `{$tableName}` ENABLE KEYS */;\n";
                    $sqlContent .= "UNLOCK TABLES;\n\n";
                }
            }
            
            // Guardar el contenido en el archivo
            file_put_contents($filepath, $sqlContent);
            
            Log::info('Respaldo MySQL alternativo creado exitosamente', [
                'filepath' => $filepath,
                'size' => filesize($filepath)
            ]);
            
            return true;
            
        } catch (\Exception $e) {
            Log::error('Error al crear respaldo MySQL alternativo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    
    /**
     * Buscar la ruta de mysql
     */
    private function findMysqlPath(): ?string
    {
        // Posibles ubicaciones de mysql en Windows (XAMPP)
        $possiblePaths = [
            'mysql', // En el PATH
            'C:\\xampp\\mysql\\bin\\mysql.exe',
            'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysql.exe',
            'C:\\Program Files (x86)\\MySQL\\MySQL Server 8.0\\bin\\mysql.exe',
        ];
        
        foreach ($possiblePaths as $path) {
            if ($path === 'mysql') {
                // Verificar si está en el PATH
                exec('where mysql 2>&1', $output, $returnVar);
                if ($returnVar === 0 && !empty($output)) {
                    return trim($output[0]);
                }
            } else {
                if (file_exists($path)) {
                    return $path;
                }
            }
        }
        
        return null;
    }
    
    /**
     * Restaurar respaldo MySQL usando Laravel (método alternativo)
     */
    private function restoreMysqlBackupAlternative(string $filepath, string $connection): bool
    {
        try {
            Log::info('Restaurando respaldo MySQL usando método alternativo');
            
            // Leer el contenido del archivo SQL
            $sqlContent = file_get_contents($filepath);
            
            if (empty($sqlContent)) {
                throw new \Exception('El archivo de respaldo está vacío o no se pudo leer.');
            }
            
            // Dividir el contenido en declaraciones SQL individuales
            // Remover comentarios y líneas vacías
            $sqlStatements = $this->parseSqlFile($sqlContent);
            
            // Desactivar verificación de claves foráneas temporalmente
            DB::connection($connection)->statement('SET FOREIGN_KEY_CHECKS = 0');
            
            $totalStatements = count($sqlStatements);
            $executedStatements = 0;
            
            Log::info("Total de declaraciones SQL a ejecutar: {$totalStatements}");
            
            // Ejecutar cada declaración SQL
            foreach ($sqlStatements as $index => $statement) {
                $statement = trim($statement);
                
                // Saltar declaraciones vacías
                if (empty($statement)) {
                    continue;
                }
                
                // Saltar comentarios
                if (preg_match('/^\s*--/', $statement) || preg_match('/^\s*\/\*/', $statement)) {
                    continue;
                }
                
                try {
                    // Ejecutar la declaración
                    DB::connection($connection)->unprepared($statement);
                    $executedStatements++;
                    
                    // Log cada 100 declaraciones para no saturar
                    if ($executedStatements % 100 === 0) {
                        Log::info("Procesadas {$executedStatements} de {$totalStatements} declaraciones SQL");
                    }
                } catch (\Exception $e) {
                    // Continuar con las siguientes declaraciones si hay un error
                    // (algunas declaraciones pueden fallar si las tablas ya existen, etc.)
                    Log::warning("Error al ejecutar declaración SQL #{$index}: " . $e->getMessage());
                    continue;
                }
            }
            
            // Reactivar verificación de claves foráneas
            DB::connection($connection)->statement('SET FOREIGN_KEY_CHECKS = 1');
            
            Log::info('Respaldo MySQL restaurado exitosamente', [
                'total_statements' => $totalStatements,
                'executed_statements' => $executedStatements
            ]);
            
            return true;
            
        } catch (\Exception $e) {
            // Asegurar que se reactiven las claves foráneas en caso de error
            try {
                DB::connection($connection)->statement('SET FOREIGN_KEY_CHECKS = 1');
            } catch (\Exception $e2) {
                // Ignorar errores al reactivar
            }
            
            Log::error('Error al restaurar respaldo MySQL alternativo', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
    
    /**
     * Parsear archivo SQL en declaraciones individuales
     */
    private function parseSqlFile(string $sqlContent): array
    {
        // Dividir el contenido en líneas
        $lines = explode("\n", $sqlContent);
        
        $statements = [];
        $currentStatement = '';
        $inMultiLineComment = false;
        
        foreach ($lines as $line) {
            $line = rtrim($line);
            
            // Saltar líneas vacías
            if (empty($line)) {
                continue;
            }
            
            // Manejar comentarios multi-línea
            while (preg_match('/\/\*.*?\*\//', $line)) {
                $line = preg_replace('/\/\*.*?\*\//', '', $line);
            }
            
            if (preg_match('/\/\*/', $line)) {
                $inMultiLineComment = true;
                $line = preg_replace('/\/\*.*$/', '', $line);
            }
            
            if (preg_match('/\*\//', $line)) {
                $inMultiLineComment = false;
                $line = preg_replace('/.*?\*\//', '', $line);
            }
            
            // Si estamos en un comentario multi-línea, continuar
            if ($inMultiLineComment) {
                continue;
            }
            
            // Remover comentarios de línea (-- comentario)
            if (preg_match('/--/', $line)) {
                $line = preg_replace('/--.*$/', '', $line);
            }
            
            $line = trim($line);
            
            // Saltar líneas vacías después de remover comentarios
            if (empty($line)) {
                continue;
            }
            
            // Agregar la línea al statement actual
            $currentStatement .= $line . "\n";
            
            // Si la línea termina con punto y coma, es el fin de una declaración
            if (substr(rtrim($line), -1) === ';') {
                $stmt = trim($currentStatement);
                if (!empty($stmt)) {
                    // Filtrar declaraciones que no necesitamos ejecutar
                    $skipPatterns = [
                        '/^SET\s+/i',
                        '/^LOCK\s+TABLES/i',
                        '/^UNLOCK\s+TABLES/i',
                        '/^\/\*/',
                        '/^\s*--/'
                    ];
                    
                    $skip = false;
                    foreach ($skipPatterns as $pattern) {
                        if (preg_match($pattern, $stmt)) {
                            $skip = true;
                            break;
                        }
                    }
                    
                    if (!$skip) {
                        $statements[] = $stmt;
                    }
                }
                $currentStatement = '';
            }
        }
        
        // Agregar la última declaración si existe
        if (!empty(trim($currentStatement))) {
            $stmt = trim($currentStatement);
            if (!empty($stmt) && substr(rtrim($stmt), -1) === ';') {
                $statements[] = $stmt;
            }
        }
        
        return $statements;
    }
}
