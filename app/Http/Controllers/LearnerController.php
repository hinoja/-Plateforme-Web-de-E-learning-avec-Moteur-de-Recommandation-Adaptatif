<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\CourseLike;
use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class LearnerController extends Controller
{
    /**
     * Affiche le tableau de bord de l'apprenant
     */
    public function dashboard(): View
    {
        $learner = Auth::user()->userable;
        $enrolledCourses = $learner->enrollments()
            ->with('course')
            ->latest()
            ->take(5)
            ->get();

        return view('learner.dashboard', compact('enrolledCourses'));
    }

    /**
     * Affiche les cours auxquels l'apprenant est inscrit
     */
    public function courses(): View|\Illuminate\Http\RedirectResponse
    {
        // Vérifier que l'utilisateur est un apprenant
        if (!Auth::check() || !Auth::user()->userable instanceof \App\Models\Learner) {
            return redirect()->route('login') ->with('error', "Vous devez être connecté en tant qu\'apprenant pour accéder à cette page.");
        }

        $learner = Auth::user()->userable;

        // Récupérer quelques statistiques pour le tableau de bord
        $totalCourses = $learner->enrollments()->count();
        // $completedCourses = $learner->enrollments()->where('status', 'completed')->count();
        $inProgressCourses = $learner->enrollments()->where('status', 'in_progress')->count();

        // Calculer le pourcentage global de progression
        $averageProgress = $learner->enrollments()->avg('progress') ? $learner->enrollments()->avg('progress') : 0;

        return view('back.learner.student_courses', compact(
            'totalCourses',
            // 'completedCourses',
            // 'inProgressCourses',
            // 'averageProgress'
        ));
    }

    /**
     * Affiche les cours favoris de l'apprenant
     */
    public function favorites(): View
    {
        $learner = Auth::user()->userable;
        $favorites = $learner->likedCourses()
            ->with('course')
            ->paginate(12);

        return view('back.learner.favorites', compact('favorites'));
    }

    /**
     * Affiche les certificats de l'apprenant
     */
    public function certificates(): View
    {
        $learner = Auth::user()->userable;
        $completedCourses = $learner->enrollments()
            ->where('completed_at', '!=', null)
            ->with('course')
            ->paginate(12);

        return view('learner.certificates', compact('completedCourses'));
    }

    public function toggleFavorite(Course $course)
    {
        $learner = Auth::user()->userable;

        if ($learner->favorites()->where('course_id', $course->id)->exists()) {
            $learner->favorites()->detach($course->id);
            $message = 'Cours retiré des favoris';
            $isFavorite = false;
        } else {
            $learner->favorites()->attach($course->id);
            $message = 'Cours ajouté aux favoris';
            $isFavorite = true;
        }

        // Mettre à jour le nombre de likes
        $likesCount = $course->likes()->count();

        return response()->json([
            'success' => true,
            'message' => $message,
            'likes_count' => $likesCount,
            'is_favorite' => $isFavorite
        ]);
    }
}




