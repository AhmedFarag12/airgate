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
            $table->string('x_ray_operator')->after('employee_id');
            $table->string('seal_number')->after('x_ray_operator');
            $table->string('loader_name')->after('seal_number');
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
