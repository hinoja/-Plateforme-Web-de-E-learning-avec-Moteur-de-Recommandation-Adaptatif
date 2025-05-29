<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('course_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('learner_id')->constrained('learners')->onDelete('cascade');
            $table->float('score')->default(0); // Score de recommandation
            $table->json('factors')->nullable(); // Facteurs qui ont influencé la recommandation
            $table->boolean('is_viewed')->default(false);
            $table->timestamp('recommended_at')->useCurrent();
            $table->timestamps();

            // Index pour améliorer les performances des requêtes
            $table->index(['learner_id', 'course_id']);
            $table->index('score');
            $table->index('recommended_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_recommendations');
    }
};
