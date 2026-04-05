<!DOCTYPE html>
<html>
<head>
    <title>Gestor de Citas</title>
</head>
<body>

<nav>
    <a href="{{ route('appointments.index') }}">Panel</a> |
    <a href="{{ route('appointments.index') }}">Citas</a> |
    <a href="{{ route('appointments.create') }}">Nueva cita</a>
</nav>

<hr>

<!-- Mensajes flash -->
@if(session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif

@yield('content')

</body>
</html>