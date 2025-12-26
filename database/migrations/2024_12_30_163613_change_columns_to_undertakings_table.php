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
        Schema::table('c', function (Blueprint $table) {
            $table->string('x_ray_operator')->nullable()->after('employee_id')->change();
            $table->string('seal_number')->nullable()->after('x_ray_operator')->change();
            $table->string('loader_name')->nullable()->after('seal_number')->change();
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
