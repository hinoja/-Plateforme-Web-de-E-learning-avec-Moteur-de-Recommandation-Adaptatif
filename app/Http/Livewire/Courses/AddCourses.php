<?php

namespace App\Http\Livewire\Courses;

use App\Models\Category;
use App\Models\Course;
use App\Models\Tag;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AddCourses extends Component
{
    use WithFileUploads;

    // Étape actuelle
    public $currentStep = 1;
    public $progress = 33.33;

    // Messages
    public $successMessage = '';
    public $errorMessage = '';

    // Données du formulaire - Étape 1
    public $title = '';
    public $category_id = '';
    public $difficulty_level = '';
    public $description = '';
    public $content = '';
    public $duration = '';
    public $price = 0;
    public $is_free = false;
    public $language = 'Français';

    // Données du formulaire - Étape 2
    public $image;
    public $video;
    public $url_tutorials;
    public $temporaryImage;
    public $temporaryVideo;

    // Données du formulaire - Étape 3
    public $selectedTags = [];
    public $requirements = [];
    public $status = 'draft';
    public $newRequirement = '';

    protected $rules = [
        // Règles de validation - Étape 1
        'title' => 'required|min:5|max:255',
        'category_id' => 'required|exists:categories,id',
        'difficulty_level' => 'required|in:Beginner,Intermediate,Advanced',
        'description' => 'required|min:10',
        'content' => 'required|min:50',
        'duration' => 'required|numeric|min:0',
        'price' => 'required|numeric|min:0',
        'language' => 'required',

        // Règles de validation - Étape 2
        'image' => 'nullable|image|max:2048',
        'video' => 'nullable|mimes:mp4,mov,ogg,qt|max:20480',
        'url_tutorials' => 'nullable|url',

        // Règles de validation - Étape 3
        'selectedTags' => 'array',
        'requirements' => 'array',
        'status' => 'required|in:draft,pending,published',
    ];

    public function mount()
    {
        $this->requirements = ['']; // Initialiser avec un champ vide
    }

    public function render()
    {
        return view('livewire.courses.add-courses', [
            'categories' => Category::all(),
            'tags' => Tag::all(),
        ]);
    }

    public function nextStep()
    {
        // Validation selon l'étape actuelle
        if ($this->currentStep == 1) {
            $this->validate([
                'title' => 'required|min:5',
                'category_id' => 'required',
                'difficulty_level' => 'required',
                'description' => 'required|min:10',
                // Autres validations pour l'étape 1
            ]);
        } elseif ($this->currentStep == 2) {
            $this->validate([
                'price' => 'required|numeric|min:0',
                'duration' => 'required|numeric|min:1',
                'language' => 'required',
                // Autres validations pour l'étape 2
            ]);
        }

        // Passer à l'étape suivante
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
            $this->progress = ($this->currentStep / $this->totalSteps) * 100;
            $this->dispatchBrowserEvent('step-changed', ['step' => $this->currentStep]);
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
            $this->progress = ($this->currentStep / $this->totalSteps) * 100;
            $this->dispatchBrowserEvent('step-changed', ['step' => $this->currentStep]);
        }
    }

    public function addRequirement()
    {
        if (!empty($this->newRequirement)) {
            $this->requirements[] = $this->newRequirement;
            $this->newRequirement = '';
        }
    }

    public function removeRequirement($index)
    {
        if (isset($this->requirements[$index])) {
            unset($this->requirements[$index]);
            $this->requirements = array_values($this->requirements);
        }
    }

    public function submit()
    {
        $this->validate();

        try {
            // Créer le cours
            $course = new Course();
            $course->title = $this->title;
            $course->slug = Str::slug($this->title);
            $course->category_id = $this->category_id;
            $course->difficulty_level = $this->difficulty_level;
            $course->description = $this->description;
            $course->content = $this->content;
            $course->duration = $this->duration;
            $course->price = $this->price;
            $course->is_free = $this->is_free;
            $course->language = $this->language;
            $course->instructor_id = Auth::user()->userable->id;
            $course->status = $this->status;

            // Gérer l'image
            if ($this->image) {
                $imagePath = $this->image->store('courses/images', 'public');
                $course->image = $imagePath;
            }

            // Gérer la vidéo
            if ($this->video) {
                $videoPath = $this->video->store('courses/videos', 'public');
                $course->video = $videoPath;
            }

            if ($this->url_tutorials) {
                $course->url_tutorials = $this->url_tutorials;
            }

            $course->save();

            // Gérer les tags
            if (!empty($this->selectedTags)) {
                $course->tags()->sync($this->selectedTags);
            }

            // Gérer les prérequis
            if (!empty($this->requirements)) {
                foreach ($this->requirements as $requirement) {
                    if (!empty($requirement)) {
                        $course->requirements()->create(['name' => $requirement]);
                    }
                }
            }

            $this->successMessage = 'Cours créé avec succès !';
            $this->reset(['title', 'category_id', 'difficulty_level', 'description', 'content', 'duration', 'price', 'is_free', 'language', 'image', 'video', 'url_tutorials', 'selectedTags', 'requirements', 'status']);
            $this->currentStep = 1;
            $this->progress = 33.33;

        } catch (\Exception $e) {
            $this->errorMessage = 'Une erreur est survenue lors de la création du cours : ' . $e->getMessage();
        }
    }
}

