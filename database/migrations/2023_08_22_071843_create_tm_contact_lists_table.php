<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTmContactListsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('tm_contact_lists', function (Blueprint $table) {
      $table->id();
      $table->string('name');
      $table->string('companyName');
      $table->string('email')->unique();
      $table->string('phone');
      $table->string('subject', 100);
      $table->text('message');
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('tm_contact_lists');
  }
}
