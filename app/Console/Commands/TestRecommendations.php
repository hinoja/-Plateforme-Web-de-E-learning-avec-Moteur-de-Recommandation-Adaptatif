<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Learner;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Log;

class TestRecommendations extends Command
{
    protected $signature = 'recommendations:test {learner_id?}';
    protected $description = 'Test the recommendation system for a specific learner or all learners';

    public function handle()
    {
        $learnerId = $this->argument('learner_id');
        $recommendationService = app(RecommendationService::class);

        if ($learnerId) {
            $learner = Learner::findOrFail($learnerId);
            $this->testForLearner($learner, $recommendationService);
        } else {
            $learners = Learner::all();
            $this->info("Testing recommendations for {$learners->count()} learners...");

            foreach ($learners as $learner) {
                $this->testForLearner($learner, $recommendationService);
            }
        }

        $this->info('Testing home page recommendations...');
        $homeRecommendations = $recommendationService->getHomePageRecommendations(6);

        foreach ($homeRecommendations as $type => $courses) {
            $this->info("- {$type}: {$courses->count()} courses");
        }

        return Command::SUCCESS;
    }

    private function testForLearner(Learner $learner, RecommendationService $service)
    {
        $this->info("Testing for learner #{$learner->id} ({$learner->user->name})");

        // Test content-based recommendations
        $enrolledCourseIds = $learner->enrollments()->pluck('course_id')->toArray();
        $contentBased = $service->getContentBasedRecommendations($learner, $enrolledCourseIds, 5);
        $this->info("- Content-based: {$contentBased->count()} courses");

        // Test collaborative recommendations
        $collaborative = $service->getCollaborativeRecommendations($learner, $enrolledCourseIds, 5);
        $this->info("- Collaborative: {$collaborative->count()} courses");

        // Test popular courses
        $popular = $service->getPopularCourses($enrolledCourseIds, 5);
        $this->info("- Popular: {$popular->count()} courses");

        // Test final recommendations
        $recommendations = $service->getRecommendationsForLearner($learner, 6);
        $this->info("- Final recommendations: {$recommendations->count()} courses");

        if ($recommendations->isEmpty()) {
            $this->warn("No recommendations found for this learner!");

            // Debug information
            $this->info("Enrollments: " . $learner->enrollments()->count());
            $this->info("Likes: " . $learner->likedCourses()->count());
            $this->info("Ratings: " . $learner->ratings()->count());
        }
    }
}

