<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CourseRecommendations extends Component
{
    public $recommendations = [];
    public $limit = 6;
    public $loading = true;
    public $initialRecommendations = null;

    public function mount($initialRecommendations = null, $limit = 6)
    {
        $this->initialRecommendations = $initialRecommendations;
        $this->limit = $limit;
        $this->loadRecommendations();
    }

    public function loadRecommendations()
    {
        $this->loading = true;

        try {
            // Vérifier si l'utilisateur est connecté et est un apprenant
            if (Auth::check() && Auth::user()->userable instanceof \App\Models\Learner) {
                $learner = Auth::user()->userable;

                // Vérifier si des recommandations sont en cache
                $cacheKey = 'learner_recommendations_' . $learner->id;
                $cachedRecommendations = Cache::get($cacheKey);

                if ($cachedRecommendations && $cachedRecommendations->isNotEmpty()) {
                    $this->recommendations = $cachedRecommendations->take($this->limit);
                    Log::info('Recommandations récupérées du cache pour l\'apprenant #' . $learner->id);
                } else {
                    // Sinon, générer de nouvelles recommandations
                    $cacheKey = 'learner_recommendations_' . $learner->id;

                    // Vider le cache pour forcer la régénération
                    Cache::forget($cacheKey);

                    $recommendationService = app(RecommendationService::class);
                    $recommendations = $recommendationService->getRecommendationsForLearner($learner, $this->limit);

                    // Log pour débogage
                    Log::info('Recommandations générées pour l\'apprenant #' . $learner->id . ': ' . $recommendations->count());

                    $this->recommendations = $recommendations;

                    // Si nous n'avons toujours pas de recommandations, utiliser les cours populaires
                    if ($recommendations->isEmpty()) {
                        Log::info('Aucune recommandation générée, utilisation des cours populaires');
                        $popularCourses = $recommendationService->getHomePageRecommendations($this->limit)['popular'];

                        // Si toujours vide, récupérer tous les cours publiés
                        if ($popularCourses->isEmpty()) {
                            Log::warning('Aucun cours populaire trouvé, récupération de tous les cours publiés');
                            $this->recommendations = \App\Models\Course::where('status', 'published')
                                ->whereNotNull('published_at')
                                ->withCount(['enrollments', 'likes', 'ratings'])
                                ->with(['category', 'tags', 'instructor.user'])
                                ->orderBy('created_at', 'desc')
                                ->take($this->limit)
                                ->get();
                        } else {
                            $this->recommendations = $popularCourses;
                        }
                    } else {
                        $this->recommendations = $recommendations;
                    }
                }
            } else {
                // Utilisateur non connecté ou non apprenant
                $recommendationService = app(RecommendationService::class);
                $this->recommendations = $recommendationService->getHomePageRecommendations($this->limit)['popular'];
            }
        } catch (\Exception $e) {
            Log::error('Erreur lors du chargement des recommandations: ' . $e->getMessage());
            $this->recommendations = collect([]);
        }

        $this->loading = false;
    }

    public function loadMore()
    {
        $this->limit += 6;
        $this->loadRecommendations();
    }

    public function render()
    {
        return view('livewire.course-recommendations');
    }
}





