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
        Schema::create('tm_product_licenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('tm_products')->cascadeOnDelete();
            $table->foreignId('license_type_id')->constrained('tm_licenses_type')->cascadeOnDelete();
            $table->decimal('price', 12, 2)->nullable();
            $table->integer('trial_duration')->nullable();
            $table->decimal('discount')->nullable();
            $table->integer('seat_limit')->nullable(); // For seat-based licenses
            $table->integer('usage_limit')->nullable(); // For usage-based licenses
            $table->text('terms_and_conditions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('product_id');
            $table->index('license_type_id');
            $table->unique(['product_id', 'license_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tm_product_licenses');
    }
};
