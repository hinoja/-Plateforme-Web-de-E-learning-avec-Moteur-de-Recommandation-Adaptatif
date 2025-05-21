<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Enrollment;
use App\Models\User;


class Learner extends Model
{
    //

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
