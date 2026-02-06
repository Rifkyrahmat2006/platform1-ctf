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
    Schema::create('tm_service_about_details', function (Blueprint $table) {
      $table->id();
      $table->string('title');
      $table->text('desc');
      $table->string('icon', 100);
      $table->string('image');
      $table->boolean('is_active')->default(1);
      $table->unsignedBigInteger('service_id');
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('tm_service_about_details');
  }
};
