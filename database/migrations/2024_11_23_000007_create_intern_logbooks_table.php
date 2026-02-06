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
        Schema::create('intern_logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained('intern_placements')->cascadeOnDelete();
            $table->foreignId('intern_id')->constrained('users')->cascadeOnDelete();
            $table->date('log_date');
            $table->text('activity_description');
            $table->text('learning_outcome')->nullable();
            $table->string('attachment_file')->nullable();
            $table->enum('status', ['draft', 'submitted', 'approved', 'revision'])->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('placement_id');
            $table->index('intern_id');
            $table->index('log_date');
            $table->index('status');
            $table->index(['intern_id', 'log_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_logbooks');
    }
};
