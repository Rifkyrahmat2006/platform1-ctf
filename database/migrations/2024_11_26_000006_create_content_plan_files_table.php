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
        Schema::create('content_plan_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_plan_id')->constrained('content_plans')->onDelete('cascade');
            $table->string('type', 20)->default('file'); // 'file' or 'link'
            $table->string('file_name', 255)->nullable();
            $table->string('file_path', 500)->nullable();
            $table->string('file_type', 100)->nullable();
            $table->string('link', 500)->nullable();
            $table->string('link_label', 255)->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_plan_files');
    }
};
