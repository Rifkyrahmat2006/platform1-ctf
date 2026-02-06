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
        Schema::create('intern_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_number', 30)->unique();
            $table->foreignId('position_id')->constrained('intern_positions')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 20);
            $table->date('date_of_birth');
            $table->text('address');
            $table->enum('education_level', ['sma', 'd3', 's1', 's2']);
            $table->string('institution_name');
            $table->string('major');
            $table->decimal('gpa', 3, 2)->nullable();
            $table->integer('semester')->nullable();
            $table->string('cv_file')->nullable();
            $table->string('cover_letter_file')->nullable();
            $table->string('transcript_file')->nullable();
            $table->string('certificate_file')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->text('motivation_letter')->nullable();
            $table->date('available_start_date');
            $table->enum('status', ['pending', 'reviewed', 'interview', 'accepted', 'rejected', 'withdrawn'])->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->dateTime('interview_date')->nullable();
            $table->text('interview_notes')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->text('rejected_reason')->nullable();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete()->comment('Assigned supervisor after acceptance');
            $table->timestamps();
            $table->softDeletes();

            $table->index('application_number');
            $table->index('position_id');
            $table->index('user_id');
            $table->index('status');
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_applications');
    }
};
