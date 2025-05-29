<?php

use App\Console\Commands\GenerateRecommendations;
use App\Console\Commands\ClearRecommendationsCache;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Commande pour générer les recommandations via Closure
// Note: Cette commande est redondante avec la commande dédiée recommendations:generate
Artisan::command('recommendations:run', function () {
    $this->call('recommendations:generate');
})->purpose('Generate course recommendations for all learners');

// Commande pour vider le cache des recommandations via Closure
// Note: Cette commande est redondante avec la commande dédiée recommendations:clear
Artisan::command('recommendations:flush', function () {
    $this->call('recommendations:clear');
})->purpose('Clear recommendations cache for all learners');

// Commande pour afficher le statut des recommandations
Artisan::command('recommendations:status', function () {
    $learnerCount = \App\Models\Learner::count();
    $cacheCount = 0;

    foreach (\App\Models\Learner::all() as $learner) {
        $cacheKey = 'learner_recommendations_' . $learner->id;
        if (\Illuminate\Support\Facades\Cache::has($cacheKey)) {
            $cacheCount++;
        }
    }

    $this->info("Statut des recommandations:");
    $this->table(
        ['Total apprenants', 'Avec recommandations en cache', 'Sans recommandations en cache'],
        [[$learnerCount, $cacheCount, $learnerCount - $cacheCount]]
    );

    if ($cacheCount < $learnerCount) {
        $this->comment("Conseil: Exécutez 'php artisan recommendations:generate' pour générer toutes les recommandations manquantes.");
    }
})->purpose('Show recommendations cache status');

// Commande pour tester le service de recommandation pour un apprenant spécifique
Artisan::command('recommendations:test {learner_id}', function ($learnerId) {
    $learner = \App\Models\Learner::find($learnerId);

    if (!$learner) {
        $this->error("Apprenant avec l'ID {$learnerId} non trouvé.");
        return 1;
    }

    $this->info("Génération des recommandations de test pour l'apprenant #{$learnerId}...");

    $recommendationService = app(\App\Services\RecommendationService::class);
    $recommendations = $recommendationService->getRecommendationsForLearner($learner, 5);

    if ($recommendations->isEmpty()) {
        $this->warn("Aucune recommandation générée pour cet apprenant.");
        return 0;
    }

    $this->info("Top 5 des recommandations:");

    $data = [];
    foreach ($recommendations as $index => $course) {
        $data[] = [
            $index + 1,
            $course->id,
            $course->title,
            $course->category->name,
            number_format($course->rating, 1) . '/5.0'
        ];
    }

    $this->table(['#', 'ID', 'Titre', 'Catégorie', 'Note'], $data);

    return 0;
})->purpose('Test recommendation generation for a specific learner');
