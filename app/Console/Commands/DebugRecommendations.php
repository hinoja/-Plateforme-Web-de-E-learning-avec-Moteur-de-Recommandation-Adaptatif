<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Learner;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\CourseLike;
use App\Models\Rating;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DebugRecommendations extends Command
{
    protected $signature = 'recommendations:debug {--learner_id=} {--verbose}';
    protected $description = 'Debug the recommendation system';

    protected $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        parent::__construct();
        $this->recommendationService = $recommendationService;
    }

    public function handle()
    {
        $this->info('Débogage du système de recommandation');
        $verbose = $this->option('verbose');

        // 1. Vérifier les cours
        $this->checkCourses($verbose);

        // 2. Vérifier les apprenants
        $this->checkLearners($verbose);

        // 3. Vérifier les inscriptions
        $this->checkEnrollments($verbose);

        // 4. Vérifier les likes
        $this->checkLikes($verbose);

        // 5. Vérifier les évaluations
        $this->checkRatings($verbose);

        // 6. Tester le service de recommandation
        $this->testRecommendationService($verbose);

        return Command::SUCCESS;
    }

    protected function checkCourses($verbose)
    {
        $this->info("\n[Vérification des cours]");

        $totalCourses = Course::count();
        $publishedCourses = Course::whereNotNull('published_at')->count();

        $this->table(
            ['Métrique', 'Valeur'],
            [
                ['Total des cours', $totalCourses],
                ['Cours publiés', $publishedCourses],
            ]
        );

        if ($publishedCourses === 0) {
            $this->error("Aucun cours publié trouvé. C'est probablement la cause de l'échec des recommandations.");

            if ($totalCourses > 0 && $this->confirm('Voulez-vous publier tous les cours existants?')) {
                Course::whereNull('published_at')->update(['published_at' => now()]);
                $this->info("Tous les cours ont été publiés.");
            }
        }

        if ($verbose && $totalCourses > 0) {
            $this->info("\nDétails des cours:");
            $courses = Course::select('id', 'title', 'published_at')->get();
            $this->table(
                ['ID', 'Titre', 'Date de publication'],
                $courses->map(function ($course) {
                    return [
                        $course->id,
                        $course->title,
                        $course->published_at ? $course->published_at->format('Y-m-d H:i:s') : 'Non publié'
                    ];
                })->toArray()
            );
        }
    }

    protected function checkLearners($verbose)
    {
        $this->info("\n[Vérification des apprenants]");

        $totalLearners = Learner::count();
        $learnersWithUser = Learner::whereHas('user')->count();

        $this->table(
            ['Métrique', 'Valeur'],
            [
                ['Total des apprenants', $totalLearners],
                ['Apprenants avec utilisateur', $learnersWithUser],
            ]
        );

        if ($learnersWithUser === 0) {
            $this->error("Aucun apprenant avec un utilisateur associé. C'est probablement la cause de l'échec des recommandations.");
        }

        if ($verbose && $totalLearners > 0) {
            $this->info("\nDétails des apprenants:");
            $learners = Learner::with('user')->get();
            $this->table(
                ['ID', 'Utilisateur ID', 'Email'],
                $learners->map(function ($learner) {
                    return [
                        $learner->id,
                        $learner->user ? $learner->user->id : 'Aucun',
                        $learner->user ? $learner->user->email : 'Aucun'
                    ];
                })->toArray()
            );
        }
    }

    protected function checkEnrollments($verbose)
    {
        $this->info("\n[Vérification des inscriptions]");

        $totalEnrollments = Enrollment::count();

        $this->table(
            ['Métrique', 'Valeur'],
            [
                ['Total des inscriptions', $totalEnrollments],
            ]
        );

        if ($totalEnrollments === 0) {
            $this->warn("Aucune inscription trouvée. Cela peut affecter la qualité des recommandations.");
        }

        if ($verbose && $totalEnrollments > 0) {
            $this->info("\nDétails des inscriptions:");
            $enrollments = Enrollment::with(['learner', 'course'])->take(10)->get();
            $this->table(
                ['ID', 'Apprenant ID', 'Cours ID', 'Statut'],
                $enrollments->map(function ($enrollment) {
                    return [
                        $enrollment->id,
                        $enrollment->learner_id,
                        $enrollment->course_id,
                        $enrollment->status
                    ];
                })->toArray()
            );
        }
    }

    protected function checkLikes($verbose)
    {
        $this->info("\n[Vérification des likes]");

        $totalLikes = CourseLike::count();

        $this->table(
            ['Métrique', 'Valeur'],
            [
                ['Total des likes', $totalLikes],
            ]
        );

        if ($totalLikes === 0) {
            $this->warn("Aucun like trouvé. Cela peut affecter la qualité des recommandations.");
        }

        if ($verbose && $totalLikes > 0) {
            $this->info("\nDétails des likes:");
            $likes = CourseLike::with(['learner', 'course'])->take(10)->get();
            $this->table(
                ['ID', 'Apprenant ID', 'Cours ID'],
                $likes->map(function ($like) {
                    return [
                        $like->id,
                        $like->learner_id,
                        $like->course_id
                    ];
                })->toArray()
            );
        }
    }

    protected function checkRatings($verbose)
    {
        $this->info("\n[Vérification des évaluations]");

        $totalRatings = Rating::count();

        $this->table(
            ['Métrique', 'Valeur'],
            [
                ['Total des évaluations', $totalRatings],
            ]
        );

        if ($totalRatings === 0) {
            $this->warn("Aucune évaluation trouvée. Cela peut affecter la qualité des recommandations.");
        }

        if ($verbose && $totalRatings > 0) {
            $this->info("\nDétails des évaluations:");
            $ratings = Rating::with(['learner', 'course'])->take(10)->get();
            $this->table(
                ['ID', 'Apprenant ID', 'Cours ID', 'Note'],
                $ratings->map(function ($rating) {
                    return [
                        $rating->id,
                        $rating->learner_id,
                        $rating->course_id,
                        $rating->rating
                    ];
                })->toArray()
            );
        }
    }

    protected function testRecommendationService($verbose)
    {
        $this->info("\n[Test du service de recommandation]");

        // Vérifier si un ID d'apprenant spécifique a été fourni
        $learnerId = $this->option('learner_id');

        if ($learnerId) {
            $learner = Learner::find($learnerId);
            if (!$learner) {
                $this->error("Apprenant avec ID $learnerId non trouvé.");
                return;
            }

            $this->info("Test des recommandations pour l'apprenant #$learnerId");
            $this->testRecommendationsForLearner($learner, $verbose);
        } else {
            // Tester avec un apprenant aléatoire
            $learner = Learner::whereHas('user')->first();

            if (!$learner) {
                $this->error("Aucun apprenant avec utilisateur trouvé pour tester les recommandations.");
                return;
            }

            $this->info("Test des recommandations pour l'apprenant #" . $learner->id);
            $this->testRecommendationsForLearner($learner, $verbose);
        }
    }

    protected function testRecommendationsForLearner($learner, $verbose)
    {
        try {
            $this->info("Génération des recommandations...");

            // Tester les recommandations basées sur le contenu
            $this->info("1. Test des recommandations basées sur le contenu");
            $enrolledCourseIds = $learner->enrollments()->pluck('course_id')->toArray();
            $contentRecommendations = $this->recommendationService->getContentBasedRecommendations($learner, $enrolledCourseIds, 5);

            $this->info("Recommandations basées sur le contenu: " . $contentRecommendations->count());

            // Tester les recommandations collaboratives
            $this->info("2. Test des recommandations collaboratives");
            $collaborativeRecommendations = $this->recommendationService->getCollaborativeRecommendations($learner, $enrolledCourseIds, 5);

            $this->info("Recommandations collaboratives: " . $collaborativeRecommendations->count());

            // Tester les recommandations populaires
            $this->info("3. Test des recommandations populaires");
            $popularRecommendations = $this->recommendationService->getPopularCourses($enrolledCourseIds, 5);

            $this->info("Recommandations populaires: " . $popularRecommendations->count());

            // Tester les recommandations finales
            $this->info("4. Test des recommandations finales");
            $finalRecommendations = $this->recommendationService->getRecommendationsForLearner($learner, 5);

            $this->info("Recommandations finales: " . $finalRecommendations->count());

            if ($verbose && $finalRecommendations->count() > 0) {
                $this->info("\nDétails des recommandations finales:");
                $this->table(
                    ['ID', 'Titre', 'Catégorie', 'Difficulté'],
                    $finalRecommendations->map(function ($course) {
                        return [
                            $course->id,
                            $course->title,
                            $course->category ? $course->category->name : 'N/A',
                            $course->difficulty_level
                        ];
                    })->toArray()
                );
            }

            if ($finalRecommendations->count() === 0) {
                $this->error("Aucune recommandation générée. Vérifiez les logs pour plus de détails.");
            } else {
                $this->info("Recommandations générées avec succès!");
            }
        } catch (\Exception $e) {
            $this->error("Erreur lors du test des recommandations: " . $e->getMessage());
            if ($verbose) {
                $this->error($e->getTraceAsString());
            }
        }
    }
}


