<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Learner;
use App\Services\RecommendationService;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GenerateRecommendations extends Command
{
    protected $signature = 'recommendations:generate
                            {--user= : ID de l\'apprenant spécifique pour lequel générer des recommandations}
                            {--count=10 : Nombre de recommandations à générer}
                            {--ttl=24 : Durée de vie du cache en heures}
                            {--force : Force la régénération même si le cache existe déjà}
                            {--clear-cache : Vide le cache des recommandations avant de générer}
                            {--dry-run : Simule la génération sans mettre en cache}';

    protected $description = 'Génère des recommandations de cours pour les apprenants';

    protected $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        parent::__construct();
        $this->recommendationService = $recommendationService;
    }

    public function handle()
    {
        try {
            // Paramètres de la commande
            $force = $this->option('force');
            $userId = $this->option('user');
            $count = (int) $this->option('count');
            $ttl = (int) $this->option('ttl');
            $clearCache = $this->option('clear-cache');
            $dryRun = $this->option('dry-run');

            // Validation des paramètres
            if ($count < 1 || $count > 50) {
                $this->error('Le nombre de recommandations doit être entre 1 et 50.');
                return Command::FAILURE;
            }

            if ($ttl < 1) {
                $this->error('Le TTL du cache doit être supérieur à 0 heure.');
                return Command::FAILURE;
            }

            // Nettoyage du cache si demandé
            if ($clearCache && !$dryRun) {
                $this->info('Nettoyage du cache des recommandations...');
                Cache::tags(['recommendations'])->flush();
            }

            // Vérifier qu'il y a des cours publiés
            $publishedCoursesCount = Course::whereNotNull('published_at')->count();
            if ($publishedCoursesCount === 0) {
                $this->error('Aucun cours publié trouvé. Impossible de générer des recommandations.');

                // Proposer de publier tous les cours
                $totalCourses = Course::count();
                if ($totalCourses > 0 && $this->confirm('Voulez-vous publier tous les cours existants?')) {
                    Course::whereNull('published_at')->update(['published_at' => now()]);
                    $this->info("Tous les cours ont été publiés. Vous pouvez relancer la commande.");
                }

                return Command::FAILURE;
            }

            // Récupérer les apprenants
            $query = Learner::with('user');

            // Si un ID d'utilisateur est spécifié, filtrer
            if ($userId) {
                $query->where('id', $userId);
            }

            // S'assurer que l'apprenant a un utilisateur associé
            $query->whereHas('user');

            $learners = $query->get();

            if ($learners->isEmpty()) {
                $this->error('Aucun apprenant trouvé avec les critères spécifiés.');
                return Command::FAILURE;
            }

            $this->info('Début de la génération des recommandations...');

            $startTime = now();
            $processedCount = 0;
            $errorCount = 0;

            $bar = $this->output->createProgressBar($learners->count());
            $bar->start();

            foreach ($learners as $learner) {
                try {
                    // Clé de cache pour cet apprenant
                    $cacheKey = "learner_recommendations_{$learner->id}";

                    // Vérifier si les recommandations sont déjà en cache et si on ne force pas la régénération
                    if (!$force && !$dryRun && Cache::tags(['recommendations'])->has($cacheKey)) {
                        $processedCount++;
                        $bar->advance();
                        continue;
                    }

                    // Générer les recommandations avec gestion des erreurs
                    $recommendations = $this->safelyGetRecommendations($learner, $count);

                    // Stocker en cache si ce n'est pas un dry-run et si des recommandations ont été trouvées
                    if (!$dryRun && !empty($recommendations) && $recommendations->count() > 0) {
                        Cache::tags(['recommendations'])->put(
                            $cacheKey,
                            $recommendations,
                            Carbon::now()->addHours($ttl)
                        );
                        $processedCount++;
                    } elseif ($dryRun) {
                        // En mode dry-run, on compte comme traité
                        $processedCount++;
                    } else {
                        // Aucune recommandation trouvée
                        throw new Exception("Aucune recommandation trouvée pour l'apprenant {$learner->id}");
                    }

                    $bar->advance();

                } catch (Exception $e) {
                    $errorCount++;
                    Log::error("Erreur lors de la génération des recommandations pour l'apprenant {$learner->id}", [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    $bar->advance();
                }
            }

            $bar->finish();
            $this->newLine(2);

            // Affichage du résumé
            $duration = $startTime->diffInSeconds(now());
            $this->info('Génération terminée !');
            $this->table(
                ['Métrique', 'Valeur'],
                [
                    ['Apprenants traités', $processedCount],
                    ['Erreurs rencontrées', $errorCount],
                    ['Durée totale', "{$duration} secondes"],
                    ['Mode', $dryRun ? 'Simulation' : 'Production'],
                ]
            );

            // Afficher un message d'erreur si des erreurs ont été rencontrées
            if ($errorCount > 0) {
                $this->error('Des erreurs ont été rencontrées. Consultez les logs pour plus de détails.');
                $this->info('Exécutez \'php artisan recommendations:debug\' pour diagnostiquer les problèmes.');
                return Command::FAILURE;
            }

            return Command::SUCCESS;

        } catch (Exception $e) {
            $this->error('Une erreur est survenue: ' . $e->getMessage());
            Log::error('Erreur lors de la génération des recommandations', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Command::FAILURE;
        }
    }

    /**
     * Valide que le service de recommandation est correctement configuré
     *
     * @return bool
     */
    protected function validateRecommendationService()
    {
        try {
            // Vérifier que le service existe et a les méthodes nécessaires
            if (!method_exists($this->recommendationService, 'getRecommendationsForLearner')) {
                Log::error("La méthode getRecommendationsForLearner n'existe pas dans le service de recommandation");
                return false;
            }

            // Vérifier qu'il y a des cours disponibles dans la base de données
            $coursesCount = \App\Models\Course::whereNotNull('published_at')
                ->count();
            if ($coursesCount === 0) {
                Log::error("Aucun cours publié n'est disponible pour générer des recommandations");
                $this->warn("Aucun cours publié n'est disponible. Veuillez publier des cours avant de générer des recommandations.");
                return false;
            }

            return true;
        } catch (Exception $e) {
            Log::error("Erreur lors de la validation du service de recommandation", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Valide que l'apprenant a les relations nécessaires pour générer des recommandations
     *
     * @param Learner $learner
     * @return bool
     */
    protected function validateLearner(Learner $learner)
    {
        try {
            // Vérifier que l'apprenant a un utilisateur associé
            if (!$learner->user) {
                Log::error("L'apprenant {$learner->id} n'a pas d'utilisateur associé");
                return false;
            }

            // Vérifier que les relations nécessaires sont chargées
            if (!method_exists($learner, 'enrollments') ||
                !method_exists($learner, 'likedCourses') ||
                !method_exists($learner, 'ratings')) {
                Log::error("L'apprenant {$learner->id} n'a pas toutes les relations nécessaires");
                return false;
            }

            return true;
        } catch (Exception $e) {
            Log::error("Erreur lors de la validation de l'apprenant {$learner->id}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Récupère les recommandations de manière sécurisée avec gestion des erreurs
     *
     * @param Learner $learner
     * @param int $count
     * @return \Illuminate\Database\Eloquent\Collection
     */
    protected function safelyGetRecommendations(Learner $learner, int $count)
    {
        try {
            // Essayer de générer des recommandations personnalisées
            $recommendations = $this->recommendationService->getRecommendationsForLearner($learner, $count);

            // Si aucune recommandation n'est trouvée, utiliser les cours populaires
            if ($recommendations->isEmpty()) {
                Log::info("Aucune recommandation personnalisée pour l'apprenant {$learner->id}, utilisation des cours populaires");

                // Récupérer les cours déjà suivis par l'apprenant
                $enrolledCourseIds = $learner->enrollments()->pluck('course_id')->toArray();

                // Récupérer les cours populaires non suivis
                $recommendations = \App\Models\Course::where('status', 'published')
                    ->whereNotNull('published_at')
                    ->whereNotIn('id', $enrolledCourseIds)
                    ->withCount(['enrollments', 'likes', 'ratings'])
                    ->orderBy('enrollments_count', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->take($count)
                    ->get();

                // Si toujours vide, récupérer simplement les derniers cours publiés
                if ($recommendations->isEmpty()) {
                    Log::info("Aucun cours populaire disponible pour l'apprenant {$learner->id}, utilisation des derniers cours publiés");
                    $recommendations = \App\Models\Course::where('status', 'published')
                        ->whereNotNull('published_at')
                        ->orderBy('created_at', 'desc')
                        ->take($count)
                        ->get();
                }
            }

            return $recommendations;
        } catch (Exception $e) {
            Log::error("Erreur lors de la génération des recommandations pour l'apprenant {$learner->id}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // En cas d'erreur, retourner une collection vide
            return collect([]);
        }
    }
}






