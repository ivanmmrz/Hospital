<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->firstName(),
            'apellido' => $this->faker->lastName(), // ✅ OBLIGATORIO
            'cedula' => $this->faker->unique()->numerify('########'),
            'specialty' => $this->faker->randomElement([
                'Medicina General',
                'Pediatría',
                'Cardiología',
                'Traumatología',
            ]),
            'is_active' => true,
        ];
    }
}