<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController;

// Redirige la raíz al listado de citas
Route::get('/', function () {
    return redirect()->route('appointments.index');
});

// CRUD completo de citas
Route::resource('appointments', AppointmentController::class);

Route::get('/panel', function() {
    return view('panel');
})->name('panel');