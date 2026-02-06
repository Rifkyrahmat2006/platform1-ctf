<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTitleReadingTimePublishedAtToTmArticlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tm_articles', function (Blueprint $table) {
            $table->string('title')->nullable()->after('author_id');
            $table->string('reading_time',100)->nullable()->after('thumbnail');
            $table->timestamp('published_at')->nullable()->after('is_draft');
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
            $table->dropColumn('title');
            $table->dropColumn('reading_time');
            $table->dropColumn('published_at');
        });
    }
}
