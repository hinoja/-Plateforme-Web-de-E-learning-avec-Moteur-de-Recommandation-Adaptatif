@extends('layouts.back')

@section('title', __('Mon Profil'))
@section('breadcrumb', __('Mon Profil'))

@section('content')
<!-- Page Content -->
<div class="page-content">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            @include('back.sidebar')
            <!-- /Sidebar -->

            <!-- Profile Content -->
            <div class="col-xl-9 col-lg-9 col-md-12">
                <div class="row">


                    <!-- Profile Details -->
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Informations personnelles</h5>
                                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit me-1"></i> Modifier
                                </a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Prénom</label>
                                            <p class="form-control-static fw-medium">{{ $user->first_name }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Nom</label>
                                            <p class="form-control-static fw-medium">{{ $user->last_name }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Email</label>
                                            <p class="form-control-static fw-medium">{{ $user->email }}</p>
                                        </div>
                                    </div>

                                    @if (in_array($user->userable_type, ['App\Models\Learner', 'App\Models\Instructor', 'App\Models\Admin']))
                                        <div class="col-md-6 mb-3">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Téléphone</label>
                                                <p class="form-control-static fw-medium">{{ $user->userable->phone ?? 'Non renseigné' }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if (in_array($user->userable_type, ['App\Models\Learner', 'App\Models\Instructor']))
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group">
                                                <label class="form-label text-muted">Biographie</label>
                                                <p class="form-control-static fw-medium">{{ $user->userable->bio ?? 'Non renseigné' }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if (in_array($user->userable_type, ['App\Models\Learner', 'App\Models\Instructor']))
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Coordonnées</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Adresse</label>
                                            <p class="form-control-static fw-medium">{{ $user->userable->address ?? 'Non renseigné' }}</p>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Ville</label>
                                            <p class="form-control-static fw-medium">{{ $user->userable->city ?? 'Non renseigné' }}</p>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Pays</label>
                                            <p class="form-control-static fw-medium">{{ $user->userable->country ?? 'Non renseigné' }}</p>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Code postal</label>
                                            <p class="form-control-static fw-medium">{{ $user->userable->postal_code ?? 'Non renseigné' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if ($user->isLearner())
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Informations d'apprentissage</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Date de naissance</label>
                                            <p class="form-control-static fw-medium">
                                                {{ $user->userable->date_of_birth ? $user->userable->date_of_birth->format('d/m/Y') : 'Non renseigné' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Genre</label>
                                            <p class="form-control-static fw-medium">
                                                @if ($user->userable->gender === 'male')
                                                    Homme
                                                @elseif($user->userable->gender === 'female')
                                                    Femme
                                                @elseif($user->userable->gender === 'other')
                                                    Autre
                                                @else
                                                    Non renseigné
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Niveau d'éducation</label>
                                            <p class="form-control-static fw-medium">{{ $user->userable->education_level ?? 'Non renseigné' }}</p>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Centres d'intérêt</label>
                                            <div>
                                                @if($user->userable->formattedInterests)
                                                    @foreach(explode(', ', $user->userable->formattedInterests) as $interest)
                                                        <span class="badge bg-light-primary text-primary mb-1 me-1">{{ $interest }}</span>
                                                    @endforeach
                                                @else
                                                    <p class="form-control-static fw-medium">Non renseigné</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Learner Stats -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Statistiques d'apprentissage</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3 mb-md-0">
                                        <div class="dash-stats text-center p-3 border rounded">
                                            <div class="dash-stats-icon bg-primary-light mb-3 mx-auto">
                                                <i class="bx bxs-time text-primary"></i>
                                            </div>
                                            {{-- <h5>{{ $user->userable->totalLearningHours() ?? 0 }}</h5> --}}
                                            <p class="text-muted mb-0">Heures d'apprentissage</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3 mb-md-0">
                                        <div class="dash-stats text-center p-3 border rounded">
                                            <div class="dash-stats-icon bg-success-light mb-3 mx-auto">
                                                <i class="bx bxs-check-circle text-success"></i>
                                            </div>
                                            {{-- <h5>{{ $user->userable->completionRate() ?? 0 }}%</h5> --}}
                                            <p class="text-muted mb-0">Taux de complétion</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="dash-stats text-center p-3 border rounded">
                                            <div class="dash-stats-icon bg-warning-light mb-3 mx-auto">
                                                <i class="bx bxs-star text-warning"></i>
                                            </div>
                                            {{-- <h5>{{ $user->userable->averageRating() ?? 0 }}/5</h5> --}}
                                            <p class="text-muted mb-0">Note moyenne donnée</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if ($user->isInstructor())
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Informations professionnelles</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Expertise</label>
                                            <div>
                                                @if($user->userable->formattedExpertise)
                                                    @foreach(explode(', ', $user->userable->formattedExpertise) as $expertise)
                                                        <span class="badge bg-light-info text-info mb-1 me-1">{{ $expertise }}</span>
                                                    @endforeach
                                                @else
                                                    <p class="form-control-static fw-medium">Non renseigné</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label class="form-label text-muted">Site web</label>
                                            <p class="form-control-static fw-medium">
                                                @if ($user->userable->website)
                                                    <a href="{{ $user->userable->website }}" target="_blank">{{ $user->userable->website }}</a>
                                                @else
                                                    Non renseigné
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- /Profile Content -->
        </div>
    </div>
</div>
<!-- /Page Content -->
@endsection

@push('css')
<style>
    .bg-light-primary {
        background-color: rgba(118, 56, 255, 0.1);
    }
    .text-primary {
        color: #7638ff !important;
    }
    .bg-light-info {
        background-color: rgba(23, 162, 184, 0.1);
    }
    .text-info {
        color: #17a2b8 !important;
    }
    .bg-primary-light {
        background-color: rgba(118, 56, 255, 0.1);
    }
    .bg-success-light {
        background-color: rgba(40, 167, 69, 0.1);
    }
    .bg-warning-light {
        background-color: rgba(255, 193, 7, 0.1);
    }
    .dash-stats-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 24px;
    }
    .dash-stats {
        transition: all 0.3s ease;
    }
    .dash-stats:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .form-label {
        font-size: 0.875rem;
        margin-bottom: 0.25rem;
    }
    .form-control-static {
        font-size: 1rem;
    }
    .edit-avatar:hover {
        background: #6127e0 !important;
    }
</style>
@endpush

@push('js')
<script>
    $(document).ready(function() {
        // Animation des statistiques pour les apprenants
        function animateStats() {
            $('.profile-stats h5').each(function() {
                $(this).prop('Counter',0).animate({
                    Counter: $(this).text()
                }, {
                    duration: 1000,
                    easing: 'swing',
                    step: function (now) {
                        $(this).text(Math.ceil(now));
                    }
                });
            });
        }

        // Appeler l'animation des statistiques
        animateStats();
    });
</script>
@endpush

