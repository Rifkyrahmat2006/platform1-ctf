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
        Schema::create('intern_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('placement_id')->constrained('intern_placements')->cascadeOnDelete();
            $table->foreignId('intern_id')->constrained('users')->cascadeOnDelete();
            $table->date('attendance_date');
            $table->time('check_in_time');
            $table->time('check_out_time')->nullable();
            $table->decimal('work_hours', 4, 2)->nullable()->comment('Total working hours');
            $table->enum('status', ['present', 'late', 'absent', 'excused', 'sick', 'permission'])->default('present');
            $table->string('location')->nullable();
            $table->string('check_in_ip', 45)->nullable();
            $table->string('check_out_ip', 45)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->unique(['intern_id', 'attendance_date']);
            $table->index('placement_id');
            $table->index('attendance_date');
            $table->index('status');
            $table->index(['intern_id', 'attendance_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_attendances');
    }
};
