<div class="course-creation-container">
    <!-- Barre de progression -->
    <div class="progress mb-4">
        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
    </div>

    <!-- Messages d'alerte -->
    @if($successMessage)
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $successMessage }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errorMessage)
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errorMessage }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Formulaire -->
    <div class="card shadow-sm">
        <div class="card-body">
            <form wire:submit.prevent="saveCourse">
                <!-- Étape 1 -->
                <div class="step-content {{ $currentStep == 1 ? 'd-block' : 'd-none' }}">
                    <h3 class="card-title mb-4">Informations de base</h3>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="title" class="form-label fw-bold">Titre du cours <span class="text-danger">*</span></label>
                            <input type="text" id="title" class="form-control @error('title') is-invalid @enderror" wire:model.lazy="title" placeholder="Ex: Développement Web avec Laravel">
                            <small class="form-text text-muted">Un titre accrocheur attire plus d’élèves.</small>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-bold">Catégorie <span class="text-danger">*</span></label>
                            <select id="category_id" class="form-select @error('category_id') is-invalid @enderror" wire:model="category_id">
                                <option value="">Sélectionner une catégorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="difficulty_level" class="form-label fw-bold">Niveau <span class="text-danger">*</span></label>
                            <select id="difficulty_level" class="form-select @error('difficulty_level') is-invalid @enderror" wire:model="difficulty_level">
                                <option value="">Sélectionnez un niveau</option>
                                @foreach($difficultyLevels as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('difficulty_level') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="description" class="form-label fw-bold">Description courte <span class="text-danger">*</span></label>
                            <textarea id="description" class="form-control @error('description') is-invalid @enderror" wire:model.lazy="description" rows="3" placeholder="Décrivez brièvement votre cours"></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Prérequis</label>
                            @foreach($requirements as $index => $requirement)
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control @error('requirements.' . $index) is-invalid @enderror" wire:model.defer="requirements.{{ $index }}" placeholder="Ex: Connaissance de base en HTML">
                                    <button type="button" class="btn btn-outline-danger" wire:click.prevent="removeRequirement({{ $index }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @error('requirements.' . $index) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            @endforeach
                            <button type="button" class="btn btn-outline-primary" wire:click.prevent="addRequirement">Ajouter un prérequis</button>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="content" class="form-label fw-bold">Contenu détaillé <span class="text-danger">*</span></label>
                            <textarea id="content" class="form-control @error('content') is-invalid @enderror" wire:model.lazy="content" rows="5"></textarea>
                            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <!-- Étape 2 -->
                <div class="step-content {{ $currentStep == 2 ? 'd-block' : 'd-none' }}">
                    <h3 class="card-title mb-4">Médias et prix</h3>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="temp_image" class="form-label fw-bold">Image de couverture</label>
                            <input type="file" id="temp_image" class="form-control @error('temp_image') is-invalid @enderror" wire:model="temp_image">
                            @if($temp_image)
                                <img src="{{ $temp_image->temporaryUrl() }}" alt="Aperçu" class="img-fluid mt-2 rounded" style="max-height: 150px;">
                            @elseif($image)
                                <img src="{{ asset('storage/' . $image) }}" alt="Image actuelle" class="img-fluid mt-2 rounded" style="max-height: 150px;">
                            @endif
                            @error('temp_image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="temp_file" class="form-label fw-bold">Fichier du cours</label>
                            <input type="file" id="temp_file" class="form-control @error('temp_file') is-invalid @enderror" wire:model="temp_file">
                            @if($file)
                                <small class="form-text text-muted">Fichier actuel : {{ basename($file) }}</small>
                            @endif
                            @error('temp_file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="url_tutorials" class="form-label fw-bold">URL de la vidéo</label>
                            <input type="text" id="url_tutorials" class="form-control @error('url_tutorials') is-invalid @enderror" wire:model.lazy="url_tutorials" placeholder="Ex: https://youtube.com/...">
                            @if($url_tutorials)
                                <iframe src="{{ $url_tutorials }}" class="mt-2" style="width: 100%; height: 200px;" allowfullscreen></iframe>
                            @endif
                            @error('url_tutorials') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="price" class="form-label fw-bold">Prix <span class="text-danger">*</span></label>
                            <input type="number" id="price" class="form-control @error('price') is-invalid @enderror" wire:model.lazy="price" step="0.01" min="0">
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="original_price" class="form-label fw-bold">Prix original</label>
                            <input type="number" id="original_price" class="form-control @error('original_price') is-invalid @enderror" wire:model.lazy="original_price" step="0.01" min="0">
                            @error('original_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="duration" class="form-label fw-bold">Durée (min) <span class="text-danger">*</span></label>
                            <input type="number" id="duration" class="form-control @error('duration') is-invalid @enderror" wire:model.lazy="duration" min="0">
                            @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="language" class="form-label fw-bold">Langue <span class="text-danger">*</span></label>
                            <select id="language" class="form-select @error('language') is-invalid @enderror" wire:model="language">
                                @foreach($languageOptions as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                            @error('language') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tags" class="form-label fw-bold">Tags <span class="text-danger">*</span></label>
                            <select id="tags" class="form-select @error('selectedTags') is-invalid @enderror" wire:model="selectedTags" multiple>
                                @foreach($availableTags as $tag)
                                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                                @endforeach
                            </select>
                            @error('selectedTags') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <!-- Étape 3 -->
                <div class="step-content {{ $currentStep == 3 ? 'd-block' : 'd-none' }}">
                    <h3 class="card-title mb-4">Publication</h3>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="instructor_id" class="form-label fw-bold">Instructeur <span class="text-danger">*</span></label>
                            <select id="instructor_id" class="form-select @error('instructor_id') is-invalid @enderror" wire:model="instructor_id">
                                <option value="">Sélectionner un instructeur</option>
                                @foreach($instructors as $instructor)
                                    <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                                @endforeach
                            </select>
                            @error('instructor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-bold">Statut <span class="text-danger">*</span></label>
                            <select id="status" class="form-select @error('status') is-invalid @enderror" wire:model="status">
                                <option value="draft">Brouillon</option>
                                <option value="pending">En attente</option>
                                <option value="published">Publié</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="published_at" class="form-label fw-bold">Date de publication <span class="text-danger">*</span></label>
                            <input type="date" id="published_at" class="form-control @error('published_at') is-invalid @enderror" wire:model.lazy="published_at">
                            @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="rating" class="form-label fw-bold">Note initiale</label>
                            <input type="number" id="rating" class="form-control @error('rating') is-invalid @enderror" wire:model.lazy="rating" step="0.1" min="0" max="5">
                            @error('rating') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <h5>Récapitulatif</h5>
                        <p><strong>Titre :</strong> {{ $title ?? 'Non défini' }}</p>
                        <p><strong>Catégorie :</strong> {{ $category_id ? $categories->find($category_id)->name ?? 'Non définie' : 'Non définie' }}</p>
                        <p><strong>Niveau :</strong> {{ $difficulty_level ? $difficultyLevels[$difficulty_level] ?? 'Non défini' : 'Non défini' }}</p>
                        <p><strong>Prix :</strong> {{ $price }} {{ config('app.currency_symbol', 'DH') }}</p>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-outline-secondary {{ $currentStep == 1 ? 'invisible' : '' }}" wire:click.prevent="previousStep">
                        <i class="fas fa-arrow-left me-1"></i> Précédent
                    </button>
                    @if($currentStep < $totalSteps)
                        <button type="button" class="btn btn-primary" wire:click.prevent="nextStep">
                            Suivant <i class="fas fa-arrow-right ms-1"></i>
                        </button>
                    @else
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Enregistrer
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .course-creation-container { max-width: 900px; margin: 0 auto; padding: 20px; }
    .card { border: none; border-radius: 10px; }
    .progress { height: 8px; background-color: #e9ecef; }
    .form-label { font-size: 1rem; }
    .btn-primary { background-color: #007bff; border: none; }
    .btn-primary:hover { background-color: #0056b3; }
    .btn-success { background-color: #28a745; border: none; }
    .btn-success:hover { background-color: #218838; }
    .step-content { animation: fadeIn 0.3s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>
@endpush




