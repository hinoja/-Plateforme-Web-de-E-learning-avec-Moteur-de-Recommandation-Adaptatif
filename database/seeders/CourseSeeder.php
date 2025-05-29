<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Category;
use App\Models\Instructor;
use App\Models\Section;
use App\Models\Lesson;
use App\Models\Tag;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Vérifier si des catégories existent, sinon en créer
        if (Category::count() == 0) {
            $categories = [
                ['name' => 'Développement Web', 'slug' => 'developpement-web'],
                ['name' => 'Design', 'slug' => 'design'],
                ['name' => 'Marketing', 'slug' => 'marketing'],
                ['name' => 'Business', 'slug' => 'business'],
                ['name' => 'Photographie', 'slug' => 'photographie'],
            ];

            foreach ($categories as $category) {
                Category::create($category);
            }
        }

        // Vérifier si des tags existent, sinon en créer
        if (Tag::count() == 0) {
            $tags = [
                ['name' => 'PHP', 'slug' => 'php'],
                ['name' => 'JavaScript', 'slug' => 'javascript'],
                ['name' => 'CSS', 'slug' => 'css'],
                ['name' => 'HTML', 'slug' => 'html'],
                ['name' => 'Laravel', 'slug' => 'laravel'],
                ['name' => 'Vue.js', 'slug' => 'vuejs'],
                ['name' => 'React', 'slug' => 'react'],
                ['name' => 'Node.js', 'slug' => 'nodejs'],
            ];

            foreach ($tags as $tag) {
                Tag::create($tag);
            }
        }

        // Vérifier si des instructeurs existent
        $instructors = Instructor::all();
        if ($instructors->count() == 0) {
            $this->command->error('Aucun instructeur trouvé. Veuillez créer des instructeurs avant de générer des cours.');
            return;
        }

        // Créer des cours de test
        $coursesData = [
            [
                'title' => 'Introduction à Laravel',
                'slug' => 'introduction-a-laravel',
                'description' => 'Apprenez les bases du framework Laravel pour développer des applications web modernes.',
                'content' => '<p>Ce cours vous guidera à travers les concepts fondamentaux de Laravel, l\'un des frameworks PHP les plus populaires.</p><p>Vous apprendrez à configurer votre environnement de développement, créer des routes, des contrôleurs, et des modèles, et à utiliser Eloquent ORM pour interagir avec votre base de données.</p>',
                'price' => 49.99,
                'original_price' => 99.99,
                'image' => 'courses/laravel.jpg',
                'video_url' => 'https://www.youtube.com/embed/MYyJ4PuL4pY',
                'status' => 'published',
                'duration' => 360,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'objectives' => ['Comprendre les concepts de base de Laravel', 'Créer une application web complète', 'Maîtriser Eloquent ORM', 'Implémenter l\'authentification'],
                'requirements' => ['Connaissances de base en PHP', 'Familiarité avec HTML et CSS', 'Compréhension des concepts de programmation orientée objet'],
                'language' => 'Français',
                'rating' => 4.5,
                'published_at' => now(),
            ],
            [
                'title' => 'Développement Frontend avec React',
                'slug' => 'developpement-frontend-avec-react',
                'description' => 'Maîtrisez React pour créer des interfaces utilisateur dynamiques et réactives.',
                'content' => '<p>React est l\'une des bibliothèques JavaScript les plus populaires pour la création d\'interfaces utilisateur.</p><p>Dans ce cours, vous apprendrez à créer des composants React, à gérer l\'état de votre application, et à utiliser les hooks pour simplifier votre code.</p>',
                'price' => 59.99,
                'original_price' => 119.99,
                'image' => 'courses/react.jpg',
                'video_url' => 'https://www.youtube.com/embed/w7ejDZ8SWv8',
                'status' => 'published',
                'duration' => 420,
                'difficulty_level' => 'intermediate',
                'has_certificate' => true,
                'objectives' => ['Comprendre les concepts fondamentaux de React', 'Créer des composants réutilisables', 'Gérer l\'état avec Redux', 'Construire une application complète'],
                'requirements' => ['Connaissances de base en JavaScript', 'Familiarité avec HTML et CSS', 'Compréhension des concepts de programmation fonctionnelle'],
                'language' => 'Français',
                'rating' => 4.7,
                'published_at' => now(),
            ],
            [
                'title' => 'Design UX/UI pour Débutants',
                'slug' => 'design-ux-ui-pour-debutants',
                'description' => 'Apprenez les principes fondamentaux du design d\'interface utilisateur et de l\'expérience utilisateur.',
                'content' => '<p>Ce cours vous initiera aux principes fondamentaux du design UX/UI.</p><p>Vous découvrirez comment créer des interfaces utilisateur attrayantes et fonctionnelles, et comment améliorer l\'expérience utilisateur de vos applications.</p>',
                'price' => 39.99,
                'original_price' => 79.99,
                'image' => 'courses/uxui.jpg',
                'video_url' => 'https://www.youtube.com/embed/c9Wg6Cb_YlU',
                'status' => 'published',
                'duration' => 300,
                'difficulty_level' => 'beginner',
                'has_certificate' => true,
                'objectives' => ['Comprendre les principes du design UX/UI', 'Créer des wireframes et des prototypes', 'Réaliser des tests utilisateurs', 'Concevoir des interfaces responsives'],
                'requirements' => ['Aucune expérience préalable requise', 'Intérêt pour le design et la créativité'],
                'language' => 'Français',
                'rating' => 4.3,
                'published_at' => now(),
            ],
        ];

        foreach ($coursesData as $courseData) {
            // Sélectionner un instructeur aléatoire
            $instructor = $instructors->random();

            // Créer le cours
            $course = new Course(array_merge($courseData, ['instructor_id' => $instructor->id, 'category_id' => Category::inRandomOrder()->first()->id]));
            $course->save();

            // Attacher des tags aléatoires
            $tagIds = Tag::inRandomOrder()->take(rand(2, 5))->pluck('id')->toArray();
            $course->tags()->attach($tagIds);

            // Créer des sections et des leçons
            for ($i = 1; $i <= rand(3, 5); $i++) {
                $section = Section::create([
                    'course_id' => $course->id,
                    'title' => "Section $i: " . fake()->sentence(4),
                    'order' => $i,
                ]);

                // Créer des leçons pour chaque section
                for ($j = 1; $j <= rand(3, 7); $j++) {
                    Lesson::create([
                        'section_id' => $section->id,
                        'title' => "Leçon $j: " . fake()->sentence(5),
                        'content' => fake()->paragraphs(3, true),
                        'duration' => rand(5, 30),
                        'order' => $j,
                        'is_preview' => $j === 1, // La première leçon est un aperçu
                    ]);
                }
            }
        }

        $this->command->info('Cours de test créés avec succès !');
    }
}

