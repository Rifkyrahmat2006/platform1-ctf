<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddKeywordsExcerptToTmArticlesTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('tm_articles', function (Blueprint $table) {
      $table->text('keywords')->nullable()->after('text');
      $table->string('excerpt')->nullable()->after('keywords');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('tm_articles', function (Blueprint $table) {
      $table->dropColumn('keywords');
      $table->dropColumn('excerpt');
    });
  }
}
