<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Dreams LMS | Se Connecter </title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.svg') }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">

    <!-- Feathericon CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/feather/feather.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
    <!-- Main Wrapper -->
    <div class="main-wrapper log-wrap">
        <div class="row">
            <!-- Login Banner -->
            <div class="col-md-6 login-bg">
                <div class="owl-carousel login-slide owl-theme">
                    <div class="welcome-login">
                        <div class="login-banner">
                            <img src="{{ asset('assets/img/login-img.png') }}" class="img-fluid" alt="Logo">
                        </div>
                        <div class="mentor-course text-center">
                            <h2>Bienvenue sur <br>les cours de DreamsLMS.</h2>
                            <p>Découvrez une expérience d'apprentissage personnalisée où chaque cours vous rapproche de vos objectifs professionnels. Rejoignez notre communauté d'apprenants passionnés dès aujourd'hui.</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Login Banner -->

            <div class="col-md-6 login-wrap-bg">
                <!-- Login -->
                <div class="login-wrapper">
                    <div class="loginbox">
                        <div class="w-100">
                            <div class="img-logo">
                                <img src="{{ asset('assets/img/logo.svg') }}" class="img-fluid" alt="Logo">
                                <div class="back-home">
                                    <a href="/">Retour à l'accueil</a>
                                </div>
                            </div>
                            <h1>Connectez-vous à votre compte</h1>

                            <!-- Session Status -->
                            <x-auth-session-status class="mb-4" :status="session('status')" />

                            <form method="POST" action="{{ route('login') }}" id="loginForm">
                                @csrf
                                <div class="input-block">
                                    <label class="form-control-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                                    <div class="invalid-feedback" id="email-error">
                                        @error('email'){{ $message }}@enderror
                                    </div>
                                </div>

                                <div class="input-block">
                                    <label class="form-control-label">Mot de passe</label>
                                    <div class="pass-group" id="passwordInput">
                                        <input type="password" class="form-control pass-input @error('password') is-invalid @enderror"
                                            name="password" required autocomplete="current-password">
                                        <span class="feather-eye toggle-password"></span>
                                        <div class="invalid-feedback" id="password-error">
                                            @error('password'){{ $message }}@enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="remember">Se souvenir de moi</label>
                                        </div>
                                    </div>
                                    <div class="col-6 text-end">
                                        @if (Route::has('password.request'))
                                            <a href="{{ route('password.request') }}" class="forgot-link">Mot de passe oublié ?</a>
                                        @endif
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button class="btn btn-primary btn-start" type="submit" id="loginButton">Se connecter</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="google-bg text-center">
                        <span><a href="#">Ou connectez-vous avec</a></span>
                        {{-- <div class="sign-google">
                            <ul>
                                <li><a href="#"><img src="{{ asset('assets/img/net-icon-01.png') }}"
                                            class="img-fluid" alt="Logo"> Connexion avec Google</a></li>
                                <li><a href="#"><img src="{{ asset('assets/img/net-icon-02.png') }}"
                                            class="img-fluid" alt="Logo">Connexion avec Facebook</a></li>
                            </ul>
                        </div> --}}
                        <p class="mb-0">Nouveau compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
                    </div>
                </div>
                <!-- /Login -->
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->

    <!-- jQuery -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Owl Carousel -->
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginForm = document.getElementById('loginForm');
        const emailInput = loginForm.querySelector('input[name="email"]');
        const passwordInput = loginForm.querySelector('input[name="password"]');
        const emailError = document.getElementById('email-error');
        const passwordError = document.getElementById('password-error');
        const loginButton = document.getElementById('loginButton');

        // Validation de l'email
        emailInput.addEventListener('input', function() {
            const email = this.value.trim();
            if (email === '') {
                this.classList.add('is-invalid');
                emailError.textContent = 'L\'email est requis';
                return;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                this.classList.add('is-invalid');
                emailError.textContent = 'Veuillez entrer une adresse email valide';
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                emailError.textContent = '';
            }
        });

        // Validation du mot de passe
        passwordInput.addEventListener('input', function() {
            if (this.value.trim() === '') {
                this.classList.add('is-invalid');
                passwordError.textContent = 'Le mot de passe est requis';
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
                passwordError.textContent = '';
            }
        });

        // Validation du formulaire avant soumission
        loginForm.addEventListener('submit', function(e) {
            let isValid = true;

            // Vérifier l'email
            if (emailInput.value.trim() === '') {
                emailInput.classList.add('is-invalid');
                emailError.textContent = 'L\'email est requis';
                isValid = false;
            }

            // Vérifier le mot de passe
            if (passwordInput.value.trim() === '') {
                passwordInput.classList.add('is-invalid');
                passwordError.textContent = 'Le mot de passe est requis';
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                // Afficher un message d'erreur général
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger mt-3';
                alertDiv.textContent = 'Veuillez corriger les erreurs dans le formulaire';
                loginForm.prepend(alertDiv);

                // Supprimer l'alerte après 3 secondes
                setTimeout(() => alertDiv.remove(), 3000);
            }
        });
    });
    </script>
</body>

</html>


