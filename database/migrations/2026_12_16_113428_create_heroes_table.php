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
        Schema::create('heroes', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->default('Commercial Photography & Film Studio');
            $table->string('heading')->default('Visual Stories Crafted in');
            $table->string('heading_highlight')->nullable()->default('Pure Light.');
            $table->text('description')->nullable();
            $table->string('primary_cta_text')->default('Explore Collection');
            $table->string('primary_cta_link')->default('#collection');
            $table->string('secondary_cta_text')->default('Our Services');
            $table->string('secondary_cta_link')->default('#services');
            $table->json('highlights')->nullable();
            $table->string('primary_image')->nullable();
            $table->string('primary_image_alt')->nullable();
            $table->string('badge_text')->nullable()->default('Selected Works 2026');
            $table->string('secondary_image')->nullable();
            $table->string('secondary_image_alt')->nullable();
            $table->string('secondary_label')->nullable()->default('Still Life No. 14');
            $table->string('secondary_caption')->nullable()->default('Maison Sol');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('heroes');
    }
};
