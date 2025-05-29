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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('type')->default('video'); // video, text, quiz, etc.
            $table->text('content')->nullable();
            $table->string('video_url')->nullable();
            $table->integer('duration')->nullable(); // en minutes
            $table->integer('order')->default(0);
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index(['section_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
