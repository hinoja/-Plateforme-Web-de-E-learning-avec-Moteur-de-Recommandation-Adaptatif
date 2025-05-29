<?php

namespace App\Livewire\Statistics;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Learner;
use Livewire\Component;

class CourseStats extends Component
{
    public function render()
    {
        $stats = [
            'total_courses' => Course::count(),
            'total_students' => Learner::count(),
            'total_instructors' => Instructor::count(),
            'total_enrollments' => Enrollment::count(),
            
            // Statistiques par niveau de difficulté
            'beginner_courses_count' => Course::where('difficulty_level', 'beginner')->count(),
            'intermediate_courses_count' => Course::where('difficulty_level', 'intermediate')->count(),
            'advanced_courses_count' => Course::where('difficulty_level', 'advanced')->count(),
            
            // Statistiques par statut
            'published_courses_count' => Course::whereNotNull('published_at')->count(),
            'draft_courses_count' => Course::whereNull('published_at')->where('status', 'draft')->count(),
            'pending_courses_count' => Course::whereNull('published_at')->where('status', 'pending')->count(),
        ];

        return view('livewire.statistics.course-stats', [
            'stats' => $stats
        ]);
    }
}