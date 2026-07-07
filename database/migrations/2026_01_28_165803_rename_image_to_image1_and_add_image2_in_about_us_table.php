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
        Schema::table('about_us', function (Blueprint $table) {
            // rename image -> image1
            $table->renameColumn('image', 'image1');

            // add image2
            $table->string('image2')->nullable()->after('image1');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('about_us', function (Blueprint $table) {
            // revert back
            $table->renameColumn('image1', 'image');
            $table->dropColumn('image2');
        });
    }
};
