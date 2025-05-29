@extends('layouts.back')
@section('title', __('Mes Cours'))
@section('breadcrumb', __('Mes Cours'))

@section('content')
    <!-- Page Content -->
    <div class="page-content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('back.sidebar')
                <!-- /Sidebar -->

                <!-- Main Content Area -->
                <div class="col-xl-9 col-lg-8 col-md-12">
                    <div class="row">
                        <!-- Instructor Courses List - Left Column -->
                        <div class="col-lg-8 col-md-12 mb-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-white p-4 border-bottom">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h5 class="mb-1 fw-bold">Mes Cours</h5>
                                            <p class="text-muted mb-0">Gérez vos cours et leurs mises à jour</p>
                                        </div>
                                        <div>
                                            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                                                <i class="bx bxs-plus-circle me-1"></i>Créer un cours
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    <!-- Courses List -->
                                    @livewire('instructor-courses')
                                    <!-- /Courses List -->
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Stats and Quick Actions -->
                        <div class="col-lg-4 col-md-12">
                            <!-- Stats Overview -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white p-4 border-bottom">
                                    <h5 class="mb-0 fw-bold">Statistiques</h5>
                                </div>
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle bg-primary-light d-inline-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="bx bxs-book-open text-primary fs-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-muted mb-0">Total des cours</p>
                                            <h4 class="mb-0 fw-bold" id="total-courses">--</h4>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle bg-success-light d-inline-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="bx bxs-user-check text-success fs-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-muted mb-0">Étudiants inscrits</p>
                                            <h4 class="mb-0 fw-bold" id="total-students">--</h4>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-warning-light d-inline-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="bx bxs-star text-warning fs-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-muted mb-0">Note moyenne</p>
                                            <h4 class="mb-0 fw-bold" id="avg-rating">--</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Stats Overview -->

                            <!-- Quick Actions -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-white p-4 border-bottom">
                                    <h5 class="mb-0 fw-bold">Actions rapides</h5>
                                </div>
                                <div class="card-body p-4">
                                    <a href="{{ route('courses.create') }}" class="d-flex align-items-center p-3 rounded text-decoration-none mb-3 bg-light-hover">
                                        <div class="rounded-circle bg-primary-light d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="bx bxs-plus-circle text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Nouveau cours</h6>
                                            <p class="text-muted mb-0 small">Créer un nouveau cours</p>
                                        </div>
                                    </a>

                                    <a href="#" class="d-flex align-items-center p-3 rounded text-decoration-none mb-3 bg-light-hover">
                                        <div class="rounded-circle bg-success-light d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="bx bxs-bar-chart-alt-2 text-success"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Statistiques</h6>
                                            <p class="text-muted mb-0 small">Voir les statistiques détaillées</p>
                                        </div>
                                    </a>

                                    <a href="#" class="d-flex align-items-center p-3 rounded text-decoration-none bg-light-hover">
                                        <div class="rounded-circle bg-info-light d-inline-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="bx bxs-message-alt-detail text-info"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Commentaires</h6>
                                            <p class="text-muted mb-0 small">Gérer les commentaires des étudiants</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <!-- /Quick Actions -->
                        </div>
                    </div>
                </div>
                <!-- /Main Content Area -->
            </div>
        </div>
    </div>
    <!-- /Page Content -->
@endsection

@push('scripts')
<script>
    // Script pour mettre à jour les statistiques (à implémenter avec des données réelles)
    document.addEventListener('DOMContentLoaded', function() {
        // Ces valeurs devraient être remplacées par des données réelles provenant du backend
        document.getElementById('total-courses').textContent = '{{ $totalCourses ?? "--" }}';
        document.getElementById('total-students').textContent = '{{ $totalStudents ?? "--" }}';
        document.getElementById('avg-rating').textContent = '{{ $avgRating ?? "--" }}';
    });

    // Ajouter une classe pour l'effet de survol
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.bg-light-hover').forEach(function(element) {
            element.addEventListener('mouseenter', function() {
                this.classList.add('bg-light');
            });
            element.addEventListener('mouseleave', function() {
                this.classList.remove('bg-light');
            });
        });
    });
</script>
@endpush


