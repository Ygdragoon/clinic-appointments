@extends('layouts.app')

@section('content')
<h1>Panel de Control</h1>

@php
// Datos de prueba
$totalAppointments = 10;
$totalScheduled = 5;
$totalCompleted = 3;
$totalCancelled = 2;
$todayAppointments = 2;
$nextAppointments = [
    ['patient_name' => 'Juan Pérez', 'date' => '2026-04-06', 'time' => '10:00'],
    ['patient_name' => 'Ana Gómez', 'date' => '2026-04-06', 'time' => '11:00'],
];
$pendingAppointments = [
    ['patient_name' => 'Pedro López', 'date' => '2026-04-04', 'time' => '09:00'],
];
@endphp

<ul>
    <li><strong>Total de citas:</strong> {{ $totalAppointments }}</li>
    <li><strong>Scheduled:</strong> {{ $totalScheduled }}</li>
    <li><strong>Completed:</strong> {{ $totalCompleted }}</li>
    <li><strong>Cancelled:</strong> {{ $totalCancelled }}</li>
    <li><strong>Citas de hoy:</strong> {{ $todayAppointments }}</li>
</ul>

<h3>Próximas 5 citas</h3>
<ul>
    @foreach($nextAppointments as $a)
        <li>{{ $a['patient_name'] }} - {{ $a['date'] }} {{ $a['time'] }}</li>
    @endforeach
</ul>

<h3>Citas pendientes de días anteriores</h3>
<ul>
    @foreach($pendingAppointments as $a)
        <li>{{ $a['patient_name'] }} - {{ $a['date'] }} {{ $a['time'] }}</li>
    @endforeach
</ul>
@endsection