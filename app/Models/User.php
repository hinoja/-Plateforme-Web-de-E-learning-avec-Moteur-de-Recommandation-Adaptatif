<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    // use HasApiTokens,
    use  HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'avatar',
        'userable_id',
        'userable_type',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the parent userable model (Learner, Instructor, Admin).
     */
    public function userable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user's full name.
     */
    public function getNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the user's avatar URL.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }

        // Avatar par défaut basé sur le type d'utilisateur
        if ($this->userable_type === 'App\Models\Learner') {
            return asset('assets/img/students/student-01.jpg');
        } elseif ($this->userable_type === 'App\Models\instructor') {
            return asset('assets/img/instructor/instructor-01.jpg');
        } else {
            return asset('assets/img/students/student-01.jpg');
        }
    }

    /**
     * Détermine si l'utilisateur est un apprenant.
     */
    public function isLearner(): bool
    {
        return $this->userable_type === 'App\Models\Learner';
    }

    /**
     * Détermine si l'utilisateur est un instructeur.
     */
    public function isInstructor(): bool
    {
        return $this->userable_type === 'App\Models\Instructor';
    }

    /**
     * Détermine si l'utilisateur est un administrateur.
     */
    public function isAdmin(): bool
    {
        return $this->userable_type === 'App\Models\Admin';
    }

    /**
     * Obtenir le type d'utilisateur en français.
     */
    public function getUserTypeAttribute(): string
    {
        if ($this->isLearner()) {
            return 'Apprenant';
        } elseif ($this->isInstructor()) {
            return 'Instructeur';
        } else {
            return 'Administrateur';
        }
    }
}


