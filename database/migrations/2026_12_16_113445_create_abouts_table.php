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
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->default('01 / About Us');
            $table->string('heading')->default('Quiet Precision Meets');
            $table->string('heading_highlight')->nullable()->default('Timeless Editorial Craft.');
            $table->text('description')->nullable();
            $table->text('quote_text')->nullable();
            $table->string('quote_author')->nullable()->default('— Clara Vance, Creative Director');
            $table->json('metrics')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('image_caption')->nullable()->default('North Daylight Loft — Stage A');
            $table->string('established_text')->nullable()->default('Est. 2018');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
