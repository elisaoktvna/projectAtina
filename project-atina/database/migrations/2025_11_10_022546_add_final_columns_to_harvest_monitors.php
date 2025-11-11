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
            if (!Schema::hasColumn('harvest_monitors', 'monitoring_data')) {
                $table->json('monitoring_data')->nullable()->after('findings_of_non_conformity');
            }

            // 2. Kolom BARU untuk menyimpan path PDF Laporan Final
            if (!Schema::hasColumn('harvest_monitors', 'monitoring_pdf_path')) {
                $table->text('monitoring_pdf_path')->nullable()->after('statement_pdf_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('harvest_monitors', function (Blueprint $table) {
            if (Schema::hasColumn('harvest_monitors', 'monitoring_data')) {
                $table->dropColumn('monitoring_data');
            }
            if (Schema::hasColumn('harvest_monitors', 'monitoring_pdf_path')) {
                $table->dropColumn('monitoring_pdf_path');
            }
        });
    }
};
