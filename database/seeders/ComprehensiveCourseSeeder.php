<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Category;
use App\Models\Instructor;
use App\Models\Tag;
use Illuminate\Support\Facades\Schema;

class ComprehensiveCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Désactiver les contraintes de clé étrangère
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Vider les tables concernées avant de commencer
        \DB::table('course_favorites')->truncate();
        \DB::table('course_likes')->truncate();
        \DB::table('course_ratings')->truncate();
        \DB::table('enrollments')->truncate();
        \DB::table('courses_requirements')->truncate();
        \DB::table('course_tag')->truncate();
        \App\Models\Requirements::truncate();
        \App\Models\Course::truncate();

        // Réactiver les contraintes de clé étrangère
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Créer les catégories détaillées
        $this->createCategories();

        // Créer les tags spécialisés
        $this->createTags();

        // Vérifier la présence d'instructeurs
        $instructors = Instructor::all();
        if ($instructors->count() == 0) {
            $this->command->error('Aucun instructeur trouvé. Veuillez créer des instructeurs avant de générer des cours.');
            return;
        }

        // Créer tous les cours par catégorie
        $this->createDevelopmentCourses($instructors);
        $this->createDesignCourses($instructors);
        $this->createMarketingCourses($instructors);
        $this->createBusinessCourses($instructors);
        $this->createDataScienceCourses($instructors);

        $this->command->info('Base de données peuplée avec succès ! Total de ' . Course::count() . ' cours créés.');
    }

    private function createCategories()
    {
        if (Category::count() > 0) return;

        $categories = [
            ['name' => 'Développement Web', 'slug' => 'developpement-web', 'description' => 'Technologies web frontend et backend'],
            ['name' => 'Développement Mobile', 'slug' => 'developpement-mobile', 'description' => 'Applications iOS, Android et cross-platform'],
            ['name' => 'Data Science & IA', 'slug' => 'data-science-ia', 'description' => 'Machine Learning, AI et analyse de données'],
            ['name' => 'Cyber Sécurité', 'slug' => 'cyber-securite', 'description' => 'Sécurité informatique et protection des données'],
            ['name' => 'Cloud Computing', 'slug' => 'cloud-computing', 'description' => 'AWS, Azure, Google Cloud et DevOps'],
            ['name' => 'Design & UX/UI', 'slug' => 'design-ux-ui', 'description' => 'Design graphique et expérience utilisateur'],
            ['name' => 'Marketing Digital', 'slug' => 'marketing-digital', 'description' => 'SEO, SEM, réseaux sociaux et e-commerce'],
            ['name' => 'Business & Management', 'slug' => 'business-management', 'description' => 'Entrepreneuriat, gestion de projet et leadership'],
            ['name' => 'Photographie & Vidéo', 'slug' => 'photographie-video', 'description' => 'Techniques photo, montage vidéo et production'],
            ['name' => 'Langues', 'slug' => 'langues', 'description' => 'Apprentissage des langues étrangères'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }

    private function createTags()
    {
        if (Tag::count() > 0) return;

        $tags = [
            // Technologies Web
            ['name' => 'HTML5', 'slug' => 'html5'],
            ['name' => 'CSS3', 'slug' => 'css3'],
            ['name' => 'JavaScript', 'slug' => 'javascript'],
            ['name' => 'TypeScript', 'slug' => 'typescript'],
            ['name' => 'React', 'slug' => 'react'],
            ['name' => 'Vue.js', 'slug' => 'vuejs'],
            ['name' => 'Angular', 'slug' => 'angular'],
            ['name' => 'Node.js', 'slug' => 'nodejs'],
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'Python', 'slug' => 'python'],
            ['name' => 'Django', 'slug' => 'django'],
            ['name' => 'Java', 'slug' => 'java'],
            ['name' => 'Spring Boot', 'slug' => 'spring-boot'],

            // Mobile
            ['name' => 'Flutter', 'slug' => 'flutter'],
            ['name' => 'React Native', 'slug' => 'react-native'],
            ['name' => 'iOS', 'slug' => 'ios'],
            ['name' => 'Android', 'slug' => 'android'],
            ['name' => 'Swift', 'slug' => 'swift'],
            ['name' => 'Kotlin', 'slug' => 'kotlin'],

            // Data Science & IA
            ['name' => 'Machine Learning', 'slug' => 'machine-learning'],
            ['name' => 'Deep Learning', 'slug' => 'deep-learning'],
            ['name' => 'TensorFlow', 'slug' => 'tensorflow'],
            ['name' => 'PyTorch', 'slug' => 'pytorch'],
            ['name' => 'Data Analysis', 'slug' => 'data-analysis'],
            ['name' => 'SQL', 'slug' => 'sql'],
            ['name' => 'R', 'slug' => 'r-language'],
            ['name' => 'Pandas', 'slug' => 'pandas'],

            // Cloud & DevOps
            ['name' => 'AWS', 'slug' => 'aws'],
            ['name' => 'Azure', 'slug' => 'azure'],
            ['name' => 'Google Cloud', 'slug' => 'google-cloud'],
            ['name' => 'Docker', 'slug' => 'docker'],
            ['name' => 'Kubernetes', 'slug' => 'kubernetes'],
            ['name' => 'DevOps', 'slug' => 'devops'],

            // Design
            ['name' => 'Photoshop', 'slug' => 'photoshop'],
            ['name' => 'Illustrator', 'slug' => 'illustrator'],
            ['name' => 'Figma', 'slug' => 'figma'],
            ['name' => 'Adobe XD', 'slug' => 'adobe-xd'],
            ['name' => 'UI Design', 'slug' => 'ui-design'],
            ['name' => 'UX Design', 'slug' => 'ux-design'],

            // Marketing
            ['name' => 'SEO', 'slug' => 'seo'],
            ['name' => 'Google Ads', 'slug' => 'google-ads'],
            ['name' => 'Facebook Ads', 'slug' => 'facebook-ads'],
            ['name' => 'Content Marketing', 'slug' => 'content-marketing'],
            ['name' => 'Email Marketing', 'slug' => 'email-marketing'],
            ['name' => 'Social Media', 'slug' => 'social-media'],

            // Business
            ['name' => 'Entrepreneurship', 'slug' => 'entrepreneurship'],
            ['name' => 'Project Management', 'slug' => 'project-management'],
            ['name' => 'Leadership', 'slug' => 'leadership'],
            ['name' => 'Finance', 'slug' => 'finance'],

            // Autres
            ['name' => 'Débutant', 'slug' => 'debutant'],
            ['name' => 'Intermédiaire', 'slug' => 'intermediaire'],
            ['name' => 'Avancé', 'slug' => 'avance'],
            ['name' => 'Pratique', 'slug' => 'pratique'],
            ['name' => 'Théorie', 'slug' => 'theorie'],
            ['name' => 'Projet', 'slug' => 'projet'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }

    private function createDevelopmentCourses($instructors)
    {
        $category = Category::where('slug', 'developpement-web')->first();

        $courses = [
            [
                'title' => 'Formation Complète Laravel - De Zéro à Expert',
                'slug' => 'formation-complete-laravel-zero-expert',
                'description' => 'Maîtrisez Laravel de A à Z : MVC, Eloquent, API REST, authentification, tests et déploiement.',
                'content' => '<p>Laravel est le framework PHP le plus populaire au monde. Cette formation complète vous guide depuis les concepts de base jusqu\'aux techniques avancées.</p><p>Vous apprendrez à créer des applications web robustes, sécurisées et scalables en utilisant les meilleures pratiques du développement moderne.</p><p>Projets pratiques inclus : blog, e-commerce, API REST, système de gestion.</p>',
                'duration' => 3600,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'rating' => 4.8,
                'language' => 'Français',
                'objectives' => ['Maîtriser l\'architecture MVC de Laravel', 'Créer des API REST professionnelles', 'Implémenter l\'authentification et l\'autorisation', 'Gérer les bases de données avec Eloquent', 'Déployer en production'],
                'requirements' => ['Bases solides en PHP', 'Connaissance des bases de données', 'HTML/CSS', 'Notions de programmation orientée objet'],
                'tags' => ['laravel', 'php', 'mysql', 'api', 'mvc']
            ],
            [
                'title' => 'React.js - Créer des Applications Web Modernes',
                'slug' => 'reactjs-applications-web-modernes',
                'description' => 'Apprenez React.js, Redux, hooks et créez des applications web interactives et performantes.',
                'content' => '<p>React.js révolutionne le développement frontend. Cette formation vous apprend à maîtriser cette bibliothèque incontournable.</p><p>De la création de composants à la gestion d\'état complexe avec Redux, en passant par les hooks et le routing, vous acquerrez toutes les compétences nécessaires.</p><p>Projets : Application de gestion de tâches, réseau social simplifié, dashboard analytics.</p>',
                'duration' => 2880,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'rating' => 4.7,
                'language' => 'Français',
                'objectives' => ['Créer des composants React réutilisables', 'Gérer l\'état avec Redux et Context API', 'Utiliser les hooks efficacement', 'Optimiser les performances', 'Tester les applications React'],
                'requirements' => ['JavaScript ES6+', 'HTML/CSS', 'Bases de la programmation fonctionnelle'],
                'tags' => ['react', 'javascript', 'redux', 'hooks', 'frontend']
            ],
            [
                'title' => 'Node.js & Express - API Backend Professionnelle',
                'slug' => 'nodejs-express-api-backend-professionnelle',
                'description' => 'Développez des API REST scalables avec Node.js, Express, MongoDB et implémentez l\'authentification JWT.',
                'content' => '<p>Node.js permet de créer des applications backend performantes en JavaScript. Cette formation couvre tous les aspects du développement backend moderne.</p><p>Vous apprendrez à structurer vos applications, gérer les bases de données, implémenter la sécurité et déployer en production.</p><p>Projets : API de blog, système de réservation, marketplace.</p>',
                'duration' => 2400,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'rating' => 4.6,
                'language' => 'Français',
                'objectives' => ['Créer des API REST avec Express', 'Gérer l\'authentification JWT', 'Intégrer MongoDB', 'Implémenter la sécurité', 'Déployer sur le cloud'],
                'requirements' => ['JavaScript moderne', 'Bases des API REST', 'Notions de bases de données'],
                'tags' => ['nodejs', 'express', 'mongodb', 'jwt', 'api']
            ],
            [
                'title' => 'Vue.js 3 - Framework Progressif pour Applications Modernes',
                'slug' => 'vuejs-3-framework-progressif-applications-modernes',
                'description' => 'Maîtrisez Vue.js 3 avec Composition API, Pinia, Vue Router et créez des applications web réactives.',
                'content' => '<p>Vue.js 3 apporte de nombreuses améliorations et la Composition API révolutionne la façon de développer avec Vue.</p><p>Cette formation complète vous guide à travers tous les concepts, de la création de composants à la gestion d\'état avec Pinia.</p><p>Projets pratiques : E-commerce, application de gestion, dashboard d\'administration.</p>',
                'duration' => 2640,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'rating' => 4.5,
                'language' => 'Français',
                'objectives' => ['Maîtriser Vue.js 3 et Composition API', 'Gérer le routing avec Vue Router', 'Utiliser Pinia pour la gestion d\'état', 'Créer des composants réutilisables', 'Optimiser les performances'],
                'requirements' => ['HTML/CSS/JavaScript', 'Concepts de base des frameworks JS'],
                'tags' => ['vuejs', 'javascript', 'pinia', 'composition-api', 'frontend']
            ],
            [
                'title' => 'Python Django - Développement Web Rapide et Sécurisé',
                'slug' => 'python-django-developpement-web-rapide-securise',
                'description' => 'Créez des applications web robustes avec Django : ORM, authentification, admin, API REST avec Django REST Framework.',
                'content' => '<p>Django est le framework web Python le plus populaire, utilisé par Instagram, Spotify et de nombreuses entreprises.</p><p>Cette formation complète couvre Django depuis les bases jusqu\'aux fonctionnalités avancées comme l\'API REST et le déploiement.</p><p>Projets : Blog avec système de commentaires, plateforme e-learning, API de gestion de contenu.</p>',
                'duration' => 3120,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'rating' => 4.7,
                'language' => 'Français',
                'objectives' => ['Maîtriser l\'architecture MVT de Django', 'Utiliser l\'ORM Django efficacement', 'Créer des API avec Django REST Framework', 'Implémenter l\'authentification', 'Déployer avec Docker'],
                'requirements' => ['Python intermédiaire', 'Bases des bases de données', 'HTML/CSS'],
                'tags' => ['django', 'python', 'orm', 'api', 'backend']
            ]
        ];

        $this->createCoursesFromData($courses, $category, $instructors);
    }

    private function createDesignCourses($instructors)
    {
        $category = Category::where('slug', 'design-ux-ui')->first();

        $courses = [
            [
                'title' => 'UX/UI Design Masterclass - Recherche et Prototype',
                'slug' => 'ux-ui-design-masterclass-recherche-prototype',
                'description' => 'Formation complète en UX/UI Design : recherche utilisateur, wireframing, prototypage, design systems avec Figma.',
                'content' => '<p>Le design UX/UI est essentiel pour créer des produits numériques qui répondent aux besoins des utilisateurs.</p><p>Cette masterclass couvre toute la méthodologie design thinking, de la recherche utilisateur au prototype haute fidélité.</p><p>Projets : Redesign d\'application mobile, création d\'un design system, prototype d\'e-commerce.</p>',
                'duration' => 2880,
                'difficulty_level' => 'beginner',
                'has_certificate' => true,
                'rating' => 4.9,
                'language' => 'Français',
                'objectives' => ['Comprendre les principes UX/UI', 'Mener des recherches utilisateur', 'Créer des wireframes et prototypes', 'Maîtriser Figma', 'Développer un design system'],
                'requirements' => ['Aucune expérience requise', 'Créativité et sens esthétique', 'Ordinateur avec Figma'],
                'tags' => ['ux-design', 'ui-design', 'figma', 'prototype', 'wireframe']
            ],
            [
                'title' => 'Adobe Photoshop - Retouche Photo et Design Graphique',
                'slug' => 'adobe-photoshop-retouche-photo-design-graphique',
                'description' => 'Maîtrisez Photoshop pour la retouche photo professionnelle, le design graphique et la création visuelle.',
                'content' => '<p>Photoshop est l\'outil de référence pour la retouche photo et le design graphique. Cette formation vous rend autonome sur tous les aspects du logiciel.</p><p>De la retouche basique aux techniques avancées de compositing, vous apprendrez toutes les techniques professionnelles.</p><p>Projets : Retouche portrait, création d\'affiches, montages créatifs, design web.</p>',
                'duration' => 2160,
                'difficulty_level' => 'beginner',
                'has_certificate' => true,
                'rating' => 4.6,
                'language' => 'Français',
                'objectives' => ['Maîtriser les outils de retouche', 'Créer des compositions complexes', 'Optimiser le workflow', 'Gérer les couleurs', 'Préparer pour l\'impression et le web'],
                'requirements' => ['Adobe Photoshop installé', 'Bases de l\'informatique'],
                'tags' => ['photoshop', 'retouche-photo', 'design-graphique', 'adobe', 'creativite']
            ],
            [
                'title' => 'Illustrator - Illustration Vectorielle et Logo Design',
                'slug' => 'illustrator-illustration-vectorielle-logo-design',
                'description' => 'Créez des illustrations vectorielles, logos et designs scalables avec Adobe Illustrator.',
                'content' => '<p>Adobe Illustrator est l\'outil professionnel pour créer des graphiques vectoriels, logos et illustrations.</p><p>Cette formation complète vous apprend à maîtriser tous les outils pour créer des designs professionnels et scalables.</p><p>Projets : Création de logos, illustrations, icônes, packaging, identité visuelle complète.</p>',
                'duration' => 1980,
                'difficulty_level' => 'beginner',
                'has_certificate' => true,
                'rating' => 4.5,
                'language' => 'Français',
                'objectives' => ['Maîtriser les outils vectoriels', 'Créer des logos professionnels', 'Développer un style graphique', 'Gérer les couleurs et typographies', 'Préparer les fichiers pour tous supports'],
                'requirements' => ['Adobe Illustrator', 'Bases du design', 'Créativité'],
                'tags' => ['illustrator', 'logo-design', 'illustration', 'vectoriel', 'identite-visuelle']
            ]
        ];

        $this->createCoursesFromData($courses, $category, $instructors);
    }

    private function createMarketingCourses($instructors)
    {
        $category = Category::where('slug', 'marketing-digital')->first();

        $courses = [
            [
                'title' => 'SEO - Référencement Naturel de A à Z',
                'slug' => 'seo-referencement-naturel-a-z',
                'description' => 'Formation SEO complète : audit, optimisation technique, contenu, netlinking pour dominer Google.',
                'content' => '<p>Le référencement naturel est essentiel pour acquérir du trafic qualifié gratuitement.</p><p>Cette formation complète couvre tous les aspects du SEO : technique, contenu, popularité et mesure des performances.</p><p>Cas pratiques : Audit SEO complet, stratégie de contenu, campagne de netlinking.</p>',
                'duration' => 2400,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'rating' => 4.7,
                'language' => 'Français',
                'objectives' => ['Maîtriser les algorithmes Google', 'Réaliser un audit SEO complet', 'Optimiser le contenu pour le SEO', 'Développer une stratégie de netlinking', 'Mesurer et analyser les performances'],
                'requirements' => ['Bases du web', 'Notions de marketing digital', 'Accès aux outils SEO'],
                'tags' => ['seo', 'referencement', 'google', 'audit', 'contenu']
            ],
            [
                'title' => 'Google Ads - Publicité Payante Rentable',
                'slug' => 'google-ads-publicite-payante-rentable',
                'description' => 'Maîtrisez Google Ads : campagnes Search, Display, Shopping, YouTube pour maximiser votre ROI.',
                'content' => '<p>Google Ads permet d\'acquérir rapidement des clients qualifiés. Cette formation vous apprend à créer des campagnes rentables.</p><p>Tous les types de campagnes sont couverts avec des stratégies d\'optimisation avancées.</p><p>Projets : Campagne e-commerce, lead generation B2B, application mobile.</p>',
                'duration' => 2640,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'rating' => 4.8,
                'language' => 'Français',
                'objectives' => ['Créer des campagnes Google Ads rentables', 'Optimiser les performances', 'Gérer les budgets efficacement', 'Analyser les données', 'Automatiser les enchères'],
                'requirements' => ['Bases du marketing digital', 'Budget publicitaire pour la pratique', 'Compte Google Ads'],
                'tags' => ['google-ads', 'publicite', 'ppc', 'roi', 'conversion']
            ],
            [
                'title' => 'Marketing des Réseaux Sociaux - Stratégie Complète',
                'slug' => 'marketing-reseaux-sociaux-strategie-complete',
                'description' => 'Développez votre présence sur Facebook, Instagram, LinkedIn, TikTok et convertissez votre audience.',
                'content' => '<p>Les réseaux sociaux sont devenus incontournables pour développer sa visibilité et acquérir des clients.</p><p>Cette formation couvre la stratégie sur chaque plateforme avec les techniques de content marketing et de conversion.</p><p>Projets : Stratégie multicanal, campagnes d\'influence, automatisation social media.</p>',
                'duration' => 2160,
                'difficulty_level' => 'beginner',
                'has_certificate' => true,
                'rating' => 4.5,
                'language' => 'Français',
                'objectives' => ['Développer une stratégie social media', 'Créer du contenu engageant', 'Utiliser les publicités sociales', 'Mesurer l\'engagement', 'Automatiser les processus'],
                'requirements' => ['Comptes sur les réseaux sociaux', 'Bases du marketing', 'Créativité'],
                'tags' => ['social-media', 'facebook', 'instagram', 'linkedin', 'content-marketing']
            ]
        ];

        $this->createCoursesFromData($courses, $category, $instructors);
    }

    private function createBusinessCourses($instructors)
    {
        $category = Category::where('slug', 'business-management')->first();

        $courses = [
            [
                'title' => 'Entrepreneuriat Digital - Créer et Développer son Business en ligne',
                'slug' => 'entrepreneuriat-digital-creer-developper-business-ligne',
                'description' => 'Guide complet pour créer, lancer et développer une entreprise digitale rentable de A à Z.',
                'content' => '<p>L\'entrepreneuriat digital offre des opportunités infinies. Cette formation vous guide pas à pas pour créer votre business en ligne.</p><p>De l\'idée à la mise sur le marché, en passant par la validation et le financement, tous les aspects sont couverts.</p><p>Cas d\'études : E-commerce, SaaS, formation en ligne, marketplace, application mobile.</p>',
                'duration' => 3600,
                'difficulty_level' => 'beginner',
                'has_certificate' => true,
                'rating' => 4.8,
                'language' => 'Français',
                'objectives' => ['Valider une idée business', 'Créer un MVP', 'Développer un plan marketing', 'Lever des fonds', 'Scaler son business'],
                'requirements' => ['Motivation entrepreneuriale', 'Bases du digital', 'Esprit d\'initiative'],
                'tags' => ['entrepreneuriat', 'startup', 'business-plan', 'mvp', 'financement']
            ],
            [
                'title' => 'Gestion de Projet Agile - Scrum et Kanban',
                'slug' => 'gestion-projet-agile-scrum-kanban',
                'description' => 'Maîtrisez les méthodologies agiles Scrum et Kanban pour gérer vos projets efficacement.',
                'content' => '<p>Les méthodologies agiles révolutionnent la gestion de projet. Cette formation vous rend opérationnel sur Scrum et Kanban.</p><p>Théorie et pratique s\'alternent pour vous donner toutes les clés d\'une gestion de projet réussie.</p><p>Simulations : Gestion d\'équipe, sprint planning, rétrospectives, amélioration continue.</p>',
                'duration' => 1800,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'rating' => 4.6,
                'language' => 'Français',
                'objectives' => ['Comprendre l\'agilité', 'Implémenter Scrum', 'Utiliser Kanban', 'Animer les cérémonies', 'Mesurer la performance'],
                'requirements' => ['Expérience en gestion d\'équipe', 'Bases de la gestion de projet'],
                'tags' => ['scrum', 'kanban', 'agile', 'gestion-projet', 'leadership']
            ]
        ];

        $this->createCoursesFromData($courses, $category, $instructors);
    }

    private function createDataScienceCourses($instructors)
    {
        $category = Category::where('slug', 'data-science-ia')->first();

        $courses = [
            [
                'title' => 'Machine Learning avec Python - Formation Complète',
                'slug' => 'machine-learning-python-formation-complete',
                'description' => 'Apprenez le Machine Learning de A à Z : algorithmes, preprocessing, évaluation avec scikit-learn et TensorFlow.',
                'content' => '<p>Le Machine Learning transforme tous les secteurs. Cette formation complète vous donne toutes les compétences pour devenir Data Scientist.</p><p>Théorie solide et projets pratiques pour maîtriser tous les algorithmes essentiels.</p><p>Projets : Prédiction de prix, classification d\'images, système de recommandation, NLP.</p>',
                'duration' => 4320,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'rating' => 4.9,
                'language' => 'Français',
                'objectives' => ['Maîtriser les algorithmes ML', 'Préprocesser les données', 'Évaluer les modèles', 'Utiliser TensorFlow', 'Déployer en production'],
                'requirements' => ['Python intermédiaire', 'Statistiques de base', 'Mathématiques niveau bac'],
                'tags' => ['machine-learning', 'python', 'tensorflow', 'data-science', 'algorithmes']
            ],
            [
                'title' => 'Analyse de Données avec Python - Pandas, NumPy, Matplotlib',
                'slug' => 'analyse-donnees-python-pandas-numpy-matplotlib',
                'description' => 'Maîtrisez les outils Python pour l\'analyse de données : Pandas, NumPy, Matplotlib, Seaborn.',
                'content' => '<p>Python est le langage de programmation le plus populaire pour l\'analyse de données. Cette formation vous apprend à utiliser Pandas, NumPy, Matplotlib et Seaborn.</p><p>Vous apprendrez à manipuler, nettoyer, visualiser et modéliser des données.</p><p>Projets : Analyse exploratoire de données, visualisation avancée, modélisation statistique.</p>
                ',
                'duration' => 2880,
                'difficulty_level' => 'beginner',
                'has_certificate' => true,
                'rating' => 4.7,
                'language' => 'Français',
                'objectives' => ['Maîtriser Pandas', 'Utiliser NumPy', 'Créer des visualisations', 'Effectuer de l\'analyse statistique', 'Construire des modèles'],
                'requirements' => ['Python de base', 'Statistiques de base', 'Mathématiques niveau bac'],
                'tags' => ['data-science', 'python', 'pandas', 'numpy', 'matplotlib']





            ]
        ];

        $this->createCoursesFromData($courses, $category, $instructors);
    }
    /**
     * Create courses from the provided data array.
     */
    private function createCoursesFromData(array $courses, $category, $instructors)
    {
        foreach ($courses as $courseData) {
            // Vérifier si un cours avec ce slug existe déjà
            $existingCourse = Course::where('slug', $courseData['slug'])->first();

            if ($existingCourse) {
                // Si le cours existe déjà, générer un nouveau slug unique
                $baseSlug = $courseData['slug'];
                $counter = 1;

                while (Course::where('slug', $courseData['slug'])->exists()) {
                    $courseData['slug'] = $baseSlug . '-' . $counter;
                    $counter++;
                }

                // Informer l'utilisateur que le slug a été modifié
                $this->command->info("Slug modifié pour éviter les doublons : {$courseData['slug']}");
            }

            // Pick a random instructor
            $instructor = $instructors->random();

            // Remove tags, objectives, requirements from main data for Course model
            $tags = $courseData['tags'] ?? [];
            $objectives = $courseData['objectives'] ?? [];
            $requirements = $courseData['requirements'] ?? [];

            $courseAttributes = $courseData;
            unset($courseAttributes['tags'], $courseAttributes['objectives'], $courseAttributes['requirements']);

            // Vérifier si la colonne has_certificate existe dans la table courses
            if (Schema::hasColumn('courses', 'has_certificate')) {
                // Si la colonne existe, utiliser la valeur fournie
                $courseAttributes['has_certificate'] = $courseAttributes['has_certificate'] ?? false;
            } else {
                // Si la colonne n'existe pas, la supprimer des attributs
                unset($courseAttributes['has_certificate']);
            }

            $courseAttributes['category_id'] = $category ? $category->id : null;
            $courseAttributes['instructor_id'] = $instructor->id;
            $courseAttributes['published_at'] = now(); // Ajouter une date de publication

            // Create the course
            $course = Course::create($courseAttributes);

            // Attach tags if Tag model and pivot exist
            if (!empty($tags)) {
                $tagIds = [];
                foreach ($tags as $tagName) {
                    // Trouver ou créer le tag
                    $tag = Tag::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($tagName)], [
                        'name' => $tagName,
                        'slug' => \Illuminate\Support\Str::slug($tagName)
                    ]);
                    $tagIds[] = $tag->id;
                }
                $course->tags()->sync($tagIds);
            }

            // Gérer les exigences (requirements) en utilisant la relation many-to-many
            if (!empty($requirements) && is_array($requirements)) {
                // Créer les requirements et les associer au cours
                foreach ($requirements as $requirementName) {
                    $requirement = \App\Models\Requirements::create([
                        'name' => $requirementName,
                        'course_id' => $course->id
                    ]);

                    // Associer le requirement au cours via la table pivot
                    $course->requirements()->attach($requirement->id);
                }
            }
        }
    }
}





