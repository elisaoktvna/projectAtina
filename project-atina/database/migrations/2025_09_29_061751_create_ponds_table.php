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
        Schema::create('ponds', function (Blueprint $table) {
            $table->id();

            // Kunci relasi
            $table->foreignId('registration_id')->unique()->constrained('registrations');
            $table->foreignId('farmer_id')->constrained('farmers');
            $table->foreignId('subdistrict_id')->constrained('subdistricts');
            $table->foreignId('inspector_id')->nullable()->constrained('users');

            // Data Identitas Tambak
            $table->string('code')->unique(); // Kode final dari approval
            $table->string('name_of_farm');
            $table->string('village');
            $table->string('regency');

            // Data Lokasi & Luas
            $table->string('coordinates')->nullable(); // Penambahan field Koordinat
            $table->decimal('total_area', 10, 2)->nullable();
            $table->decimal('effective_area', 10, 2)->nullable();

            // Data Status & Lainnya
            $table->enum('farm_status', ['active', 'inactive', 'other'])->default('active'); // Penambahan Status Tambak
            $table->string('legality_of_farm')->nullable();
            $table->string('path_pdf')->nullable();
            $table->date('registration_date')->nullable(); // Tanggal pendaftaran resmi (bisa diisi saat approval)

            // Data dari Form Approval
            $table->string('registered_by_initials')->nullable(); // Penambahan Inisial Internal
            $table->dateTime('activity_start_hour')->nullable(); // Penambahan Jam Mulai
            $table->dateTime('activity_end_hour')->nullable(); // Penambahan Jam Selesai

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ponds');
    }
};
