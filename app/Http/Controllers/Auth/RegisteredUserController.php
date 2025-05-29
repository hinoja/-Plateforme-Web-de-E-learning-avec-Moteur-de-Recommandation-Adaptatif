<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Instructor;
use App\Models\Learner;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            // Validation de base pour tous les utilisateurs
            $baseRules = [
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'role' => ['required', 'in:instructor,learner'],
                'phone' => ['nullable', 'string', 'max:20'],
                'bio' => ['nullable', 'string', 'max:1000'],
                'terms' => ['required', 'accepted'],
            ];

            // Règles spécifiques pour les instructeurs
            $instructorRules = [
                'speciality' => ['required_if:role,instructor', 'string', 'max:255'],
                'website' => ['nullable', 'url', 'max:255'],
                'expertise' => ['nullable', 'string', 'max:500'],
            ];

            // Fusionner les règles en fonction du rôle
            $rules = $baseRules;
            if ($request->role === 'instructor') {
                $rules = array_merge($rules, $instructorRules);
            }

            $validated = $request->validate($rules);

            Log::info('Données validées:', $validated);

            // Créer d'abord le modèle de rôle (Instructor ou Learner)
            if ($validated['role'] === 'instructor') {
                // Préparation des données pour l'instructeur
                $instructorData = [
                    'speciality' => $validated['speciality'],
                    'bio' => isset($validated['bio']) ? $validated['bio'] : null,
                    'phone' => isset($validated['phone']) ? $validated['phone'] : null,
                ];

                // Ajouter les champs optionnels s'ils sont présents
                if (isset($validated['website'])) {
                    $instructorData['website'] = $validated['website'];
                }

                if (isset($validated['expertise'])) {
                    $instructorData['expertise'] = explode(',', $validated['expertise']);
                }

                $roleModel = Instructor::create($instructorData);
                Log::info('Instructeur créé:', $roleModel->toArray());
            } else {
                $roleModel = Learner::create([
                    'bio' => isset($validated['bio']) ? $validated['bio'] : null,
                    'phone' => isset($validated['phone']) ? $validated['phone'] : null,
                ]);
            }

            // Créer ensuite l'utilisateur avec la relation polymorphique
            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'userable_id' => $roleModel->id,
                'userable_type' => get_class($roleModel),
            ]);

            DB::commit();

            event(new Registered($user));

            Auth::login($user);

            return redirect()->route('courses.index');

        } catch (\Exception $e) {
            DB::rollBack();


            return back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur est survenue : ' . $e->getMessage()]);
        }
    }
}


