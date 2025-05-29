<?php

namespace Database\Factories;

use App\Models\Category;
use App\Difficulty_levelEnum;
use App\Models\instructor;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Obtenir les clés du tableau associatif retourné par Difficulty_levelEnum::cases()
        $difficultyLevels = array_keys(Difficulty_levelEnum::cases());

        return [
            'category_id' => Category::factory(),
            'title' => $title = fake('fr_FR')->unique()->jobTitle(),
            'slug' => Str::slug($title),
            'description' => fake('fr_FR')->paragraph(5),
            'content' => fake('fr_FR')->paragraph(25),
            'duration' => fake()->numberBetween(1, 10),
            'file' => fake()->optional()->filePath(),
            'published_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'difficulty_level' => fake()->randomElement($difficultyLevels),
            'instructor_id' => 1
        ];
    }
}

