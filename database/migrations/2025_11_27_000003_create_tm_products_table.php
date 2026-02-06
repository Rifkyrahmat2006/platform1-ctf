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
        Schema::create('tm_products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('category_id')->constrained('tm_product_categories')->cascadeOnDelete();
            $table->foreignId('brand_id')->constrained('tm_brands')->cascadeOnDelete();
            $table->string('version_label')->default('1.0.0');
            $table->json('technology_stack')->nullable(); // Store as JSON array
            $table->json('dependencies')->nullable(); // Store related product IDs
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('product_code');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tm_products');
    }
};
