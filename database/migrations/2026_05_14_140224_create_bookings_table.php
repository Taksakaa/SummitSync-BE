<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->string('route_name');
            $table->string('route_id');
            $table->date('hiking_date');
            $table->string('leader_name');
            $table->string('leader_id_number');
            $table->string('leader_phone');
            $table->string('leader_email');
            $table->integer('total_people');
            $table->integer('price_per_person');
            $table->integer('total_price');
            $table->enum('status', ['PENDING', 'CONFIRMED', 'CANCELLED'])->default('PENDING');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};