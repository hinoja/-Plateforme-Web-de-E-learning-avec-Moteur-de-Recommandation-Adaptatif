<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Learner;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class FixRecommendations extends Command
{
    protected $signature = 'recommendations:fix';
    protected $description = 'Corrige les problèmes courants du système de recommandation';

    public function handle()
    {
        $this->info('Diagnostic et correction du système de recommandation');

        // 1. Vérifier la structure de la table courses
        $this->checkCoursesTable();

        // 2. Vérifier et corriger les cours publiés
        $this->fixPublishedCourses();

        // 3. Vérifier et corriger les relations des apprenants
        $this->fixLearnerRelations();

        // 4. Vérifier les erreurs dans les logs
        $this->checkLogs();

        $this->info('Diagnostic terminé. Vous pouvez maintenant exécuter php artisan recommendations:generate');

        return Command::SUCCESS;
    }

    protected function checkCoursesTable()
    {
        $this->info("\n[Vérification de la structure de la table courses]");

        // Vérifier si la colonne published_at existe
        if (!Schema::hasColumn('courses', 'published_at')) {
            $this->error("La colonne 'published_at' n'existe pas dans la table courses!");
            return;
        }

        // Vérifier si la colonne status existe
        $hasStatusColumn = Schema::hasColumn('courses', 'status');
        
        if ($hasStatusColumn) {
            // Vérifier la cohérence entre status et published_at
            $inconsistentCourses = Course::where('status', 'published')
                ->whereNull('published_at')
                ->count();
                
            if ($inconsistentCourses > 0) {
                $this->warn("$inconsistentCourses cours ont le statut 'published' mais pas de date de publication.");
                
                if ($this->confirm('Voulez-vous corriger ces incohérences?')) {
                    Course::where('status', 'published')
                        ->whereNull('published_at')
                        ->update(['published_at' => now()]);
                    $this->info("$inconsistentCourses cours ont été mis à jour avec une date de publication.");
                }
            }
        }

        // Vérifier les cours avec published_at
        $publishedCount = Course::whereNotNull('published_at')->count();
        $this->info("Nombre de cours avec date de publication: $publishedCount");

        if ($publishedCount === 0) {
            $totalCourses = Course::count();
            
            if ($totalCourses > 0) {
                if ($this->confirm("Aucun cours n'a de date de publication. Voulez-vous publier tous les cours?")) {
                    Course::whereNull('published_at')->update(['published_at' => now()]);
                    
                    if ($hasStatusColumn) {
                        Course::whereNull('status')->orWhere('status', '!=', 'published')
                            ->update(['status' => 'published']);
                    }
                    
                    $this->info("Tous les cours ont été publiés.");
                }
            } else {
                $this->error("Aucun cours trouvé dans la base de données!");
            }
        }
    }

    protected function fixPublishedCourses()
    {
        $this->info("\n[Correction des cours publiés]");

        // Vérifier s'il y a des cours avec une date de publication mais sans contenu
        $emptyPublishedCourses = Course::whereNotNull('published_at')
            ->where(function($query) {
                $query->whereNull('content')
                    ->orWhere('content', '');
            })
            ->count();

        if ($emptyPublishedCourses > 0) {
            $this->warn("$emptyPublishedCourses cours publiés n'ont pas de contenu.");
            
            if ($this->confirm('Voulez-vous ajouter un contenu par défaut à ces cours?')) {
                Course::whereNotNull('published_at')
                    ->where(function($query) {
                        $query->whereNull('content')
                            ->orWhere('content', '');
                    })
                    ->update(['content' => 'Contenu par défaut du cours. À compléter.']);
                $this->info("$emptyPublishedCourses cours ont été mis à jour avec un contenu par défaut.");
            }
        }

        // Vérifier les cours sans catégorie
        $coursesWithoutCategory = Course::whereNull('category_id')->count();
        
        if ($coursesWithoutCategory > 0) {
            $this->warn("$coursesWithoutCategory cours n'ont pas de catégorie.");
            
            // Vérifier s'il existe au moins une catégorie
            $categoryCount = DB::table('categories')->count();
            
            if ($categoryCount > 0) {
                $defaultCategoryId = DB::table('categories')->first()->id;
                
                if ($this->confirm('Voulez-vous assigner une catégorie par défaut à ces cours?')) {
                    Course::whereNull('category_id')->update(['category_id' => $defaultCategoryId]);
                    $this->info("$coursesWithoutCategory cours ont été assignés à la catégorie par défaut.");
                }
            } else {
                $this->error("Aucune catégorie trouvée dans la base de données!");
            }
        }
    }

    protected function fixLearnerRelations()
    {
        $this->info("\n[Vérification des relations des apprenants]");

        // Vérifier les apprenants sans utilisateur associé
        $learnersWithoutUser = Learner::whereDoesntHave('user')->count();
        
        if ($learnersWithoutUser > 0) {
            $this->warn("$learnersWithoutUser apprenants n'ont pas d'utilisateur associé.");
            
            if ($this->confirm('Voulez-vous supprimer ces apprenants?')) {
                Learner::whereDoesntHave('user')->delete();
                $this->info("$learnersWithoutUser apprenants sans utilisateur ont été supprimés.");
            }
        }

        // Vérifier si les apprenants ont les relations nécessaires
        $learner = Learner::first();
        
        if ($learner) {
            $missingRelations = [];
            
            if (!method_exists($learner, 'enrollments')) {
                $missingRelations[] = 'enrollments';
            }
            
            if (!method_exists($learner, 'likedCourses')) {
                $missingRelations[] = 'likedCourses';
            }
            
            if (!method_exists($learner, 'ratings')) {
                $missingRelations[] = 'ratings';
            }
            
            if (!empty($missingRelations)) {
                $this->error("Les apprenants n'ont pas les relations suivantes: " . implode(', ', $missingRelations));
                $this->info("Vous devez ajouter ces relations au modèle Learner.");
            } else {
                $this->info("Les apprenants ont toutes les relations nécessaires.");
            }
        } else {
            $this->warn("Aucun apprenant trouvé dans la base de données.");
            
            // Proposer de créer un apprenant de test
            if ($this->confirm('Voulez-vous créer un apprenant de test?')) {
                // Vérifier s'il y a des utilisateurs
                $user = User::first();
                
                if ($user) {
                    // Créer un apprenant associé à cet utilisateur
                    $learner = new Learner();
                    $learner->user_id = $user->id;
                    $learner->save();
                    
                    $this->info("Un apprenant de test a été créé et associé à l'utilisateur #{$user->id}.");
                } else {
                    $this->error("Aucun utilisateur trouvé dans la base de données!");
                }
            }
        }
    }

    protected function checkLogs()
    {
        $this->info("\n[Vérification des logs d'erreur]");
        
        // Cette fonction est limitée car nous ne pouvons pas facilement accéder aux logs depuis la commande
        // Mais nous pouvons donner des conseils à l'utilisateur
        
        $this->info("Vérifiez les logs d'erreur dans storage/logs/laravel.log pour plus de détails sur les erreurs.");
        $this->info("Recherchez les messages contenant 'Erreur lors de la génération des recommandations'.");
        
        // Vérifier si le fichier de log existe et est accessible
        if (file_exists(storage_path('logs/laravel.log')) && is_readable(storage_path('logs/laravel.log'))) {
            $logContent = file_get_contents(storage_path('logs/laravel.log'));
            $logLines = explode("\n", $logContent);
            
            // Rechercher les dernières erreurs liées aux recommandations
            $recommendationErrors = [];
            $errorCount = 0;
            
            foreach (array_reverse($logLines) as $line) {
                if (strpos($line, 'Erreur lors de la génération des recommandations') !== false) {
                    $recommendationErrors[] = $line;
                    $errorCount++;
                    
                    if ($errorCount >= 5) {
                        break;
                    }
                }
            }
            
            if (!empty($recommendationErrors)) {
                $this->info("\nDernières erreurs de recommandation trouvées:");
                foreach ($recommendationErrors as $error) {
                    $this->line($error);
                }
            }
        } else {
            $this->warn("Impossible d'accéder au fichier de log.");
        }
    }
}