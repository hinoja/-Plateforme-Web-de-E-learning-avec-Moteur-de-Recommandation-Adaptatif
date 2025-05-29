<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Learner;
use App\Models\Enrollment;
use App\Models\CourseLike;
use App\Models\Rating;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class RecommendationService
{
    /**
     * Obtenir des recommandations pour un apprenant spécifique
     */
    public function getRecommendationsForLearner(Learner $learner, $limit = 6): Collection
    {
        try {
            // Vérifier si les recommandations sont en cache
            $cacheKey = 'learner_recommendations_' . $learner->id;

            if (Cache::has($cacheKey)) {
                $cachedRecommendations = Cache::get($cacheKey);
                // Si le cache contient des recommandations, les retourner
                if ($cachedRecommendations->isNotEmpty()) {
                    return $cachedRecommendations->take($limit);
                }
                // Sinon, supprimer le cache vide
                Cache::forget($cacheKey);
            }

            // Si pas en cache, générer les recommandations
            $enrolledCourseIds = $learner->enrollments()->pluck('course_id')->toArray();

            $contentBasedRecommendations = $this->getContentBasedRecommendations($learner, $enrolledCourseIds, $limit * 2);
            $collaborativeRecommendations = $this->getCollaborativeRecommendations($learner, $enrolledCourseIds, $limit * 2);
            $popularRecommendations = $this->getPopularCourses($enrolledCourseIds, $limit * 2);

            // Fusion des recommandations avec pondération
            $recommendations = $this->mergeRecommendations([
                'content' => ['courses' => $contentBasedRecommendations, 'weight' => 0.4],
                'collaborative' => ['courses' => $collaborativeRecommendations, 'weight' => 0.3],
                'popular' => ['courses' => $popularRecommendations, 'weight' => 0.3]
            ], $limit * 3);

            // Mise en cache
            if ($recommendations->isNotEmpty()) {
                Cache::put($cacheKey, $recommendations, now()->addHours(24));
            }

            // Si aucune recommandation n'est trouvée, utiliser les cours populaires
            if ($recommendations->isEmpty()) {
                Log::info("Aucune recommandation personnalisée pour l'apprenant {$learner->id}, utilisation des cours populaires");
                $recommendations = $this->getPopularCourses([], $limit);
            }

            return $recommendations->take($limit);
        } catch (\Exception $e) {
            Log::error("Erreur lors de la génération des recommandations pour l'apprenant {$learner->id}: " . $e->getMessage());
            // En cas d'erreur, retourner une collection vide
            return collect([]);
        }
    }

    /**
     * Recommandations basées sur le contenu (catégories, tags, niveau de difficulté)
     */
    private function getContentBasedRecommendations(Learner $learner, array $excludeCourseIds, int $limit): Collection
    {
        // Récupérer les catégories et tags des cours que l'apprenant a aimés ou bien notés
        $likedCourseIds = $learner->likedCourses()->pluck('course_id')->toArray();
        $highRatedCourseIds = Rating::where('learner_id', $learner->id)
            ->where('rating', '>=', 4)
            ->pluck('course_id')
            ->toArray();

        $interestingCourseIds = array_unique(array_merge($likedCourseIds, $highRatedCourseIds));

        // Récupérer les catégories et tags d'intérêt
        $categoryIds = Course::whereIn('id', $interestingCourseIds)->pluck('category_id')->toArray();
        $tagIds = DB::table('course_tag')
            ->whereIn('course_id', $interestingCourseIds)
            ->pluck('tag_id')
            ->toArray();

        // Récupérer les niveaux de difficulté préférés
        $difficultyLevels = Course::whereIn('id', $interestingCourseIds)
            ->pluck('difficulty_level')
            ->toArray();

        // Trouver des cours similaires
        $recommendedCourses = Course::whereNotNull('published_at')
            ->whereNotIn('id', $excludeCourseIds)
            ->where(function ($query) use ($categoryIds, $tagIds, $difficultyLevels) {
                $query->whereIn('category_id', $categoryIds)
                    ->orWhereIn('difficulty_level', $difficultyLevels)
                    ->orWhereHas('tags', function ($q) use ($tagIds) {
                        $q->whereIn('tags.id', $tagIds);
                    });
            })
            ->withCount(['enrollments', 'likes', 'ratings'])
            ->with(['category', 'tags', 'instructor.user'])
            ->orderBy('rating', 'desc')
            ->take($limit)
            ->get();

        return $recommendedCourses;
    }

    /**
     * Recommandations collaboratives (basées sur ce que des apprenants similaires ont aimé)
     */
    private function getCollaborativeRecommendations(Learner $learner, array $excludeCourseIds, int $limit): Collection
    {
        // Trouver des apprenants similaires (qui ont aimé ou suivi des cours similaires)
        $learnerEnrollments = $learner->enrollments()->pluck('course_id')->toArray();
        $learnerLikes = $learner->likedCourses()->pluck('course_id')->toArray();

        $interestingCourseIds = array_unique(array_merge($learnerEnrollments, $learnerLikes));

        // Trouver des apprenants qui ont aimé ou suivi des cours similaires
        $similarLearnerIds = Enrollment::whereIn('course_id', $interestingCourseIds)
            ->where('learner_id', '!=', $learner->id)
            ->pluck('learner_id')
            ->toArray();

        $similarLearnerIds = array_merge(
            $similarLearnerIds,
            CourseLike::whereIn('course_id', $interestingCourseIds)
                ->where('learner_id', '!=', $learner->id)
                ->pluck('learner_id')
                ->toArray()
        );

        $similarLearnerIds = array_unique($similarLearnerIds);

        // Trouver les cours que ces apprenants similaires ont aimés ou suivis
        $recommendedCourseIds = Enrollment::whereIn('learner_id', $similarLearnerIds)
            ->whereNotIn('course_id', $excludeCourseIds)
            ->groupBy('course_id')
            ->select('course_id', DB::raw('COUNT(*) as count'))
            ->orderBy('count', 'desc')
            ->pluck('course_id')
            ->toArray();

        $likedCourseIds = CourseLike::whereIn('learner_id', $similarLearnerIds)
            ->whereNotIn('course_id', $excludeCourseIds)
            ->groupBy('course_id')
            ->select('course_id', DB::raw('COUNT(*) as count'))
            ->orderBy('count', 'desc')
            ->pluck('course_id')
            ->toArray();

        $recommendedCourseIds = array_unique(array_merge($recommendedCourseIds, $likedCourseIds));

        // Récupérer les cours recommandés
        $recommendedCourses = Course::whereIn('id', $recommendedCourseIds)
            ->whereNotNull('published_at')
            ->withCount(['enrollments', 'likes', 'ratings'])
            ->with(['category', 'tags', 'instructor.user'])
            ->take($limit)
            ->get();

        return $recommendedCourses;
    }

    /**
     * Recommandations basées sur la popularité
     */
    public function getPopularCourses(array $excludeCourseIds = [], int $limit = 10): Collection
    {
        $query = Course::whereNotNull('published_at')
            ->when(!empty($excludeCourseIds), function ($query) use ($excludeCourseIds) {
                return $query->whereNotIn('id', $excludeCourseIds);
            })
            ->withCount(['enrollments', 'likes', 'ratings'])
            ->with(['category', 'tags', 'instructor.user']);

        // Utiliser orderBy au lieu de orderByRaw pour éviter les problèmes avec NULL
        $courses = $query->orderBy('enrollments_count', 'desc')
            ->orderBy('likes_count', 'desc')
            ->orderBy('rating', 'desc')
            ->take($limit)
            ->get();

        return $courses;
    }

    /**
     * Fusionner et pondérer les différentes recommandations
     */
    private function mergeRecommendations(array $recommendations, int $limit): Collection
    {
        $mergedRecommendations = collect();
        $courseScores = [];

        // Calculer un score pour chaque cours en fonction de son poids dans chaque méthode
        foreach ($recommendations as $type => $data) {
            $courses = $data['courses'];
            $weight = $data['weight'];

            foreach ($courses as $index => $course) {
                $score = $weight * (1 - ($index / max(count($courses), 1)));

                if (!isset($courseScores[$course->id])) {
                    $courseScores[$course->id] = [
                        'course' => $course,
                        'score' => 0
                    ];
                }

                $courseScores[$course->id]['score'] += $score;
            }
        }

        // Trier par score et prendre les meilleurs
        usort($courseScores, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Convertir en collection
        foreach (array_slice($courseScores, 0, $limit) as $item) {
            $mergedRecommendations->push($item['course']);
        }

        return $mergedRecommendations;
    }

    /**
     * Recommandations pour la page d'accueil (pour les utilisateurs non connectés)
     */
    public function getHomePageRecommendations($limit = 8): array
    {
        return [
            'popular' => $this->getPopularCourses([], $limit),
            'newest' => Course::whereNotNull('published_at')
                ->withCount(['enrollments', 'likes', 'ratings'])
                ->with(['category', 'tags', 'instructor.user'])
                ->orderBy('created_at', 'desc')
                ->take($limit)
                ->get(),
            'topRated' => Course::whereNotNull('published_at')
                ->withCount(['enrollments', 'likes', 'ratings'])
                ->with(['category', 'tags', 'instructor.user'])
                ->orderBy('rating', 'desc')
                ->take($limit)
                ->get(),
        ];
    }

    /**
     * Recommandations "Vous pourriez aussi aimer" pour la page de détail d'un cours
     */
    public function getSimilarCourses(Course $course, $limit = 4): Collection
    {
        // Trouver des cours similaires basés sur la catégorie et les tags
        $similarCourses = Course::whereNotNull('published_at')
            ->where('id', '!=', $course->id)
            ->where(function ($query) use ($course) {
                $query->where('category_id', $course->category_id)
                    ->orWhere('difficulty_level', $course->difficulty_level)
                    ->orWhereHas('tags', function ($q) use ($course) {
                        $tagIds = $course->tags->pluck('id')->toArray();
                        $q->whereIn('tags.id', $tagIds);
                    });
            })
            ->withCount(['enrollments', 'likes', 'ratings'])
            ->with(['category', 'tags', 'instructor.user'])
            ->orderBy('rating', 'desc')
            ->take($limit)
            ->get();

        return $similarCourses;
    }

}







