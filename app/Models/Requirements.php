<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class Requirements extends Model
{
    /** @use HasFactory<\Database\Factories\RequirementsFactory> */
    use HasFactory;
    protected $fillable = ['name','course_id'];


    public function courses()
    {
        return $this->belongsTo(Course::class);
    }
}
