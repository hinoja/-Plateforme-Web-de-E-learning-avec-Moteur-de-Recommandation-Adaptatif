<div>
    @if ($favorites->isEmpty())
        <div class="alert alert-info">
            <p class="mb-0">
                <i class="fas fa-info-circle me-2"></i>
                Vous n'avez pas encore de cours en favoris. Explorez nos cours et ajoutez ceux qui vous intéressent à vos favoris !
            </p>
        </div>
    @else
        <div class="row">
            @foreach ($favorites as $favorite)
                @php $course = $favorite->course @endphp
                <div class="col-lg-4 col-md-6 d-flex">
                    <div class="course-box course-design d-flex flex-fill">
                        <div class="product">
                            <div class="product-img">
                                <a href="{{ route('courses.show', $course->slug) }}">
                                    <img class="img-fluid" alt="{{ $course->title }}" src="{{ $course->image }}">
                                </a>
                                <div class="price">
                                    @if ($course->is_free)
                                        <h3 class="free-color">GRATUIT</h3>
                                    @else
                                        <h3>{{ $course->price }} €</h3>
                                    @endif
                                </div>
                            </div>
                            <div class="product-content">
                                <div class="course-group d-flex">
                                    <div class="course-group-img d-flex">
                                        <a href="{{ route('instructors.show', $course->instructor) }}">
                                            <img src="{{ $course->instructor->user->avatar_url }}"
                                                alt="{{ $course->instructor->user->name }}" class="img-fluid">
                                        </a>
                                        <div class="course-name">
                                            <h4>
                                                <a href="{{ route('instructors.show', $course->instructor) }}">
                                                    {{ $course->instructor->user->name }}
                                                </a>
                                            </h4>
                                            <p>{{ $course->instructor->title ?? 'Instructeur' }}</p>
                                        </div>
                                    </div>
                                    <div class="course-share d-flex align-items-center justify-content-center">
                                        <a href="#" wire:click.prevent="toggleLike({{ $course->id }})" class="btn-like active">
                                            <i class="fas fa-heart"></i>
                                        </a>
                                    </div>
                                </div>
                                <h3 class="title">
                                    <a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
                                </h3>
                                <div class="course-info d-flex align-items-center">
                                    <div class="rating-img d-flex align-items-center">
                                        <img src="{{ asset('assets/img/icon/icon-01.svg') }}" alt="Durée">
                                        <p>{{ $course->duration ?? 0 }} heures</p>
                                    </div>
                                    <div class="course-view d-flex align-items-center">
                                        <img src="{{ asset('assets/img/icon/icon-02.svg') }}" alt="Étudiants">
                                        <p>{{ $course->enrollments_count ?? 0 }} Étudiants</p>
                                    </div>
                                </div>
                                <div class="rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= round($course->rating) ? 'filled' : '' }}"></i>
                                    @endfor
                                    <span class="d-inline-block average-rating">{{ number_format($course->rating, 1) }}</span>
                                    <span class="d-inline-block rating-count">({{ $course->ratings_count ?? 0 }})</span>
                                </div>
                                <div class="all-btn all-category d-flex align-items-center">
                                    <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-primary">Voir le cours</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-12">
                {{ $favorites->links() }}
            </div>
        </div>
    @endif
</div>
