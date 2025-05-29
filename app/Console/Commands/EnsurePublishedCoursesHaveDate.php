/**
 * Execute the console command.
 *
 * @return int
 */
public function handle()
{
    $this->info('Vérification des cours publiés...');

    // Vérifier s'il y a des cours avec date de publication
    $publishedCount = Course::whereNotNull('published_at')->count();
    $this->info("Nombre de cours publiés (avec date de publication) : $publishedCount");

    if ($publishedCount === 0) {
        $this->warn("Aucun cours publié trouvé.");

        // Vérifier s'il y a des cours dans la base de données
        $totalCourses = Course::count();

        if ($totalCourses > 0) {
            $this->info("$totalCourses cours trouvés dans la base de données.");

            if ($this->confirm('Voulez-vous publier tous les cours ?')) {
                // Publier tous les cours
                Course::query()->update([
                    'published_at' => now()
                ]);

                $this->info("Tous les cours ont été publiés avec une date de publication.");

                // Vérifier à nouveau
                $newPublishedCount = Course::whereNotNull('published_at')->count();
                $this->info("Nombre de cours publiés après mise à jour : $newPublishedCount");
            }
        } else {
            $this->error("Aucun cours trouvé dans la base de données.");
        }
    }

    return Command::SUCCESS;
}

