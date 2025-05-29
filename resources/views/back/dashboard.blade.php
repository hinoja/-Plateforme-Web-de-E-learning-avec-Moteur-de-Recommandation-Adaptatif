@extends('layouts.back')
@section('title', __('Tableau de bord'))
@section('breadcrumb', __('Tableau de bord'))



@section('content')
    <!-- Page Content -->
    <div class="page-content">
        <div class="container">
            <div class="row">

                <!-- sidebar -->
                @include('back.sidebar')
                <!-- /Sidebar -->
                <div class="col-xl-9 col-lg-9">
                    <!-- Overview Section -->
                    <div class="row">
                        <div class="col-xl-3 col-sm-6 col-12 d-flex">
                            <div class="card bg-comman w-100">
                                <div class="card-body">
                                    <div class="db-widgets d-flex justify-content-between align-items-center">
                                        <div class="db-info">
                                            <h6>Total Cours</h6>
                                            <h3>{{ $total_courses }}</h3>
                                        </div>
                                        <div class="db-icon">
                                            <i class="fas fa-book-open"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 col-12 d-flex">
                            <div class="card bg-comman w-100">
                                <div class="card-body">
                                    <div class="db-widgets d-flex justify-content-between align-items-center">
                                        <div class="db-info">
                                            <h6>Cours Publiés</h6>
                                            <h3>{{ $published_courses_count }}</h3>
                                        </div>
                                        <div class="db-icon">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 col-12 d-flex">
                            <div class="card bg-comman w-100">
                                <div class="card-body">
                                    <div class="db-widgets d-flex justify-content-between align-items-center">
                                        <div class="db-info">
                                            <h6>Total Apprenants</h6>
                                            <h3>{{ $total_students }}</h3>
                                        </div>
                                        <div class="db-icon">
                                            <i class="fas fa-user-graduate"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 col-12 d-flex">
                            <div class="card bg-comman w-100">
                                <div class="card-body">
                                    <div class="db-widgets d-flex justify-content-between align-items-center">
                                        <div class="db-info">
                                            <h6>Total Formateurs</h6>
                                            <h3>{{ $total_instructors }}</h3>
                                        </div>
                                        <div class="db-icon">
                                            <i class="fas fa-chalkboard-teacher"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Overview Section -->

                    <!-- Course Statistics -->
                    <div class="row">
                        <div class="col-md-12 col-lg-6">
                            <div class="card card-chart">
                                <div class="card-header">
                                    <h5 class="card-title">Statistiques des cours par niveau</h5>
                                </div>
                                <div class="card-body">
                                    <div id="difficultyChart"></div>
                                    <div class="row mt-4">
                                        <div class="col-md-4 text-center">
                                            <div class="d-flex align-items-center justify-content-center mb-2">
                                                <span class="badge bg-success me-2">&nbsp;</span>
                                                <span>Débutant</span>
                                            </div>
                                            <h4>{{ $beginner_courses_count }}</h4>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <div class="d-flex align-items-center justify-content-center mb-2">
                                                <span class="badge bg-warning me-2">&nbsp;</span>
                                                <span>Intermédiaire</span>
                                            </div>
                                            <h4>{{ $intermediate_courses_count }}</h4>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <div class="d-flex align-items-center justify-content-center mb-2">
                                                <span class="badge bg-danger me-2">&nbsp;</span>
                                                <span>Avancé</span>
                                            </div>
                                            <h4>{{ $advanced_courses_count }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-6">
                            <div class="card card-chart">
                                <div class="card-header">
                                    <h5 class="card-title">Statistiques des cours par statut</h5>
                                </div>
                                <div class="card-body">
                                    <div id="statusChart"></div>
                                    <div class="row mt-4">
                                        <div class="col-md-4 text-center">
                                            <div class="d-flex align-items-center justify-content-center mb-2">
                                                <span class="badge bg-primary me-2">&nbsp;</span>
                                                <span>Publiés</span>
                                            </div>
                                            <h4>{{ $published_courses_count }}</h4>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <div class="d-flex align-items-center justify-content-center mb-2">
                                                <span class="badge bg-secondary me-2">&nbsp;</span>
                                                <span>Brouillons</span>
                                            </div>
                                            <h4>{{ $draft_courses_count }}</h4>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <div class="d-flex align-items-center justify-content-center mb-2">
                                                <span class="badge bg-info me-2">&nbsp;</span>
                                                <span>En attente</span>
                                            </div>
                                            <h4>{{ $pending_courses_count }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Course Statistics -->

                    <!-- Recent Courses -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Cours récents</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table align-middle table-borderless mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th class="text-uppercase text-secondary fw-bold small">Cours</th>
                                                    <th class="text-uppercase text-secondary fw-bold small">Formateur</th>
                                                    <th class="text-uppercase text-secondary fw-bold small">Catégorie</th>
                                                    <th class="text-uppercase text-secondary fw-bold small">Niveau</th>
                                                    <th class="text-uppercase text-secondary fw-bold small">Créé le</th>
                                                    <th class="text-uppercase text-secondary fw-bold small">Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($recent_courses as $course)
                                                    <tr class="shadow-sm rounded-3 mb-2 bg-white">
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <a href="{{ route('courses.show', $course->slug) }}"
                                                                    class="me-3">
                                                                    <img src="{{ $course->image }}" alt="Course Image"
                                                                        class="rounded-3"
                                                                        style="width: 56px; height: 56px; object-fit: cover; box-shadow: 0 2px 8px rgba(0,0,0,0.07);">
                                                                </a>
                                                                <div>
                                                                    <a href="{{ route('courses.show', $course->slug) }}"
                                                                        class="fw-semibold text-dark text-decoration-none">
                                                                        {{ Str::limit($course->title, 40) }}
                                                                    </a>
                                                                    <div class="small text-muted mt-1">
                                                                        {{ $course->category->name ?? 'N/A' }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar avatar-sm me-2 bg-light border rounded-circle d-flex align-items-center justify-content-center"
                                                                    style="width:32px;height:32px;">
                                                                    <i class="fas fa-user text-secondary"></i>
                                                                </div>
                                                                <span
                                                                    class="fw-medium">{{ $course->instructor->user->name ?? 'N/A' }}</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-normal">
                                                                {{ $course->category->name ?? 'N/A' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if ($course->difficulty_level == 'beginner')
                                                                <span
                                                                    class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-medium">Débutant</span>
                                                            @elseif($course->difficulty_level == 'intermediate')
                                                                <span
                                                                    class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-medium">Intermédiaire</span>
                                                            @elseif($course->difficulty_level == 'advanced')
                                                                <span
                                                                    class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-medium">Avancé</span>
                                                            @else
                                                                <span
                                                                    class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill fw-medium">Non
                                                                    défini</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span
                                                                class="text-muted small">{{ $course->created_at->format('d/m/Y') }}</span>
                                                        </td>
                                                        <td>
                                                            @if ($course->published_at)
                                                                <span
                                                                    class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-medium">Publié</span>
                                                            @elseif($course->status == 'pending')
                                                                <span
                                                                    class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-medium">En
                                                                    attente</span>
                                                            @else
                                                                <span
                                                                    class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill fw-medium">Brouillon</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-5 text-muted">Aucun cours
                                                            récent</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Recent Courses -->
                </div>
            </div>


        </div>
    </div>
    </div>
    <!-- /Page Content -->
@endsection






@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // Graphique des niveaux de difficulté
        var difficultyOptions = {
            series: [
                {{ $beginner_courses_count }},
                {{ $intermediate_courses_count }},
                {{ $advanced_courses_count }}
            ],
            chart: {
                type: 'donut',
                height: 250
            },
            labels: ['Débutant', 'Intermédiaire', 'Avancé'],
            colors: ['#28a745', '#ffc107', '#dc3545'],
            legend: {
                position: 'bottom'
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        height: 200
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        var difficultyChart = new ApexCharts(document.querySelector("#difficultyChart"), difficultyOptions);
        difficultyChart.render();

        // Graphique des statuts de cours
        var statusOptions = {
            series: [
                {{ $published_courses_count }},
                {{ $draft_courses_count }},
                {{ $pending_courses_count }}
            ],
            chart: {
                type: 'donut',
                height: 250
            },
            labels: ['Publiés', 'Brouillons', 'En attente'],
            colors: ['#007bff', '#6c757d', '#17a2b8'],
            legend: {
                position: 'bottom'
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        height: 200
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        var statusChart = new ApexCharts(document.querySelector("#statusChart"), statusOptions);
        statusChart.render();
    </script>
@endpush
