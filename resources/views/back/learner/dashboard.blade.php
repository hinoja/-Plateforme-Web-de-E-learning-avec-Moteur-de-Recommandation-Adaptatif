@extends('layouts.back')

@section('title', 'Tableau de bord apprenant')

@section('content')
<!-- Page Content -->
<div class="content container-fluid pb-0">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-xl-3 col-lg-4 col-md-12 theiaStickySidebar">
            @include('back.sidebar')
        </div>
        <!-- /Sidebar -->

        <!-- Dashboard Content -->
        <div class="col-xl-9 col-lg-8 col-md-12">
            <!-- Welcome Header -->
            <div class="card bg-white border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="mb-1 fw-bold">Bienvenue, {{ Auth::user()->first_name }} !</h4>
                            <p class="text-muted mb-0">Voici votre tableau de bord d'apprentissage.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="{{ route('recommendations.index') }}" class="btn btn-primary me-2">
                                <i class="bx bxs-bulb me-1"></i>Recommandations
                            </a>
                            <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">
                                <i class="bx bxs-search me-1"></i>Explorer
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Welcome Header -->

            <!-- Learning Stats -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle bg-primary-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bx bxs-book-open text-primary fs-4"></i>
                            </div>
                            <h3 class="mb-1 fw-bold">{{ $enrolledCourses->count() }}</h3>
                            <p class="text-muted mb-0">Cours inscrits</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle bg-success-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bx bxs-check-circle text-success fs-4"></i>
                            </div>
                            <h3 class="mb-1 fw-bold">{{ $enrolledCourses->where('status', 'completed')->count() }}</h3>
                            <p class="text-muted mb-0">Cours terminés</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle bg-warning-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="bx bxs-time text-warning fs-4"></i>
                            </div>
                            <h3 class="mb-1 fw-bold">{{ $enrolledCourses->where('status', 'in_progress')->count() }}</h3>
                            <p class="text-muted mb-0">Cours en cours</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Learning Stats -->

            <!-- Progress Overview -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white p-4 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Progression d'apprentissage</h5>
                        <a href="{{ route('learner.courses') }}" class="btn btn-sm btn-outline-primary">Voir tous mes cours</a>
                    </div>
                </div>
                <div class="card-body p-4">
                    @livewire('learner.progress-overview')
                </div>
            </div>
            <!-- /Progress Overview -->

            <!-- Recommended Courses -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white p-4 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 fw-bold">Recommandations pour vous</h5>
                            <p class="text-muted mb-0">Basées sur vos intérêts et votre historique d'apprentissage</p>
                        </div>
                        <a href="{{ route('recommendations.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
                    </div>
                </div>
                <div class="card-body p-4">
                    @livewire('course-recommendations', ['limit' => 3])
                </div>
            </div>
            <!-- /Recommended Courses -->

            <!-- Recent Activities -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white p-4 border-bottom">
                    <h5 class="mb-0 fw-bold">Activités récentes</h5>
                </div>
                <div class="card-body p-4">
                    @livewire('learner.recent-activities')
                </div>
            </div>
            <!-- /Recent Activities -->
        </div>
        <!-- /Dashboard Content -->
    </div>
</div>
<!-- /Page Content -->
@endsection

@push('styles')
<style>
    .bg-primary-light {
        background-color: rgba(118, 56, 255, 0.1);
    }
    .bg-success-light {
        background-color: rgba(40, 167, 69, 0.1);
    }
    .bg-warning-light {
        background-color: rgba(255, 193, 7, 0.1);
    }
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }
    @media (max-width: 767px) {
        .card:hover {
            transform: none;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animation pour les statistiques
        const statElements = document.querySelectorAll('.card h3');
        statElements.forEach(element => {
            const finalValue = parseInt(element.textContent);
            let currentValue = 0;
            const duration = 1000; // 1 seconde
            const increment = finalValue / (duration / 16);

            const counter = setInterval(() => {
                currentValue += increment;
                if (currentValue >= finalValue) {
                    element.textContent = finalValue;
                    clearInterval(counter);
                } else {
                    element.textContent = Math.floor(currentValue);
                }
            }, 16);
        });
    });
</script>
@endpush


