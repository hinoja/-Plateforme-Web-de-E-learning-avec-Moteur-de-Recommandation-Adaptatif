<?php

namespace App\Providers;

use App\Livewire\Courses\AddCourses;
use App\Livewire\CoursesFavorites;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Livewire::component('courses.create', AddCourses::class);
        Livewire::component('courses-favorites', CoursesFavorites::class);

        // Écouter l'événement de fin des migrations
        Event::listen(MigrationsEnded::class, function () {
            Log::info('Migrations terminées, vérification des cours publiés...');

            // Vérifier s'il y a des cours avec date de publication
            $publishedCount = \App\Models\Course::whereNotNull('published_at')->count();
            Log::info("Nombre de cours publiés (avec date de publication) : $publishedCount");

            if ($publishedCount === 0) {
                Log::info("Aucun cours publié trouvé, vérification des cours non publiés...");

                // Vérifier s'il y a des cours dans la base de données
                $totalCourses = \App\Models\Course::count();

                if ($totalCourses > 0) {
                    Log::info("$totalCourses cours trouvés, publication...");

                    // Publier tous les cours
                    \App\Models\Course::query()->update([
                        'published_at' => now()
                    ]);

                    Log::info("Tous les cours ont été publiés avec une date de publication.");
                }
            }
        });
    }
}



