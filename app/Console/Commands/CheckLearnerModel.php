<?php

namespace App\Console\Commands;

use App\Models\Learner;
use Illuminate\Console\Command;
use ReflectionClass;

class CheckLearnerModel extends Command
{
    protected $signature = 'model:check-learner';
    protected $description = 'Vérifie que le modèle Learner a toutes les relations nécessaires';

    public function handle()
    {
        $this->info('Vérification du modèle Learner...');

        // Vérifier si le modèle existe
        if (!class_exists(Learner::class)) {
            $this->error('Le modèle Learner n\'existe pas!');
            return Command::FAILURE;
        }

        // Vérifier les relations nécessaires
        $requiredRelations = [
            'user' => 'Relation avec l\'utilisateur',
            'enrollments' => 'Inscriptions aux cours',
            'likedCourses' => 'Cours aimés',
            'ratings' => 'Évaluations des cours'
        ];

        $missingRelations = [];
        $reflection = new ReflectionClass(Learner::class);
        
        foreach ($requiredRelations as $relation => $description) {
            if (!$reflection->hasMethod($relation)) {
                $missingRelations[$relation] = $description;
            }
        }

        if (empty($missingRelations)) {
            $this->info('Le modèle Learner a toutes les relations nécessaires.');
            
            // Vérifier si les relations fonctionnent
            $learner = Learner::first();
            
            if ($learner) {
                $this->info("\nTest des relations avec l'apprenant #{$learner->id}:");
                
                try {
                    $user = $learner->user;
                    $this->info("- user: " . ($user ? "OK (User #{$user->id})" : "Erreur (Aucun utilisateur associé)"));
                } catch (\Exception $e) {
                    $this->error("- user: Erreur (" . $e->getMessage() . ")");
                }
                
                try {
                    $enrollments = $learner->enrollments;
                    $this->info("- enrollments: OK (" . $enrollments->count() . " inscriptions)");
                } catch (\Exception $e) {
                    $this->error("- enrollments: Erreur (" . $e->getMessage() . ")");
                }
                
                try {
                    $likedCourses = $learner->likedCourses;
                    $this->info("- likedCourses: OK (" . $likedCourses->count() . " cours aimés)");
                } catch (\Exception $e) {
                    $this->error("- likedCourses: Erreur (" . $e->getMessage() . ")");
                }
                
                try {
                    $ratings = $learner->ratings;
                    $this->info("- ratings: OK (" . $ratings->count() . " évaluations)");
                } catch (\Exception $e) {
                    $this->error("- ratings: Erreur (" . $e->getMessage() . ")");
                }
            } else {
                $this->warn("Aucun apprenant trouvé pour tester les relations.");
            }
        } else {
            $this->error('Le modèle Learner manque des relations nécessaires:');
            
            foreach ($missingRelations as $relation => $description) {
                $this->line("- {$relation}: {$description}");
            }
            
            $this->info("\nVoici comment ajouter ces relations au modèle Learner:");
            
            $code = "<?php\n\nnamespace App\\Models;\n\nuse Illuminate\\Database\\Eloquent\\Model;\n\nclass Learner extends Model\n{\n";
            
            if (isset($missingRelations['user'])) {
                $code .= "    /**\n     * Relation avec l'utilisateur\n     */\n    public function user()\n    {\n        return \$this->belongsTo(User::class);\n    }\n\n";
            }
            
            if (isset($missingRelations['enrollments'])) {
                $code .= "    /**\n     * Relation avec les inscriptions\n     */\n    public function enrollments()\n    {\n        return \$this->hasMany(Enrollment::class);\n    }\n\n";
            }
            
            if (isset($missingRelations['likedCourses'])) {
                $code .= "    /**\n     * Relation avec les cours aimés\n     */\n    public function likedCourses()\n    {\n        return \$this->belongsToMany(Course::class, 'course_likes', 'learner_id', 'course_id');\n    }\n\n";
            }
            
            if (isset($missingRelations['ratings'])) {
                $code .= "    /**\n     * Relation avec les évaluations\n     */\n    public function ratings()\n    {\n        return \$this->hasMany(Rating::class);\n    }\n";
            }
            
            $code .= "}\n";
            
            $this->line($code);
        }

        return Command::SUCCESS;
    }
}