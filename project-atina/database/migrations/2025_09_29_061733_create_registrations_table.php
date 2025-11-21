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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('reg')->unique();
            $table->foreignId('inspector_id')->constrained('users');

            $table->enum('status', ['pending_approval', 'approved', 'rejected'])->default('pending_approval');
            $table->json('draft_data');

            // TAMBAHKAN: Tanggal inspeksi dari form
            $table->date('inspection_date')->nullable();

            // Info approval
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->string('pdf_path')->nullable();

           
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }

};
