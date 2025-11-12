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
        Schema::create('harvest_monitors', function (Blueprint $table) {
           $table->id();
            // Relasi ke tabel ponds (Wajib ada)
            $table->foreignId('pond_id')->constrained('ponds')->onDelete('cascade');

            // --- TAHAP 1: FORM PERNYATAAN (Langkah 9 - Offline) ---
            // Menyimpan 24 jawaban 'ya/tidak/budidaya' dalam format JSON
            $table->json('statement_answers')->nullable();
            // Data pendukung tanda tangan petani
            $table->string('farmer_name_signature')->nullable();
            $table->text('farmer_signature_path')->nullable(); // Bisa path file atau data URI base64

            // --- TAHAP 2: STATUS & APPROVAL (Langkah 10 & 11) ---
            // Status default adalah 'pending_approval' saat data baru masuk dari offline
            $table->string('status')->default('pending_approval')->index(); // pending_approval, approved, harvested
            // Siapa manajer yang menyetujui dan kapan
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            // Path untuk menyimpan file PDF yang digenerate setelah approval
            $table->text('statement_pdf_path')->nullable();

            // --- TAHAP 3: INPUT HASIL PANEN (Langkah 12 - Online di Web) ---
            // Semua kolom ini nullable karena baru diisi di tahap akhir
            $table->date('harvest_date')->nullable();
            $table->string('species')->nullable();

            // Rincian hasil panen (menggunakan decimal untuk presisi Kg)
            $table->decimal('total_kg', 10, 2)->nullable()->default(0);
            $table->decimal('size_ll', 10, 2)->nullable();
            $table->decimal('size_l', 10, 2)->nullable();
            $table->decimal('size_m', 10, 2)->nullable();
            $table->decimal('size_s', 10, 2)->nullable();
            $table->decimal('size_ss', 10, 2)->nullable();
            $table->decimal('size_c', 10, 2)->nullable();
            $table->decimal('size_reject', 10, 2)->nullable();

            // Data tambahan hasil panen
            $table->string('sell_to_other')->nullable();
            $table->text('findings_of_non_conformity')->nullable();

            // Siapa admin/petugas yang menginput hasil panen akhir
            $table->foreignId('inputted_by_user_id')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvest_monitors');
    }
};
