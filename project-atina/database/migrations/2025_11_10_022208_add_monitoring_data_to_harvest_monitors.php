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
        Schema::table('harvest_monitors', function (Blueprint $table) {
            $table->json('monitoring_data')->nullable()->after('findings_of_non_conformity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('harvest_monitors', function (Blueprint $table) {
            $table->dropColumn('monitoring_data');
        });
    }
};
