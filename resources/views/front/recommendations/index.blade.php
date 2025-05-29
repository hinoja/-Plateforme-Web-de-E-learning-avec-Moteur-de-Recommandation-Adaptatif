@extends('layouts.back')
@section('breadcrumb', 'Recommandations personnalisées')

@section('title', 'Recommandations personnalisées')

@section('content')
    <div class="page-content">
        <div class="container">
            <div class="row">
                <!-- sidebar -->
                @include('back.sidebar')
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-9">
                    <div class="col-12">

                        <div class="section-header">
                            <h2>Vos recommandations personnalisées</h2>
                            <p>Des cours sélectionnés spécialement pour vous en fonction de vos intérêts et activités</p>
                        </div>
                    </div>
                    @if (isset($error))
                        <div class="alert alert-danger">
                            <strong>Erreur:</strong> {{ $error }}
                        </div>
                    @endif
                    {{-- @if (isset($debugInfo) && config('app.debug'))
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Informations de débogage</h5>
                </div>
                <div class="card-body">
                    <ul>
                        <li>Inscriptions: {{ $debugInfo['enrollments'] }}</li>
                        <li>Likes: {{ $debugInfo['likes'] }}</li>
                        <li>Évaluations: {{ $debugInfo['ratings'] }}</li>
                        <li>Cours publiés: {{ $debugInfo['publishedCourses'] }}</li>
                        <li>Cours populaires: {{ $debugInfo['popularCourses'] }}</li>
                    </ul>
                </div>
            </div>
        @endif --}}


                    <!-- Livewire component -->
                    @livewire('course-recommendations', ['initialRecommendations' => $initialRecommendations ?? null])

                    <!-- Fallback si aucune recommandation n'est disponible -->
                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="section-header">
                                <h2>Cours populaires</h2>
                                <p>Les cours les plus suivis sur la plateforme</p>
                            </div>
                        </div>

                        @php
                            $popularCourses = app(
                                \App\Services\RecommendationService::class,
                            )->getHomePageRecommendations(6)['popular'];
                        @endphp

                        @if ($popularCourses->isEmpty())
                            <div class="col-12">
                                <div class="alert alert-info">
                                    Aucun cours populaire n'est disponible pour le moment.
                                </div>
                            </div>
                        @else
                            @foreach ($popularCourses as $course)
                                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                    <div class="course-box">
                                        <div class="product">
                                            <div class="product-img">
                                                <a href="{{ route('courses.show', $course->slug) }}">
                                                    <img class="img-fluid" src="{{ asset($course->image) }}" 
                                                        alt="{{ $course->title }}">
                                                </a>
                                                <div class="price">
                                                    @if ($course->is_free)
                                                        <h3>Gratuit</h3>
                                                    @else
                                                        <h3>{{ $course->formatted_price }}</h3>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="product-content">
                                                <div class="head-course-title">
                                                    <h3 class="title"><a
                                                            href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
                                                    </h3>
                                                    <div class="all-btn all-category d-flex align-items-center">
                                                        @if($course->category)
                                                            <a href="{{ route('categories.show', $course->category->slug) }}"
                                                                class="btn btn-primary">{{ $course->category->name }}</a>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="course-info d-flex align-items-center border-bottom-0 pb-0">
                                                    <div class="rating-img d-flex align-items-center">
                                                        <img src="{{ asset('assets/img/icon/icon-01.svg') }}"
                                                            alt="">
                                                        {{-- <p>{{ $course->lessons_count }} Leçons</p> --}}
                                                    </div>
                                                    <div class="course-view d-flex align-items-center">
                                                        <img src="{{ asset('assets/img/icon/icon-02.svg') }}"
                                                            alt="">
                                                        <p>{{ $course->duration_formatted }}</p>
                                                    </div>
                                                </div>
                                                <div class="rating">
                                                    <i class="fas fa-star filled"></i>
                                                    <span
                                                        class="d-inline-block average-rating">{{ number_format($course->rating, 1) }}</span>
                                                    ({{ $course->ratings_count }})
                                                    <div class="course-group-img d-flex">
                                                        @if($course->instructor && $course->instructor->user)
                                                            <a href="{{ route('instructors.show', $course->instructor) }}">
                                                                <img src="{{ $course->instructor->user->avatar_url }}"
                                                                    alt="{{ $course->instructor->user->name }}"
                                                                    class="img-fluid">
                                                            </a>
                                                        @endif
                                                    </div>
                                                        </a>
                                                    </div>
                                                    <div
                                                        class="course-share d-flex align-items-center justify-content-center">
                                                        <a href="{{ route('courses.show', $course->slug) }}"
                                                            class="btn btn-primary">Voir le cours</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>



                </div>
            </div>


        </div>
    </div>
@endsection
