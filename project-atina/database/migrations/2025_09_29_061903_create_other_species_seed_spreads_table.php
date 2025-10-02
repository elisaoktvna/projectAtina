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
        Schema::create('other_species_seed_spreads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pond')->constrained('ponds')->onDelete('cascade');
            $table->date('date')->nullable();
            $table->string('type_of_stock')->nullable();
            $table->integer('stock_age')->nullable();
            $table->integer('total_release')->nullable();
            $table->string('number_of_pond')->nullable();
            $table->string('source_of_stock')->nullable();
            $table->string('species')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('other_species_seed_spreads');
    }
};
