@extends('layouts.back')
@section('breadcrumb', __('Modifier mon profil'))

@section('title', __('Modifier mon profil'))
@section('content')
    <div class="page-content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('back.sidebar')
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-9">
                    <!-- Notifications -->
                    @if (session('status') === 'profile-updated')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> Profil mis à jour avec succès.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('status') === 'avatar-updated')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> Avatar mis à jour avec succès.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Formulaire de mise à jour du profil -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title">Informations personnelles</h5>
                        </div>
                        <div class="card-body">
                            <form id="profile-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                                @csrf
                                @method('patch')

                                <!-- Photo de profil -->
                                <div class="row mb-4 border-bottom pb-4">
                                    <div class="col-md-12">
                                        <h6 class="mb-3">Photo de profil</h6>
                                        <div class="d-flex align-items-center">
                                            <div class="profile-img-wrap position-relative me-4">
                                                <img id="avatar-preview" src="{{ $user->avatar_url }}"
                                                     alt="{{ $user->name }}"
                                                     class="rounded-circle img-fluid"
                                                     style="width: 120px; height: 120px; object-fit: cover;">

                                                <label for="avatar-upload" class="avatar-edit-btn">
                                                    <i class="fas fa-camera"></i>
                                                </label>
                                            </div>

                                            <div class="profile-img-info">
                                                <p class="mb-2">Formats acceptés: JPG, JPEG, PNG. Taille maximale: 2 Mo</p>
                                                <div id="upload-status" class="mt-2 d-none">
                                                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status">
                                                        <span class="visually-hidden">Chargement...</span>
                                                    </div>
                                                    <span>Chargement en cours...</span>
                                                </div>

                                                <form action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" id="avatar-form" class="d-inline">
                                                    @csrf
                                                    <input type="file"
                                                           id="avatar-upload"
                                                           name="avatar"
                                                           accept="image/*"
                                                           class="d-none"
                                                           onchange="previewAvatar(this)">

                                                    <button type="submit" class="btn btn-primary btn-sm mt-2">
                                                        <i class="fas fa-upload me-1"></i> Mettre à jour la photo
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        @error('avatar')
                                            <div class="text-danger mt-2">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <!-- /Photo de profil -->

                                <!-- Informations personnelles -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label">Prénom</label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                               id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">Nom</label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                               id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                               id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Téléphone</label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                               id="phone" name="phone" value="{{ old('phone', $user->userable->phone ?? '') }}">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="gender" class="form-label">Genre</label>
                                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                                            <option value="">Sélectionner</option>
                                            <option value="male" {{ (old('gender', $user->userable->gender ?? '') == 'male') ? 'selected' : '' }}>Homme</option>
                                            <option value="female" {{ (old('gender', $user->userable->gender ?? '') == 'female') ? 'selected' : '' }}>Femme</option>
                                            <option value="other" {{ (old('gender', $user->userable->gender ?? '') == 'other') ? 'selected' : '' }}>Autre</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="date_of_birth" class="form-label">Date de naissance</label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"
                                               id="date_of_birth" name="date_of_birth"
                                               value="{{ old('date_of_birth', $user->userable->date_of_birth ? $user->userable->date_of_birth->format('Y-m-d') : '') }}">
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="bio" class="form-label">Biographie</label>
                                        <textarea class="form-control @error('bio') is-invalid @enderror"
                                                  id="bio" name="bio" rows="4">{{ old('bio', $user->userable->bio ?? '') }}</textarea>
                                        @error('bio')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="address" class="form-label">Adresse</label>
                                        <input type="text" class="form-control @error('address') is-invalid @enderror"
                                               id="address" name="address" value="{{ old('address', $user->userable->address ?? '') }}">
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="city" class="form-label">Ville</label>
                                        <input type="text" class="form-control @error('city') is-invalid @enderror"
                                               id="city" name="city" value="{{ old('city', $user->userable->city ?? '') }}">
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="postal_code" class="form-label">Code postal</label>
                                        <input type="text" class="form-control @error('postal_code') is-invalid @enderror"
                                               id="postal_code" name="postal_code" value="{{ old('postal_code', $user->userable->postal_code ?? '') }}">
                                        @error('postal_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="country" class="form-label">Pays</label>
                                        <input type="text" class="form-control @error('country') is-invalid @enderror"
                                               id="country" name="country" value="{{ old('country', $user->userable->country ?? '') }}">
                                        @error('country')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <!-- /Informations personnelles -->

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Enregistrer les modifications
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- /Formulaire de mise à jour du profil -->
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Prévisualisation de l'avatar
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                document.getElementById('avatar-preview').src = e.target.result;
            }

            reader.readAsDataURL(input.files[0]);

            // Afficher l'indicateur de chargement
            document.getElementById('upload-status').classList.remove('d-none');

            // Soumission automatique du formulaire
            document.getElementById('avatar-form').submit();
        }
    }

    // Validation du formulaire de profil
    document.addEventListener('DOMContentLoaded', function() {
        const profileForm = document.getElementById('profile-form');

        if (profileForm) {
            profileForm.addEventListener('submit', function(e) {
                // Validation personnalisée si nécessaire
            });
        }
    });
</script>
@endpush

@push('css')
<style>
    .avatar-edit-btn {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #7638ff;
        color: #fff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .avatar-edit-btn:hover {
        background: #6127e0;
        transform: scale(1.1);
    }
</style>
@endpush


