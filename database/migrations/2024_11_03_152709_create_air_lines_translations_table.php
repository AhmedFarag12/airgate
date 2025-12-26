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
        Schema::create('air_lines_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('air_lines_id');
            $table->foreign('air_lines_id')->references('id')->on('air_lines')->onDelete('cascade');
            $table->string('locale');
            $table->text('title');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('air_lines_translations');
    }
};
