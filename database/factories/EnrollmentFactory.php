<?php

namespace Database\Factories;

use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Learner;
use App\StatusEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'learner_id' => Learner::factory(),
            'status' => fake()->randomElement(StatusEnum::cases()),
        ];
    }
}
