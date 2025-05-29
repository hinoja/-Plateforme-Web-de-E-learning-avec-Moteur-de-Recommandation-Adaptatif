<?php

namespace App\Listeners;

use App\Events\UserActionRequiresRecommendationRefresh;
use Illuminate\Support\Facades\Cache;

class RefreshUserRecommendations
{
    /**
     * Handle the event.
     */
    public function handle(UserActionRequiresRecommendationRefresh $event): void
    {
        // Supprimer le cache des recommandations pour cet utilisateur
        $cacheKey = 'learner_recommendations_' . $event->learner->id;
        Cache::forget($cacheKey);
    }
}
