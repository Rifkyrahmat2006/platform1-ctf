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
        Schema::create('crm_leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp_number');
            $table->enum('category', ['hot', 'cold'])->default('cold');
            $table->enum('status', ['new', 'contacted', 'qualified', 'proposal', 'negotiation', 'converted', 'lost'])->default('new');
            
            // Additional Info
            $table->string('source')->nullable()->comment('Sumber leads: referral, social media, website, event, etc');
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            
            // Conversion tracking
            $table->unsignedBigInteger('converted_to_client_id')->nullable();
            $table->timestamp('converted_at')->nullable();
            
            // User tracking
            $table->unsignedBigInteger('assigned_to')->nullable()->comment('Sales person assigned');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('category');
            $table->index('status');
            $table->index('assigned_to');
            $table->index('converted_to_client_id');
            
            // Foreign keys
            $table->foreign('converted_to_client_id')
                  ->references('id')
                  ->on('crm_clients')
                  ->onDelete('set null');
            
            $table->foreign('assigned_to')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
            
            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
            
            $table->foreign('updated_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_leads');
    }
};
