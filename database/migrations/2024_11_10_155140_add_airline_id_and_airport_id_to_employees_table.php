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
        Schema::table('employees', function (Blueprint $table) {

             $table->unsignedBigInteger('airline_id')->nullable();
             $table->unsignedBigInteger('airport_id')->nullable();

             $table->foreign('airline_id')->references('id')->on('air_lines')->onDelete('cascade');
             $table->foreign('airport_id')->references('id')->on('airports')->onDelete('cascade');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {

            $table->dropForeign(['airline_id']);
            $table->dropForeign(['airport_id']);
            $table->dropColumn(['airline_id', 'airport_id']);
        });
    }
};
