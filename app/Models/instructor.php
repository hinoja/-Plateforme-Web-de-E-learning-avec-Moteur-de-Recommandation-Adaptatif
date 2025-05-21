<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Course;
use App\Models\User;

class instructor extends Model
{
     public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
