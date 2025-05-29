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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('content');
            $table->string('image')->nullable();
            $table->string('file')->nullable();
            $table->string('url_tutorials')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->enum('difficulty_level', ['beginner', 'intermediate', 'advanced'])->default('beginner');
            $table->string('language')->default('Français');
            // $table->decimal('price', 8, 2)->default(0.00)->nullable();
            // $table->boolean('is_free')->default(false)->nullable();
            $table->enum('status', ['draft', 'pending', 'published', 'rejected'])->default('draft');
            $table->integer('duration')->default(0);
            $table->integer('lessons_count')->default(0)->nullable();
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->integer('ratings_count')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('instructor_id')->constrained();

            //metrics

            $table->float('popularity_score')->default(0);
            $table->integer('enrollments_count')->default(0);
            $table->integer('likes_count')->default(0);

            // Index pour améliorer les performances des tris
            $table->index('popularity_score');
            $table->index('enrollments_count');
            $table->index('likes_count');
            $table->timestamps();
            $table->softDeletes();




        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
