<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\CourseLike;
use App\Models\Certificate;
use Illuminate\Support\Facades\Auth;

class LearnerController extends Controller
{
    /**
     * Affiche le tableau de bord de l'apprenant     */
    public function dashboard()
    {
        $learner = Auth::user()->userable;
        // Statistiques de base        $totalEnrollments = Enrollment::where('learner_id', $learner->id)->count();
        $completedCourses = Enrollment::where('learner_id', $learner->id)->where('status', 'completed')
            ->count();
        $inProgressCourses = Enrollment::where('learner_id', $learner->id)
            ->where('status', 'in_progress')->count();
        // Cours en cours
        $currentCourses = Enrollment::where('learner_id', $learner->id)->where('status', 'in_progress')
            ->with(['course', 'course.instructor', 'course.instructor.user'])->orderBy('updated_at', 'desc')
            ->take(3)->get();
        // Cours récemment terminés
        $recentlyCompleted = Enrollment::where('learner_id', $learner->id)->where('status', 'completed')
            ->with(['course', 'course.instructor', 'course.instructor.user'])->orderBy('completed_at', 'desc')
            ->take(3)->get();
        return view('learner.dashboard', compact(
            'totalEnrollments',
            'completedCourses',
            'inProgressCourses',
            'currentCourses',
            'recentlyCompleted'
        ));
    }
    /**     * Affiche les cours auxquels l'apprenant est inscrit
     */    public function enrolledCourses()
    {
        return view('learner.courses');
    }
    /**     * Affiche les cours favoris de l'apprenant
     */    public function favoriteCourses()
    {
        $learner = Auth::user()->userable;
        $favorites = CourseLike::where('learner_id', $learner->id)
            ->with(['course', 'course.instructor', 'course.instructor.user'])->paginate(12);
        return view('learner.favorites', compact('favorites'));
    }
    
}
