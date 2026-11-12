<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {

            // Hero Section
            $table->string('hero_subtitle')->nullable();
            $table->string('hero_heading')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_image')->nullable();

            // Welcome Section
            $table->string('welcome_heading')->nullable();
            $table->text('welcome_description')->nullable();
            $table->string('welcome_image')->nullable();
            $table->string('welcome_image_2')->nullable();
            $table->string('welcome_image_3')->nullable();

            // Our Story Section
            $table->string('story_heading')->nullable();
            $table->text('story_description')->nullable();
            $table->string('story_image')->nullable();

            // Reservation CTA
            $table->string('reservation_heading')->nullable();
            $table->text('reservation_description')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {

            $table->dropColumn([
                'hero_subtitle',
                'hero_heading',
                'hero_description',
                'hero_image',
                'welcome_heading',
                'welcome_description',
                'welcome_image',
                'welcome_image_2',
                'welcome_image_3',
                'story_heading',
                'story_description',
                'story_image',
                'reservation_heading',
                'reservation_description',
            ]);

        });
    }
};