<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel utama untuk setiap laporan inspeksi rutin
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->string('kode_inspeksi')->unique()->comment('Kode unik untuk setiap laporan inspeksi');
            $table->foreignId('pond_id')->constrained('ponds')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->comment('ID user inspektur yang membuat laporan');
            $table->date('tanggal_kunjungan')->nullable();
            $table->string('status')->default('pending')->comment('pending, approved_by_supervisor, approved, rejected');

            // === Kolom untuk Data Form Lengkap (Solusi PDF) ===
            $table->json('full_form_data')->nullable()->comment('Menyimpan semua data input dari form sebagai JSON');
            $table->string('path_pdf')->nullable()->comment('Path ke file PDF hasil inspeksi yang disimpan');
            // === Kolom untuk Pelacakan Persetujuan (Opsional tapi Sangat Direkomendasikan) ===
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->onDelete('set null')->comment('ID user supervisor yang memverifikasi');
            $table->timestamp('supervisor_approved_at')->nullable();

            $table->foreignId('manager_id')->nullable()->constrained('users')->onDelete('set null')->comment('ID user manajer yang menyetujui');
            $table->timestamp('manager_approved_at')->nullable();

            $table->timestamps();
        });


    }

    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
