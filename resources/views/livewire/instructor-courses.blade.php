
    <!-- Instructor Courses -->
    <div class="col-xl-9 col-lg-9">
        <div class="settings-widget card-info">
            <div class="settings-menu p-0">
                <div class="profile-heading">
                    <h3>Mes Cours</h3>
                    <p>Gérez vos cours et leurs mises à jour</p>
                </div>

                <div class="checkout-form pb-2 ">
                     <!-- Search and Filter -->
                  <div class="settings-search mb-4 px-3">
                    <div class="row align-items-center filter-section">
                        <div class="col-md-6 col-sm-12 mb-2">
                            <div class="input-group search-input-group">
                                <input type="text" wire:model.debounce.300ms="search" class="form-control"
                                    placeholder="Rechercher un cours..." aria-label="Rechercher un cours">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="button" aria-label="Rechercher">
                                        <i class="feather-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-2">
                            <div class="d-flex justify-content-md-end justify-content-start">
                                <div class="dropdown me-2">
                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                                        id="statusFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        @if($statusFilter === 'all')
                                        Tous les statuts
                                        @elseif($statusFilter === 'published')
                                        Publiés
                                        @elseif($statusFilter === 'pending')
                                        En attente
                                        @elseif($statusFilter === 'draft')
                                        Brouillons
                                        @endif
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="statusFilterDropdown">
                                        <li><a class="dropdown-item" href="#"
                                                wire:click.prevent="$set('statusFilter', 'all')">Tous ({{
                                                $publishedCount + $pendingCount + $draftCount }})</a></li>
                                        <li><a class="dropdown-item" href="#"
                                                wire:click.prevent="$set('statusFilter', 'published')">Publiés ({{
                                                $publishedCount }})</a></li>
                                        <li><a class="dropdown-item" href="#"
                                                wire:click.prevent="$set('statusFilter', 'pending')">En attente ({{
                                                $pendingCount }})</a></li>
                                        <li><a class="dropdown-item" href="#"
                                                wire:click.prevent="$set('statusFilter', 'draft')">Brouillons ({{
                                                $draftCount }})</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                   <!-- Sort Options -->
                   <div class="row mb-4">
                    <div class="col-md-6 col-sm-6 mb-2">
                        <div class="form-group">
                            <label class="form-label">Trier par :</label>
                            <select class="form-select" wire:model="sortBy">
                                <option value="newest">Plus récents</option>
                                <option value="oldest">Plus anciens</option>
                                <option value="popular">Popularité</option>
                                <option value="title_asc">Titre (A-Z)</option>
                                <option value="title_desc">Titre (Z-A)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 mb-2">
                        <div class="form-group">
                            <label class="form-label">Afficher :</label>
                            <select class="form-select" wire:model="perPage">
                                <option value="6">6 par page</option>
                                <option value="12">12 par page</option>
                                <option value="24">24 par page</option>
                            </select>
                        </div>
                    </div>
                </div>


                    <div class="tab-content">
                        <div class="tab-pane fade show active">
                            <div class="row">
                                @forelse ($courses as $course)
                                    {{-- <div class="row"> --}}
                                    <!-- Course Grid -->
                                    <div class="col-xxl-4 col-md-6 d-flex">
                                        <div class="course-box flex-fill shadow-sm rounded">
                                            <div class="product">
                                                <div class="product-img position-relative">
                                                    <a href="{{ route('courses.show', $course->slug) }}">
                                                        <img class="img-fluid rounded-top" alt="{{ $course->title }}"
                                                            src="{{ asset($course->image) }}" loading="lazy">
                                                    </a>
                                                    <div class="position-absolute top-0 start-0 m-2">
                                                        <span
                                                            class="badge
                                                            {{ $course->status === 'published'
                                                                ? 'bg-success'
                                                                : ($course->status === 'pending'
                                                                    ? 'bg-warning'
                                                                    : 'bg-secondary') }}">
                                                            {{ ucfirst($course->status) }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="product-content p-3 flex-grow-1 d-flex flex-column">
                                                    <h3 class="title instructor-text mb-2">
                                                        <a href="{{ route('courses.show', $course->slug) }}"
                                                            class="text-dark">{{ Str::limit($course->title, 50) }}</a>
                                                    </h3>
                                                    <div class="course-info d-flex align-items-center mb-3">
                                                        <div class="course-view d-flex align-items-center">
                                                            <img src="{{ asset('assets/img/icon/icon-02.svg') }}"
                                                                alt="Étudiants" class="me-1" style="width: 16px;">
                                                            <p>{{ $course->enrollments_count ?? 0 }} Étudiants</p>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="d-flex justify-content-between align-items-center mt-auto">
                                                        <div>
                                                            <small class="text-muted">
                                                                Créé le {{ $course->created_at->format('d/m/Y') }}
                                                            </small>
                                                        </div>
                                                        <div class="dropdown">
                                                            <a href="#"
                                                                class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                                data-bs-toggle="dropdown"
                                                                aria-label="Actions sur le cours">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                {{-- <a class="dropdown-item"
                                                                href="{{ route('instructor.courses.edit', $course->id) }}"> --}}
                                                                <i class="feather-edit text-primary me-1"></i>
                                                                Modifier
                                                                </a>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('instructor.courses.students', $course->id) }}">
                                                                    <i class="feather-users text-warning me-1"></i>
                                                                    Étudiants
                                                                </a>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('instructor.courses.stats', $course->id) }}">
                                                                    <i
                                                                        class="feather-bar-chart-2 text-success me-1"></i>
                                                                    Statistiques
                                                                </a>
                                                                @if ($course->status === 'draft')
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item text-success" href="#"
                                                                        onclick="event.preventDefault(); document.getElementById('publish-form-{{ $course->id }}').submit();">
                                                                        <i class="feather-check-circle me-1"></i>
                                                                        Publier
                                                                    </a>
                                                                    <form id="publish-form-{{ $course->id }}"
                                                                        action="{{ route('instructor.courses.publish', $course->id) }}"
                                                                        method="POST" style="display: none;">
                                                                        @csrf
                                                                    </form>
                                                                @endif
                                                                <!-- Ajout du formulaire pour dépublier -->
                                                                <a class="dropdown-item text-warning" href="#"
                                                                    onclick="event.preventDefault(); document.getElementById('unpublish-form-{{ $course->id }}').submit();">
                                                                    <i class="feather-eye-off me-1"></i>
                                                                    Dépublier
                                                                </a>
                                                                <form id="unpublish-form-{{ $course->id }}"
                                                                    action="{{ route('instructor.courses.unpublish', $course->id) }}"
                                                                    method="POST" style="display: none;">
                                                                    @csrf
                                                                </form>
                                                                <div class="dropdown-divider"></div>
                                                                <a class="dropdown-item text-danger" href="#"
                                                                    onclick="event.preventDefault(); confirmDelete({{ $course->id }})">
                                                                    <i class="feather-trash me-1"></i> Supprimer
                                                                </a>
                                                                <form id="delete-form-{{ $course->id }}"
                                                                    action="{{ route('instructor.courses.destroy', $course->id) }}"
                                                                    method="POST" style="display: none;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /Course Grid -->

                                    {{-- </div> --}}
                                @empty
                                    <div class="col-12">
                                        <div class="no-courses-message">
                                            <i class="feather-info-circle mb-3"></i>
                                            <h4 class="mb-2">Aucun cours trouvé</h4>
                                            <p class="mb-3">Vous n'avez pas encore créé de cours.</p>
                                            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                                                <i class="feather-plus me-1"></i> Créer votre premier cours
                                            </a>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    {{-- </div> --}}

                    <!-- Pagination -->
                    @if ($courses->hasPages())
                        <div class="row px-3 ">
                            <div class="col-md-12">
                                <div class="pagination-tab d-flex justify-content-center">
                                    {{ $courses->links() }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <!-- /Instructor Courses -->

        <!-- Delete Confirmation Modal -->
        <script>
            function confirmDelete(courseId) {
                Swal.fire({
                    title: 'Êtes-vous sûr ?',
                    text: "Cette action est irréversible !",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Oui, supprimer !',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + courseId).submit();
                    }
                });
            }
        </script>

</div>

