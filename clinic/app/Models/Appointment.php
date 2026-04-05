<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'patient_name',
        'patient_phone',
        'service',
        'appointment_date',
        'start_time',
        'end_time',
        'status',
        'notes'
    ];
}
