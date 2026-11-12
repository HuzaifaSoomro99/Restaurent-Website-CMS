<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('phone', 30);
            $table->string('email');

            $table->date('reservation_date');
            $table->time('reservation_time');

            $table->unsignedTinyInteger('guests');

            $table->text('special_requests')->nullable();

            $table->string('status')->default('pending');

            $table->timestamps();

            $table->index([
                'reservation_date',
                'reservation_time',
                'status'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};