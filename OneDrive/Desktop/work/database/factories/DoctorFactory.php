<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'specialization' => $this->faker->randomElement(['Cardiology', 'Dermatology', 'Neurology', 'Pediatrics', 'Psychiatry', 'Radiology', 'Surgery', 'Urology', 'Oncology', 'Orthopedics', 'Gastroenterology', 'Endocrinology', 'Hematology', 'Nephrology', 'Rheumatology', 'Pulmonology', 'Ophthalmology', 'Otolaryngology', 'Anesthesiology', 'Pathology', 'Emergency Medicine']),
        ];
    }
}
