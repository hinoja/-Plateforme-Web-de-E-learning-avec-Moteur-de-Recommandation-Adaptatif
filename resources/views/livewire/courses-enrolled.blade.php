<div>
    <!-- Student Courses -->
    <div class="student-courses">
        <div class="card-info">
            <div class="settings-menu p-0">
                <!-- Search and Filters -->
                <div class="settings-search mb-3">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" wire:model.debounce.300ms="search" class="form-control"
                                    placeholder="Rechercher un cours...">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="button">
                                        <i class="feather-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <select wire:model="statusFilter" class="form-select">
                                        <option value="all">Tous les statuts</option>
                                        <option value="not_started">Non commencé</option>
                                        <option value="in_progress">En cours</option>
                                        <option value="completed">Terminé</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <select wire:model="sortBy" class="form-select">
                                        <option value="newest">Plus récents</option>
                                        <option value="oldest">Plus anciens</option>
                                        <option value="title_asc">Titre (A-Z)</option>
                                        <option value="title_desc">Titre (Z-A)</option>
                                        <option value="progress">Progression</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Status Tabs -->
                <div class="student-menus">
                    {{-- <ul>
                        <li class="{{ $statusFilter === 'all' ? 'active' : '' }}">
                            <a wire:click.prevent="$set('statusFilter', 'all')" href="#">
                                Tous les cours <span>{{ $allCount }}</span>
                            </a>
                        </li>
                        <li class="{{ $statusFilter === 'in_progress' ? 'active' : '' }}">
                            <a wire:click.prevent="$set('statusFilter', 'in_progress')" href="#">
                                En cours <span>{{ $inProgressCount }}</span>
                            </a>
                        </li>
                        <li class="{{ $statusFilter === 'completed' ? 'active' : '' }}">
                            <a wire:click.prevent="$set('statusFilter', 'completed')" href="#">
                                Terminés <span>{{ $completedCount }}</span>
                            </a>
                        </li>
                    </ul> --}}
                </div>

                <!-- Course Grid -->
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="enrolled-courses">
                        @if($enrollments->isEmpty())
                            <div class="alert alert-info">
                                <p class="mb-0">Vous n'êtes inscrit à aucun cours pour le moment.</p>
                                <a href="{{ route('courses.index') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-search me-1"></i> Découvrir des cours
                                </a>
                            </div>
                        @else
                            <div class="row g-4">
                                @foreach($enrollments as $enrollment)
                                    @php
                                        $course = optional($enrollment->course);
                                        $instructor = optional(optional($course->instructor)->user);
                                    @endphp
                                    <div class="col-lg-4 col-md-6 d-flex">
                                        <div class="card shadow-sm border-0 w-100 h-100">
                                            <a href="{{ route('courses.show', $course->slug ?? '#') }}" class="position-relative">
                                                <img class="card-img-top rounded-top" alt="{{ $course->title }}"
                                                    src="{{ asset($course->image ?? 'assets/img/default-course.jpg') }}"
                                                    style="height: 180px; object-fit: cover;">
                                                @if($course->price > 0)
                                                    <span class="badge bg-primary position-absolute top-0 end-0 m-2">
                                                        ${{ $course->price }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-success position-absolute top-0 end-0 m-2">
                                                        GRATUIT
                                                    </span>
                                                @endif
                                            </a>
                                            <div class="card-body d-flex flex-column">
                                                <h5 class="card-title mb-2">
                                                    <a href="{{ route('courses.show', $course->slug ?? '#') }}" class="text-dark text-decoration-none">
                                                        {{ $course->title }}
                                                    </a>
                                                </h5>
                                                {{-- Catégorie (optionnel, peut être masqué si non pertinent) --}}
                                                {{-- <span class="badge bg-light text-muted mb-2">{{ optional($course->category)->name ?? 'N/A' }}</span> --}}

                                                {{-- Barre de progression --}}
                                                <div class="progress mb-2" style="height: 6px;">
                                                    <div class="progress-bar bg-success" role="progressbar"
                                                        style="width: {{ $enrollment->progress ?? 0 }}%;" aria-valuenow="{{ $enrollment->progress ?? 0 }}"
                                                        aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <small class="text-muted mb-2">{{ $enrollment->progress ?? 0 }}% terminé</small>

                                                {{-- Durée du cours (affiché si pertinent) --}}
                                                @if($course->duration)
                                                    <div class="mb-2">
                                                        <i class="feather-clock me-1"></i>
                                                        <span class="text-muted">{{ $course->duration }}</span>
                                                    </div>
                                                @endif

                                                {{-- Instructeur (affiché si pertinent) --}}
                                                <div class="d-flex align-items-center mt-auto">
                                                    <img src="{{ asset($instructor->avatar ?? 'assets/img/user/user1.jpg') }}"
                                                        alt="{{ $instructor->name ?? 'Instructeur' }}"
                                                        class="rounded-circle me-2" width="36" height="36">
                                                    <div>
                                                        <small class="fw-semibold">{{ $instructor->name ?? 'Instructeur' }}</small>
                                                    </div>
                                                    <a href="{{ route('courses.show', $course->slug ?? '#') }}"
                                                        class="btn btn-outline-primary btn-sm ms-auto">
                                                        Continuer
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Pagination -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="pagination-tab d-flex justify-content-center">
                                        {{ $enrollments->links() }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Student Courses -->
</div>

