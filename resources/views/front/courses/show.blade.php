@extends('layouts.front')
@section('title', __('Détails du Cours'))
@section('content')
    <!-- Notifications -->
    <div id="notifications" class="position-fixed top-0 end-0 p-3" style="z-index: 1050"></div>

    <!-- Inner Banner -->
    <div class="inner-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="instructor-wrap border-bottom-0 m-0">
                        <div class="about-instructor align-items-center">
                            <div class="abt-instructor-img">
                                <a href="#">
                                    <img src="{{ optional(optional($course->instructor)->user)->profile_photo_url ?? asset('assets/img/instructor/instructor-04.jpg') }}"
                                        alt="{{ optional(optional($course->instructor)->user)->name ?? 'Instructeur' }}"
                                        class="img-fluid">
                                </a>
                            </div>
                            <div class="instructor-detail me-3">
                                <h5><a href="#">{{ $course->instructor->user->name }}</a></h5>
                                <p>{{ $course->instructor->speciality }}</p>
                            </div>
                            <div class="rating mb-0">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $course->rating)
                                        <i class="fas fa-star filled"></i>
                                    @else
                                        <i class="fas fa-star"></i>
                                    @endif
                                @endfor
                                <span class="d-inline-block average-rating">
                                    <span>{{ number_format($course->rating, 1) }}</span> ({{ $course->ratings_count }} avis)
                                </span>
                            </div>
                        </div>
                        <div class="category-tags mb-3">
                            @if (!empty($course->category))
                                <span class="web-badge mb-3">{{ $course->category->name }}</span>
                            @endif

                        </div>
                    </div>
                    <h2>{{ $course->title }}</h2>
                    <div class="publication-info d-flex align-items-center mb-3" style="font-size: 1rem; color: #6c757d;">
                        <span class="me-2" style="display: flex; align-items: center;">
                            <i class="far fa-calendar-alt me-1" style="color: #0d6efd; font-size: 1.15em;"></i>
                            @if ($course->published_at)
                                <span>
                                    Publié&nbsp;le&nbsp;
                                    <time datetime="{{ $course->published_at }}" title="{{ $course->published_at }}">
                                        {{ $course->published_at }}
                                    </time>
                                </span>
                            @else
                                <span class="badge bg-warning text-dark ms-1" style="font-size: 0.95em;">Non publié</span>
                            @endif
                        </span>
                    </div>
                    <p class="mt-3">{{ $course->description }}</p>
                    <div class="course-info d-flex align-items-center border-bottom-0 m-0 p-0">
                        <div class="cou-info">
                            <img src="{{ asset('assets/img/icon/icon-01.svg') }}" alt="Img">
                            <p>
                                {{ optional($course->sections)->sum(function ($section) {return optional($section->lessons)->count() ?? 0;}) }}
                                Leçons
                            </p>
                        </div>
                        <div class="cou-info">
                            <img src="{{ asset('assets/img/icon/timer-icon.svg') }}" alt="Img">
                            <p>{{ $course->duration }} min</p>
                        </div>
                        <div class="cou-info">
                            <img src="{{ asset('assets/img/icon/people.svg') }}" alt="Img">
                            <p>{{ $course->students_count }} étudiants inscrit(s)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Inner Banner -->

    <!-- Course Content -->
    <section class="page-content course-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Overview -->
                    <div class="card overview-sec">
                        <div class="card-body">
                            <h5 class="subs-title">Aperçu</h5>
                            <h6>Description du cours</h6>
                            <p>{!! $course->content !!}</p>
                            <h6>Ce que vous apprendrez</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul>
                                        {{-- @foreach ($course->objectives as $objective)
                                            <li>{{ $objective }}</li>
                                        @endforeach --}}
                                    </ul>
                                </div>
                            </div>
                            <h6>Prérequis</h6>
                            <div class="d-flex flex-wrap gap-2 mb-0">
                                @if (!empty($course->requirements) && count($course->requirements))
                                    @foreach ($course->requirements as $requirement)
                                        <span
                                            class="badge rounded-pill bg-primary-subtle text-primary border border-primary"
                                            style="font-size: 1rem; padding: 0.6em 1.2em;">
                                            <i class="fa-solid fa-check-circle me-1"></i> {{ $requirement->name }}
                                        </span>
                                    @endforeach
                                @else
                                    <span
                                        class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary"
                                        style="font-size: 1rem; padding: 0.6em 1.2em;">
                                        <i class="fa-solid fa-circle-info me-1"></i> Aucun prérequis
                                    </span>
                                @endif
                            </div>
                            @push('styles')
                                <style>
                                    .badge.bg-primary-subtle {
                                        background-color: #e7f1ff !important;
                                        color: #0d6efd !important;
                                        border-color: #b6d4fe !important;
                                    }

                                    .badge.bg-secondary-subtle {
                                        background-color: #f4f4f4 !important;
                                        color: #6c757d !important;
                                        border-color: #d3d3d3 !important;
                                    }
                                </style>
                            @endpush
                        </div>
                    </div>
                    <!-- /Overview -->

                    <!-- Course Content -->
                    <div class="card content-sec">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <h5 class="subs-title">Contenu du cours</h5>
                                </div>
                                <div class="col-sm-6 text-sm-end">
                                    <h6>{{ $course->sections->sum(function ($section) {return $section->lessons ? $section->lessons->count() : 0;}) }}
                                        Leçons {{ $course->duration }} min</h6>
                                </div>
                            </div>
                            <div class="course-card">
                                @foreach ($course->sections as $section)
                                    <h6 class="cou-title">
                                        <a class="collapsed" data-bs-toggle="collapse" href="#collapse{{ $section->id }}"
                                            aria-expanded="false">{{ $section->title }}</a>
                                    </h6>
                                    <div id="collapse{{ $section->id }}" class="card-collapse collapse">
                                        <ul>
                                            @foreach ($section->lessons as $lesson)
                                                <li>
                                                    <p><img src="{{ asset('assets/img/icon/play.svg') }}" alt="Img"
                                                            class="me-2">{{ $lesson->title }}</p>
                                                    <div>
                                                        @if ($lesson->is_preview)
                                                            <a href="javascript:void(0);">Aperçu</a>
                                                        @endif
                                                        <span>{{ $lesson->duration }} min</span>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <!-- /Course Content -->

                    <!-- Course Actions -->


                    <!-- Reviews -->
                    <div class="card review-sec">
                        <div class="card-body">
                            <h5 class="subs-title">Avis des étudiants</h5>

                            <!-- Affichage des avis existants -->
                            @forelse($course->ratings()->with('learner.user')->latest()->get() as $rating)
                                <div class="review-item mb-4">
                                    <div class="d-flex align-items-center mb-2">
                                        <img src="{{ optional(optional($rating->learner)->user)->profile_photo_url ?? asset('assets/img/user/user-17.jpg') }}"
                                            alt="{{ optional(optional($rating->learner)->user)->name ?? 'Utilisateur inconnu' }}"
                                            class="rounded-circle me-3"
                                            style="width: 40px; height: 40px; object-fit: cover;">
                                        <div>
                                            <h6 class="mb-0">
                                                {{ optional(optional($rating->learner)->user)->name ?? 'Utilisateur inconnu' }}
                                            </h6>
                                            <small class="text-muted">{{ $rating->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                    <div class="rating mb-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fas fa-star {{ $i <= $rating->rating ? 'text-warning' : 'text-muted' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="mb-0">{{ $rating->comment }}</p>
                                </div>
                            @empty
                                <div class="alert alert-info">
                                    Aucun avis pour le moment. Soyez le premier à donner votre avis !
                                </div>
                            @endforelse

                            <!-- Formulaire pour ajouter un avis -->
                            @auth
                                @php
                                    $isLearner = auth()->user()->userable instanceof \App\Models\Learner;
                                    $isEnrolled =
                                        $isLearner &&
                                        $course
                                            ->enrollments()
                                            ->where('learner_id', auth()->user()->userable->id)
                                            ->exists();
                                @endphp

                                @if ($isLearner && $isEnrolled)
                                    <div class="review-form">
                                        <h5 class="mb-4">Donnez votre avis</h5>
                                        <form action="{{ route('courses.rate', $course->slug) }}" method="POST"
                                            id="reviewForm">
                                            @csrf
                                            <div class="rating-select">
                                                @for ($i = 5; $i >= 1; $i--)
                                                    <input type="radio" id="star{{ $i }}" name="rating"
                                                        value="{{ $i }}" required>
                                                    <label for="star{{ $i }}"><i class="fas fa-star"></i></label>
                                                @endfor
                                            </div>
                                            <div class="form-group mb-3">
                                                <textarea name="comment" class="form-control" rows="4" placeholder="Partagez votre expérience..." required></textarea>
                                            </div>
                                            <button type="submit" class="submit-review">
                                                Publier mon avis
                                            </button>
                                        </form>
                                    </div>
                                @elseif($isLearner && !$isEnrolled)
                                    <div class="alert alert-info">
                                        <p class="mb-2">Vous devez être inscrit à ce cours pour pouvoir laisser un avis.</p>
                                        <form action="{{ route('courses.enroll', $course->slug) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm">S'inscrire au cours</button>
                                        </form>
                                    </div>
                                @else
                                    {{-- <div class="alert alert-info">
                                        Seuls les apprenants peuvent laisser un avis sur ce cours.
                                    </div> --}}
                                @endif
                            @else
                                <div class="alert alert-info">
                                    <p class="mb-2">Vous devez être connecté pour laisser un avis.</p>
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Se connecter</a>
                                </div>
                            @endauth
                        </div>
                    </div>
                    <!-- /Reviews -->
                </div>

                <!-- Course Sidebar -->
                <div class="col-lg-4">
                    <div class="sidebar-sec">
                        <!-- Video -->
                        <div class="video-sec vid-bg">
                            <div class="card">
                                <div class="card-body">
                                    <a href="https://www.youtube.com/embed/1trvO6dqQUI" class="video-thumbnail"
                                        data-fancybox="">
                                        <div class="play-icon">
                                            <i class="fa-solid fa-play"></i>
                                        </div>
                                        <img src="{{ asset($course->image) }}" alt="{{ $course->title }}"
                                            class="img-fluid">
                                    </a>
                                    <div class="video-details">
                                        <div class="course-fee">
                                            @if ($course->is_free)
                                                <h2>GRATUIT</h2>
                                            @else
                                                <h2>{{ $course->price }}€</h2>
                                                @if ($course->original_price > $course->price)
                                                    <p><span>{{ $course->original_price }}€</span>
                                                        {{ round((($course->original_price - $course->price) / $course->original_price) * 100) }}%
                                                        off</p>
                                                @endif
                                            @endif
                                        </div>
                                        <div class="row gx-2">
                                            <div class="col-md-6">
                                                <button type="button"
                                                    class="btn btn-wish w-100 {{ $course->isLikedByLearner(auth()->user()->userable ?? null) ? 'liked' : '' }}"
                                                    data-course-id="{{ $course->id }}" onclick="toggleLike(this)">
                                                    <i class="feather-heart"></i> <span
                                                        class="likes-count">{{ $course->likes_count }}</span>
                                                </button>
                                            </div>
                                            <div class="col-md-6">
                                                <a href="javascript:void(0);" class="btn btn-wish w-100"><i
                                                        class="feather-share-2"></i> Partager</a>
                                            </div>
                                        </div>
                                        <div class="course-btn">
                                            @auth
                                                @if (auth()->user()->userable instanceof \App\Models\Learner)
                                                    @if ($course->enrollments()->where('learner_id', auth()->user()->userable->id)->exists())
                                                        <a href="{{ route('courses.learn', $course->slug) }}"
                                                            class="btn btn-enroll w-100">Continuer le cours</a>
                                                    @else
                                                        <form action="{{ route('courses.enroll', $course->slug) }}"
                                                            method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-enroll w-100">S'inscrire
                                                                maintenant</button>
                                                        </form>
                                                    @endif
                                                @else
                                                    {{-- <div class="alert alert-info">Seuls les apprenants peuvent s'inscrire.</div> --}}
                                                @endif
                                            @else
                                                <a href="{{ route('login') }}" class="btn btn-enroll w-100">Connectez-vous
                                                    pour vous inscrire</a>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Video -->

                        <!-- Features -->
                        <div class="card feature-sec">
                            <div class="card-body">
                                <div class="cat-title">
                                    <h4>Caractéristiques</h4>
                                </div>
                                <ul>
                                    <li><img src="{{ asset('assets/img/icon/users.svg') }}" class="me-2"
                                            alt="Img"> Inscrits: <span>{{ $course->students_count }}
                                            étudiant(s)</span></li>
                                    <li><img src="{{ asset('assets/img/icon/timer.svg') }}" class="me-2"
                                            alt="Img"> Durée: <span>{{ $course->duration }} min</span></li>
                                    <li><img src="{{ asset('assets/img/icon/chapter.svg') }}" class="me-2"
                                            alt="Img"> Chapitres: <span>{{ $course->sections->count() }}</span></li>
                                    <li><img src="{{ asset('assets/img/icon/chart.svg') }}" class="me-2"
                                            alt="Img"> Niveau: <span>{{ $course->difficulty_level }}</span></li>
                                    <li> <i class="fa-solid fa-globe"></i> Langue: <span>{{ $course->language }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- /Features -->
                        <!-- Tags Section -->
                        @if (!empty($course->tags) && $course->tags->count())
                            <div class="card mt-4">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fa-solid fa-tags me-2 text-primary"></i>
                                        <span class="fw-bold text-secondary" style="font-size: 1.1rem;">Tags du
                                            cours</span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($course->tags as $tag)
                                            <span class="badge rounded-pill bg-light text-dark border"
                                                style="font-size: 0.95rem; padding: 0.5em 1em;">
                                                #{{ $tag->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <!-- /Course Sidebar -->
            </div>
        </div>
    </section>
    <!-- /Course Content -->
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/course.css') }}">
    <style>
        .btn-like {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
        }

        .btn-like.liked {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }

        .btn-like i {
            transition: transform 0.3s ease;
        }

        .btn-like:hover i {
            transform: scale(1.2);
        }

        .review-form {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .rating-select {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-start;
            margin-bottom: 15px;
        }

        .rating-select input {
            display: none;
        }

        .rating-select label {
            cursor: pointer;
            font-size: 24px;
            color: #ddd;
            padding: 0 2px;
        }

        .rating-select label:hover,
        .rating-select label:hover~label,
        .rating-select input:checked~label {
            color: #ffc107;
        }

        .submit-review {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-review:hover {
            background-color: #45a049;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .alert-error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
    </style>
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/course.js') }}"></script>
    <script>
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show`;
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            document.getElementById('notifications').appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        function toggleLike(button) {
            @auth
            const courseId = button.dataset.courseId;
            fetch(`/learner/favorites/toggle/${courseId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }

                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        button.classList.toggle('liked');
                        const likesCount = button.querySelector('.likes-count');
                        likesCount.textContent = data.likes_count;
                        showNotification(data.message || 'Préférence mise à jour avec succès');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Une erreur est survenue', 'error');
                });
        @else
            window.location.href = '{{ route('login') }}';
        @endauth
        }

        // Gestion du formulaire d'avis
        document.getElementById('reviewForm')?.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Votre avis a été publié avec succès', 'success');
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        showNotification(data.message || 'Une erreur est survenue', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Une erreur est survenue lors de la publication de votre avis', 'error');
                });
        });
    </script>
@endpush
