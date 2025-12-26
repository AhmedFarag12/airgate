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
            $table->string('screening_date')->nullable()->after('baybill');
            $table->string('screening_time')->nullable()->after('screening_date');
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
