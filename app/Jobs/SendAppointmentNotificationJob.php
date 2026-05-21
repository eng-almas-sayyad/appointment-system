<?php
namespace App\Jobs;

use App\Mail\AppointmentBookedMail;
use App\Models\NotificationLog;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

use Illuminate\Foundation\Bus\Dispatchable;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendAppointmentNotificationJob implements ShouldQueue
{
    use Dispatchable,
        InteractsWithQueue,
        Queueable,
        SerializesModels;

    public $notification;

    public function __construct(
        NotificationLog $notification
    ) {
        $this->notification = $notification;
    }

    public function handle(): void
    {
        try {

            $appointment =
                $this->notification->appointment;

            $patient =
                $appointment->patient;

            // Send Email

            Mail::to($patient->email)
                ->send(
                    new AppointmentBookedMail(
                        $appointment
                    )
                );

            // Update log

            $this->notification->update([

                'is_sent' => true

            ]);

            Log::info(
                'Appointment email sent successfully'
            );
        } catch (\Exception $e) {

            Log::error(
                'Email send failed: ' .
                    $e->getMessage()
            );
        }
    }
}