<?php

namespace Database\Factories;

use App\Models\CourseRating;
use App\Models\Course;
use App\Models\Learner;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseRatingFactory extends Factory
{
    protected $model = CourseRating::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'learner_id' => Learner::factory(),
            'rating' => fake()->randomFloat(1, 1, 5),
            'comment' => fake()->paragraph(),
        ];
    }
}
