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
        Schema::create('intern_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained('intern_placements')->cascadeOnDelete();
            $table->foreignId('intern_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('evaluator_id')->constrained('users')->restrictOnDelete();
            $table->enum('evaluation_type', ['weekly', 'monthly', 'midterm', 'final']);
            $table->date('evaluation_period_start');
            $table->date('evaluation_period_end');
            
            // Scoring criteria (0-100)
            $table->decimal('technical_skills_score', 5, 2)->nullable();
            $table->decimal('soft_skills_score', 5, 2)->nullable();
            $table->decimal('work_ethic_score', 5, 2)->nullable();
            $table->decimal('communication_score', 5, 2)->nullable();
            $table->decimal('teamwork_score', 5, 2)->nullable();
            $table->decimal('initiative_score', 5, 2)->nullable();
            $table->decimal('problem_solving_score', 5, 2)->nullable();
            $table->decimal('attendance_score', 5, 2)->nullable();
            
            $table->decimal('total_score', 5, 2)->nullable()->comment('Average of all scores');
            $table->enum('grade', ['A', 'B', 'C', 'D', 'E'])->nullable();
            
            $table->text('strengths')->nullable();
            $table->text('weaknesses')->nullable();
            $table->text('recommendations')->nullable();
            $table->text('comments')->nullable();
            
            $table->enum('status', ['draft', 'submitted', 'approved'])->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            $table->index('placement_id');
            $table->index('intern_id');
            $table->index('evaluation_type');
            $table->index(['evaluation_period_start', 'evaluation_period_end'], 'intern_eval_period_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_evaluations');
    }
};
