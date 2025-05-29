   <!-- sidebar -->
   <div class="col-xl-3 col-lg-3 theiaStickySidebar">
       <div class="settings-widget dash-profile">
           <div class="settings-menu">
               @auth
                   @if (Auth::check())
                       <div class="profile-bg">
                           <div class="profile-img">
                               <a href="{{ route('profile.show') }}">
                                   <img src="{{ Auth::user()->avatar_url ? Auth::user()->avatar_url : asset('images/default-avatar.png') }}"
                                       alt="{{ Auth::user()->name }}" class="rounded-circle img-fluid"
                                       style="width: 120px; height: 120px; object-fit: cover;">
                               </a>
                               <a href="{{ route('profile.edit') }}" class="edit-avatar"
                                   style="position: absolute; bottom: 0; right: 0; background: #7638ff; color: #fff; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                   <i class="fas fa-camera"></i>
                               </a>
                           </div>
                       </div>
                   @endif
               @endauth
               <div class="profile-group text-center py-3">
                   <div class="profile-name mb-2">
                       <h4 class="mb-1">
                           <a href="{{ route('profile.show') }}" class="text-dark fw-bold"
                               style="text-decoration: none;">
                               {{ Auth::user()->first_name }}
                           </a>
                       </h4>
                       <p class="text-muted mb-1" style="font-size: 0.95rem;">
                           {{ Auth::user()->email }}
                       </p>
                       <span
                           class="badge
                        @if (Auth::user()->userable_type == 'App\Models\Learner') bg-success
                        @elseif(Auth::user()->userable_type == 'App\Models\Instructor') bg-info
                        @else bg-secondary @endif
                        px-3 py-1"
                           style="font-size: 0.85rem;">
                           @if (Auth::user()->userable_type == 'App\Models\Learner')
                               Apprenant
                           @elseif(Auth::user()->userable_type == 'App\Models\Instructor')
                               Formateur
                           @else
                               Admin
                           @endif
                       </span>
                   </div>
                   <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary w-100 mt-3"
                       style="font-weight: 500;">
                       <i class="fas fa-edit me-2"></i>Modifier mon profil
                   </a>
               </div>
           </div>
       </div>
       <div class="settings-widget account-settings">
           <div class="settings-menu">
               <h3>Dashboard</h3>
               <ul>
                   @php
                       $userType = Auth::user()->userable_type;
                       $currentRoute = Route::currentRouteName();
                   @endphp

                   <li class="nav-item {{ str_contains($currentRoute, 'dashboard') ? 'active' : '' }}">
                       <a href="{{ route('admin.dashboard') }}" class="nav-link">
                           <i class="bx bxs-tachometer"></i>Tableau de bord
                       </a>
                   </li>
                   @if (Auth::user()->userable_type == 'App\Models\Learner')
                       <!-- Menu Apprenant -->
                       <li
                           class="nav-item {{ str_contains($currentRoute, 'profile') || str_contains($currentRoute, 'profile.edit') ? 'active' : '' }}">
                           <a href="{{ route('profile.show') }}" class="nav-link">
                               <i class="bx bxs-user"></i>Mon Profil
                           </a>
                       </li>
                       <li class="nav-item {{ str_contains($currentRoute, 'learner.courses') ? 'active' : '' }}">
                           <a href="{{ route('learner.courses') }}" class="nav-link">
                               <i class="bx bxs-graduation"></i>Mes Cours
                           </a>
                       </li>
                       <li class="nav-item {{ str_contains($currentRoute, 'recommendations.index') ? 'active' : '' }}">
                           <a href="{{ route('recommendations.index') }}" class="nav-link">
                               <i class="bx bxs-bulb"></i>Recommandations
                           </a>
                       </li>
                       <li class="nav-item {{ str_contains($currentRoute, 'learner.favorites') ? 'active' : '' }}">
                           <a href="{{ route('learner.favorites') }}" class="nav-link">
                               <i class="bx bxs-heart"></i>Favoris
                           </a>
                       </li>
                   @elseif(Auth::user()->userable_type == 'App\Models\Instructor')
                       <!-- Menu Instructeur -->
                       {{-- <li class="nav-item {{ str_contains($currentRoute, 'instructor.dashboard') ? 'active' : '' }}">
                           <a href="{{ route('instructor.dashboard') }}" class="nav-link">
                               <i class="bx bxs-tachometer"></i>Dashboard
                           </a>
                       </li> --}}
                       <li
                           class="nav-item {{ str_contains($currentRoute, 'profile.show') || str_contains($currentRoute, 'profile.edit') ? 'active' : '' }}">
                           <a href="{{ route('profile.show') }}" class="nav-link">
                               <i class="bx bxs-user"></i>Mon Profil
                           </a>
                       </li>
                       <li
                           class="nav-item {{ str_contains($currentRoute, 'instructor.courses') && !str_contains($currentRoute, 'create') ? 'active' : '' }}">
                           <a href="{{ route('instructor.courses') }}" class="nav-link">
                               <i class="bx bxs-book-alt"></i>Mes Cours
                           </a>
                       </li>
                       <li class="nav-item {{ str_contains($currentRoute, 'courses.create') ? 'active' : '' }}">
                           <a href="{{ route('courses.create') }}" class="nav-link">
                               <i class="bx bxs-plus-circle"></i>Créer un Cours
                           </a>
                       </li>
                       <li class="nav-item {{ str_contains($currentRoute, 'instructor.reviews') ? 'active' : '' }}">
                           {{-- <a href="{{ route('instructor.reviews') ?? '#' }}" class="nav-link">
                               <i class="bx bxs-star"></i>Avis
                           </a> --}}
                       </li>
                       <li class="nav-item {{ str_contains($currentRoute, 'instructor.earnings') ? 'active' : '' }}">
                           <a href="{{ route('instructor.earnings') ?? '#' }}" class="nav-link">
                               <i class="bx bxs-wallet"></i>Revenus
                           </a>
                       </li>
                   @elseif($userType == 'App\Models\Admin')
                       <!-- Menu Admin -->
                       {{-- <li class="nav-item {{ str_contains($currentRoute, 'stats') ? 'active' : '' }}">
                           <a href="{{ route('admin.dashboard.stats') }}" class="nav-link">
                               <i class="bx bxs-tachometer"></i>Tableau de bord
                           </a>
                       </li> --}}
                       <li
                           class="nav-item {{ str_contains($currentRoute, 'profile.show') || str_contains($currentRoute, 'profile.edit') ? 'active' : '' }}">
                           <a href="{{ route('profile.show') }}" class="nav-link">
                               <i class="bx bxs-user"></i>Mon Profil
                           </a>
                       </li>
                       <li class="nav-item {{ str_contains($currentRoute, 'admin.users') ? 'active' : '' }}">
                           <a href="{{ route('admin.users') ?? '#' }}" class="nav-link">
                               <i class="bx bxs-user-account"></i>Utilisateurs
                           </a>
                       </li>
                       <li class="nav-item {{ str_contains($currentRoute, 'admin.courses') ? 'active' : '' }}">
                           <a href="{{ route('admin.courses') ?? '#' }}" class="nav-link">
                               <i class="bx bxs-book-alt"></i>Cours
                           </a>
                       </li>
                       <li class="nav-item {{ str_contains($currentRoute, 'admin.categories') ? 'active' : '' }}">
                           <a href="{{ route('admin.categories') ?? '#' }}" class="nav-link">
                               <i class="bx bxs-category"></i>Catégories
                           </a>
                       </li>
                   @endif
               </ul>
               <h3>Paramètres du compte</h3>
               <ul>
                   <li class="nav-item {{ str_contains($currentRoute, 'profile.edit') ? 'active' : '' }}">
                       <a href="{{ route('profile.edit') }}" class="nav-link">
                           <i class="bx bxs-cog"></i>Paramètres
                       </a>
                   </li>
                   <li class="nav-item">
                       <a href="#" class="nav-link"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                           <i class="bx bxs-log-out"></i>Déconnexion
                       </a>
                       <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                           @csrf
                       </form>
                   </li>
               </ul>
           </div>
       </div>
   </div>
   <!-- /Sidebar -->
