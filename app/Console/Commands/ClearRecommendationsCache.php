<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Learner;
use Illuminate\Support\Facades\Cache;

class ClearRecommendationsCache extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clear-recommendations-cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Clearing recommendations cache...');

        $learners = Learner::all();
        $cleared = 0;

        foreach ($learners as $learner) {
            $cacheKey = 'learner_recommendations_' . $learner->id;
            if (Cache::forget($cacheKey)) {
                $cleared++;
            }
        }
        $this->info("Cleared recommendations cache for {$cleared} learners.");

        return 0;
    }
}
