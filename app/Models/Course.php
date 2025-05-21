<?php

namespace App\Models;

use App\Difficulty_levelEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Requirements;
use App\Models\Tag;
use App\Models\Category;
use App\Models\Enrollment;
use Illuminate\Support\Str;


class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;
    protected $fillable = ['category_id', 'title', 'image', 'content', 'slug', 'description', 'duration', 'instructor_id', 'published_at', 'difficulty_level'];

     protected $casts = [
        'difficulty_level' => Difficulty_levelEnum::class,
    ];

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
        return $this->belongsToMany(Requirements::class);
    }
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function enrollments()
    {
        return $this->belongsTo(Enrollment::class);
    }


    public function getImageAttribute($image)
    {
        return $image ? asset('storage/' . $image) : asset('assets/img/category/category-.' . rand(1, 9) . '.jpg');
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
}
