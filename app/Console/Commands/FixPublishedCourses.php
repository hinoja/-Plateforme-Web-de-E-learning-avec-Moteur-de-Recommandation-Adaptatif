<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Course;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FixPublishedCourses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'courses:fix-published';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ajoute une date de publication aux cours publiés qui n\'en ont pas';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Vérification des cours publiés...');

        // Compter les cours avec statut publié mais sans date de publication
        $publishedNoDateCount = Course::where('status', 'published')
            ->whereNull('published_at')
            ->count();

        $this->info("Nombre de cours avec statut 'published' mais sans date de publication : $publishedNoDateCount");

        // Compter les cours correctement publiés (avec statut et date)
        $publishedWithDateCount = Course::where('status', 'published')
            ->whereNotNull('published_at')
            ->count();

        $this->info("Nombre de cours correctement publiés (avec statut et date) : $publishedWithDateCount");

        // Si aucun cours n'a de problème, terminer
        if ($publishedNoDateCount === 0) {
            if ($publishedWithDateCount > 0) {
                $this->info('Tous les cours publiés ont déjà une date de publication. Aucune action nécessaire.');
                return Command::SUCCESS;
            } else {
                $this->warn('Aucun cours publié trouvé dans la base de données.');

                // Vérifier s'il y a des cours non publiés
                $unpublishedCount = Course::where('status', '!=', 'published')->count();
                if ($unpublishedCount > 0) {
                    $this->info("Il y a $unpublishedCount cours non publiés dans la base de données.");

                    if ($this->confirm('Voulez-vous publier ces cours ?')) {
                        $updated = Course::where('status', '!=', 'published')
                            ->update([
                                'status' => 'published',
                                'published_at' => Carbon::now()
                            ]);

                        $this->info("$updated cours ont été publiés avec succès.");
                        return Command::SUCCESS;
                    }
                } else {
                    $this->error('Aucun cours trouvé dans la base de données.');

                    if ($this->confirm('Voulez-vous créer quelques cours de test ?')) {
                        $this->call('courses:publish-test');
                        return Command::SUCCESS;
                    }
                }

                return Command::FAILURE;
            }
        }

        // Mettre à jour les cours publiés sans date
        if ($this->confirm("Voulez-vous ajouter une date de publication aux $publishedNoDateCount cours publiés qui n'en ont pas ?")) {
            $now = Carbon::now();

            $updated = Course::where('status', 'published')
                ->whereNull('published_at')
                ->update(['published_at' => $now]);

            $this->info("$updated cours ont été mis à jour avec une date de publication.");

            // Vérifier le résultat
            $newPublishedWithDateCount = Course::where('status', 'published')
                ->whereNotNull('published_at')
                ->count();

            $this->info("Nombre de cours correctement publiés après mise à jour : $newPublishedWithDateCount");

            if ($newPublishedWithDateCount > 0) {
                $this->info('Vous pouvez maintenant exécuter la commande "php artisan recommendations:generate"');
            }

            return Command::SUCCESS;
        }

        $this->info('Opération annulée. Aucun cours n\'a été modifié.');
        return Command::FAILURE;
    }
}
