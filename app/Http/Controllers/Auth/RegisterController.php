<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Instructor;
use App\Models\Learner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    /**
     * Affiche le formulaire d'inscription
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    /**
     * Gère l'inscription d'un nouvel utilisateur
     */
    public function register(Request $request)
    {
        try {
            DB::beginTransaction();

            // Validation de base
            $validatedData = $request->validate([
                'first_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-ZÀ-ÿ\s\'-]+$/'],
                'last_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-ZÀ-ÿ\s\'-]+$/'],
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    'unique:users',
                    'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'
                ],
                'password' => [
                    'required',
                    'confirmed',
                    'min:8',
                    'regex:/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/',
                    Rules\Password::defaults()
                ],
                'role' => ['required', 'string', 'in:instructor,learner'],
                'phone' => ['nullable', 'string', 'regex:/^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/'],
                'bio' => ['nullable', 'string', 'max:1000'],
            ]);

            // Validation spécifique pour les instructeurs
            if ($request->role === 'instructor') {
                $request->validate([
                    'speciality' => ['required', 'string', 'max:255'],
                    'bio' => ['required', 'string', 'min:100', 'max:1000'],
                    'phone' => ['required', 'string'],
                ]);
            }

            // Création du modèle spécifique (Instructor ou Learner)
            if ($request->role === 'instructor') {
                $roleModel = Instructor::create([
                    'speciality' => $request->speciality,
                    'bio' => Str::clean($request->bio),
                    'phone' => $request->phone,
                    'status' => 'pending', // Les instructeurs doivent être validés
                    'rating' => 0,
                    'total_students' => 0,
                    'total_courses' => 0,
                ]);
            } else {
                $roleModel = Learner::create([
                    'bio' => $request->bio ? Str::clean($request->bio) : null,
                    'phone' => $request->phone,
                    'points' => 0,
                    'level' => 'débutant',
                ]);
            }

            // Création de l'utilisateur
            $user = User::create([
                'first_name' => Str::title($request->first_name),
                'last_name' => Str::title($request->last_name),
                'email' => strtolower($request->email),
                'password' => Hash::make($request->password),
                'userable_id' => $roleModel->id,
                'userable_type' => get_class($roleModel),
                'email_verified_at' => null, // L'email devra être vérifié
            ]);

            DB::commit();

            // Connexion de l'utilisateur
            Auth::login($user);

            // Redirection en fonction du rôle
            if ($request->role === 'instructor') {
                return redirect()->route('instructor.dashboard')
                    ->with('success', 'Votre compte instructeur a été créé. Veuillez attendre la validation de votre profil par un administrateur.');
            }

            return redirect()->route('learner.dashboard')
                ->with('success', 'Votre compte a été créé avec succès ! Bienvenue sur notre plateforme.');

        } catch (ValidationException $e) {
            DB::rollBack();
            return back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Exception $e) {
            DB::rollBack();
            logger()->error('Erreur lors de l\'inscription:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->except('password')
            ]);

            return back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la création du compte. Veuillez réessayer ou contacter le support.');
        }
    }
}
