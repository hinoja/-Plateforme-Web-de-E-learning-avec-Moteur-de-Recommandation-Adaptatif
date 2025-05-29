<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\AvatarUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Afficher le profil de l'utilisateur.
     */
    public function show(Request $request): View
    {
        return view('back.profile.show', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Afficher le formulaire d'édition du profil de l'utilisateur.
     */
    public function edit(Request $request): View
    {
        return view('back.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Mettre à jour les informations du profil de l'utilisateur.
     */
    public function update(Request $request)
    {
        try {
            // Récupérer l'utilisateur connecté
            $user = Auth::user();
            $userType = $user->userable_type;

            // Règles de validation de base
            $rules = [
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    Rule::unique('users')->ignore($user->id),
                ],
            ];

            // Règles communes pour les apprenants et les instructeurs
            if (in_array($userType, ['App\Models\Learner', 'App\Models\Instructor'])) {
                $rules = array_merge($rules, [
                    'phone' => ['nullable', 'string', 'max:20'],
                    'address' => ['nullable', 'string', 'max:255'],
                    'city' => ['nullable', 'string', 'max:100'],
                    'country' => ['nullable', 'string', 'max:100'],
                    'postal_code' => ['nullable', 'string', 'max:20'],
                    'bio' => ['nullable', 'string', 'max:1000'],
                    'date_of_birth' => ['nullable', 'date', 'before:today'],
                    'gender' => ['nullable', 'string', 'in:male,female,other'],
                ]);
            }

            // Valider les données
            $validated = $request->validate($rules);

            // Mettre à jour les informations de base de l'utilisateur
            $user->first_name = $validated['first_name'];
            $user->last_name = $validated['last_name'];
            $user->email = $validated['email'];

            // S'assurer que $user est une instance du modèle User avant de sauvegarder
            if ($user instanceof \App\Models\User) {
                $user->save();
            } else {
                $userModel = \App\Models\User::find($user->id);
                if ($userModel) {
                    $userModel->first_name = $user->first_name;
                    $userModel->last_name = $user->last_name;
                    $userModel->email = $user->email;
                    $userModel->save();
                }
            }

            // Mettre à jour les informations spécifiques au type d'utilisateur
            if ($user->userable) {
                $userableData = [];

                // Champs communs à tous les types d'utilisateurs
                if (in_array($userType, ['App\Models\Learner', 'App\Models\Instructor'])) {
                    $userableData = [
                        'phone' => $request->phone,
                        'address' => $request->address,
                        'city' => $request->city,
                        'country' => $request->country,
                        'postal_code' => $request->postal_code,
                        'bio' => $request->bio,
                        'date_of_birth' => $request->date_of_birth,
                        'gender' => $request->gender,
                    ];
                }

                // Mettre à jour le modèle userable
                $user->userable->fill($userableData);
                $user->userable->save();
            }

            // Journaliser l'action
            // \Log::info('Profil mis à jour', [
            //     'user_id' => $user->id,
            //     'email' => $user->email
            // ]);

            return redirect()->route('profile.edit')->with('status', 'profile-updated');
        } catch (\Exception $e) {
            // Journaliser l'erreur
            // \Log::error('Erreur lors de la mise à jour du profil', [
            //     'user_id' => Auth::id(),
            //     'error' => $e->getMessage(),
            //     'trace' => $e->getTraceAsString()
            // ]);

            return back()->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour du profil: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Mettre à jour l'avatar de l'utilisateur
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:2048'] // 2MB max
        ]);

        $user = Auth::user();

        // Vérifier que $user est bien une instance du modèle User
        if (!$user instanceof \App\Models\User) {
            $user = \App\Models\User::find($user->id);
        }

        // Supprimer l'ancien avatar s'il existe
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Stocker le nouvel avatar
        $path = $request->file('avatar')->store('avatars/' . Str::slug($user->name), 'public');

        // Mettre à jour l'utilisateur
        $user->avatar = $path;
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'avatar-updated');
    }

    /**
     * Supprimer le compte de l'utilisateur.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Supprimer l'avatar s'il existe
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        Auth::logout();

        // Supprimer d'abord l'entité spécifique (Learner, Instructor, Admin)
        $user->userable->delete();

        // Puis supprimer l'utilisateur
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}





