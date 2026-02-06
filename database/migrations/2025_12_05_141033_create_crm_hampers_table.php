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
        Schema::create('crm_hampers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('crm_clients')->cascadeOnDelete();
            $table->year('year');
            $table->enum('status', ['pending', 'preparing', 'sent', 'received', 'returned'])->default('pending');
            $table->string('hampers_type')->nullable();
            $table->string('tracking_number')->nullable(); // Nomor resi pengiriman
            $table->string('courier')->nullable();
            $table->date('sent_at')->nullable();
            $table->date('received_at')->nullable();
            $table->text('delivery_address')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            
            // Unique constraint: 1 client hanya 1 hampers per tahun
            $table->unique(['client_id', 'year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_hampers');
    }
};
