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
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('airport_id');
            $table->unsignedBigInteger('airline_id');
            $table->string('flight_number');
            $table->date('flight_date');
            $table->unsignedBigInteger('country_id');
            $table->unsignedBigInteger('city_id');
            $table->integer('passengers');
            $table->integer('remaining');
            $table->enum('status', [0,1,2,3,4])->default(0);


            // Foreign key constraints
            $table->foreign('airport_id')->references('id')->on('airports')->onDelete('cascade');
            $table->foreign('airline_id')->references('id')->on('air_lines')->onDelete('cascade');
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
            $table->foreign('city_id')->references('id')->on('cities')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
