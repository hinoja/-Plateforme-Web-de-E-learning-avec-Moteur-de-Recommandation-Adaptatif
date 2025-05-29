<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'learner_id',
    ];

    /**
     * Get the course that was liked.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the learner who liked the course.
     */
    public function learner()
    {
        return $this->belongsTo(Learner::class);
    }
}


