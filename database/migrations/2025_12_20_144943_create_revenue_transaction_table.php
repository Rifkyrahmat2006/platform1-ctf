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
        Schema::create('revenue_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_order_id')->constrained('tm_sales_orders')->onDelete('cascade');
            $table->string('order_number')->index();
            $table->foreignId('product_license_id')->constrained('tm_product_licenses');
            $table->decimal('revenue_amount', 12, 2);
            $table->enum('revenue_type', ['subscription', 'lifetime'])->default('subscription');
            $table->timestamp('transaction_date');
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->timestamps();
            
            $table->index('transaction_date');
            $table->index(['product_license_id', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revenue_transactions');
    }
};
