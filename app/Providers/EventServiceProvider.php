<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\UserActionRequiresRecommendationRefresh;
use App\Listeners\RefreshUserRecommendations;
use App\Events\CourseEnrollment;
use App\Events\CourseLiked;
use App\Events\CourseRated;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        // Événements liés aux recommandations
        CourseEnrollment::class => [
            RefreshUserRecommendations::class,
        ],
        CourseLiked::class => [
            RefreshUserRecommendations::class,
        ],
        CourseRated::class => [
            RefreshUserRecommendations::class,
        ],
        UserActionRequiresRecommendationRefresh::class => [
            RefreshUserRecommendations::class,
        ],
    ];

    public function boot(): void
    {
        //
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}


