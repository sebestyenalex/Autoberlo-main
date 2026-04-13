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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->integer('year');
            $table->string('license_plate')->unique();
            $table->integer('seats');
            $table->string('color');
            $table->integer('daily_price');
            $table->string('image')->nullable();
            $table->foreignId('transmission_id')->nullabe()->constrained('transmissions');
            $table->foreignId('fuel_id')->nullabe()->constrained('fuels');
            $table->text('description')->nullable();
            $table->enum('status',['available','rented','maintenance'])->default('available');
            $table->timestamps();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
