<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\DoctorSchedule;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Doctor::factory(20)
            ->create()
            ->each(function ($doctor) {

                DoctorSchedule::create([
                    'doctor_id' => $doctor->id,
                    'available_date' => now()->addDay(),
                    'start_time' => fake()->randomElement([
                        '09:00:00',
                        '10:00:00',
                        '11:00:00'
                    ]),
                    'end_time' => fake()->randomElement([
                        '15:00:00',
                        '16:00:00',
                        '18:00:00'
                    ]),
                    'slot_duration' => fake()->randomElement([
                        15,
                        20,
                        30,
                        45
                    ])
                ]);
            });
        Patient::factory(50)->create();
    }
}
