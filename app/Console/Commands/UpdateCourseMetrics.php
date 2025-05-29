<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Course;
use Illuminate\Support\Facades\DB;

class UpdateCourseMetrics extends Command
{
    protected $signature = 'courses:update-metrics';
    protected $description = 'Met à jour les métriques des cours (nombre d\'inscriptions, likes, notes moyennes)';

    public function handle()
    {
        $this->info('Mise à jour des métriques des cours...');

        Course::chunk(100, function ($courses) {
            foreach ($courses as $course) {
                DB::transaction(function () use ($course) {
                    // Mettre à jour le nombre d'inscriptions
                    $enrollmentsCount = $course->enrollments()->count();

                    // Mettre à jour le nombre de likes
                    $likesCount = $course->likes()->count();

                    // Mettre à jour la note moyenne
                    $averageRating = $course->ratings()->avg('rating') ?? 0;

                    // Calculer le score de popularité
                    $popularityScore = ($enrollmentsCount * 0.5) + ($likesCount * 0.3) + ($averageRating * 0.2);

                    // Mettre à jour les métriques
                    $course->update([
                        'enrollments_count' => $enrollmentsCount,
                        'likes_count' => $likesCount,
                        'rating' => $averageRating,
                        'popularity_score' => $popularityScore
                    ]);
                });

                $this->info("Métriques mises à jour pour le cours ID: {$course->id}");
            }
        });

        $this->info('Mise à jour des métriques terminée !');
    }
}
