<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\Learner;
use Illuminate\Support\Facades\DB;

class UpdateEnrollmentProgress extends Command
{
    protected $signature = 'enrollments:update-progress {learner_id?}';
    protected $description = 'Mettre à jour la progression des inscriptions aux cours';

    public function handle()
    {
        $learnerId = $this->argument('learner_id');

        if ($learnerId) {
            $learner = Learner::find($learnerId);
            
            if (!$learner) {
                $this->error("Apprenant avec l'ID {$learnerId} non trouvé.");
                return 1;
            }
            
            $this->updateProgressForLearner($learner);
            $this->info("Progression mise à jour pour l'apprenant #{$learnerId}.");
            return 0;
        }

        // Mettre à jour pour tous les apprenants
        $learners = Learner::all();
        $bar = $this->output->createProgressBar(count($learners));
        
        $this->info('Mise à jour de la progression pour ' . count($learners) . ' apprenants...');
        $bar->start();
        
        foreach ($learners as $learner) {
            $this->updateProgressForLearner($learner);
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info('Progression mise à jour avec succès pour tous les apprenants.');
        
        return 0;
    }

    private function updateProgressForLearner(Learner $learner)
    {
        $enrollments = $learner->enrollments()->with('course.lessons')->get();
        
        foreach ($enrollments as $enrollment) {
            $course = $enrollment->course;
            $totalLessons = $course->lessons->count();
            
            if ($totalLessons === 0) {
                continue;
            }
            
            // Compter les leçons complétées
            $completedLessons = DB::table('lesson_progress')
                ->where('learner_id', $learner->id)
                ->where('course_id', $course->id)
                ->where('completed', true)
                ->count();
            
            // Mettre à jour la progression
            $enrollment->updateProgress($completedLessons, $totalLessons);
        }
    }
}