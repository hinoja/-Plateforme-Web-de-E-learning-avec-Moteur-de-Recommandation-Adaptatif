<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class CoursesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('front.courses.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Vérifier que l'utilisateur est un instructeur
        if (!Auth::check() || Auth::user()->userable_type !== 'App\Models\Instructor') {
            return redirect()->route('courses.index')
                ->with('error', 'Vous devez être un instructeur pour créer un cours.');
        }

        return view('front.courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        try {
            return view('front.courses.show', compact('course'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Unable to display the course. Please try again.');
        }
    }

    /**
     * Display the course content for learning.
     */
    public function learn(Course $course)
    {
        try {
            // Vérifier si l'utilisateur est inscrit au cours
            if (!Auth::check() || !Auth::user()->userable->isEnrolled($course)) {
                return redirect()->route('courses.show', $course->slug)
                    ->with('error', 'Vous devez être inscrit à ce cours pour y accéder.');
            }

            return view('front.courses.learn', compact('course'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement du cours.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        // Vérifier que l'utilisateur est l'instructeur du cours
        if (
            !Auth::check() || Auth::user()->userable_type !== 'App\Models\Instructor' ||
            Auth::user()->userable->id !== $course->instructor_id
        ) {
            return redirect()->route('courses.show', $course->slug)
                ->with('error', 'Vous n\'êtes pas autorisé à modifier ce cours.');
        }

        return view('front.courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        // Vérifier que l'utilisateur est l'instructeur du cours
        if (
            !Auth::check() || Auth::user()->userable_type !== 'App\Models\Instructor' ||
            Auth::user()->userable->id !== $course->instructor_id
        ) {
            return redirect()->route('courses.show', $course->slug)
                ->with('error', 'Vous n\'êtes pas autorisé à modifier ce cours.');
        }

        // Validation et mise à jour à implémenter
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        // Vérifier que l'utilisateur est l'instructeur du cours
        if (
            !Auth::check() || Auth::user()->userable_type !== 'App\Models\Instructor' ||
            Auth::user()->userable->id !== $course->instructor_id
        ) {
            return redirect()->route('courses.show', $course->slug)
                ->with('error', 'Vous n\'êtes pas autorisé à supprimer ce cours.');
        }

        try {
            $course->delete();
            return redirect()->route('instructor.courses')
                ->with('success', 'Le cours a été supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Une erreur est survenue lors de la suppression du cours.');
        }
    }

    /**
     * Publish the specified course.
     */
    public function publish(Course $course)
    {
        // Vérifier que l'utilisateur est l'instructeur du cours
        if (
            !Auth::check() || Auth::user()->userable_type !== 'App\Models\Instructor' ||
            Auth::user()->userable->id !== $course->instructor_id
        ) {
            return redirect()->route('courses.show', $course->slug)
                ->with('error', 'Vous n\'êtes pas autorisé à publier ce cours.');
        }

        try {
            $course->update(['published_at' => now()]);
            return redirect()->back()->with('success', 'Le cours a été publié avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la publication du cours.');
        }
    }

    /**
     * Unpublish the specified course.
     */
    public function unpublish(Course $course)
    {
        // Vérifier que l'utilisateur est l'instructeur du cours
        if (
            !Auth::check() || Auth::user()->userable_type !== 'App\Models\Instructor' ||
            Auth::user()->userable->id !== $course->instructor_id
        ) {
            return redirect()->route('courses.show', $course->slug)
                ->with('error', 'Vous n\'êtes pas autorisé à dépublier ce cours.');
        }

        try {
            $course->update(['published_at' => null]);
            return redirect()->back()->with('success', 'Le cours a été dépublié avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la dépublication du cours.');
        }
    }
}


