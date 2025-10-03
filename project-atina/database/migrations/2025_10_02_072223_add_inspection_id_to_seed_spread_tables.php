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
        // Menambah kolom ke tabel shrimp_seed_spreads
        Schema::table('shrimp_seed_spreads', function (Blueprint $table) {
            // foreignId bisa null, karena data awal tidak punya inspection_id
            $table->foreignId('inspection_id')->nullable()->after('id_pond')->constrained('inspections')->onDelete('cascade');
        });

        // Menambah kolom ke tabel milkfish_seed_spreads
        Schema::table('milkfish_seed_spreads', function (Blueprint $table) {
            $table->foreignId('inspection_id')->nullable()->after('id_pond')->constrained('inspections')->onDelete('cascade');
        });

        // Menambah kolom ke tabel other_species_seed_spreads
        Schema::table('other_species_seed_spreads', function (Blueprint $table) {
            $table->foreignId('inspection_id')->nullable()->after('id_pond')->constrained('inspections')->onDelete('cascade');
        });

        // ========================================================
        // ▼▼▼ PERBAIKAN: Menambah kolom ke tabel supporting_inputs ▼▼▼
        // ========================================================
        Schema::table('supporting_inputs', function (Blueprint $table) {
            $table->foreignId('inspection_id')->nullable()->after('id_pond')->constrained('inspections')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shrimp_seed_spreads', function (Blueprint $table) {
            $table->dropForeign(['inspection_id']);
            $table->dropColumn('inspection_id');
        });

        Schema::table('milkfish_seed_spreads', function (Blueprint $table) {
            $table->dropForeign(['inspection_id']);
            $table->dropColumn('inspection_id');
        });

        Schema::table('other_species_seed_spreads', function (Blueprint $table) {
            $table->dropForeign(['inspection_id']);
            $table->dropColumn('inspection_id');
        });

        // ========================================================
        // ▼▼▼ PERBAIKAN: Menghapus kolom dari tabel supporting_inputs ▼▼▼
        // ========================================================
        Schema::table('supporting_inputs', function (Blueprint $table) {
            $table->dropForeign(['inspection_id']);
            $table->dropColumn('inspection_id');
        });
    }
};
