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
        Schema::create('supporting_inputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pond')->constrained('ponds')->onDelete('cascade');
            $table->string('date')->nullable();
            $table->string('name_of_input');
            $table->string('number_of_pond')->nullable();
            $table->string('quantity')->nullable();
            $table->string('unit')->nullable();
            $table->string('name_of_supplier')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supporting_inputs');
    }
};
