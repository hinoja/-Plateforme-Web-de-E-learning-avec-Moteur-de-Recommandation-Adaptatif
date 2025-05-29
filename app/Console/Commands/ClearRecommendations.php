<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClearRecommendations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'recommendations:clear';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear all course recommendations from the system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            DB::beginTransaction();

            // Supprimer toutes les recommandations
            DB::table('course_recommendations')->truncate();

            DB::commit();
            $this->info('All recommendations have been cleared successfully!');
            Log::info('Recommendations cleared successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('An error occurred while clearing recommendations: ' . $e->getMessage());
            Log::error('Error clearing recommendations: ' . $e->getMessage());
        }
    }
}
