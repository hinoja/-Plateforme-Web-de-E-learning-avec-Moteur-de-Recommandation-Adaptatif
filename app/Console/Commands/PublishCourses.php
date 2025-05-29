<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Course;

class PublishCourses extends Command
{
    protected $signature = 'courses:publish {--all} {--id=}';
    protected $description = 'Publier des cours (tous ou un spécifique)';

    public function handle()
    {
        if ($this->option('all')) {
            // Publier tous les cours
            $count = Course::where('status', '!=', 'published')
                ->update(['status' => 'published']);
            
            $this->info("$count cours ont été publiés avec succès.");
        } elseif ($id = $this->option('id')) {
            // Publier un cours spécifique
            $course = Course::find($id);
            
            if (!$course) {
                $this->error("Cours avec ID $id non trouvé.");
                return 1;
            }
            
            $course->status = 'published';
            $course->save();
            
            $this->info("Le cours '{$course->title}' a été publié avec succès.");
        } else {
            // Afficher tous les cours avec leur statut
            $courses = Course::select('id', 'title', 'status')->get();
            
            $this->table(
                ['ID', 'Titre', 'Statut'],
                $courses->map(function ($course) {
                    return [
                        'id' => $course->id,
                        'title' => $course->title,
                        'status' => $course->status
                    ];
                })
            );
            
            $this->info("Utilisez --all pour publier tous les cours ou --id=X pour publier un cours spécifique.");
        }
        
        return 0;
    }
}