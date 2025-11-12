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
            // TTD Inspektur (dari Langkah 9)
            $table->string('inspector_name_signature')->nullable()->after('farmer_signature_path');
            $table->text('inspector_signature_path')->nullable()->after('inspector_name_signature');

            // TTD Manajer (dari Langkah 11)
            $table->string('manager_name_signature')->nullable()->after('approved_at');
            $table->text('manager_signature_path')->nullable()->after('manager_name_signature');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('harvest_monitors', function (Blueprint $table) {
            $table->dropColumn([
                'inspector_name_signature',
                'inspector_signature_path',
                'manager_name_signature',
                'manager_signature_path'
            ]);
        });
    }
};
