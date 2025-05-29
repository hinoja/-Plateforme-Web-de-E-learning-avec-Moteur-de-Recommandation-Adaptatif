<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Learner;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil
     */
    public function index()
    {
        // Récupérer les cours en vedette
        $featuredCourses = Course::whereNotNull('published_at')
            ->orderBy('popularity_score', 'desc')
            ->take(6)
            ->get();
        
        // Récupérer les cours récents
        $recentCourses = Course::whereNotNull('published_at')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
        
        // Récupérer les catégories populaires
        $popularCategories = Category::withCount(['courses' => function($query) {
                $query->whereNotNull('published_at');
            }])
            ->orderBy('courses_count', 'desc')
            ->take(6)
            ->get();
        
        // Récupérer les formateurs populaires
        $popularInstructors = Instructor::withCount(['courses' => function($query) {
                $query->whereNotNull('published_at');
            }])
            ->orderBy('courses_count', 'desc')
            ->take(4)
            ->get();
        
        // Statistiques générales
        $stats = [
            'total_courses' => Course::count(),
            'total_students' => Learner::count(),
            'total_instructors' => Instructor::count(),
            'total_enrollments' => Enrollment::count(),
            
            // Statistiques par niveau de difficulté
            'beginner_courses_count' => Course::where('difficulty_level', 'beginner')->count(),
            'intermediate_courses_count' => Course::where('difficulty_level', 'intermediate')->count(),
            'advanced_courses_count' => Course::where('difficulty_level', 'advanced')->count(),
            
            // Statistiques par statut
            'published_courses_count' => Course::whereNotNull('published_at')->count(),
            'draft_courses_count' => Course::whereNull('published_at')->where('status', 'draft')->count(),
            'pending_courses_count' => Course::whereNull('published_at')->where('status', 'pending')->count(),
        ];
        
        return view('front.home', compact(
            'featuredCourses', 
            'recentCourses', 
            'popularCategories', 
            'popularInstructors',
            'stats'
        ));
    }
    
    /**
     * Affiche la page À propos
     */
    public function about()
    {
        // Statistiques générales pour la page À propos
        $stats = [
            'total_courses' => Course::count(),
            'total_students' => Learner::count(),
            'total_instructors' => Instructor::count(),
            'beginner_courses_count' => Course::where('difficulty_level', 'beginner')->count(),
            'intermediate_courses_count' => Course::where('difficulty_level', 'intermediate')->count(),
            'advanced_courses_count' => Course::where('difficulty_level', 'advanced')->count(),
        ];
        
        return view('front.about', compact('stats'));
    }
    
    /**
     * Affiche la page de contact
     */
    public function contact()
    {
        return view('front.contact');
    }
    
    /**
     * Traite le formulaire de contact
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        
        // Traitement du formulaire de contact (envoi d'email, etc.)
        // ...
        
        return redirect()->back()->with('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.');
    }
}