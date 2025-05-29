<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Learner;

class UserActionRequiresRecommendationRefresh
{
    use Dispatchable, SerializesModels;

    public $learner;

    /**
     * Create a new event instance.
     */
    public function __construct(Learner $learner)
    {
        $this->learner = $learner;
    }
}