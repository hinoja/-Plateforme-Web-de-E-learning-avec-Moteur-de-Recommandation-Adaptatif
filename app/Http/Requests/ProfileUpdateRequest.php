<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $user = $this->user();
        $userType = $user->userable_type;

        // Règles de base pour tous les utilisateurs
        $rules = [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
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
                'facebook' => ['nullable', 'url', 'max:255'],
                'twitter' => ['nullable', 'url', 'max:255'],
                'linkedin' => ['nullable', 'url', 'max:255'],
                'instagram' => ['nullable', 'url', 'max:255'],
            ]);
        }

        // Règles spécifiques pour les apprenants
        if ($userType === 'App\Models\Learner') {
            $rules = array_merge($rules, [
                'date_of_birth' => ['nullable', 'date', 'before:today'],
                'gender' => ['nullable', 'string', 'in:male,female,other'],
                'education_level' => ['nullable', 'string', 'max:100'],
                'interests' => ['nullable', 'string', 'max:255'],
            ]);
        }

        // Règles spécifiques pour les instructeurs
        if ($userType === 'App\Models\Instructor') {
            $rules = array_merge($rules, [
                'expertise' => ['nullable', 'string', 'max:255'],
                'education' => ['nullable', 'json'],
                'experience' => ['nullable', 'json'],
                'website' => ['nullable', 'url', 'max:255'],
                'youtube' => ['nullable', 'url', 'max:255'],
            ]);
        }

        // Règles spécifiques pour les administrateurs
        if ($userType === 'App\Models\Admin') {
            $rules = array_merge($rules, [
                'phone' => ['nullable', 'string', 'max:20'],
            ]);
        }

        return $rules;
    }
}

