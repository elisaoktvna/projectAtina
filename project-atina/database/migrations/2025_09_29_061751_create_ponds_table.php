<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ponds', function (Blueprint $table) {
            $table->id();

            // Foreign Keys
            $table->foreignId('registration_id')->unique()->constrained('registrations')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('farmer_id')->constrained('farmers')->onDelete('cascade')->onUpdate('cascade');
            // revisi
            $table->foreignId('regency_id')->nullable()->constrained('regencies')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('subdistrict_id')->nullable()->constrained('subdistricts')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('village_id')->nullable()->constrained('villages')->onDelete('set null')->onUpdate('cascade');
            // end
            $table->foreignId('inspector_id')->nullable()->constrained('users')->onDelete('set null')->onUpdate('cascade');

            // Data Identitas Tambak
            $table->string('code')->unique(); // Kode final dari approval
            $table->string('name_of_farm');

            // Data Lokasi & Luas
            $table->string('coordinates')->nullable(); // Penambahan field Koordinat
            $table->decimal('total_area', 10, 2)->nullable();
            $table->decimal('effective_area', 10, 2)->nullable();

            // Data Status & Lainnya
            $table->enum('farm_status', ['active', 'inactive', 'other'])->default('active');
            $table->string('legality_of_farm')->nullable();
            $table->string('path_pdf')->nullable();
            $table->date('registration_date')->nullable();


            // Data dari Form Approval
            $table->string('registered_by_initials')->nullable();
            $table->dateTime('activity_start_hour')->nullable();
            $table->dateTime('activity_end_hour')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ponds');
    }
};
