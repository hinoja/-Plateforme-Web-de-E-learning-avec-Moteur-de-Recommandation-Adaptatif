@php
    use Illuminate\Support\Str;
@endphp
<div class="course-box course-design d-flex flex-fill transition-hover">
    <div class="product w-100">
        <div class="product-img">
            <a href="{{ route('courses.show', $course->slug) }}">
                <img class="img-fluid" alt="{{ $course->title }}" src="{{ asset($course->image) }}" loading="lazy">
            </a>
            <div class="price">
                @if ($course->is_free)
                    <h3 class="free-color">GRATUIT</h3>
                @else
                    <h3>{{ $course->price }}€
                        @if ($course->original_price > $course->price)
                            <span>{{ $course->original_price }}€</span>
                        @endif
                    </h3>
                @endif
            </div>
        </div>
        <div class="product-content p-3">
            <div class="course-group d-flex justify-content-between align-items-center">
                <div class="course-group-img d-flex">
                    @if ($course->instructor && $course->instructor->user)
                        <a href="{{ route('instructors.show', $course->instructor) }}">
                            <img src="{{ $course->instructor->user->profile_photo_url ?? asset('assets/img/user/user.jpg') }}"
                                alt="{{ $course->instructor->user->name ?? 'Instructeur' }}" class="img-fluid">
                        </a>
                        <div class="course-name">
                            <h4>
                                <a href="{{ route('instructors.show', $course->instructor) }}">
                                    {{ $course->instructor->user->name ?? 'Instructeur' }}
                                </a>
                            </h4>
                            <p>{{ $course->instructor->speciality ?? 'Instructeur' }}</p>
                        </div>
                    @else
                        <a href="#">
                            <img src="{{ asset('assets/img/user/user.jpg') }}"
                                alt="Instructeur" class="img-fluid">
                        </a>
                        <div class="course-name">
                            <h4>
                                <a href="#">
                                    Instructeur
                                </a>
                            </h4>
                            <p>Instructeur</p>
                        </div>
                    @endif
                </div>
                <div class="course-share d-flex align-items-center justify-content-center">
                    @auth
                        @if (auth()->user()->userable_type == 'App\Models\Learner')
                            <button type="button"
                                class="btn-like {{ $course->isLikedByLearner(auth()->user()->userable) ? 'active' : '' }}"
                                data-course-id="{{ $course->id }}" onclick="toggleLike(this)">
                                <i class="fas fa-heart"></i>
                            </button>
                        @endif
                    @endauth
                </div>
            </div>
            <h3 class="title">
                <a href="{{ route('courses.show', $course->slug) }}">{{ Str::limit($course->title, 50) }}</a>
            </h3>
            <p class="text-muted mb-2">{{ Str::limit($course->description, 100) }}</p>
            <div class="course-info d-flex align-items-center border-bottom-0 pb-0">
                <div class="rating-img d-flex align-items-center">
                    <img src="{{ asset('assets/img/icon/icon-01.svg') }}" alt="">
                    <p>{{ $course->lessons_count ?? 0 }} Leçons</p>
                </div>
                <div class="course-view d-flex align-items-center">
                    <img src="{{ asset('assets/img/icon/icon-02.svg') }}" alt="">
                    <p>{{ $course->duration ?? 0 }} min</p>
                </div>
            </div>
            <div class="rating">
                @for ($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star {{ $i <= round($course->rating ?? 0) ? 'filled' : '' }}"></i>
                @endfor
                <span class="d-inline-block average-rating">{{ number_format($course->rating ?? 0, 1) }}</span>
                ({{ $course->ratings_count ?? 0 }})
            </div>
            <div class="all-btn all-category d-flex align-items-center">
                <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-primary">Voir le cours</a>
            </div>
        </div>
    </div>
</div>
