<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('banners', function (Blueprint $table) {
      $table->id();

      $table->string('placement', 40)->default('home_hero'); 
      // home_hero | top_strip | home_promo

      $table->string('title')->nullable();
      $table->string('subtitle')->nullable();
      $table->string('button_text')->nullable();
      $table->string('button_url')->nullable();

      $table->string('image_path');
      $table->string('image_mobile_path')->nullable();

      $table->unsignedInteger('sort_order')->default(0);
      $table->boolean('is_active')->default(true);

      $table->timestamp('starts_at')->nullable();
      $table->timestamp('ends_at')->nullable();

      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('banners');
  }
};