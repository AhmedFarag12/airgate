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
        Schema::table('undertakings', function (Blueprint $table) {
                $table->unsignedBigInteger('operator_id')->nullable();
                $table->unsignedBigInteger('loader_id')->nullable();
                $table->foreign('operator_id')->references('id')->on('opertor_names')->onDelete('cascade');
                $table->foreign('loader_id')->references('id')->on('loader_names')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('undertakings', function (Blueprint $table) {
            //
        });
    }
};
