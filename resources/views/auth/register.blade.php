<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Dreams LMS | Inscription</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.svg') }}">

    <!-- Theme Settings Js -->
    <script src="{{ asset('assets/js/theme-script.js') }}" type="text/javascript"></script>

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

    <style>
        .error-message {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
        }

        .is-invalid {
            border-color: #dc3545;
        }

        .role-option .error-message {
            text-align: center;
            display: block;
            margin-top: 5px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>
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
                            <h2>Bienvenue sur <br>DreamsLMS Cours</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua.</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Login Banner -->

            <div class="col-md-6 login-wrap-bg">
                <!-- Login -->
                <div class="login-wrapper">
                    <div class="loginbox">
                        <div class="img-logo">
                            <img src="{{ asset('assets/img/logo.svg') }}" class="img-fluid" alt="Logo">
                            <div class="back-home">
                                <a href="/">Retour à l'accueil</a>
                            </div>
                        </div>
                        <h1>Créer un compte</h1>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}" id="registerForm">
                            @csrf
                            <div class="role-selection mb-4">
                                <label class="form-label">Je souhaite m'inscrire en tant que :</label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="role-option">
                                            <input type="radio" name="role" id="role-learner" value="learner"
                                                {{ old('role', 'learner') === 'learner' ? 'checked' : '' }}>
                                            <label for="role-learner" class="role-box">
                                                <i class="fas fa-user-graduate"></i>
                                                <span>Apprenant</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="role-option">
                                            <input type="radio" name="role" id="role-instructor" value="instructor"
                                                {{ old('role') === 'instructor' ? 'checked' : '' }}>
                                            <label for="role-instructor" class="role-box">
                                                <i class="fas fa-chalkboard-teacher"></i>
                                                <span>Formateur</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @error('role')
                                    <span class="error-message d-block text-center">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Prénom <span class="text-danger">*</span></label>
                                        <input type="text" name="first_name"
                                            class="form-control @error('first_name') is-invalid @enderror"
                                            value="{{ old('first_name') }}" required>
                                        @error('first_name')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Nom <span class="text-danger">*</span></label>
                                        <input type="text" name="last_name"
                                            class="form-control @error('last_name') is-invalid @enderror"
                                            value="{{ old('last_name') }}" required>
                                        @error('last_name')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" required>
                                @error('email')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Téléphone</label>
                                <input type="tel" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}">
                                @error('phone')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Champs spécifiques aux instructeurs -->
                            <div class="instructor-fields" style="display: none;">
                                <div class="form-group">
                                    <label class="form-label">Spécialité <span class="text-danger">*</span></label>
                                    <input type="text" name="speciality"
                                        class="form-control @error('speciality') is-invalid @enderror"
                                        value="{{ old('speciality') }}">
                                    <small class="form-text text-muted">Ex: Développement web, Marketing digital, Design graphique...</small>
                                    @error('speciality')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- <div class="form-group">
                                    <label class="form-label">Site web</label>
                                    <input type="url" name="website"
                                        class="form-control @error('website') is-invalid @enderror"
                                        value="{{ old('website') }}" placeholder="https://www.votresite.com">
                                    @error('website')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div> --}}

                                {{-- <div class="form-group">
                                    <label class="form-label">Expertise (séparées par des virgules)</label>
                                    <input type="text" name="expertise"
                                        class="form-control @error('expertise') is-invalid @enderror"
                                        value="{{ old('expertise') }}" placeholder="PHP, Laravel, MySQL, JavaScript">
                                    @error('expertise')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div> --}}
                            </div>

                            <div class="form-group">
                                <label class="form-label">Bio</label>
                                <textarea name="bio" class="form-control @error('bio') is-invalid @enderror" rows="3">{{ old('bio') }}</textarea>
                                <small class="form-text text-muted">Parlez brièvement de vous et de votre parcours</small>
                                @error('bio')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Mot de passe <span class="text-danger">*</span></label>
                                        <div class="pass-group">
                                            <input type="password" name="password"
                                                class="form-control @error('password') is-invalid @enderror" required>
                                            <span class="feather-eye toggle-password"></span>
                                        </div>
                                        <div class="password-strength mt-2">
                                            <div class="progress" style="height: 5px;">
                                                <div id="password-strength-bar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <small id="password-strength-text" class="form-text mt-1"></small>
                                        </div>
                                        @error('password')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
                                        <div class="pass-group">
                                            <input type="password" name="password_confirmation"
                                                class="form-control @error('password_confirmation') is-invalid @enderror" required>
                                            <span class="feather-eye toggle-password"></span>
                                        </div>
                                        @error('password_confirmation')
                                            <span class="error-message">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" name="terms"
                                        class="form-check-input @error('terms') is-invalid @enderror" id="terms"
                                        required>
                                    <label class="form-check-label" for="terms">
                                        J'accepte les conditions d'utilisation
                                    </label>
                                    @error('terms')
                                        <span class="error-message d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid">
                                <button class="btn btn-primary btn-start" type="submit">Créer mon compte</button>
                            </div>
                        </form>
                    </div>
                    <div class="google-bg text-center">
                        <span><a href="#">Ou se connecter avec</a></span>
                        {{-- <div class="sign-google">
                            <ul>
                                <li><a href="#"><img src="{{ asset('assets/img/net-icon-01.png') }}"
                                            class="img-fluid" alt="Logo"> Se connecter avec Google</a></li>
                                <li><a href="#"><img src="{{ asset('assets/img/net-icon-02.png') }}"
                                            class="img-fluid" alt="Logo">Se connecter avec Facebook</a></li>
                            </ul>
                        </div> --}}
                        <p class="mb-0">Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
                        </p>
                    </div>
                </div>
                <!-- /Login -->
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}" type="text/javascript"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" type="text/javascript"></script>

    <!-- Owl Carousel -->
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}" type="text/javascript"></script>

    <!-- Validation-->
    <script src="{{ asset('assets/js/validation.js') }}" type="text/javascript"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/js/script.js') }}" type="text/javascript"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleInputs = document.querySelectorAll('input[name="role"]');
            const instructorFields = document.querySelector('.instructor-fields');
            const specialityInput = document.querySelector('input[name="speciality"]');
            const passwordInput = document.querySelector('input[name="password"]');
            const passwordConfirmInput = document.querySelector('input[name="password_confirmation"]');
            const passwordStrengthBar = document.getElementById('password-strength-bar');
            const passwordStrengthText = document.getElementById('password-strength-text');

            // Fonction pour afficher/masquer les champs d'instructeur
            function toggleInstructorFields() {
                const selectedRole = document.querySelector('input[name="role"]:checked').value;
                instructorFields.style.display = selectedRole === 'instructor' ? 'block' : 'none';

                if (selectedRole === 'instructor') {
                    specialityInput.setAttribute('required', 'required');
                } else {
                    specialityInput.removeAttribute('required');
                }
            }

            // Évaluer la force du mot de passe
            function checkPasswordStrength(password) {
                let strength = 0;

                // Si le mot de passe est vide, ne rien afficher
                if (password.length === 0) {
                    passwordStrengthBar.style.width = '0%';
                    passwordStrengthText.textContent = '';
                    return;
                }

                // Longueur minimale
                if (password.length >= 8) strength += 25;

                // Lettres minuscules et majuscules
                if (password.match(/[a-z]+/)) strength += 10;
                if (password.match(/[A-Z]+/)) strength += 15;

                // Chiffres
                if (password.match(/[0-9]+/)) strength += 15;

                // Caractères spéciaux
                if (password.match(/[$@#&!]+/)) strength += 15;

                // Bonus pour la longueur
                if (password.length >= 12) strength += 10;
                if (password.length >= 16) strength += 10;

                // Afficher la force
                passwordStrengthBar.style.width = strength + '%';

                if (strength < 30) {
                    passwordStrengthBar.className = 'progress-bar bg-danger';
                    passwordStrengthText.textContent = 'Mot de passe faible';
                } else if (strength < 60) {
                    passwordStrengthBar.className = 'progress-bar bg-warning';
                    passwordStrengthText.textContent = 'Mot de passe moyen';
                } else if (strength < 80) {
                    passwordStrengthBar.className = 'progress-bar bg-info';
                    passwordStrengthText.textContent = 'Mot de passe fort';
                } else {
                    passwordStrengthBar.className = 'progress-bar bg-success';
                    passwordStrengthText.textContent = 'Mot de passe très fort';
                }
            }

            // Vérifier que les mots de passe correspondent
            function checkPasswordMatch() {
                if (passwordInput.value === passwordConfirmInput.value) {
                    passwordConfirmInput.classList.remove('is-invalid');
                    passwordConfirmInput.classList.add('is-valid');
                } else {
                    passwordConfirmInput.classList.remove('is-valid');
                    passwordConfirmInput.classList.add('is-invalid');
                }
            }

            // Événements
            roleInputs.forEach(input => {
                input.addEventListener('change', toggleInstructorFields);
            });

            passwordInput.addEventListener('input', function() {
                checkPasswordStrength(this.value);
            });

            passwordConfirmInput.addEventListener('input', checkPasswordMatch);
            passwordInput.addEventListener('input', checkPasswordMatch);

            // Initialiser l'affichage des champs d'instructeur
            toggleInstructorFields();

            @if (old('role') === 'instructor' || $errors->has('speciality'))
                instructorFields.style.display = 'block';
            @endif

            // Afficher/masquer le mot de passe
            const togglePasswordButtons = document.querySelectorAll('.toggle-password');
            togglePasswordButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const passwordField = this.previousElementSibling;
                    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordField.setAttribute('type', type);
                    this.classList.toggle('feather-eye');
                    this.classList.toggle('feather-eye-off');
                });
            });
        });
    </script>
</body>

</html>


