<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\instructor;
use App\Models\Learner;

class Userseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           $instructors = instructor::factory()
            ->count(5)
            ->create()
            ->each(function ($instructor) {
                User::factory()->create([
                    'userable_id' => $instructor->id,
                    'userable_type' => instructor::class
                ]);
            });
                  $learners = Learner::factory()
            ->count(15)
            ->create()
            ->each(function ($learner) {
                User::factory()->create([
                    'userable_id' => $learner->id,
                    'userable_type' => Learner::class
                ]);
            });
    }
}
