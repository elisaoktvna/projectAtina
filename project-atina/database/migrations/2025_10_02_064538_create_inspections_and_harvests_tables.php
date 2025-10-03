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
            $table->string('kode_inspeksi')->unique()->nullable();
            $table->foreignId('pond_id')->constrained('ponds')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // ID Inspektur
            $table->date('tanggal_kunjungan')->nullable();
            $table->string('model_inspeksi')->nullable();
            $table->timestamps();
        });

        // Tabel untuk data panen yang dicatat selama inspeksi rutin
        Schema::create('inspection_harvests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained('inspections')->onDelete('cascade');
            $table->date('date')->nullable();
            $table->text('penanganan')->nullable();
            $table->text('cara')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_harvests');
        Schema::dropIfExists('inspections');
    }
};
