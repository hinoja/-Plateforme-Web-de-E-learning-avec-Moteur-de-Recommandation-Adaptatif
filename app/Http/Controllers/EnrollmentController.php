<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    public function enroll(Request $request, Course $course)
    {
        // Vérifier si l'utilisateur est déjà inscrit
        $existingEnrollment = Enrollment::where('course_id', $course->id)
            ->where('learner_id', Auth::user()->userable_id)
            ->first();

            if ($existingEnrollment) {
            $message = 'Vous êtes déjà inscrit à ce cours';
            // return response()->json([
            // ], 400);
        }

        // Vérifier si le cours est gratuit ou si le paiement a été effectué
        // if (!$course->is_free && !$request->has('payment_confirmed')) {
        //     return response()->json([
        //         'message' => 'Le paiement est requis pour ce cours'
        //     ], 402);
        // }

        // Créer l'inscription
        $enrollment = Enrollment::create([
            'course_id' => $course->id,
            'learner_id' => Auth::user()->userable_id,
            'progress' => 0,
            // 'last_accessed_at' => now(),
        ]);
        $message = 'Inscription réussie';

        // return response()->json([
        //     'enrollment' => $enrollment
        // ], 201);

        return redirect()->route('courses.show', $course->slug)->with('success', $message);
    }

    public function updateProgress(Request $request, Course $course): JsonResponse
    {
        $validated = $request->validate([
            'progress' => 'required|integer|min:0|max:100',
            'completed_lessons' => 'array',
            'completed_lessons.*' => 'exists:lessons,id'
        ]);

        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('learner_id', Auth::user()->userable_id)
            ->firstOrFail();

        $enrollment->update([
            'progress' => $validated['progress'],
            'last_accessed_at' => now(),
            'completed_at' => $validated['progress'] === 100 ? now() : null
        ]);

        if (isset($validated['completed_lessons'])) {
            $enrollment->completedLessons()->sync($validated['completed_lessons']);
        }

        return response()->json([
            'message' => 'Progression mise à jour avec succès',
            'enrollment' => $enrollment
        ]);
    }

    public function unenroll(Course $course): JsonResponse
    {
        $enrollment = Enrollment::where('course_id', $course->id)
            ->where('learner_id', Auth::user()->userable_id)
            ->firstOrFail();

        $enrollment->delete();

        return response()->json([
            'message' => 'Désinscription réussie'
        ]);
    }
}
