<?php

namespace Database\Factories;

use App\Models\Instructor;
use Illuminate\Database\Eloquent\Factories\Factory;

class InstructorFactory extends Factory
{
    protected $model = Instructor::class;

    public function definition(): array
    {
        return [
            'bio' => fake()->paragraph(),
            'speciality' => fake()->jobTitle(),
            'phone' => fake()->phoneNumber(),
        ];
    }
}
