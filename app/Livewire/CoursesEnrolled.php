<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Enrollment;
use App\Models\Course;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CoursesEnrolled extends Component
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
        if (!Auth::check() || !Auth::user()->userable instanceof \App\Models\Learner) {
            return view('livewire.courses-enrolled', [
                'enrollments' => collect(),
                'allCount' => 0,
                'inProgressCount' => 0,
                'completedCount' => 0
            ]);
        }

        $learner = Auth::user()->userable;

        $enrollmentsQuery = Enrollment::where('learner_id', $learner->id)
            ->with([
                'course',
                'course.instructor',
                'course.instructor.user',
                'course.category',
                // 'course.lessons'
            ])
            ->when($this->search, function ($query) {
                return $query->whereHas('course', function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                return $query->where('status', $this->statusFilter);
            });

        // Appliquer le tri
        switch ($this->sortBy) {
            case 'newest':
                $enrollmentsQuery->orderBy('created_at', 'desc');
                break;
            case 'oldest':
                $enrollmentsQuery->orderBy('created_at', 'asc');
                break;
            case 'title_asc':
                $enrollmentsQuery->whereHas('course', function ($q) {
                    $q->orderBy('title', 'asc');
                });
                break;
            case 'title_desc':
                $enrollmentsQuery->whereHas('course', function ($q) {
                    $q->orderBy('title', 'desc');
                });
                break;
            case 'progress':
                $enrollmentsQuery->orderBy('progress', 'desc');
                break;
            default:
                $enrollmentsQuery->orderBy('created_at', 'desc');
        }

        $enrollments = $enrollmentsQuery->paginate($this->perPage);

        // Compter les inscriptions par statut
        $allCount = Enrollment::where('learner_id', $learner->id)->count();

        $inProgressCount = Enrollment::where('learner_id', $learner->id)
            ->where('status', 'in_progress')
            ->count();

        $completedCount = Enrollment::where('learner_id', $learner->id)
            ->where('status', 'completed')
            ->count();

        // Log pour débogage
        Log::info('Enrollments count: ' . $enrollments->count());

        return view('livewire.courses-enrolled', [
            'enrollments' => $enrollments,
            'allCount' => $allCount,
            'inProgressCount' => $inProgressCount,
            'completedCount' => $completedCount
        ]);
    }

    public function markAsCompleted($enrollmentId)
    {
        $enrollment = Enrollment::findOrFail($enrollmentId);

        if ($enrollment->learner_id !== Auth::user()->userable->id) {
            return;
        }

        $enrollment->update([
            'status' => 'completed',
            'progress' => 100,
            'completed_at' => now()
        ]);

        $this->dispatchBrowserEvent('enrollment-updated', ['message' => 'Cours marqué comme terminé !']);
    }
}

