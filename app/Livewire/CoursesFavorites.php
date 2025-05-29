<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class CoursesFavorites extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $learner = Auth::user()->userable;
        $favorites = $learner->likedCourses()
            ->with(['course' => function ($query) {
                $query->with(['instructor.user', 'category']);
            }])
            ->latest()
            ->paginate(12);

        return view('livewire.courses-favorites', [
            'favorites' => $favorites
        ]);
    }

    public function toggleLike($courseId)
    {
        $learner = Auth::user()->userable;
        $existingLike = $learner->likedCourses()->where('course_id', $courseId)->first();

        if ($existingLike) {
            $existingLike->delete();
        }

        $this->dispatch('favoriteUpdated');
    }
}
