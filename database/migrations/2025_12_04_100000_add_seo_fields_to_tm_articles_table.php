<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSeoFieldsToTmArticlesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tm_articles', function (Blueprint $table) {
            // SEO Fields
            $table->string('focus_keyword')->nullable()->after('keywords');
            $table->string('meta_description', 160)->nullable()->after('focus_keyword');
            $table->string('canonical_url')->nullable()->after('meta_description');

            // SEO Score & Analysis
            $table->integer('seo_score')->default(0)->after('canonical_url');
            $table->json('seo_analysis')->nullable()->after('seo_score');

            // Focus Keyword Analysis
            $table->json('keyword_analysis')->nullable()->after('seo_analysis');

            // Reliability Score
            $table->integer('reliability_score')->default(0)->after('keyword_analysis');
            $table->json('reliability_analysis')->nullable()->after('reliability_score');

            // Headline Score
            $table->integer('headline_score')->default(0)->after('reliability_analysis');
            $table->json('headline_analysis')->nullable()->after('headline_score');

            // Image Alt Texts (JSON array)
            $table->json('image_alt_texts')->nullable()->after('headline_analysis');

            // Internal & External Links Count
            $table->integer('internal_links_count')->default(0)->after('image_alt_texts');
            $table->integer('external_links_count')->default(0)->after('internal_links_count');

            // Last SEO Check
            $table->timestamp('last_seo_check')->nullable()->after('external_links_count');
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
            $table->dropColumn([
                'focus_keyword',
                'meta_description',
                'canonical_url',
                'seo_score',
                'seo_analysis',
                'keyword_analysis',
                'reliability_score',
                'reliability_analysis',
                'headline_score',
                'headline_analysis',
                'image_alt_texts',
                'internal_links_count',
                'external_links_count',
                'last_seo_check'
            ]);
        });
    }
}
