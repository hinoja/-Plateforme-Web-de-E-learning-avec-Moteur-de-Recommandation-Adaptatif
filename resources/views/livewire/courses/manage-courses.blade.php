<div class="row">
    <!-- Sidebar avec Filtres -->
    <div class="col-lg-3 theiaStickySidebar">
        <div class="filter-clear">
            <div class="clear-filter d-flex align-items-center mb-4">
                <h4><i class="feather-filter me-2"></i>Filtres</h4>
                <div class="clear-text ms-auto">
                    <p wire:click="clearFilters" class="text-primary" style="cursor: pointer;">EFFACER</p>
                </div>
            </div>

            <!-- Filtre par Catégories -->
            <div class="card search-filter mb-4 shadow-sm">
                <div class="card-body">
                    <div class="filter-widget mb-0">
                        <div class="categories-head d-flex align-items-center mb-3">
                            <h4>Catégories de cours</h4>
                            <i class="fas fa-angle-down ms-auto"></i>
                        </div>
                        <div class="filter-checkboxes">
                            @foreach ($categories as $category)
                                <label class="custom_check mb-2">
                                    <input type="checkbox" wire:model.live="selectedCategories"
                                        value="{{ $category->id }}">
                                    <span class="checkmark"></span>
                                    {{ $category->name }} ({{ $category->courses_count }})
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtre par Instructeurs -->
            <div class="card search-filter mb-4 shadow-sm">
                <div class="card-body">
                    <div class="filter-widget mb-0">
                        <div class="categories-head d-flex align-items-center mb-3">
                            <h4>Formateurs</h4>
                            <i class="fas fa-angle-down ms-auto"></i>
                        </div>
                        <div class="filter-checkboxes">
                            @foreach ($instructors as $instructor)
                                <label class="custom_check mb-2">
                                    <input type="checkbox" wire:model.live="selectedInstructors"
                                        value="{{ $instructor->id }}">
                                    <span class="checkmark"></span>
                                    {{ $instructor->user->first_name }} ({{ $instructor->courses_count }})
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtre par Niveau -->
            <div class="card search-filter mb-4 shadow-sm">
                <div class="card-body">
                    <div class="filter-widget mb-0">
                        <div class="categories-head d-flex align-items-center mb-3">
                            <h4>Niveau de difficulté</h4>
                            <i class="fas fa-angle-down ms-auto"></i>
                        </div>
                        <div class="filter-checkboxes">
                            @foreach ($difficultyLevels as $value => $label)
                                <label class="custom_check mb-2">
                                    <input type="checkbox" wire:model.live="selectedLevels" value="{{ $value }}">
                                    <span class="checkmark"></span>
                                    {{ $label }}
                                    @if ($value === 'beginner')
                                        ({{ $beginnerCoursesCount }})
                                    @elseif ($value === 'intermediate')
                                        ({{ $intermediateCoursesCount }})
                                    @elseif ($value === 'advanced')
                                        ({{ $advancedCoursesCount }})
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtre par Prix -->
            <div class="card search-filter mb-4 shadow-sm">
                <div class="card-body">
                    <div class="filter-widget mb-0">
                        <div class="categories-head d-flex align-items-center mb-3">
                            <h4>Prix</h4>
                            <i class="fas fa-angle-down ms-auto"></i>
                        </div>
                        <div class="filter-checkboxes">
                            <label class="custom_check mb-2">
                                <input type="radio" wire:model.live="selectedPrice" value="">
                                <span class="checkmark"></span>
                                Tous les prix
                            </label>
                            <label class="custom_check mb-2">
                                <input type="radio" wire:model.live="selectedPrice" value="free">
                                <span class="checkmark"></span>
                                Gratuit
                            </label>
                            <label class="custom_check mb-2">
                                <input type="radio" wire:model.live="selectedPrice" value="paid">
                                <span class="checkmark"></span>
                                Payant
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu Principal : Liste des Cours -->
    <div class="col-lg-9">
        <!-- Barre de Filtrage Supérieure -->
        <div class="showing-list mb-4 bg-light p-3 rounded">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="view-icons me-3">
                            <a href="javascript:void(0)" class="grid-view active btn btn-sm btn-outline-secondary"><i
                                    class="feather-grid"></i></a>
                            <a href="javascript:void(0)" class="list-view btn btn-sm btn-outline-secondary"><i
                                    class="feather-list"></i></a>
                        </div>
                        <div class="show-result">
                            <h4>Affichage {{ $courses->firstItem() ?? 0 }}-{{ $courses->lastItem() ?? 0 }} sur
                                {{ $totalCourses }} résultats</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="show-filter add-course-info">
                        <div class="row gx-2 align-items-center">
                            <div class="col-md-6">
                                <div class="search-group position-relative">
                                    <i class="feather-search position-absolute"
                                        style="top: 50%; left: 10px; transform: translateY(-50%);"></i>
                                    <input type="text" class="form-control ps-4"
                                        wire:model.live.debounce.300ms="search" placeholder="Rechercher des cours">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-block select-form mb-0">
                                    <select class="form-select" wire:model.live="sortBy">
                                        <option value="newest">Récemment publiés</option>
                                        <option value="oldest">Plus anciens</option>
                                        <option value="price_low">Prix croissant</option>
                                        <option value="price_high">Prix décroissant</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grille des Cours -->
        <div class="row">
            @forelse ($courses as $course)
                <div class="col-lg-4 col-md-6 d-flex mb-4">
                    <div class="course-box course-design w-100 transition-hover">
                        <div class="product">
                            <div class="product-img position-relative">
                                <a href="{{ route('courses.show', $course->slug) }}">
                                    <img class="img-fluid" alt="{{ $course->title }}"
                                        src="{{ asset($course->image) }}" loading="lazy">
                                </a>
                                <div class="price">
                                    @if ($course->price > 0)
                                        <h3>${{ $course->price }}
                                            @if ($course->original_price > $course->price)
                                                <span>${{ $course->original_price }}</span>
                                            @endif
                                        </h3>
                                    @else
                                        <h3 class="free-color">GRATUIT</h3>
                                    @endif
                                </div>
                            </div>
                            <div class="product-content p-3">
                                <div class="course-group d-flex justify-content-between align-items-center">
                                    <div class="course-group-img d-flex align-items-center">
                                        <a href="javascript:void(0)">
                                            <img src="{{ $course->instructor->avatar ?? asset('assets/img/user/user1.jpg') }}"
                                                alt="Instructeur" class="img-fluid rounded-circle"
                                                style="width: 40px; height: 40px;">
                                        </a>
                                        <div class="course-name ms-2">
                                            <h4><a
                                                    href="javascript:void(0)">{{ $course->instructor->name ?? 'Instructeur' }}</a>
                                            </h4>
                                            <p class="text-muted">Instructeur</p>
                                        </div>
                                    </div>
                                    <div class="course-share">
                                        <a href="javascript:void(0)" data-bs-toggle="tooltip"
                                            title="Ajouter aux favoris"><i class="fa-regular fa-heart"></i></a>
                                    </div>
                                </div>
                                <h3 class="title instructor-text mt-2">
                                    <a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
                                </h3>
                                <div class="course-info d-flex align-items-center mt-2">
                                    <div class="rating-img d-flex align-items-center">
                                        <i class="fas fa-book-open text-primary me-1"></i>
                                        <p>{{ $course->lessons_count ?? 0 }} leçons</p>
                                    </div>
                                    <div class="course-view d-flex align-items-center ms-3">
                                        <i class="fas fa-clock text-primary me-1"></i>
                                        <p>{{ $course->duration ?? '0h' }}</p>
                                    </div>
                                </div>
                                <div class="rating mt-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= round($course->ratings_avg_rating ?? 0) ? 'filled' : '' }}"></i>
                                    @endfor
                                    <span class="d-inline-block average-rating">
                                        {{ number_format($course->ratings_avg_rating ?? 0, 1) }}
                                        ({{ $course->ratings_count ?? 0 }})
                                    </span>
                                </div>
                                {{-- <div class="all-btn mt-3">
                                    <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-primary w-100">Voir le cours</a>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Aucun cours trouvé. Veuillez modifier vos critères de recherche.
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="row">
            <div class="col-md-12">
                <div class="pagination-block d-flex justify-content-center mt-4">
                    {{ $courses->links('vendor.livewire.bootstrap') }}
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endpush



