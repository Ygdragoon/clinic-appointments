@extends('layouts.app')

@section('content')
<h1>Detalle de la Cita</h1>

<p><strong>Paciente:</strong> {{ $appointment['patient_name'] ?? 'Juan Pérez' }}</p>
<p><strong>Teléfono:</strong> {{ $appointment['patient_phone'] ?? '600123456' }}</p>
<p><strong>Servicio:</strong> {{ $appointment['service'] ?? 'rehab' }}</p>
<p><strong>Fecha:</strong> {{ $appointment['appointment_date'] ?? '2026-04-05' }}</p>
<p><strong>Hora:</strong> {{ $appointment['start_time'] ?? '10:00' }} - {{ $appointment['end_time'] ?? '11:00' }}</p>
<p><strong>Estado:</strong> {{ $appointment['status'] ?? 'scheduled' }}</p>
<p><strong>Notas:</strong> {{ $appointment['notes'] ?? 'Sin notas' }}</p>

<br>
<a href="{{ route('appointments.index') }}">Volver al listado</a> |
<a href="{{ route('appointments.edit', 1) }}">Editar</a>
@endsection