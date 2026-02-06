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
    Schema::create('tm_service_our_missions', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('service_id');
      $table->string('title');
      $table->text('desc');
      $table->string('image');
      $table->timestamps();

      $table->foreign('service_id')->references('id')->on('tm_services')->onDelete('cascade');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('tm_service_our_mission');
  }
};
