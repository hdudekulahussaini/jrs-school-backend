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
        Schema::create('courses_offered_settings', function (Blueprint $table) {
            $table->id();
            $table->string('title', 190)->default('Courses Offered');
            $table->string('subtitle', 255)->nullable();
            $table->string('badge_title', 150)->nullable();
            $table->string('badge_subtitle', 190)->nullable();
            $table->string('badge_icon', 100)->nullable();
            $table->string('classes_heading', 150)->default('CLASSES');
            $table->string('classes_badge', 150)->nullable();
            $table->string('classes_icon', 100)->nullable();
            $table->string('streams_heading', 150)->default('INTERMEDIATE STREAMS');
            $table->string('streams_badge', 150)->nullable();
            $table->string('streams_icon', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses_offered_settings');
    }
};
