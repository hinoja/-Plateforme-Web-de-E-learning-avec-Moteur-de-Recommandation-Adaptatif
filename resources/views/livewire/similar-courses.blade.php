<div>
    <div class="similar-course">
        <div class="section-header d-flex justify-content-between align-items-center">
            <h2 class="section-title">Vous pourriez aussi aimer</h2>
        </div>

        @if($loading)
            <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
            </div>
        @else
            @if($similarCourses->isEmpty())
                <div class="alert alert-light">
                    <p class="mb-0">Aucun cours similaire trouvé.</p>
                </div>
            @else
                <div class="row">
                    @foreach($similarCourses as $course)
                        <div class="col-lg-3 col-md-6 d-flex">
                            <div class="course-box course-design d-flex flex-fill">
                                <div class="product">
                                    <div class="product-img">
                                        <a href="{{ route('courses.show', $course->slug) }}">
                                            <img class="img-fluid" alt="{{ $course->title }}" src="{{ $course->image }}">
                                        </a>
                                        <div class="price">
                                            @if($course->is_free)
                                                <h3 class="free-color">GRATUIT</h3>
                                            @else
                                                <h3>{{ $course->price }} €</h3>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="product-content">
                                        <h3 class="title">
                                            <a href="{{ route('courses.show', $course->slug) }}">{{ $course->title }}</a>
                                        </h3>
                                        <div class="rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= round($course->rating) ? 'filled' : '' }}"></i>
                                            @endfor
                                            <span class="d-inline-block average-rating">{{ number_format($course->rating, 1) }}</span>
                                        </div>
                                        <div class="all-btn all-category d-flex align-items-center">
                                            <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-primary btn-sm">Voir le cours</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
</div>

