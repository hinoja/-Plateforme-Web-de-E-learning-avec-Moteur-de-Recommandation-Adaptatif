<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Instructor extends Model
{
    use HasFactory;

    protected $fillable = [
        'speciality',
        'bio',
        'phone',
        'website',
        'expertise',
        'education',
        'experience',
        'social_links',
    ];

    protected $casts = [
        'expertise' => 'array',
        'education' => 'array',
        'experience' => 'array',
        'social_links' => 'array',
        'approved' => 'boolean',
    ];

    /**
     * Get the user that owns the instructor profile.
     */
    public function user(): MorphOne
    {
        return $this->morphOne(User::class, 'userable');
    }

    /**
     * Get the courses for the instructor.
     */
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    /**
     * Get the instructor's name through the user relationship
     */
    public function getNameAttribute()
    {
        return $this->user ? $this->user->name : 'Instructeur inconnu';
    }

    /**
     * Get the instructor's profile photo URL through the user relationship
     */
    public function getProfilePhotoUrlAttribute()
    {
        return $this->user ? $this->user->profile_photo_url : asset('assets/img/user/user-default.jpg');
    }
}



