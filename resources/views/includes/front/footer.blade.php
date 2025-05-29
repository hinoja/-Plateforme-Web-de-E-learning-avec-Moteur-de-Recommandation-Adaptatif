<footer class="footer">

    <!-- Footer Top -->
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">

                    <!-- Footer Widget -->
                    <div class="footer-widget footer-about">
                        <div class="footer-logo">
                            <img src="{{ asset('assets/img/logo.svg') }}" alt="logo">
                        </div>
                        <div class="footer-about-content">
                            <p>Notre plateforme d'apprentissage en ligne vous permet de développer vos compétences à votre rythme, avec des recommandations personnalisées basées sur vos intérêts et votre parcours.</p>
                        </div>
                    </div>
                    <!-- /Footer Widget -->

                </div>

                <div class="col-lg-2 col-md-6">

                    <!-- Footer Widget -->
                    <div class="footer-widget footer-menu">
                        <h2 class="footer-title">Pour les Formateurs</h2>
                        <ul>
                            <li><a href="{{ route('login') }}">Connexion</a></li>
                            <li><a href="{{ route('register') }}">Inscription</a></li>
                            <li><a href="{{ route('courses.create') }}">Créer un cours</a></li>
                            <li><a href="{{ route('instructor.dashboard') }}">Tableau de bord</a></li>
                            {{-- <li><a href="{{ route('instructor.analytics') }}">Statistiques</a></li> --}}
                        </ul>
                    </div>
                    <!-- /Footer Widget -->

                </div>

                <div class="col-lg-2 col-md-6">

                    <!-- Footer Widget -->
                    <div class="footer-widget footer-menu">
                        <h2 class="footer-title">Pour les Apprenants</h2>
                        <ul>
                            <li><a href="{{ route('login') }}">Connexion</a></li>
                            <li><a href="{{ route('register') }}">Inscription</a></li>
                            <li><a href="{{ route('courses.index') }}">Catalogue de cours</a></li>
                            <li><a href="{{ route('recommendations.index') }}">Recommandations</a></li>
                            <li><a href="{{ route('learner.favorites') }}">Mes favoris</a></li>
                        </ul>
                    </div>
                    <!-- /Footer Widget -->

                </div>

                <div class="col-lg-4 col-md-6">

                    <!-- Footer Widget -->
                    <div class="footer-widget footer-contact">
                        <h2 class="footer-title">Newsletter</h2>
                        <div class="news-letter">
                            {{-- <form action="{{ route('newsletter.subscribe') }}" method="POST">
                                @csrf
                                <input type="email" class="form-control" placeholder="Entrez votre adresse email" name="email" required>
                                <button type="submit" class="btn btn-primary mt-2">S'abonner</button>
                            </form> --}}
                        </div>
                        <div class="footer-contact-info mt-4">
                            <div class="footer-address">
                                <img src="{{ asset('assets/img/icon/icon-20.svg') }}" alt="Adresse" class="img-fluid">
                                <p>123 Avenue de l'Éducation<br> Paris, France 75001</p>
                            </div>
                            <p>
                                <img src="{{ asset('assets/img/icon/icon-19.svg') }}" alt="Email" class="img-fluid">
                                <a href="mailto:contact@plateforme-elearning.com">contact@plateforme-elearning.com</a>
                            </p>
                            <p class="mb-0">
                                <img src="{{ asset('assets/img/icon/icon-21.svg') }}" alt="Téléphone" class="img-fluid">
                                +33 1 23 45 67 89
                            </p>
                        </div>
                    </div>
                    <!-- /Footer Widget -->

                </div>

            </div>
        </div>
    </div>
    <!-- /Footer Top -->

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">

            <!-- Copyright -->
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6">
                        <div class="privacy-policy">
                            <ul>
                                {{-- <li><a href="{{ route('terms') }}">Conditions d'utilisation</a></li>
                                <li><a href="{{ route('privacy') }}">Politique de confidentialité</a></li>
                                <li><a href="{{ route('cookies') }}">Cookies</a></li> --}}
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="copyright-text">
                            <p class="mb-0">&copy; {{ date('Y') }} Plateforme E-Learning. Tous droits réservés.</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Copyright -->

        </div>
    </div>
    <!-- /Footer Bottom -->

</footer>

