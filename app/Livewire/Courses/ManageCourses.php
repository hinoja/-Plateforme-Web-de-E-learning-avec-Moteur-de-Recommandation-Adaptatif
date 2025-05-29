<?php

namespace App\Livewire\Courses;

use App\Models\Course;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Instructor;
use Livewire\Component;
use Livewire\WithPagination;

class ManageCourses extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $selectedCategories = [];
    public $selectedInstructors = [];
    public $selectedLevels = [];
    public $selectedPrice = '';
    public $sortBy = 'newest';
    public $perPage = 9;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategories' => ['except' => []],
        'selectedLevels' => ['except' => []],
        'selectedPrice' => ['except' => ''],
        'selectedInstructors' => ['except' => []],
        'sortBy' => ['except' => 'newest'],
        'perPage' => ['except' => 9],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategories()
    {
        $this->resetPage();
    }

    public function updatingSelectedLevels()
    {
        $this->resetPage();
    }

    public function updatingSelectedPrice()
    {
        $this->resetPage();
    }

    public function updatingSelectedInstructors()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset(['selectedCategories', 'selectedLevels', 'selectedPrice', 'selectedInstructors', 'search']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Course::query()
            ->whereNotNull('published_at')
            ->with(['instructor.user', 'category', 'tags'])
            ->withCount(['enrollments', 'likes', 'ratings'])
            ->withAvg('ratings', 'rating');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if (!empty($this->selectedCategories)) {
            $query->whereIn('category_id', $this->selectedCategories);
        }

        if (!empty($this->selectedLevels)) {
            $query->whereIn('difficulty_level', $this->selectedLevels);
        }

        if ($this->selectedPrice === 'free') {
            $query->where('price', 0);
        } elseif ($this->selectedPrice === 'paid') {
            $query->where('price', '>', 0);
        }

        if (!empty($this->selectedInstructors)) {
            $query->whereIn('instructor_id', $this->selectedInstructors);
        }

        switch ($this->sortBy) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('enrollments_count', 'desc');
                break;
            case 'rating':
                $query->orderBy('ratings_avg_rating', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $courses = $query->paginate($this->perPage);
        $totalCourses = Course::whereNotNull('published_at')->count();

        // Compter les cours par niveau de difficulté
        $beginnerCoursesCount = Course::where('difficulty_level', 'beginner')->whereNotNull('published_at')->count();
        $intermediateCoursesCount = Course::where('difficulty_level', 'intermediate')->whereNotNull('published_at')->count();
        $advancedCoursesCount = Course::where('difficulty_level', 'advanced')->whereNotNull('published_at')->count();

        $categories = Category::withCount(['courses' => function($query) {
                $query->whereNotNull('published_at');
            }])
            ->orderBy('name')
            ->get();

        $tags = Tag::all();

        // Récupérer les instructeurs avec le nombre de cours
        $instructors = Instructor::withCount(['courses' => function ($query) {
                $query->whereNotNull('published_at');
            }])
            ->whereHas('courses', function ($query) {
                $query->whereNotNull('published_at');
            })
            ->with('user')
            ->get();

        return view('livewire.courses.manage-courses', [
            'courses' => $courses,
            'totalCourses' => $totalCourses,
            'categories' => $categories,
            'tags' => $tags,
            'instructors' => $instructors,
            'beginnerCoursesCount' => $beginnerCoursesCount,
            'intermediateCoursesCount' => $intermediateCoursesCount,
            'advancedCoursesCount' => $advancedCoursesCount,
            'difficultyLevels' => ['beginner' => 'Débutant', 'intermediate' => 'Intermédiaire', 'advanced' => 'Avancé'],
        ]);
    }
}

