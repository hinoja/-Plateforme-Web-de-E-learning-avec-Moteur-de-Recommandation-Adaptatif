<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('speciality')->nullable();
            $table->text('bio')->nullable();
            // $table->text('speciality')->nullable();
            $table->text('expertise')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('social_links')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};
