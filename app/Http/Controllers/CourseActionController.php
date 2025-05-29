<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseLike;
use App\Models\CourseRating;
use App\StatusEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CourseActionController extends Controller
{
    /**
     * Enregistrer un apprenant à un cours
     */
    public function enroll(Course $course)
    {
        try {
            DB::beginTransaction();

            if (!Auth::check()) {
                return redirect()->route('login')->with('error', 'Veuillez vous connecter pour vous inscrire au cours.');
            }

            if (!Auth::user()->userable instanceof \App\Models\Learner) {
                return back()->with('error', 'Seuls les apprenants peuvent s\'inscrire aux cours.');
            }

            $learner = Auth::user()->userable;

            if ($course->enrollments()->where('learner_id', $learner->id)->exists()) {
                return back()->with('info', 'Vous êtes déjà inscrit à ce cours.');
            }

            // Version simplifiée pour tester
            $enrollment = new \App\Models\Enrollment();
            $enrollment->learner_id = $learner->id;
            $enrollment->course_id = $course->id;
            $enrollment->status = StatusEnum::IN_PROGRESS->value;
            $enrollment->progress = 0;
            $enrollment->last_accessed_at = now();
            $enrollment->save();

            DB::commit();
            return back()->with('success', 'Inscription réussie ! Vous pouvez maintenant commencer à apprendre.');

        } catch (\Exception $e) {
            DB::rollBack();
            // Affichons l'erreur en mode debug temporairement
            if (config('app.debug')) {
                return back()->with('error', 'Erreur: ' . $e->getMessage());
            }
            return back()->with('error', 'Une erreur est survenue lors de l\'inscription. Veuillez réessayer.');
        }
    }

    public function toggleLike(Course $course)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez vous connecter pour aimer ce cours.'
                ], 401);
            }

            if (!Auth::user()->userable instanceof \App\Models\Learner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Seuls les apprenants peuvent aimer les cours.'
                ], 403);
            }

            $learner = Auth::user()->userable;

            $existingLike = \App\Models\CourseLike::where('course_id', $course->id)
                                     ->where('learner_id', $learner->id)
                                     ->first();

            if ($existingLike) {
                $existingLike->delete();
                $liked = false;
                $message = 'Cours retiré des favoris';
            } else {
                \App\Models\CourseLike::create([
                    'course_id' => $course->id,
                    'learner_id' => $learner->id
                ]);
                $liked = true;
                $message = 'Cours ajouté aux favoris';
            }

            // Mettre à jour le nombre de likes sur le cours
            $likesCount = $course->likes()->count();
            $course->update(['likes_count' => $likesCount]);

            // Retourner une réponse JSON pour les requêtes AJAX
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'liked' => $liked,
                    'likesCount' => $likesCount,
                    'message' => $message
                ]);
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            // Gérer les erreurs et retourner une réponse JSON pour les requêtes AJAX
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    public function rate(Request $request, Course $course)
    {
        try {
            DB::beginTransaction();

            if (!Auth::check()) {
                return redirect()->route('login')->with('error', 'Veuillez vous connecter pour noter ce cours.');
            }

            if (!Auth::user()->userable instanceof \App\Models\Learner) {
                return back()->with('error', 'Seuls les apprenants peuvent noter les cours.');
            }

            $learner = Auth::user()->userable;

            if (!$course->enrollments()->where('learner_id', $learner->id)->exists()) {
                return back()->with('error', 'Vous devez être inscrit au cours pour le noter.');
            }

            $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'comment' => 'nullable|string|max:1000'
            ]);

            // Vérifier si l'apprenant a déjà noté ce cours
            $existingRating = $course->ratings()->where('learner_id', $learner->id)->first();

            if ($existingRating) {
                // Mettre à jour la note existante
                $existingRating->update([
                    'rating' => $request->rating,
                    'comment' => $request->comment
                ]);
                $message = 'Votre avis a été mis à jour avec succès.';
            } else {
                // Créer une nouvelle note
                $course->ratings()->create([
                    'learner_id' => $learner->id,
                    'rating' => $request->rating,
                    'comment' => $request->comment
                ]);
                $message = 'Votre avis a été ajouté avec succès.';
            }

            // Mettre à jour la note moyenne du cours
            $averageRating = $course->ratings()->avg('rating');
            $course->update(['rating' => $averageRating]);

            DB::commit();
            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    /**
     * Affiche le contenu du cours pour l'apprentissage
     */
    public function learn(Course $course)
    {
        try {
            // Vérifier si l'utilisateur est inscrit au cours
            if (!Auth::check() || !Auth::user()->userable instanceof \App\Models\Learner) {
                return redirect()->route('courses.show', $course->slug)
                    ->with('error', 'Vous devez être connecté en tant qu\'apprenant pour accéder à ce cours.');
            }

            $learner = Auth::user()->userable;

            // Vérifier si l'apprenant est inscrit au cours
            if (!$learner->isEnrolled($course)) {
                return redirect()->route('courses.show', $course->slug)
                    ->with('error', 'Vous devez être inscrit à ce cours pour y accéder.');
            }

            // Enregistrer l'activité de l'apprenant (optionnel)
            $this->recordLearnerActivity($learner, $course);

            return view('front.courses.learn', compact('course'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement du cours.');
        }
    }

    /**
     * Enregistre l'activité de l'apprenant sur un cours
     */
    private function recordLearnerActivity($learner, $course)
    {
        try {
            // Si vous avez un modèle pour suivre l'activité des apprenants
            // Vous pouvez l'utiliser ici pour enregistrer l'activité

            // Exemple:
            // \App\Models\LearnerActivity::create([
            //     'learner_id' => $learner->id,
            //     'course_id' => $course->id,
            //     'activity_type' => 'course_view',
            //     'last_activity_at' => now()
            // ]);
        } catch (\Exception $e) {
            // Log l'erreur mais ne pas interrompre le flux
            \Illuminate\Support\Facades\Log::error('Erreur lors de l\'enregistrement de l\'activité: ' . $e->getMessage());
        }
    }
}









