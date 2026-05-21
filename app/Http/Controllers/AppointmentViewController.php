<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentViewController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $appointments = Appointment::with([
            'doctor',
            'patient'
        ])
            ->when($search, function ($query) use ($search) {

                $query->whereHas('doctor', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                    ->orWhereHas('patient', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10);

        $doctors = \App\Models\Doctor::orderBy('name')->get();

        $patients = \App\Models\Patient::orderBy('name')->get();

        return view(
            'appointments.portal',
            compact(
                'appointments',
                'doctors',
                'patients',
                'search'
            )
        );
    }
}
