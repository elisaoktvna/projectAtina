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
        Schema::create('shrimp_seed_spreads', function (Blueprint $table) {
            $table->id();
            // Gantikan baris lama Anda dengan ini
            $table->foreignId('id_pond')->constrained('ponds')->onDelete('cascade');
            $table->date('date')->nullable();
            $table->string('type_of_stock')->nullable();
            $table->integer('stock_age')->nullable();
            $table->integer('total_release')->nullable();
            $table->string('number_of_pond')->nullable();
            $table->string('name')->nullable();
            $table->string('name_of_supplier')->nullable();
            $table->decimal('area', 10, 2)->nullable();
            $table->date('harvest_plan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shrimp_seed_spreads');
    }
};
