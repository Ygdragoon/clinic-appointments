@extends('layouts.app')

@section('content')
<h1>Editar Cita</h1>

<!-- Muestra errores de validación -->
@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('appointments.update', 1) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nombre del paciente:</label><br>
    <input type="text" name="patient_name" value="{{ old('patient_name', $appointment['patient_name'] ?? 'Juan Pérez') }}"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="patient_phone" value="{{ old('patient_phone', $appointment['patient_phone'] ?? '600123456') }}"><br><br>

    <label>Servicio:</label><br>
    <select name="service">
        <option value="">Selecciona...</option>
        <option value="rehab" {{ (old('service', $appointment['service'] ?? '') == 'rehab') ? 'selected' : '' }}>Rehab</option>
        <option value="massage" {{ (old('service', $appointment['service'] ?? '') == 'massage') ? 'selected' : '' }}>Massage</option>
        <option value="assessment" {{ (old('service', $appointment['service'] ?? '') == 'assessment') ? 'selected' : '' }}>Assessment</option>
    </select><br><br>

    <label>Fecha de la cita:</label><br>
    <input type="date" name="appointment_date" value="{{ old('appointment_date', $appointment['appointment_date'] ?? '2026-04-05') }}"><br><br>

    <label>Hora de inicio:</label><br>
    <input type="time" name="start_time" value="{{ old('start_time', $appointment['start_time'] ?? '10:00') }}"><br><br>

    <label>Hora de fin:</label><br>
    <input type="time" name="end_time" value="{{ old('end_time', $appointment['end_time'] ?? '11:00') }}"><br><br>

    <label>Notas (opcional):</label><br>
    <textarea name="notes">{{ old('notes', $appointment['notes'] ?? 'Primera cita') }}</textarea><br><br>

    <button type="submit">Guardar cambios</button>
</form>

<br>
<a href="{{ route('appointments.index') }}">Volver al listado</a>
@endsection