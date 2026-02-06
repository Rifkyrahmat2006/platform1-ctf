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
        Schema::create('intern_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained('intern_placements')->cascadeOnDelete();
            $table->foreignId('intern_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->text('description');
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->date('due_date');
            $table->date('assigned_date');
            $table->enum('status', ['assigned', 'in-progress', 'submitted', 'revision', 'completed', 'cancelled'])->default('assigned');
            $table->dateTime('submission_date')->nullable();
            $table->string('submission_file')->nullable();
            $table->text('submission_notes')->nullable();
            $table->text('feedback')->nullable();
            $table->decimal('score', 5, 2)->nullable()->comment('Score 0-100');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('placement_id');
            $table->index('intern_id');
            $table->index('status');
            $table->index('due_date');
            $table->index(['intern_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_tasks');
    }
};
