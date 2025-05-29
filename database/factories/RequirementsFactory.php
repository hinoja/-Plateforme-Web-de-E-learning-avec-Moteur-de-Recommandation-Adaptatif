<?php

namespace Database\Factories;

use App\Models\Requirements;
use Illuminate\Database\Eloquent\Factories\Factory;

class RequirementsFactory extends Factory
{
    protected $model = Requirements::class;

    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
        ];
    }
}
