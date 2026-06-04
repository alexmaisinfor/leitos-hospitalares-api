<?php

namespace Database\Factories;

use App\Models\Bed;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class BedOccupationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'bed_id' => Bed::factory(),
            'patient_id' => Patient::factory(),
            'occupied_at' => now(),
        ];
    }
}
