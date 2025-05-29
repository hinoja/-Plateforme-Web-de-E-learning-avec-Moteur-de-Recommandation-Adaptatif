@extends('layouts.back')

@section('title', 'Statistiques')

@section('content')
<div class="content container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row">
            <div class="col">
                <h3 class="page-title">Statistiques</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item active">Statistiques</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- /Page Header -->

    <!-- Statistics Overview -->
    <div class="row">
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <div class="card bg-comman w-100">
                <div class="card-body">
                    <div class="db-widgets d-flex justify-content-between align-items-center">
                        <div class="db-info">
                            <h6>Total Cours</h6>
                            <h3>{{ $stats['total_courses'] }}</h3>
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
                            <h3>{{ $stats['published_courses_count'] }}</h3>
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
                            <h3>{{ $stats['total_learners'] }}</h3>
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
                            <h3>{{ $stats['total_instructors'] }}</h3>
                        </div>
                        <div class="db-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Statistics Overview -->

    <!-- Detailed Statistics -->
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
                            <h4>{{ $stats['beginner_courses_count'] }}</h4>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <span class="badge bg-warning me-2">&nbsp;</span>
                                <span>Intermédiaire</span>
                            </div>
                            <h4>{{ $stats['intermediate_courses_count'] }}</h4>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <span class="badge bg-danger me-2">&nbsp;</span>
                                <span>Avancé</span>
                            </div>
                            <h4>{{ $stats['advanced_courses_count'] }}</h4>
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
                            <h4>{{ $stats['published_courses_count'] }}</h4>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <span class="badge bg-secondary me-2">&nbsp;</span>
                                <span>Brouillons</span>
                            </div>
                            <h4>{{ $stats['draft_courses_count'] }}</h4>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="d-flex align-items-center justify-content-center mb-2">
                                <span class="badge bg-info me-2">&nbsp;</span>
                                <span>En attente</span>
                            </div>
                            <h4>{{ $stats['pending_courses_count'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enrollment Statistics -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-chart">
                <div class="card-header">
                    <h5 class="card-title">Inscriptions mensuelles</h5>
                </div>
                <div class="card-body">
                    <div id="enrollmentChart" style="height: 300px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Courses -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Cours les plus populaires</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-center mb-0">
                            <thead>
                                <tr>
                                    <th>Cours</th>
                                    <th>Formateur</th>
                                    <th>Catégorie</th>
                                    <th>Inscriptions</th>
                                    <th>Note moyenne</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stats['top_courses'] as $course)
                                <tr>
                                    <td>
                                        <h2 class="table-avatar">
                                            <a href="{{ route('courses.show', $course->slug) }}" class="avatar avatar-sm me-2">
                                                <img class="avatar-img rounded-circle" src="{{ $course->image }}" alt="{{ $course->title }}">
                                            </a>
                                            <a href="{{ route('courses.show', $course->slug) }}">{{ Str::limit($course->title, 30) }}</a>
                                        </h2>
                                    </td>
                                    <td>{{ $course->instructor->user->name }}</td>
                                    <td>{{ $course->category->name }}</td>
                                    <td>{{ $course->enrollments_count }}</td>
                                    <td>
                                        <div class="rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= round($course->average_rating) ? 'filled' : '' }}"></i>
                                            @endfor
                                            <span class="d-inline-block average-rating">({{ number_format($course->average_rating, 1) }})</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Graphique des niveaux de difficulté
        var difficultyOptions = {
            series: [
                {{ $stats['beginner_courses_count'] }},
                {{ $stats['intermediate_courses_count'] }},
                {{ $stats['advanced_courses_count'] }}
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
                {{ $stats['published_courses_count'] }},
                {{ $stats['draft_courses_count'] }},
                {{ $stats['pending_courses_count'] }}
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

        // Graphique des inscriptions mensuelles
        var enrollmentOptions = {
            series: [{
                name: 'Inscriptions',
                data: @json($stats['monthly_enrollments'])
            }],
            chart: {
                height: 300,
                type: 'area',
                toolbar: {
                    show: false
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth'
            },
            xaxis: {
                categories: @json($stats['enrollment_months'])
            },
            tooltip: {
                x: {
                    format: 'MM yyyy'
                },
            },
            colors: ['#4361ee']
        };

        var enrollmentChart = new ApexCharts(document.querySelector("#enrollmentChart"), enrollmentOptions);
        enrollmentChart.render();
    });
</script>
@endpush

