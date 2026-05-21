<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentBookedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $appointment;

    public function __construct(
        Appointment $appointment
    ) {
        $this->appointment = $appointment;
    }

    public function build()
    {
        return $this->subject(
            'Appointment Booking Confirmation'
        )
        ->view(
            'emails.appointment-booked'
        );
    }
}