<div class="course-statistics">
    <!-- Statistiques générales -->
    <div class="row">
        <div class="col-xl-3 col-sm-6 col-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title">Total des cours</h5>
                            <h2 class="mb-0">{{ $stats['total_courses'] }}</h2>
                        </div>
                        <div class="icon-box bg-primary-light">
                            <i class="fas fa-book-open text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-sm-6 col-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title">Cours publiés</h5>
                            <h2 class="mb-0">{{ $stats['published_courses_count'] }}</h2>
                        </div>
                        <div class="icon-box bg-success-light">
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-sm-6 col-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title">Total apprenants</h5>
                            <h2 class="mb-0">{{ $stats['total_students'] }}</h2>
                        </div>
                        <div class="icon-box bg-warning-light">
                            <i class="fas fa-user-graduate text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-sm-6 col-12 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="card-title">Total formateurs</h5>
                            <h2 class="mb-0">{{ $stats['total_instructors'] }}</h2>
                        </div>
                        <div class="icon-box bg-info-light">
                            <i class="fas fa-chalkboard-teacher text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistiques par niveau de difficulté -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">Cours par niveau de difficulté</h5>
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
        
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title">Cours par statut</h5>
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
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('livewire:load', function () {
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
    });
</script>
@endpush