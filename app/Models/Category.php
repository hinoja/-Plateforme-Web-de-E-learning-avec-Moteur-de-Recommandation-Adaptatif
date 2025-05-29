<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
use Illuminate\Support\Str;


class Category extends Model
{
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;
    protected $fillable = ['name', 'slug', 'description','image'];

     public function getImageAttribute($image)
    {
        return $image ? asset('storage/' . $image) : asset('assets/img/category/category-0.' . rand(1, 9) . '.jpg');
    }
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
