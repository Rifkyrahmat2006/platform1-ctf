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
        Schema::create('intern_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->unique()->constrained('intern_placements')->restrictOnDelete();
            $table->foreignId('intern_id')->constrained('users')->cascadeOnDelete();
            $table->string('certificate_number', 50)->unique();
            $table->enum('certificate_type', ['completion', 'recommendation', 'appreciation'])->default('completion');
            $table->date('issue_date');
            $table->foreignId('issued_by')->constrained('users')->restrictOnDelete();
            $table->string('file_path')->nullable();
            $table->text('achievement_notes')->nullable();
            $table->boolean('is_sent')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index('certificate_number');
            $table->index('intern_id');
            $table->index('issue_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_certificates');
    }
};
