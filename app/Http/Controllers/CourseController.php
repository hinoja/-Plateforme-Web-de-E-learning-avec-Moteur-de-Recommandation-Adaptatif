<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\Tag;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    protected $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * Affiche la liste des cours
     */
    public function index()
    {
        // Initialiser $quickRecommendations comme un tableau vide par défaut
        $quickRecommendations = collect([]);
        
        // Si l'utilisateur est connecté et est un apprenant, récupérer les recommandations
        if (Auth::check() && Auth::user()->userable_type == 'App\Models\Learner') {
            $learner = Auth::user()->userable;
            $quickRecommendations = $this->recommendationService->getRecommendationsForLearner($learner, 3);
        }
        
        return view('front.courses.index', compact('quickRecommendations'));
    }

    /**
     * Affiche les détails d'un cours
     */
    public function show($slug)
    {
        $course = Course::where('slug', $slug)
            ->whereNotNull('published_at')
            ->with(['instructor.user', 'category', 'tags', 'lessons', 'reviews.learner.user'])
            ->withCount(['enrollments', 'likes', 'ratings'])
            ->withAvg('ratings', 'rating')
            ->firstOrFail();

        // Récupérer des cours similaires
        $similarCourses = $this->recommendationService->getSimilarCourses($course, 4);
        
        // Vérifier si l'utilisateur est inscrit à ce cours
        $isEnrolled = false;
        if (Auth::check() && Auth::user()->userable_type == 'App\Models\Learner') {
            $learner = Auth::user()->userable;
            $isEnrolled = $learner->enrollments()->where('course_id', $course->id)->exists();
        }
        
        return view('front.courses.show', compact('course', 'similarCourses', 'isEnrolled'));
    }

    /**
     * Affiche les cours par catégorie
     */
    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $courses = Course::whereNotNull('published_at')
            ->where('category_id', $category->id)
            ->with(['instructor.user', 'category', 'tags'])
            ->withCount(['enrollments', 'likes', 'ratings'])
            ->withAvg('ratings', 'rating')
            ->paginate(9);
            
        return view('front.courses.by_category', compact('category', 'courses'));
    }

    /**
     * Affiche les cours par tag
     */
    public function byTag($slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();
        
        $courses = Course::whereNotNull('published_at')
            ->whereHas('tags', function($query) use ($tag) {
                $query->where('tags.id', $tag->id);
            })
            ->with(['instructor.user', 'category', 'tags'])
            ->withCount(['enrollments', 'likes', 'ratings'])
            ->withAvg('ratings', 'rating')
            ->paginate(9);
            
        return view('front.courses.by_tag', compact('tag', 'courses'));
    }

    /**
     * Recherche de cours
     */
    public function search(Request $request)
    {
        $search = $request->input('search');
        
        $courses = Course::whereNotNull('published_at')
            ->where(function($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->with(['instructor.user', 'category', 'tags'])
            ->withCount(['enrollments', 'likes', 'ratings'])
            ->withAvg('ratings', 'rating')
            ->paginate(9);
            
        return view('front.courses.search', compact('courses', 'search'));
    }
}