<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Rating;
use App\Models\Learner;
use Illuminate\Database\Eloquent\Factories\Factory;

class RatingFactory extends Factory
{
    protected $model = Rating::class;

    public function definition(): array
    {
        return [
            'learner_id' => Learner::factory(),
            'course_id' => Course::factory(),
            'rating' => $this->faker->numberBetween(1, 5),
            'comment' => $this->faker->paragraph(2),
        ];
    }
}
