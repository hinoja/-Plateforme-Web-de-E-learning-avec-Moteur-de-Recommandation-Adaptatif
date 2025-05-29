<?php

namespace App\Http\Controllers;

use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use Illuminate\Support\Facades\Log;

class RecommendationController extends Controller
{
    protected $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * Affiche la page d'index des recommandations
     */
    public function index()
    {
        if (!Auth::check() || !Auth::user()->userable instanceof \App\Models\Learner) {
            return redirect()->route('courses.index')
                ->with('error', 'Vous devez être connecté en tant qu\'apprenant pour voir vos recommandations.');
        }

        $learner = Auth::user()->userable;

        // Vérifier si l'apprenant existe et a un ID valide
        Log::info('Apprenant connecté: ID=' . $learner->id . ', User ID=' . $learner->user->id);

        // Vérifier les inscriptions de l'apprenant
        $enrollments = $learner->enrollments()->get();
        Log::info('Nombre d\'inscriptions: ' . $enrollments->count());

        // Vérifier les likes de l'apprenant
        $likes = $learner->likedCourses()->get();
        Log::info('Nombre de likes: ' . $likes->count());

        // Vérifier les évaluations de l'apprenant
        $ratings = $learner->ratings()->get();
        Log::info('Nombre d\'évaluations: ' . $ratings->count());

        // Vérifier s'il y a des cours publiés dans la base de données
        $publishedCoursesCount = \App\Models\Course::whereNotNull('published_at')
            ->count();
        Log::info('Nombre total de cours publiés: ' . $publishedCoursesCount);

        // Générer directement les recommandations sans passer par le cache
        try {
            // Récupérer les cours populaires directement pour voir s'ils existent
            $popularCourses = \App\Models\Course::whereNotNull('published_at')
                ->withCount(['enrollments', 'likes', 'ratings'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // Si aucun cours populaire n'est trouvé, retourner une erreur
            if ($popularCourses->isEmpty()) {
                Log::warning('Aucun cours populaire trouvé');
                throw new \Exception('Aucun cours publié n\'est disponible pour les recommandations.');
            }

            // Récupérer les recommandations pour la page d'accueil
            $homePageRecommendations = $this->recommendationService->getHomePageRecommendations(12);

            return view('front.recommendations.index', [
                'initialRecommendations' => $homePageRecommendations['popular'],
                'newestCourses' => $homePageRecommendations['newest'],
                'topRatedCourses' => $homePageRecommendations['topRated']
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération des recommandations: ' . $e->getMessage());
            Log::error($e->getTraceAsString());

            // En cas d'erreur, récupérer directement les cours populaires
            $fallbackCourses = \App\Models\Course::whereNotNull('published_at')
                ->orderBy('created_at', 'desc')
                ->take(12)
                ->get();

            return view('front.recommendations.index', [
                'initialRecommendations' => $fallbackCourses,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * API pour obtenir des recommandations (pour AJAX)
     */
    public function getRecommendations(Request $request)
    {
        if (!Auth::check() || !Auth::user()->userable instanceof \App\Models\Learner) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $learner = Auth::user()->userable;
        $limit = $request->input('limit', 6);

        // Générer directement les recommandations sans passer par le cache
        $recommendations = $this->generateFreshRecommendations($learner, $limit);

        return response()->json([
            'success' => true,
            'recommendations' => $recommendations
        ]);
    }

    /**
     * Génère des recommandations fraîches sans utiliser le cache
     */
    private function generateFreshRecommendations($learner, $limit)
    {
        Log::info('Génération de recommandations fraîches pour l\'apprenant #' . $learner->id);

        try {
            // Récupérer les IDs des cours auxquels l'apprenant est inscrit
            $enrolledCourseIds = $learner->enrollments()->pluck('course_id')->toArray();
            Log::info('Cours auxquels l\'apprenant est inscrit: ' . implode(', ', $enrolledCourseIds));

            // Forcer la génération de recommandations fraîches en ignorant le cache
            $cacheKey = 'learner_recommendations_' . $learner->id;
            \Illuminate\Support\Facades\Cache::forget($cacheKey);

            // Essayer d'obtenir des recommandations via le service
            $recommendations = $this->recommendationService->getRecommendationsForLearner($learner, $limit);
            Log::info('Recommandations du service: ' . ($recommendations ? $recommendations->count() : 'null'));

            // Si aucune recommandation n'est trouvée, essayer d'obtenir des cours populaires
            if ($recommendations->isEmpty()) {
                Log::warning('Aucune recommandation trouvée, récupération des cours populaires');

                // Essayer d'obtenir des cours populaires via le service
                $homePageRecommendations = $this->recommendationService->getHomePageRecommendations($limit);
                $recommendations = $homePageRecommendations['popular'];
                Log::info('Cours populaires du service: ' . ($recommendations ? $recommendations->count() : 'null'));

                // Si toujours vide, récupérer tous les cours publiés directement
                if ($recommendations->isEmpty()) {
                    Log::warning('Aucun cours populaire trouvé, récupération de tous les cours publiés');

                    // Récupérer directement les cours publiés
                    $recommendations = \App\Models\Course::whereNotNull('published_at')
                        ->withCount(['enrollments', 'likes', 'ratings'])
                        ->with(['category', 'tags', 'instructor.user'])
                        ->orderBy('created_at', 'desc')
                        ->take($limit)
                        ->get();

                    Log::info('Cours publiés récupérés directement: ' . ($recommendations ? $recommendations->count() : 'null'));
                }
            }

            return $recommendations;
        } catch (\Exception $e) {
            Log::error('Erreur lors de la génération des recommandations: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return collect([]);
        }
    }

    /**
     * API pour obtenir des cours similaires (pour AJAX)
     */
    public function getSimilarCourses(Request $request, $courseId)
    {
        $course = \App\Models\Course::findOrFail($courseId);
        $limit = $request->input('limit', 4);
        $similarCourses = $this->recommendationService->getSimilarCourses($course, $limit);

        return response()->json([
            'success' => true,
            'similar_courses' => $similarCourses
        ]);
    }
}







