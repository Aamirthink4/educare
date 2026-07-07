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
        Schema::create('colleges', function (Blueprint $table) {
        $table->id();
        $table->foreignId('study_abroad_country_id')
              ->constrained('study_abroad_countries')
              ->cascadeOnDelete();
        $table->string('name');
        $table->string('title');
        $table->text('description')->nullable();
        $table->json('images')->nullable();
        $table->boolean('status')->default(1);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colleges');
    }
};
