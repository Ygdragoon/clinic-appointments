@extends('layouts.app')

@section('content')
<h1>Listado de Citas</h1>

<!-- Tabla de citas -->
<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Paciente</th>
            <th>Teléfono</th>
            <th>Servicio</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($appointments ?? [] as $a)
            <tr>
                <td>{{ $a['patient_name'] }}</td>
                <td>{{ $a['patient_phone'] }}</td>
                <td>{{ $a['service'] }}</td>
                <td>{{ $a['appointment_date'] }}</td>
                <td>{{ $a['start_time'] }} - {{ $a['end_time'] }}</td>
                <td>{{ $a['status'] }}</td>
                <td>
                    <a href="/appointments/1">Ver</a> |
                    <a href="/appointments/1/edit">Editar</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No hay citas.</td></tr>
        @endforelse
    </tbody>
</table>

<br>
<a href="/appointments/create">Crear nueva cita</a>
@endsection