@php
    $currentUri = Route::current()->uri;
@endphp

<header class="header header-page">
    <div class="header-fixed">
        <nav class="navbar navbar-expand-lg header-nav scroll-sticky">
            <div class="container ">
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
                    <ul class="main-nav">
                        <li class="has-submenu">
                            <a href="#">Home <i class="fas fa-chevron-down"></i></a>
                            <ul class="submenu">
                                <li><a href="/">Home</a></li>
                                <li><a href="index-two.html">Home Two</a></li>
                                <li><a href="index-three.html">Home Three</a></li>
                                <li><a href="index-four.html">Home Four</a></li>
                            </ul>
                        </li>
                        <li class="has-submenu active">
                            <a href="#">Instructor <i class="fas fa-chevron-down"></i></a>
                            <ul class="submenu">
                                <li class="has-submenu">
                                    <a href="instructor-list.html">Instructor</a>
                                    <ul class="submenu">
                                        <li><a href="instructor-list.html">List</a></li>
                                        <li><a href="instructor-grid.html">Grid</a></li>
                                    </ul>
                                </li>
                                @php
                                    $currentUri = Route::current()->uri;
                                @endphp
                                <li class="@if (Str::contains($currentUri, 'profile')) active @endif">
                                    <a href="{{ route('profile.edit') }}">
                                        <span>My Profile</span></a>
                                </li>

                                {{-- <li class="active"><a href="instructor-dashboard.html">Dashboard</a></li> --}}
                                <li class="@if (Str::contains($currentUri, 'profile')) active @endif">
                                    <a href="{{ route('profile.edit') }}">
                                        <span>My Profile</span></a>
                                </li>
                                <li><a href="instructor-course.html">My Course</a></li>
                                <li><a href="instructor-wishlist.html">Wishlist</a></li>
                                <li><a href="instructor-reviews.html">Reviews</a></li>
                                <li><a href="instructor-quiz.html">My Quiz Attempts</a></li>
                                <li><a href="instructor-orders.html">Orders</a></li>
                                <li><a href="instructor-qa.html">Question & Answer</a></li>
                                <li><a href="instructor-referral.html">Referrals</a></li>
                                <li><a href="instructor-chat.html">Messages</a></li>
                                <li><a href="instructor-tickets.html">Support Ticket</a></li>
                                <li><a href="instructor-notifications.html">Notifications</a></li>
                                <li><a href="instructor-settings.html">Settings</a></li>
                            </ul>
                        </li>
                        <li class="has-submenu">
                            <a href="#">Apprenant <i class="fas fa-chevron-down"></i></a>
                            <ul class="submenu first-submenu">
                                <li><a href="{{ route('learner.dashboard') }}">Tableau de bord</a></li>
                                <li><a href="{{ route('profile.show') }}">Mon Profil</a></li>
                                <li><a href="{{ route('learner.courses') }}">Mes Cours</a></li>
                                <li><a href="{{ route('recommendations.index') }}">Recommandations</a></li>
                                <li><a href="{{ route('learner.favorites') }}">Favoris</a></li>
                                <li><a href="{{ route('profile.edit') }}">Paramètres</a></li>
                            </ul>
                        </li>
                        <li class="has-submenu">
                            <a href="#">Student <i class="fas fa-chevron-down"></i></a>
                            <ul class="submenu first-submenu">
                                <li class="has-submenu ">
                                    <a href="students-list.html">Student</a>
                                    <ul class="submenu">
                                        <li><a href="students-list.html">List</a></li>
                                        <li><a href="students-grid.html">Grid</a></li>
                                    </ul>
                                </li>






                                <li><a href="student-dashboard.html">Student Dashboard</a></li>
                                {{-- <li><a href="student-profile.html">My Profile</a></li> --}}
                                <li><a href="student-courses.html">Enrolled Courses</a></li>

                                <li><a href="student-wishlist.html">Wishlist</a></li>
                                <li><a href="student-reviews.html">Reviews</a></li>
                                <li><a href="student-quiz.html">My Quiz Attempts</a></li>
                                <li><a href="student-order-history.html">Orders</a></li>
                                <li><a href="student-qa.html">Question & Answer</a></li>
                                <li><a href="student-referral.html">Referrals</a></li>
                                <li><a href="student-messages.html">Messages</a></li>
                                <li><a href="student-tickets.html">Support Ticket</a></li>
                                <li><a href="student-settings.html">Settings</a></li>
                            </ul>
                        </li>
                        <li class="has-submenu">
                            <a href="#">Pages <i class="fas fa-chevron-down"></i></a>
                            <ul class="submenu">
                                <li><a href="notifications.html">Notification</a></li>
                                <li><a href="pricing-plan.html">Pricing Plan</a></li>
                                <li><a href="wishlist.html">Wishlist</a></li>
                                <li class="has-submenu">
                                    <a href="course-list.html">Course</a>
                                    <ul class="submenu">
                                        <li><a href="add-course.html">Add Course</a></li>
                                        <li><a href="course-list.html">Course List</a></li>
                                        <li><a href="course-grid.html">Course Grid</a></li>
                                        <li><a href="course-details.html">Course Details</a></li>
                                    </ul>
                                </li>
                                <li class="has-submenu">
                                    <a href="come-soon.html">Error</a>
                                    <ul class="submenu">
                                        <li><a href="come-soon.html">Coming Soon</a></li>
                                        <li><a href="error-404.html">404</a></li>
                                        <li><a href="error-500.html">500</a></li>
                                        <li><a href="under-construction.html">Under Construction</a></li>
                                    </ul>
                                </li>
                                <li><a href="faq.html">FAQ</a></li>
                                <li><a href="support.html">Support</a></li>
                                <li><a href="job-category.html">Category</a></li>
                                <li><a href="cart.html">Cart</a></li>
                                <li><a href="checkout.html">Checkout</a></li>
                                <li><a href="login.html">Login</a></li>
                                <li><a href="register.html">Register</a></li>
                                <li><a href="forgot-password.html">Forgot Password</a></li>
                            </ul>
                        </li>
                        <li class="has-submenu">
                            <a href="#">Blog <i class="fas fa-chevron-down"></i></a>
                            <ul class="submenu">
                                <li><a href="blog-list.html">Blog List</a></li>
                                <li><a href="blog-grid.html">Blog Grid</a></li>
                                <li><a href="blog-masonry.html">Blog Masonry</a></li>
                                <li><a href="blog-modern.html">Blog Modern</a></li>
                                <li><a href="blog-details.html">Blog Details</a></li>
                            </ul>
                        </li>
                        <li class="login-link">
                            <a href="login.html">Login / Signup</a>
                        </li>
                    </ul>
                </div>
                <ul class="nav header-navbar-rht">

                    <li class="nav-item user-nav">
                        <div>
                            <a href="javascript:void(0);" id="dark-mode-toggle" class="dark-mode-toggle  ">
                                <i class="fa-solid fa-moon"></i>
                            </a>
                            <a href="javascript:void(0);" id="light-mode-toggle" class="dark-mode-toggle ">
                                <i class="fa-solid fa-sun"></i>
                            </a>
                        </div>
                    </li>
                    <li class="nav-item user-nav">
                        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="user-img">
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="avatar-img rounded-circle">
 
                                <span class="status online"></span>
                            </span>
                        </a>
                        <div class="users dropdown-menu dropdown-menu-right" data-popper-placement="bottom-end">
                            <div class="user-header">
                                <div class="avatar avatar-sm">
                                    {{-- <img src="{{ asset('assets/img/user/user-17.jpg') }}" alt="User Image"
                                        class="avatar-img rounded-circle"> --}}
                                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="avatar-img rounded-circle">

                                </div>
                                <div class="user-text">
                                    <h6>{{ Auth::user()->first_name }}</h6>
                                    <p class="text-muted mb-0">
                                        @if (Auth::user()->userable_type == 'App\Models\Learner')
                                            Apprenant
                                        @elseif(Auth::user()->userable_type == 'App\Models\Instructor')
                                            Instructeur
                                        @else
                                            <!-- admin -->
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <a class="dropdown-item" href="/"><i class="feather-home me-1"></i>
                              Retour à l'accueil</a>
                            <a class="dropdown-item" href={{ route('profile.edit') }}><i
                                    class="feather-star me-1"></i> Modifier le  Profile</a>


                            {{-- //logout --}}
                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                style="display: none;">
                                @csrf
                            </form>
                            <a class="dropdown-item" href="#"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="feather-log-out me-1"></i> @lang('Logout')
                            </a>


                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>

