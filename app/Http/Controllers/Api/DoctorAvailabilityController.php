<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorSchedule;
use Carbon\Carbon;

class DoctorAvailabilityController extends Controller
{
    public function getSlots($doctorId, $date)
    {
        // Validate date

        $selectedDate = Carbon::parse($date)
            ->startOfDay();

        $today = Carbon::today();

        // Prevent past dates

        if ($selectedDate->lt($today)) {

            return response()->json([]);
        }

        // Allow booking only 7 days ahead

        if (
            $selectedDate->gt(
                $today->copy()->addDays(7)
            )
        ) {

            return response()->json([]);
        }

        // Doctor schedule

        $schedule = DoctorSchedule::where(
            'doctor_id',
            $doctorId
        )->first();

        if (!$schedule) {

            return response()->json([]);
        }

        $slots = [];

        $now = Carbon::now();

        // Schedule start datetime

        $scheduleStart = Carbon::parse(
            $date . ' ' .
            $schedule->start_time
        );

        // Schedule end datetime

        $scheduleEnd = Carbon::parse(
            $date . ' ' .
            $schedule->end_time
        );

        /*
        IMPORTANT LOGIC

        Start slot generation from:
        MAX(
            doctor schedule start time,
            current time rounded to future slot
        )
        */

        $slotStart = $scheduleStart->copy();

        // TODAY LOGIC

        if ($selectedDate->isToday()) {

            // If current time already beyond schedule

            if ($now->gte($scheduleEnd)) {

                return response()->json([]);
            }

            // If now is after doctor start

            if ($now->gt($scheduleStart)) {

                /*
                Round current time to next slot
                */

                $minutes =
                    ceil(
                        $now->minute /
                        $schedule->slot_duration
                    ) * $schedule->slot_duration;

                $roundedNow = $now->copy()
                    ->minute(0)
                    ->second(0)
                    ->addMinutes($minutes);

                // Take greater time

                if ($roundedNow->gt($slotStart)) {

                    $slotStart = $roundedNow;
                }
            }
        }

        // Generate slots

        while ($slotStart < $scheduleEnd) {

            $slotEnd = $slotStart->copy()
                ->addMinutes(
                    $schedule->slot_duration
                );

            // Prevent overflow

            if ($slotEnd > $scheduleEnd) {

                break;
            }

            // Check already booked

            $alreadyBooked = Appointment::where([

                'doctor_id' => $doctorId,

                'appointment_date' => $date,

                'start_time' =>
                    $slotStart->format('H:i:s'),

                'status' => 'booked'

            ])->exists();

            // Add only available slots

            if (!$alreadyBooked) {

                $slots[] = [

                    'start_time' =>
                        $slotStart
                            ->format('H:i'),

                    'end_time' =>
                        $slotEnd
                            ->format('H:i')

                ];
            }

            // Next slot

            $slotStart->addMinutes(
                $schedule->slot_duration
            );
        }

        return response()->json($slots);
    }
}