<?php

namespace App\Models;

use App\Difficulty_levelEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Requirements;
use App\Models\Tag;
use App\Models\Category;
use App\Models\CourseRating as ModelsCourseRating;
use App\Models\Enrollment;
use App\Models\Section;
use Illuminate\Support\Str;


class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'url_tutorials',
        'file',
        'image',
        'content',
        'slug',
        'description',
        'duration',
        'instructor_id',
        'published_at',
        'difficulty_level',
        'rating',
        'price',
        'original_price',
        'is_free',
        'language',
        'status',
        'likes_count',
        'enrollments_count',
        'popularity_score',
    ];

    protected $casts = [
        // Commentez ou supprimez cette ligne pour traiter difficulty_level comme une chaîne
        // 'difficulty_level' => Difficulty_levelEnum::class,
        'published_at' => 'datetime',
        'price' => 'float',
        'original_price' => 'float',
        'duration' => 'float',
        'is_free' => 'boolean',
        'rating' => 'float',
    ];

    protected $appends = [
        'ratings_count',
        'likes_count',
        'students_count',
        'formatted_price',
        'duration_formatted',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted()
    {
        // Aucune vérification de statut nécessaire, car il n'existe plus
        // Nous nous basons uniquement sur published_at
    }

    /**
     * Détermine si le cours est publié
     */
    public function isPublished(): bool
    {
        return $this->published_at !== null;
    }

    /**
     * Publie le cours
     */
    public function publish()
    {
        if ($this->published_at === null) {
            $this->published_at = now();
            $this->save();
        }
    }

    /**
     * Dépublie le cours
     */
    public function unpublish()
    {
        $this->published_at = null;
        $this->save();
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function setNameAttribute($value)
    {
        $this->attributes['title'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }


    public function requirements()
    {
        return $this->belongsToMany(Requirements::class, 'courses_requirements');
    }
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'course_tag');
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function enrollments()
    {
        return $this->hasMany(\App\Models\Enrollment::class);
    }
    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }


    public function getImageAttribute($image)
    {
        return $image ? asset('storage/' . $image) : asset('assets/img/course/course-0' . rand(1, 9) . '.jpg');
    }

    public function getPublishedAtAttribute($published_at)
    {
        return $this->getFormatedDateTime($published_at);
    }

    function getFormatedDateTime($date)
    {
        $locale = app()->getLocale();
        Carbon::setLocale($locale);
        $format = $locale === 'en' ? 'F d, Y' : 'd M Y ';

        return Carbon::parse($date)->translatedFormat($format);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('position');
    }

    /**
     * Get all lessons for the course through sections.
     */
    public function lessons()
    {
        return $this->hasManyThrough(
            \App\Models\Lesson::class,
            \App\Models\Section::class
        );
    }

    public function isLikedByUser(User $user)
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }
    public function isEnrolledBy(User $user)
    {
        return $this->enrollments()
            ->whereHas('learner', function ($query) use ($user) {
                $query->whereHas('user', function ($q) use ($user) {
                    $q->where('id', $user->id);
                });
            })
            ->exists();
    }

    public function getAverageRatingAttribute()
    {
        return $this->ratings()->avg('rating') ? $this->ratings()->avg('rating') : 0;
    }

    public function getRatingsCountAttribute()
    {
        return $this->ratings()->count();
    }

    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    public function getStudentsCountAttribute()
    {
        return $this->enrollments()->count();
    }

    /**
     * Vérifie si un apprenant a aimé ce cours
     */
    public function isLikedByLearner($learner)
    {
        if (!$learner) {
            return false;
        }

        return $this->likes()->where('learner_id', $learner->id)->exists();
    }

    /**
     * Relation avec les likes
     */
    public function likes()
    {
        return $this->hasMany(CourseLike::class);
    }

    public function isRatedByLearner(Learner $learner)
    {
        return $this->ratings()->where('learner_id', $learner->id)->exists();
    }

    // Ajoutez un accesseur pour obtenir le libellé du niveau de difficulté
    public function getDifficultyLevelLabelAttribute()
    {
        return Difficulty_levelEnum::getLabel($this->difficulty_level);
    }

    /**
     * Accesseur pour formater le prix
     */
    public function getFormattedPriceAttribute()
    {
        return $this->price > 0 ? number_format($this->price, 2) . '€' : 'Gratuit';
    }

    /**
     * Accesseur pour vérifier si le cours est gratuit
     */
    public function getIsFreeAttribute()
    {
        return $this->price == 0;
    }

    /**
     * Accesseur pour formater la durée
     */
    public function getDurationFormattedAttribute()
    {
        $minutes = $this->duration ?? 0;
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        if ($hours > 0) {
            return $hours . 'h ' . ($remainingMinutes > 0 ? $remainingMinutes . 'min' : '');
        }

        return $remainingMinutes . 'min';
    }
}















