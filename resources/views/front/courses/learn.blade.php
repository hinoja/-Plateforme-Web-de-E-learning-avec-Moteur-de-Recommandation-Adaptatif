@extends('layouts.front')

@section('content')
    <section class="page-content course-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Course Content -->
                    <div class="card">
                        <div class="card-header">
                            <h2>{{ $course->title }}</h2>
                        </div>
                        <div class="card-body">
                            <div class="course-info">
                                <h3>Description du cours</h3>
                                <p>{{ $course->description }}</p>
                            </div>

                            <div class="course-content mt-4">
                                <h3>Contenu du cours</h3>
                                {!! $course->content !!}
                            </div>

                            @if ($course->url_tutorials)
                                <div class="course-tutorials mt-4">
                                    <h3>Tutoriels</h3>
                                    <div class="embed-responsive embed-responsive-16by9">
                                        <iframe class="embed-responsive-item" src="{{ $course->url_tutorials }}"
                                            allowfullscreen></iframe>
                                    </div>
                                </div>
                            @endif

                            @if ($course->file)
                                <div class="course-materials mt-4">
                                    <h3>Ressources du cours</h3>
                                    <a href="{{ asset('storage/' . $course->file) }}" class="btn btn-primary" download>
                                        <i class="fas fa-download"></i> Télécharger les ressources
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Course Progress -->
                    <div class="card">
                        <div class="card-header">
                            <h4>Votre progression</h4>
                        </div>
                        <div class="card-body">
                            @php
                                $enrollment = $course
                                    ->enrollments()
                                    ->where('learner_id', Auth::user()->userable->id)
                                    ->first();
                            @endphp
                            <div class="progress">
                                <div class="progress-bar" role="progressbar"
                                    style="width: {{ $enrollment->progress ?? 0 }}%">
                                    {{ $enrollment->progress ?? 0 }}%
                                </div>
                            </div>

                            @if ($enrollment && $enrollment->completed_at)
                                <div class="alert alert-success mt-3">
                                    Cours complété le {{ $enrollment->completed_at->format('d/m/Y') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
