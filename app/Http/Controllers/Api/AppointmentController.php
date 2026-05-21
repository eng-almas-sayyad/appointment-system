<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendAppointmentNotificationJob;
use App\Models\Appointment;
use App\Models\DoctorSchedule;
use App\Models\NotificationLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    private function generateReferenceNumber()
    {
        $date = now()->format('Ymd');

        // Get latest appointment today

        $latestAppointment = Appointment::whereDate(
            'created_at',
            now()->toDateString()
        )
            ->latest('id')
            ->first();

        $sequence = 1;

        if (
            $latestAppointment &&
            $latestAppointment->reference_number
        ) {

            $parts = explode(
                '-',
                $latestAppointment->reference_number
            );

            $lastSequence = (int) end($parts);

            $sequence = $lastSequence + 1;
        }

        return 'DAS-' .
            $date .
            '-' .
            str_pad(
                $sequence,
                4,
                '0',
                STR_PAD_LEFT
            );
    }

    public function book(Request $request)
    {
        $request->validate([

            'doctor_id' => 'required|exists:doctors,id',

            'patient_id' => 'required|exists:patients,id',

            'appointment_date' => 'required|date',

            'start_time' => 'required'

        ]);

        try {

            DB::beginTransaction();

            // Full appointment datetime

            $appointmentDateTime = Carbon::parse(
                $request->appointment_date . ' ' .
                    $request->start_time
            );

            // Prevent past booking

            if ($appointmentDateTime->isPast()) {

                DB::rollBack();

                return response()->json([
                    'message' => 'Cannot book past slot'
                ], 422);
            }

            // Doctor schedule

            $schedule = DoctorSchedule::where(
                'doctor_id',
                $request->doctor_id
            )->first();

            if (!$schedule) {

                DB::rollBack();

                return response()->json([
                    'message' => 'Doctor schedule not found'
                ], 422);
            }

            // Validate slot within doctor timing

            $doctorStart = Carbon::parse(
                $request->appointment_date . ' ' .
                    $schedule->start_time
            );

            $doctorEnd = Carbon::parse(
                $request->appointment_date . ' ' .
                    $schedule->end_time
            );

            if (
                $appointmentDateTime->lt($doctorStart) ||
                $appointmentDateTime->gte($doctorEnd)
            ) {

                DB::rollBack();

                return response()->json([
                    'message' => 'Selected slot outside doctor schedule'
                ], 422);
            }

            // Validate proper slot interval

            $minutesDifference =
                $doctorStart->diffInMinutes(
                    $appointmentDateTime
                );

            if (
                $minutesDifference %
                $schedule->slot_duration != 0
            ) {

                DB::rollBack();

                return response()->json([
                    'message' => 'Invalid slot selected'
                ], 422);
            }

            // Prevent concurrent duplicate booking

            $existing = Appointment::lockForUpdate()
                ->where([
                    'doctor_id' => $request->doctor_id,
                    'appointment_date' =>
                    $request->appointment_date,
                    'start_time' =>
                    $appointmentDateTime
                        ->format('H:i:s'),
                    'status' => 'booked'
                ])
                ->first();

            if ($existing) {

                DB::rollBack();

                return response()->json([
                    'message' => 'Slot already booked'
                ], 409);
            }

            // Calculate end time

            $endTime = $appointmentDateTime
                ->copy()
                ->addMinutes(
                    $schedule->slot_duration
                );

            // Create appointment

            $appointment = Appointment::create([
                'reference_number' =>
                $this->generateReferenceNumber(),

                'doctor_id' =>
                $request->doctor_id,

                'patient_id' =>
                $request->patient_id,

                'appointment_date' =>
                $request->appointment_date,

                'start_time' =>
                $appointmentDateTime
                    ->format('H:i:s'),

                'end_time' =>
                $endTime
                    ->format('H:i:s'),

                'status' => 'booked'
            ]);

            // Notification log

            $notification = NotificationLog::create([

                'appointment_id' =>
                $appointment->id,

                'type' => 'booking',

                'message' =>
                'Appointment booked successfully'

            ]);

            // Queue notification

            SendAppointmentNotificationJob::dispatch(
                $notification
            );

            DB::commit();

            return response()->json([

                'message' =>
                'Appointment booked successfully',
                'reference_number' =>
                $appointment->reference_number

            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([

                'message' => $e->getMessage()

            ], 500);
        }
    }

    public function cancel(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string'
        ]);

        $appointment = Appointment::findOrFail($id);

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->reason
        ]);

        if ($request->expectsJson()) {

            return response()->json([
                'message' => 'Appointment cancelled'
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Appointment cancelled');
    }

    public function reschedule(
        Request $request,
        $id
    ) {

        $request->validate([

            'appointment_date' =>
            'required|date',

            'start_time' =>
            'required'

        ]);

        try {

            DB::beginTransaction();

            $appointment =
                Appointment::findOrFail($id);

            // Full datetime

            $appointmentDateTime =
                Carbon::parse(
                    $request->appointment_date .
                        ' ' .
                        $request->start_time
                );

            // Prevent past reschedule

            if (
                $appointmentDateTime->isPast()
            ) {

                DB::rollBack();

                return back()->withErrors([

                    'error' =>
                    'Cannot reschedule to past slot'

                ]);
            }

            // Doctor schedule

            $schedule =
                DoctorSchedule::where(
                    'doctor_id',
                    $appointment->doctor_id
                )->first();

            if (!$schedule) {

                DB::rollBack();

                return back()->withErrors([

                    'error' =>
                    'Doctor schedule not found'

                ]);
            }

            // Doctor timing validation

            $doctorStart =
                Carbon::parse(
                    $request->appointment_date .
                        ' ' .
                        $schedule->start_time
                );

            $doctorEnd =
                Carbon::parse(
                    $request->appointment_date .
                        ' ' .
                        $schedule->end_time
                );

            // Validate slot within timing

            if (

                $appointmentDateTime
                ->lt($doctorStart)

                ||

                $appointmentDateTime
                ->gte($doctorEnd)

            ) {

                DB::rollBack();

                return back()->withErrors([

                    'error' =>
                    'Selected slot outside doctor schedule'

                ]);
            }

            // Validate slot interval

            $minutesDifference =
                $doctorStart->diffInMinutes(
                    $appointmentDateTime
                );

            if (

                $minutesDifference %
                $schedule->slot_duration != 0

            ) {

                DB::rollBack();

                return back()->withErrors([

                    'error' =>
                    'Invalid slot selected'

                ]);
            }

            // Prevent duplicate booking

            $alreadyBooked =
                Appointment::lockForUpdate()

                ->where([

                    'doctor_id' =>
                    $appointment->doctor_id,

                    'appointment_date' =>
                    $request->appointment_date,

                    'start_time' =>
                    $appointmentDateTime
                        ->format('H:i:s'),

                    'status' => 'booked'

                ])

                ->where(
                    'id',
                    '!=',
                    $appointment->id
                )

                ->exists();

            if ($alreadyBooked) {

                DB::rollBack();

                return back()->withErrors([

                    'error' =>
                    'Selected slot already booked'

                ]);
            }

            // Calculate new end time

            $endTime =
                $appointmentDateTime
                ->copy()
                ->addMinutes(
                    $schedule->slot_duration
                );

            // Update appointment

            $appointment->appointment_date =
                $request->appointment_date;

            $appointment->start_time =
                $appointmentDateTime
                ->format('H:i:s');

            $appointment->end_time =
                $endTime
                ->format('H:i:s');

            // IMPORTANT
            // keep same reference number

            $appointment->save();

            DB::commit();

            return back()->with(

                'success',

                'Appointment rescheduled successfully'

            );
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->withErrors([

                'error' => $e->getMessage()

            ]);
        }
    }

    public function markVisited($id)
    {
        $appointment = Appointment::findOrFail($id);

        // Prevent invalid update

        if ($appointment->status == 'cancelled') {

            return back()->withErrors([
                'error' =>
                'Cancelled appointment cannot be marked visited'
            ]);
        }

        $appointment->update([
            'status' => 'visited'
        ]);

        return back()->with(
            'success',
            'Appointment marked as visited'
        );
    }
}
