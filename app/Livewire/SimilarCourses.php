<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Course;
use App\Services\RecommendationService;

class SimilarCourses extends Component
{
    public $courseId;
    public $similarCourses = [];
    public $loading = true;
    
    public function mount($courseId)
    {
        $this->courseId = $courseId;
        $this->loadSimilarCourses();
    }
    
    public function loadSimilarCourses()
    {
        $this->loading = true;
        
        $course = Course::find($this->courseId);
        if ($course) {
            $recommendationService = app(RecommendationService::class);
            $this->similarCourses = $recommendationService->getSimilarCourses($course, 4);
        }
        
        $this->loading = false;
    }
    
    public function render()
    {
        return view('livewire.similar-courses');
    }
}