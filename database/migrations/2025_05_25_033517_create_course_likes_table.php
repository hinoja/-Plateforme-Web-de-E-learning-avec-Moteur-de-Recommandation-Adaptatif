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
        if (!Schema::hasTable('course_likes')) {
            Schema::create('course_likes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained()->onDelete('cascade');
                $table->foreignId('learner_id')->constrained()->onDelete('cascade');
                $table->unsignedInteger('like_count')->default(); // Champ pour le nombre de likes
                $table->timestamps();

                // Unique constraint to prevent duplicate likes
                $table->unique(['course_id', 'learner_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_likes');
    }
};

