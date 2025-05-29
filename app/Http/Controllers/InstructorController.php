<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Auth;

class InstructorController extends Controller
{
    public function createCourse()
    {
        return view('instructor.courses.create');
    }

    public function editCourse(Course $course)
    {
        // Vérifier que le cours appartient à l'instructeur
        if ($course->instructor_id !== Auth::user()->userable->id) {
            return redirect()->route('instructor.courses')->with('error', 'Vous n\'êtes pas autorisé à modifier ce cours.');
        }

        return view('instructor.courses.edit', compact('course'));
    }

    public function publishCourse(Course $course)
    {
        // Vérifier que le cours appartient à l'instructeur
        if ($course->instructor_id !== Auth::user()->userable->id) {
            return redirect()->route('instructor.courses')->with('error', 'Vous n\'êtes pas autorisé à publier ce cours.');
        }

        $course->update([
            'status' => 'pending'
        ]);

        return redirect()->route('instructor.courses')->with('success', 'Votre cours a été soumis pour publication.');
    }

    /**
     * Dépublie un cours
     */
    public function unpublishCourse(Course $course)
    {
        // Vérifier que le cours appartient à l'instructeur
        if ($course->instructor_id !== Auth::user()->userable->id) {
            return redirect()->route('instructor.courses')->with('error', 'Vous n\'êtes pas autorisé à dépublier ce cours.');
        }

        $course->unpublish();

        return redirect()->route('instructor.courses')->with('success', 'Votre cours a été dépublié avec succès.');
    }

    /**
     * Supprime un cours
     */
    public function destroyCourse(Course $course)
    {
        // Vérifier que le cours appartient à l'instructeur
        if ($course->instructor_id !== Auth::user()->userable->id) {
            return redirect()->route('instructor.courses')->with('error', 'Vous n\'êtes pas autorisé à supprimer ce cours.');
        }

        $course->delete();

        return redirect()->route('instructor.courses')->with('success', 'Votre cours a été supprimé avec succès.');
    }

    public function courseLessons(Course $course)
    {
        // Vérifier que le cours appartient à l'instructeur
        if ($course->instructor_id !== Auth::user()->userable->id) {
            return redirect()->route('instructor.courses')->with('error', 'Vous n\'êtes pas autorisé à gérer les leçons de ce cours.');
        }

        $lessons = $course->lessons()->orderBy('order')->get();

        return view('instructor.courses.lessons', compact('course', 'lessons'));
    }

    public function createLesson(Course $course)
    {
        // Vérifier que le cours appartient à l'instructeur
        if ($course->instructor_id !== Auth::user()->userable->id) {
            return redirect()->route('instructor.courses')->with('error', 'Vous n\'êtes pas autorisé à ajouter des leçons à ce cours.');
        }

        return view('instructor.courses.lessons.create', compact('course'));
    }

    public function editLesson(Lesson $lesson)
    {
        // Vérifier que la leçon appartient à un cours de l'instructeur
        if ($lesson->course->instructor_id !== Auth::user()->userable->id) {
            return redirect()->route('instructor.courses')->with('error', 'Vous n\'êtes pas autorisé à modifier cette leçon.');
        }

        return view('instructor.courses.lessons.edit', compact('lesson'));
    }

    public function courseStudents(Course $course)
    {

        // Vérifier que le cours appartient à l'instructeur
        if ($course->instructor_id !== Auth::user()->userable->id) {
            return redirect()->route('instructor.courses')->with('error', 'Vous n\'êtes pas autorisé à voir les étudiants de ce cours.');
        }

        $enrollments = $course->enrollments()->with('learner.user')->paginate(10);

        return view('back.instructor.mycourses', compact('course', 'enrollments'));
    }

    public function courseStats(Course $course)
    {
        // Vérifier que le cours appartient à l'instructeur
        if ($course->instructor_id !== Auth::user()->userable->id) {
            return redirect()->route('instructor.courses')->with('error', 'Vous n\'êtes pas autorisé à voir les statistiques de ce cours.');
        }

        // Statistiques de base
        $totalEnrollments = $course->enrollments()->count();
        $completedEnrollments = $course->enrollments()->where('status', 'completed')->count();
        $averageRating = $course->ratings()->avg('rating') ? $course->ratings()->avg('rating') : 0;
        $totalRevenue = $course->enrollments()->where('payment_status', 'paid')->sum('amount');

        // Statistiques par mois (6 derniers mois)
        $monthlyEnrollments = $course->enrollments()
            ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count')
            ->whereRaw('created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('instructor.courses.stats', compact(
            'course',
            'totalEnrollments',
            'completedEnrollments',
            'averageRating',
            'totalRevenue',
            'monthlyEnrollments'
        ));
    }

    public function dashboard()
    {
        $instructor = Auth::user()->userable;
        $totalCourses = Course::where('instructor_id', $instructor->id)->count();
        $totalStudents = Enrollment::whereHas('course', function ($query) use ($instructor) {
            $query->where('instructor_id', $instructor->id);
        })->count();
        $totalRevenue = Enrollment::whereHas('course', function ($query) use ($instructor) {
            $query->where('instructor_id', $instructor->id);
        })->where('payment_status', 'paid')->sum('amount');

        return view('instructor.dashboard', compact('totalCourses', 'totalStudents', 'totalRevenue'));
    }

    public function courses()
    {

        $instructor = Auth::user()->userable;
        $courses = Course::where('instructor_id', $instructor->id)
            ->withCount(['enrollments'])
            ->with(['category'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('back.instructor.mycourses', compact('courses'));
    }

    public function students()
    {
        $instructor = Auth::user()->userable;
        $students = Enrollment::whereHas('course', function ($query) use ($instructor) {
            $query->where('instructor_id', $instructor->id);
        })
            ->with(['learner.user', 'course'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('back.instructor.studentslist', compact('students'));
    }

    public function earnings()
    {
        $instructor = Auth::user()->userable;
        $earnings = Enrollment::whereHas('course', function ($query) use ($instructor) {
            $query->where('instructor_id', $instructor->id);
        })
            ->where('payment_status', 'paid')
            ->with(['course', 'learner.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalEarnings = Enrollment::whereHas('course', function ($query) use ($instructor) {
            $query->where('instructor_id', $instructor->id);
        })->where('payment_status', 'paid')->sum('amount');

        return view('back.instructor.earnings', compact('earnings', 'totalEarnings'));
    }
}


