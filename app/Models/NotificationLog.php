<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NotificationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_id',
        'type',
        'message',
        'is_sent'
    ];

    public function appointment()
    {
        return $this->belongsTo(
            \App\Models\Appointment::class
        );
    }
}
