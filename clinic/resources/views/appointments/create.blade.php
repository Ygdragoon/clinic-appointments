@extends('layouts.app')

@section('content')
<h1>Crear Nueva Cita</h1>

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

<form action="{{ route('appointments.store') }}" method="POST">
    @csrf
    <label>Nombre del paciente:</label><br>
    <input type="text" name="patient_name" value="{{ old('patient_name') }}"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="patient_phone" value="{{ old('patient_phone') }}"><br><br>

    <label>Servicio:</label><br>
    <select name="service">
        <option value="">Selecciona...</option>
        <option value="rehab" {{ old('service') == 'rehab' ? 'selected' : '' }}>Rehab</option>
        <option value="massage" {{ old('service') == 'massage' ? 'selected' : '' }}>Massage</option>
        <option value="assessment" {{ old('service') == 'assessment' ? 'selected' : '' }}>Assessment</option>
    </select><br><br>

    <label>Fecha de la cita:</label><br>
    <input type="date" name="appointment_date" value="{{ old('appointment_date') }}"><br><br>

    <label>Hora de inicio:</label><br>
    <input type="time" name="start_time" value="{{ old('start_time') }}"><br><br>

    <label>Hora de fin:</label><br>
    <input type="time" name="end_time" value="{{ old('end_time') }}"><br><br>

    <label>Notas (opcional):</label><br>
    <textarea name="notes">{{ old('notes') }}</textarea><br><br>

    <button type="submit">Crear cita</button>
</form>

<br>
<a href="{{ route('appointments.index') }}">Volver al listado</a>
@endsection