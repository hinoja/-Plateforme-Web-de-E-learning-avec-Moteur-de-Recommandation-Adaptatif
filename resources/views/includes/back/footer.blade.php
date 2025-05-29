<!-- Footer -->
<footer>
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <!-- Footer Widget -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget footer-about">
                        <div class="footer-logo">
                            <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo">
                        </div>
                        <div class="footer-about-content">
                            <p>Notre plateforme de formation en ligne offre des cours de qualité dans divers domaines pour développer vos compétences professionnelles.</p>
                        </div>
                    </div>
                </div>
                <!-- /Footer Widget -->

                <!-- Footer Widget -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget footer-menu">
                        <h2 class="footer-title">Liens rapides</h2>
                        <ul>
                            {{-- <li><a href="/">Accueil</a></li>
                            <li><a href="{{ route('courses.index') }}">Cours</a></li>
                            <li><a href="{{ route('instructors.index') }}">Formateurs</a></li>
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                            <li><a href="{{ route('about') }}">À propos</a></li> --}}
                        </ul>
                    </div>
                </div>
                <!-- /Footer Widget -->

                <!-- Footer Widget -->
                <div class="footer-widget footer-contact">
                    <h2 class="footer-title">Statistiques</h2>
                    <div class="stats-container">
                        <div class="stat-item mb-2">
                            <span class="stat-label">Cours publiés:</span>
                            <span class="stat-value">{{ \App\Models\Course::whereNotNull('published_at')->count() }}</span>
                        </div>
                        <div class="stat-item mb-2">
                            <span class="stat-label">Apprenants inscrits:</span>
                            <span class="stat-value">{{ \App\Models\Learner::count() }}</span>
                        </div>
                        <div class="stat-item mb-2">
                            <span class="stat-label">Formateurs actifs:</span>
                            <span class="stat-value">{{ \App\Models\Instructor::count() }}</span>
                        </div>
                    </div>
                    <div class="footer-contact-info mt-4">
                        <p class="mb-0">
                            <i class="fas fa-envelope me-2"></i>
                            <a href="mailto:contact@elearning.com">contact@elearning.com</a>
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-phone-alt me-2"></i>
                            <a href="tel:+33123456789">+33 1 23 45 67 89</a>
                        </p>
                    </div>
                </div>
                <!-- /Footer Widget -->
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <!-- Copyright -->
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6">
                        <div class="copyright-text">
                            <p class="mb-0">&copy; {{ date('Y') }} E-Learning. Tous droits réservés.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="copyright-menu">
                            <ul class="policy-menu">
                                {{-- <li><a href="{{ route('terms') }}">Conditions d'utilisation</a></li>
                                <li><a href="{{ route('privacy') }}">Politique de confidentialité</a></li> --}}
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Copyright -->
        </div>
    </div>
</footer>
<!-- /Footer -->


