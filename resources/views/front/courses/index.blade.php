@extends('layouts.front')

@section('title', __('Liste des Cours'))

@section('content')
    <!-- Hero Section -->
    <section class="hero-section bg-light py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">Développez vos compétences avec nos cours en ligne</h1>
                    <p class="lead mb-4">Découvrez des milliers de cours créés par des experts du monde entier.</p>
                    <form action="{{ route('courses.index') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control form-control-lg me-2" placeholder="Que souhaitez-vous apprendre ?">
                        <button type="submit" class="btn btn-primary btn-lg">Rechercher</button>
                    </form>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    @php
                        $imagePath = public_path('assets/img/slider/slider-01.png');
                    @endphp
                    @if(file_exists($imagePath))
                        <img src="{{ asset('assets/img/slider/slider-01.png') }}" alt="E-learning" class="img-fluid" style="height: 340px; object-fit: cover;">
                    @else
                        <img src="{{ asset('assets/img/slider/default.png') }}" alt="E-learning" class="img-fluid" style="height: 340px; object-fit: cover;">
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="course-content py-5">
        <div class="container">
            <div class="row">
                @livewire('courses.manage-courses')
            </div>
        </div>
    </section>

    <!-- Section Recommandations Personnalisées -->
    @auth
        @if (Auth::user()->userable_type == 'App\Models\Learner')
            <section class="section recommended-courses py-5 bg-light">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h2 class="section-title">Recommandations personnalisées</h2>
                                {{-- <a href="{{ route('recommendations.index') }}" class="btn btn-outline-primary">Voir tout</a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @if(isset($quickRecommendations) && count($quickRecommendations) > 0)
                            @foreach ($quickRecommendations as $course)
                                <div class="col-md-4 mb-3">
                                    <div class="course-box course-design d-flex h-100 transition-hover">
                                        <div class="product w-100">
                                            <div class="product-img">
                                                <a href="{{ route('courses.show', $course->slug) }}">
                                                    <img class="img-fluid" alt="{{ $course->title }}"
                                                        src="{{ $course->image }}" loading="lazy">
                                                </a>
                                            </div>
                                            <div class="product-content p-3">
                                                <h3 class="title">
                                                    <a
                                                        href="{{ route('courses.show', $course->slug) }}">{{ Str::limit($course->title, 50) }}</a>
                                                </h3>
                                                <p class="text-muted mb-2">{{ Str::limit($course->description, 100) }}</p>
                                                <div class="rating">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i
                                                            class="fas fa-star {{ $i <= round($course->rating) ? 'filled' : '' }}"></i>
                                                    @endfor
                                                    <span
                                                        class="d-inline-block average-rating">{{ number_format($course->rating, 1) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center">
                                <p>Aucun cours recommandé pour l'instant.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif
    @endauth
@endsection

@push('css')
    <style>
        .transition-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .transition-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
@endpush






