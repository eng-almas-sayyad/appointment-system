<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->date('appointment_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('reference_number')
                ->unique()
                ->after('id');
            $table->enum('status', [
                'booked',
                'cancelled',
                'completed'
            ])->default('booked');
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            // Prevent duplicate booking
            $table->unique([
                'doctor_id',
                'appointment_date',
                'start_time'
            ], 'unique_doctor_slot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
