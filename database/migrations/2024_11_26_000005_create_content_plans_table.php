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
        Schema::create('content_plans', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255); // Content/Judul Content
            $table->foreignId('channel_id')->nullable()->constrained('tref_channels')->onDelete('set null');
            $table->foreignId('type_id')->nullable()->constrained('tref_content_types')->onDelete('set null');
            $table->text('caption')->nullable();
            $table->foreignId('pillar_id')->nullable()->constrained('tref_content_pillars')->onDelete('set null');
            $table->foreignId('brand_id')->nullable()->constrained('tref_brands')->onDelete('set null');
            $table->foreignId('status_id')->nullable()->constrained('tref_content_statuses')->onDelete('set null');
            $table->date('planned_post_date')->nullable();
            $table->time('planned_post_time')->nullable();
            $table->date('publish_date')->nullable();
            $table->time('publish_time')->nullable();
            $table->string('publish_proof_file', 255)->nullable();
            $table->string('publish_proof_link', 500)->nullable();
            $table->foreignId('pic_id')->nullable()->constrained('users')->onDelete('set null'); // PIC dari user
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_plans');
    }
};
