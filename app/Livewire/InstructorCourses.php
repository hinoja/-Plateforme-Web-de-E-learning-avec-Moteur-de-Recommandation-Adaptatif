<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Course;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class InstructorCourses extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $statusFilter = 'all';
    public $search = '';
    public $perPage = 6;
    public $sortBy = 'newest';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        if (!Auth::check() || !Auth::user()->userable instanceof \App\Models\Instructor) {
            return view('livewire.instructor-courses', [
                'courses' => collect(),
                'publishedCount' => 0,
                'pendingCount' => 0,
                'draftCount' => 0
            ]);
        }

        $instructor = Auth::user()->userable;

        $coursesQuery = Course::where('instructor_id', $instructor->id)
            ->when($this->search, function ($query) {
                return $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                return $query->where('status', $this->statusFilter);
            });

        // Appliquer le tri
        switch ($this->sortBy) {
            case 'newest':
                $coursesQuery->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $coursesQuery->orderBy('created_at', 'asc');
                break;
            case 'popular':
                $coursesQuery->withCount('enrollments')->orderBy('enrollments_count', 'desc');
                break;
            case 'title_asc':
                $coursesQuery->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $coursesQuery->orderBy('title', 'desc');
                break;
            default:
                $coursesQuery->orderBy('created_at', 'desc');
        }

        $courses = $coursesQuery->paginate($this->perPage);

        // Compter les cours par statut
        $publishedCount = Course::where('instructor_id', $instructor->id)
                               ->where('status', 'published')
                               ->count();

        $pendingCount = Course::where('instructor_id', $instructor->id)
                             ->where('status', 'pending')
                             ->count();

        $draftCount = Course::where('instructor_id', $instructor->id)
                           ->where('status', 'draft')
                           ->count();

        return view('livewire.instructor-courses', [
            'courses' => $courses,
            'publishedCount' => $publishedCount,
            'pendingCount' => $pendingCount,
            'draftCount' => $draftCount
        ]);
    }
}
