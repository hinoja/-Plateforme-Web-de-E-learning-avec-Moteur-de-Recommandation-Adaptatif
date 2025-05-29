<header class="header header-page">
    <div class="header-fixed">
        <nav class="navbar navbar-expand-lg header-nav scroll-sticky">
            <div class="container">
                <div class="navbar-header">
                    <a id="mobile_btn" href="javascript:void(0);">
                        <span class="bar-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </a>
                    <a href="/" class="navbar-brand logo">
                        <img src="{{ asset('assets/img/logo.svg') }}" class="img-fluid" alt="Logo">
                    </a>
                </div>
                <div class="main-menu-wrapper">
                    <div class="menu-header">
                        <a href="/" class="menu-logo">
                            <img src="{{ asset('assets/img/logo.svg') }}" class="img-fluid" alt="Logo">
                        </a>
                        <a id="menu_close" class="menu-close" href="javascript:void(0);">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    {{-- <ul class="main-nav">
                        <li class=" ">
                            <a href="/">Accueil ></i></a>

                        </li>


                         <li class="login-link">
                            <a href="{{ route('login') }}">Connexion / Inscription</a>
                        </li>
                    </ul> --}}
                </div>
                <ul class="nav header-navbar-rht">
                    <li class="nav-item">
                        <div>
                            <a href="javascript:void(0);" id="dark-mode-toggle" class="dark-mode-toggle">
                                <i class="fa-solid fa-moon"></i>
                            </a>
                            <a href="javascript:void(0);" id="light-mode-toggle" class="dark-mode-toggle">
                                <i class="fa-solid fa-sun"></i>
                            </a>
                        </div>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard.stats') }}" class="nav-link header-login">Tableau de bord</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link header-sign" href="{{ route('login') }}">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link header-login" href="{{ route('register') }}">Inscription</a>
                        </li>
                    @endauth

                    <!-- Dropdown pour les recommandations rapides -->
                    @auth
                        @if (Auth::user()->userable_type == 'App\Models\Learner')
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="recommendationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-lightbulb me-1"></i> Recommandations
                                </a>
                                <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="recommendationsDropdown">
                                    <div class="notification-scroll">
                                        <div class="dropdown-header d-flex justify-content-between align-items-center">
                                            <span>Recommandations pour vous</span>
                                            <a href="{{ route('recommendations.index') }}" class="text-primary small">Voir tout</a>
                                        </div>

                                        @php
                                            $learner = Auth::user()->userable;
                                            $recommendationService = app(
                                                \App\Services\RecommendationService::class,
                                            );
                                            $quickRecommendations = $recommendationService->getRecommendationsForLearner(
                                                $learner,
                                                3,
                                            );
                                        @endphp

                                        @foreach ($quickRecommendations as $course)
                                            <a href="{{ route('courses.show', $course->slug) }}"
                                                class="dropdown-item d-flex align-items-center py-2">
                                                <div class="flex-shrink-0">
                                                    <img src="{{ $course->image }}" alt="{{ $course->title }}"
                                                        class="rounded" width="40" height="40">
                                                </div>
                                                <div class="ms-2">
                                                    <p class="mb-0 text-truncate" style="max-width: 180px;">
                                                        {{ $course->title }}</p>
                                                    <small class="text-muted">{{ $course->category->name }}</small>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </li>
                        @endif
                    @endauth

                    <li class="nav-item noti-nav">
                        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ asset('assets/img/icon/notification.svg') }}" alt="notifications">
                        </a>
                        <div class="notifications dropdown-menu dropdown-menu-right">
                            <div class="topnav-dropdown-header">
                                <span class="notification-title">Notifications
                                    <select>
                                        <option>Tout</option>
                                        <option>Non lu</option>
                                    </select>
                                </span>
                                <a href="javascript:void(0)" class="clear-noti">Tout marquer comme lu <i
                                        class="fa-solid fa-circle-check"></i></a>
                            </div>
                            <div class="noti-content">
                                <ul class="notification-list">
                                    <!-- Notifications content here -->
                                </ul>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>

