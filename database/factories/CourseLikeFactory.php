<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseLike;
use App\Models\Learner;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseLikeFactory extends Factory
{
    protected $model = CourseLike::class;

    public function definition(): array
    {
        return [
            'learner_id' => Learner::factory(),
            'course_id' => Course::factory(),
        ];
    }
}
