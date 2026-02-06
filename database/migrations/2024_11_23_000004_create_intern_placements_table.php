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
        Schema::create('intern_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained('intern_applications')->restrictOnDelete();
            $table->foreignId('intern_id')->constrained('users')->cascadeOnDelete()->comment('User ID of intern');
            $table->foreignId('position_id')->constrained('intern_positions')->restrictOnDelete();
            $table->foreignId('department_id')->constrained('hr_departments')->restrictOnDelete();
            $table->foreignId('supervisor_id')->constrained('users')->restrictOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['active', 'completed', 'terminated', 'extended'])->default('active');
            $table->boolean('completion_certificate_issued')->default(false);
            $table->string('completion_certificate_number', 50)->nullable();
            $table->decimal('final_score', 5, 2)->nullable();
            $table->boolean('recommendation_letter')->default(false);
            $table->date('termination_date')->nullable();
            $table->text('termination_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('intern_id');
            $table->index('supervisor_id');
            $table->index('status');
            $table->index(['start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_placements');
    }
};
