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
            $table->foreignId('pond_id')->constrained('ponds')->onDelete('cascade');
            $table->date('harvest_date');
            $table->string('species');

            // Kolom untuk rincian ukuran (gunakan decimal untuk kg)
            $table->decimal('total_kg', 10, 2)->default(0);
            $table->decimal('size_ll', 10, 2)->nullable()->comment('Large-Large size');
            $table->decimal('size_l', 10, 2)->nullable()->comment('Large size');
            $table->decimal('size_m', 10, 2)->nullable()->comment('Medium size');
            $table->decimal('size_s', 10, 2)->nullable()->comment('Small size');
            $table->decimal('size_ss', 10, 2)->nullable()->comment('Small-Small size');
            $table->decimal('size_c', 10, 2)->nullable()->comment('Campuran/C size');
            $table->decimal('size_reject', 10, 2)->nullable();

            $table->string('sell_to_other')->nullable();
            $table->text('findings_of_non_conformity')->nullable(); // Temuan ketidaksesuaian

            // Anda mungkin ingin menambahkan siapa yang mencatat data ini
            $table->foreignId('user_id')->nullable()->constrained('users');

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
