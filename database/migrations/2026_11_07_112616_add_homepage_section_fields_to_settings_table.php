<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('specialities_heading')->nullable();
            $table->text('specialities_description')->nullable();

            $table->string('popular_dishes_heading')->nullable();
            $table->text('popular_dishes_description')->nullable();

            $table->string('visit_us_heading')->nullable();
            $table->text('visit_us_description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'specialities_heading',
                'specialities_description',
                'popular_dishes_heading',
                'popular_dishes_description',
                'visit_us_heading',
                'visit_us_description',
            ]);
        });
    }
};