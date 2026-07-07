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
        Schema::create('mbbs_country_fees', function (Blueprint $table) {
            $table->id();
            $table->string('country');
            $table->string('total_fee');
            $table->string('duration');
            $table->string('medium')->default('English');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mbbs_country_fees');
    }
};
