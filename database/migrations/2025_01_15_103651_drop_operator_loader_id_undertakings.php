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
            $table->dropColumn('x_ray_operator');
            $table->dropColumn('loader_name');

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
