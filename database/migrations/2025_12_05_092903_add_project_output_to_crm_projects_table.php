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
        Schema::table('crm_projects', function (Blueprint $table) {
            $table->text('project_output')->nullable()->after('notes');
            $table->string('output_url')->nullable()->after('project_output');
            $table->date('completed_at')->nullable()->after('output_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_projects', function (Blueprint $table) {
            $table->dropColumn(['project_output', 'output_url', 'completed_at']);
        });
    }
};
