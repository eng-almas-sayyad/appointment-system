<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentViewController;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Patient;
Route::get(
    '/',
    [AppointmentViewController::class, 'index']
);

use App\Http\Controllers\Api\AppointmentController;
use App\Models\DoctorSchedule;

Route::post(
    '/appointments/{id}/cancel',
    [AppointmentController::class, 'cancel']
);

Route::post('/doctors/store', function(Request $request){

    $doctor = Doctor::create([
        'name' => $request->name,
        'email' => $request->email,
        'specialization' => $request->specialization
    ]);

    // Default availability

    DoctorSchedule::create([

        'doctor_id' => $doctor->id,

        'available_date' => now()->addDay()->format('Y-m-d'),

        'start_time' => '09:00:00',

        'end_time' => '05:00:00',

        'slot_duration' => 30
    ]);

    return back()->with(
        'success',
        'Doctor Added With Default Availability'
    );

});

Route::post('/patients/store', function(Request $request){

    Patient::create([
        'name' => $request->name,
        'email' => $request->email
    ]);

    return back()->with('success', 'Patient Added');

});

Route::post(
    '/appointments/{id}/reschedule',
    [AppointmentController::class, 'reschedule']
);

Route::post(
    '/appointments/{id}/visited',
    [AppointmentController::class, 'markVisited']
);