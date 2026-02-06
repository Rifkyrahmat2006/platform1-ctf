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
        Schema::create('intern_positions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('title');
            $table->foreignId('department_id')->constrained('hr_departments')->restrictOnDelete();
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->text('responsibilities')->nullable();
            $table->text('qualifications')->nullable();
            $table->text('skills_required')->nullable();
            $table->integer('duration_months')->default(3);
            $table->integer('available_slots')->default(1);
            $table->integer('filled_slots')->default(0);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->date('application_deadline');
            $table->enum('status', ['draft', 'open', 'closed', 'cancelled'])->default('draft');
            $table->boolean('is_paid')->default(false);
            $table->decimal('allowance_amount', 10, 2)->nullable();
            $table->string('work_location')->nullable();
            $table->enum('work_type', ['onsite', 'remote', 'hybrid'])->default('onsite');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('code');
            $table->index('status');
            $table->index('department_id');
            $table->index('application_deadline');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_positions');
    }
};
