<?php
namespace App\Livewire\Courses;

use App\Models\Course;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AddCourses extends Component
{
    use WithFileUploads;

    // Propriétés du cours
    public $course;
    public $title;
    public $slug;
    public $category_id;
    public $difficulty_level = '';
    public $description;
    public $content;
    public $duration = 0;
    public $price = 0;
    public $original_price = 0;
    public $temp_image;
    public $image;
    public $temp_file;
    public $file;
    public $url_tutorials;
    public $requirements = [];
    public $selectedTags = [];
    public $language = 'Français';
    public $status = 'draft';
    public $rating = 0;
    public $published_at;
    public $instructor_id;
    public $is_free = false;

    // Propriétés du formulaire
    public $currentStep = 1;
    public $totalSteps = 3;
    public $progress = 33.33;
    public $successMessage = '';
    public $errorMessage = '';
    public $newRequirement = '';

    // Données de référence
    public $categories = [];
    public $difficultyLevels = [];
    public $availableTags = [];
    public $instructors = [];
    public $languageOptions = [
        'Français' => 'Français',
        'Anglais' => 'Anglais',
        'Arabe' => 'Arabe',
        'Espagnol' => 'Espagnol',
        'Allemand' => 'Allemand',
    ];

    public function mount($course = null)
    {
        $this->categories = Category::orderBy('name')->get();

        // Définir les niveaux de difficulté directement comme un tableau associatif
        $this->difficultyLevels = [
            'beginner' => 'Débutant',
            'intermediate' => 'Intermédiaire',
            'advanced' => 'Avancé'
        ];

        $this->availableTags = Tag::orderBy('name')->get();

        // Reste du code de mount()...
        if ($course) {
            $this->course = $course;
            $this->title = $course->title;
            $this->slug = $course->slug;
            $this->category_id = $course->category_id;
            $this->difficulty_level = $course->difficulty_level;
            $this->description = $course->description;
            $this->content = $course->content;
            $this->duration = $course->duration;
            $this->price = $course->price;
            $this->is_free = $course->is_free;
            $this->original_price = $course->original_price;
            $this->image = $course->image;
            $this->file = $course->file;
            $this->url_tutorials = $course->url_tutorials;
            $this->language = $course->language;
            $this->status = $course->status;
            $this->rating = $course->rating;
            $this->published_at = $course->published_at ? $course->published_at->format('Y-m-d') : null;
            $this->instructor_id = $course->instructor_id;

            // Charger les prérequis et tags
            $this->requirements = $course->requirements()->pluck('name')->toArray();
            $this->selectedTags = $course->tags()->pluck('tags.id')->toArray();
        } else {
            $this->requirements = [];
            $this->published_at = now()->format('Y-m-d');

            // Définir l'instructeur actuel si l'utilisateur est un instructeur
            if (Auth::check() && Auth::user()->userable_type === 'App\\Models\\Instructor') {
                $this->instructor_id = Auth::user()->userable_id;
            }
        }
    }

    // Méthode pour ajouter un prérequis
    public function addRequirement()
    {
        if (!empty($this->newRequirement)) {
            $this->requirements[] = $this->newRequirement;
            $this->newRequirement = '';
        }
    }

    // Méthode pour supprimer un prérequis
    public function removeRequirement($index)
    {
        if (isset($this->requirements[$index])) {
            unset($this->requirements[$index]);
            $this->requirements = array_values($this->requirements);
        }
    }

    // Méthode pour passer à l'étape suivante
    public function nextStep()
    {
        // Validation selon l'étape actuelle
        if ($this->currentStep == 1) {
            $this->validate([
                'title' => 'required|min:5',
                'category_id' => 'required',
                'difficulty_level' => 'required',
                'description' => 'required|min:10',
            ]);
        } elseif ($this->currentStep == 2) {
            $this->validate([
                'price' => 'required|numeric|min:0',
                'duration' => 'required|numeric|min:1',
                'language' => 'required',
            ]);
        }

        // Passer à l'étape suivante
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
            $this->progress = ($this->currentStep / $this->totalSteps) * 100;
        }
    }

    // Méthode pour revenir à l'étape précédente
    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
            $this->progress = ($this->currentStep / $this->totalSteps) * 100;
        }
    }

    // Méthode pour générer le slug à partir du titre
    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    // Méthode pour mettre à jour is_free lorsque le prix change
    public function updatedPrice($value)
    {
        $this->is_free = (float)$value <= 0;
    }

    // Méthode pour sauvegarder le cours
    public function saveCourse()
    {
        // Validation finale
        $this->validate([
            'title' => ['required', 'min:5', 'max:255', Rule::unique('courses', 'title')->ignore($this->course?->id)],
            'category_id' => 'required|exists:categories,id',
            'difficulty_level' => 'required',
            'description' => 'required|min:10',
            'content' => 'required|min:50',
            'duration' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'language' => 'required',
            'status' => 'required|in:draft,pending,published',
        ]);

        try {
            DB::beginTransaction();

            // Préparer les données du cours
            $courseData = [
                'title' => $this->title,
                'slug' => $this->slug,
                'category_id' => $this->category_id,
                'difficulty_level' => $this->difficulty_level,
                'description' => $this->description,
                'content' => $this->content,
                'duration' => $this->duration,
                'price' => $this->price,
                'is_free' => $this->is_free,
                'original_price' => $this->original_price,
                'language' => $this->language,
                'status' => $this->status,
                'instructor_id' => $this->instructor_id,
                'published_at' => $this->status === 'published' ? now() : null,
            ];

            // Traitement de l'image
            if ($this->temp_image) {
                $imagePath = $this->temp_image->store('courses/images', 'public');
                $courseData['image'] = $imagePath;
            }

            // Traitement du fichier
            if ($this->temp_file) {
                $filePath = $this->temp_file->store('courses/files', 'public');
                $courseData['file'] = $filePath;
            }

            // Créer ou mettre à jour le cours
            if ($this->course) {
                $course = $this->course;
                $course->update($courseData);
            } else {
                $course = Course::create($courseData);
            }

            // Gérer les prérequis
            $course->requirements()->delete();
            foreach ($this->requirements as $requirement) {
                if (!empty($requirement)) {
                    $course->requirements()->create(['name' => $requirement]);
                }
            }

            // Gérer les tags
            $course->tags()->sync($this->selectedTags);

            DB::commit();

            $this->successMessage = $this->course ? 'Cours mis à jour avec succès!' : 'Cours créé avec succès!';
            return redirect()->route('courses.show', $course->slug);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->errorMessage = 'Une erreur est survenue. Veuillez réessayer. ' . $e->getMessage();
            Log::error('Erreur lors de la sauvegarde du cours: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.courses.add-courses');
    }

    // Méthode pour obtenir le libellé d'un niveau de difficulté
    public function getDifficultyLabel($value)
    {
        return $this->difficultyLevels[$value] ?? $value;
    }
}


