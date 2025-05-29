<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Learner;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticController extends Controller
{
    /**
     * Affiche le tableau de bord principal de l'admin
     */
    public function dashboard()
    {
         // Statistiques générales
         $totalCourses = Course::count();
         $publishedCoursesCount = Course::whereNotNull('published_at')->count();
         $draftCoursesCount = Course::whereNull('published_at')->count();
         $pendingCoursesCount = Course::where('status', 'pending')->count();
         $totalStudents = Learner::count();
         $totalInstructors = Instructor::count();
         $totalEnrollments = Enrollment::count();

         // Statistiques par niveau de difficulté
         $beginnerCoursesCount = Course::where('difficulty_level', 'beginner')->count();
         $intermediateCoursesCount = Course::where('difficulty_level', 'intermediate')->count();
         $advancedCoursesCount = Course::where('difficulty_level', 'advanced')->count();

         // Cours les plus populaires
         $topCourses = Course::withCount('enrollments')
             ->with(['instructor.user', 'category'])
             ->withAvg('ratings as average_rating', 'rating')
             ->whereNotNull('published_at')
             ->orderByDesc('enrollments_count')
             ->limit(5)
             ->get();

         // Cours récents
         $recentCourses = Course::with(['instructor.user', 'category'])
             ->latest()
             ->limit(5)
             ->get();

         // Inscriptions mensuelles
         $enrollmentsByMonth = Enrollment::select(
             DB::raw('YEAR(created_at) as year'),
             DB::raw('MONTH(created_at) as month'),
             DB::raw('COUNT(*) as count')
         )
             ->groupBy('year', 'month')
             ->orderBy('year')
             ->orderBy('month')
             ->get();

         $enrollmentMonths = [];
         $monthlyEnrollments = [];

         // Derniers 12 mois
         for ($i = 11; $i >= 0; $i--) {
             $date = Carbon::now()->subMonths($i);
             $yearMonth = $date->format('M Y');
             $enrollmentMonths[] = $yearMonth;

             $found = false;
             foreach ($enrollmentsByMonth as $enrollment) {
                 if ($enrollment->year == $date->year && $enrollment->month == $date->month) {
                     $monthlyEnrollments[] = $enrollment->count;
                     $found = true;
                     break;
                 }
             }

             if (!$found) {
                 $monthlyEnrollments[] = 0;
             }
         }

         return view('back.dashboard', [
             'total_courses' => $totalCourses,
             'published_courses_count' => $publishedCoursesCount,
             'draft_courses_count' => $draftCoursesCount,
             'pending_courses_count' => $pendingCoursesCount,
             'total_students' => $totalStudents,
             'total_instructors' => $totalInstructors,
             'total_enrollments' => $totalEnrollments,
             'beginner_courses_count' => $beginnerCoursesCount,
             'intermediate_courses_count' => $intermediateCoursesCount,
             'advanced_courses_count' => $advancedCoursesCount,
             'top_courses' => $topCourses,
             'recent_courses' => $recentCourses,
             'enrollment_months' => $enrollmentMonths,
             'monthly_enrollments' => $monthlyEnrollments,
         ]);
        // $stats = $this->getStats();
        // return view('back.dashboard', compact('stats'));
    }

    /**
     * Affiche la page des statistiques détaillées
     */
    public function statistics()
    {
        $stats = $this->getStats();
        return view('back.statistics', compact('stats'));
    }

    /**
     * Renvoie les statistiques au format JSON pour les requêtes AJAX
     * Cette méthode est utilisée uniquement pour les appels AJAX
     */
    public function dashboardStats()
    {
        return view('back.dashboard', $this->getStats());
        // return response()->json($this->getStats());
    }

    /**
     * Récupère toutes les statistiques nécessaires
     */
    private function getStats()
    {
        // Statistiques générales
        $totalCourses = Course::count();
        $publishedCoursesCount = Course::whereNotNull('published_at')->count();
        $draftCoursesCount = Course::whereNull('published_at')->count();
        $pendingCoursesCount = Course::where('status', 'pending')->count();
        $totalStudents = Learner::count();
        $totalInstructors = Instructor::count();
        $totalEnrollments = Enrollment::count();

        // Statistiques par niveau de difficulté
        $beginnerCoursesCount = Course::where('difficulty_level', 'beginner')->count();
        $intermediateCoursesCount = Course::where('difficulty_level', 'intermediate')->count();
        $advancedCoursesCount = Course::where('difficulty_level', 'advanced')->count();

        // Cours les plus populaires
        $topCourses = Course::withCount('enrollments')
            ->with(['instructor.user', 'category'])
            ->withAvg('ratings as average_rating', 'rating')
            ->whereNotNull('published_at')
            ->orderByDesc('enrollments_count')
            ->limit(5)
            ->get();

        // Cours récents
        $recentCourses = Course::with(['instructor.user', 'category'])
            ->latest()
            ->limit(5)
            ->get();

        // Inscriptions mensuelles
        $enrollmentsByMonth = Enrollment::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $enrollmentMonths = [];
        $monthlyEnrollments = [];

        // Derniers 12 mois
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $yearMonth = $date->format('M Y');
            $enrollmentMonths[] = $yearMonth;

            $found = false;
            foreach ($enrollmentsByMonth as $enrollment) {
                if ($enrollment->year == $date->year && $enrollment->month == $date->month) {
                    $monthlyEnrollments[] = $enrollment->count;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $monthlyEnrollments[] = 0;
            }
        }

        return [
            'total_courses' => $totalCourses,
            'published_courses_count' => $publishedCoursesCount,
            'draft_courses_count' => $draftCoursesCount,
            'pending_courses_count' => $pendingCoursesCount,
            'total_students' => $totalStudents,
            'total_instructors' => $totalInstructors,
            'total_enrollments' => $totalEnrollments,
            'beginner_courses_count' => $beginnerCoursesCount,
            'intermediate_courses_count' => $intermediateCoursesCount,
            'advanced_courses_count' => $advancedCoursesCount,
            'top_courses' => $topCourses,
            'recent_courses' => $recentCourses,
            'enrollment_months' => $enrollmentMonths,
            'monthly_enrollments' => $monthlyEnrollments,
        ];
    }

    /**
     * Affiche la page des statistiques des utilisateurs
     */
    public function users()
    {
        return view('back.users.index');
    }

    /**
     * Affiche la page des statistiques des cours
     */
    public function courses()
    {
        return view('back.courses.index');
    }
}




