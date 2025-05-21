<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use  App\StatusEnum;
use App\Models\Learner;
use App\Models\Course;

class Enrollment extends Model
{
    /** @use HasFactory<\Database\Factories\EnrollmentFactory> */
    use HasFactory;
    protected $fillable = ['course_id', 'learner_id', 'status'];

    protected $casts = [
        'status' => StatusEnum::class,
    ];

    public function learner()
    {
        return $this->belongsTo(Learner::class);
    }
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
