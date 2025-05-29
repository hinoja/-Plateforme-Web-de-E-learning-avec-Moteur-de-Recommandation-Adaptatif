<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Learner extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'phone',
        'address',
        'city',
        'country',
        'postal_code',
        'bio',
        'date_of_birth',
        'gender',
        'education_level',
        'interests',
        'social_links',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'social_links' => 'array',
        'interests' => 'array',
    ];

    /**
     * Get the user that owns the learner.
     */
    public function user(): MorphOne
    {
        return $this->morphOne(User::class, 'userable');
    }

    /**
     * Get the enrollments for the learner.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the courses that the learner has liked.
     */
    public function likedCourses(): HasMany
    {
        return $this->hasMany(CourseLike::class);
    }

    /**
     * Get the ratings that the learner has given.
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * Get the formatted interests.
     */
    public function getFormattedInterestsAttribute(): string
    {
        if (empty($this->interests)) {
            return '';
        }

        return implode(', ', $this->interests);
    }
}



