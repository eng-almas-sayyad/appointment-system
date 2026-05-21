<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\DoctorAvailabilityController;

Route::get(
    '/doctors/{doctor}/slots/{date}',
    [DoctorAvailabilityController::class, 'getSlots']
);

Route::post(
    '/appointments/book',
    [AppointmentController::class, 'book']
);

Route::post(
    '/appointments/{id}/cancel',
    [AppointmentController::class, 'cancel']
);

Route::post(
    '/appointments/{id}/reschedule',
    [AppointmentController::class, 'reschedule']
);