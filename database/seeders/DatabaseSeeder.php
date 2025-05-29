<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\CourseLike;
use App\Models\Rating;
use App\Models\Enrollment;
use App\Models\instructor;
use App\Models\Learner;
use App\Models\Requirements;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use App\Models\CourseRating;


class DatabaseSeeder extends Seeder
{
    // public function run(): void
    // {
        // // Création des instructeurs avec leurs utilisateurs associés
        // $instructors = instructor::factory()
        //     ->count(5)
        //     ->create()
        //     ->each(function ($instructor) {
        //         User::factory()->create([
        //             'userable_id' => $instructor->id,
        //             'userable_type' => instructor::class
        //         ]);
        //     });

        // // Création des apprenants avec leurs utilisateurs associés
        // $learners = Learner::factory()
        //     ->count(15)
        //     ->create()
        //     ->each(function ($learner) {
        //         User::factory()->create([
        //             'userable_id' => $learner->id,
        //             'userable_type' => Learner::class
        //         ]);
        //     });

        // // Création des tags et categories (removed requirements from here)
        // $tags = Tag::factory(20)->create();
        // $categories = Category::factory(6)->create();

        // // Création des cours avec leurs associations
        // $courses = Course::factory()
        //     ->count(25)
        //     ->create()
        //     ->each(function ($course) use ($categories, $tags, $instructors) {
        //         $course->tags()->attach($tags->random(rand(2, 3)));
        //         $course->category()->associate($categories->random())->save();

        //         // Create requirements directly for each course
        //         $requirements = Requirements::factory(rand(2, 4))->create([
        //             'course_id' => $course->id
        //         ]);

        //         $course->requirements()->attach($requirements);
        //         $course->instructor()->associate($instructors->random())->save();
        //     });

        //  // Création des inscriptions
        // $learners->each(function ($learner) use ($courses) {
        //     // Get random unique courses for this learner
        //     $randomCourses = $courses->random(rand(1, 4))->pluck('id');

        //     foreach ($randomCourses as $courseId) {
        //         Enrollment::factory()->create([
        //             'learner_id' => $learner->id,
        //             'course_id' => $courseId,
        //             'status' => 'in_progress'
        //         ]);

        //         if (rand(0, 1)) {
        //             Rating::factory()->create([
        //                 'learner_id' => $learner->id,
        //                 'course_id' => $courseId,
        //             ]);
        //         }

        //         if (rand(0, 1)) {
        //             CourseLike::factory()->create([
        //                 'learner_id' => $learner->id,
        //                 'course_id' => $courseId,
        //             ]);
        //         }
        //     }
        // });
    // }
    public function run(): void
    {
        // Désactiver les contraintes de clé étrangère temporairement
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Vider les tables principales
        \DB::table('course_favorites')->truncate();
        \DB::table('course_likes')->truncate();
        \DB::table('course_ratings')->truncate();
        \DB::table('enrollments')->truncate();
        \DB::table('courses_requirements')->truncate();
        \DB::table('course_tag')->truncate();
        \App\Models\Requirements::truncate();
        \App\Models\Course::truncate();

        // Réactiver les contraintes de clé étrangère
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Exécuter les seeders
        $this->call([
            UserSeeder::class,
            ComprehensiveCourseSeeder::class,
        ]);
    }
}


