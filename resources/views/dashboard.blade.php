<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Bienvenido, {{ Auth::user()->name }}</h1>
    <p>RUT: {{ Auth::user()->rut }}</p>
    <p>Cargo: {{ Auth::user()->cargo ?? 'No especificado' }}</p>
    <p>Departamento: {{ Auth::user()->departamento->nombre }}</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>
