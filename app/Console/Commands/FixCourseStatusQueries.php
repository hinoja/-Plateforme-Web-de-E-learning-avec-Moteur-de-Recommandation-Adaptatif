<?php

namespace App\Console\Commands;

use App\Models\Course;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FixCourseStatusQueries extends Command
{
    protected $signature = 'courses:fix-status-queries';
    protected $description = 'Corrige les problèmes liés à la colonne status dans les cours';

    public function handle()
    {
        $this->info('Vérification de la structure de la table courses...');

        // Vérifier si la colonne status existe
        $hasStatusColumn = Schema::hasColumn('courses', 'status');

        if (!$hasStatusColumn) {
            $this->warn("La colonne 'status' n'existe pas dans la table courses.");
            
            if ($this->confirm('Voulez-vous ajouter cette colonne?')) {
                // Ajouter la colonne status
                Schema::table('courses', function ($table) {
                    $table->enum('status', ['draft', 'pending', 'published', 'rejected'])->default('draft')->after('language');
                });
                
                $this->info("Colonne 'status' ajoutée avec succès.");
                
                // Mettre à jour le statut des cours existants en fonction de published_at
                $updatedCount = DB::statement("UPDATE courses SET status = 'published' WHERE published_at IS NOT NULL");
                $this->info("Statut mis à jour pour les cours publiés.");
                
                $hasStatusColumn = true;
            }
        }

        if ($hasStatusColumn) {
            // Synchroniser status et published_at
            $inconsistentPublishedCount = Course::where('status', 'published')
                ->whereNull('published_at')
                ->count();
                
            if ($inconsistentPublishedCount > 0) {
                $this->warn("$inconsistentPublishedCount cours ont le statut 'published' mais pas de date de publication.");
                
                if ($this->confirm('Voulez-vous corriger ces incohérences?')) {
                    Course::where('status', 'published')
                        ->whereNull('published_at')
                        ->update(['published_at' => now()]);
                    $this->info("$inconsistentPublishedCount cours ont été mis à jour avec une date de publication.");
                }
            }
            
            $inconsistentNotPublishedCount = Course::whereNotNull('published_at')
                ->where('status', '!=', 'published')
                ->count();
                
            if ($inconsistentNotPublishedCount > 0) {
                $this->warn("$inconsistentNotPublishedCount cours ont une date de publication mais pas le statut 'published'.");
                
                if ($this->confirm('Voulez-vous corriger ces incohérences?')) {
                    Course::whereNotNull('published_at')
                        ->where('status', '!=', 'published')
                        ->update(['status' => 'published']);
                    $this->info("$inconsistentNotPublishedCount cours ont été mis à jour avec le statut 'published'.");
                }
            }
        } else {
            $this->info("Aucune modification n'a été apportée à la structure de la table.");
            $this->info("Assurez-vous que votre code utilise 'published_at' au lieu de 'status' pour déterminer si un cours est publié.");
        }

        return Command::SUCCESS;
    }
}