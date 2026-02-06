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
        Schema::table('intern_applications', function (Blueprint $table) {
            $table->string('nickname')->after('full_name')->nullable();
            $table->renameColumn('motivation_letter', 'cover_letter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('intern_applications', function (Blueprint $table) {
            $table->dropColumn('nickname');
            $table->renameColumn('cover_letter', 'motivation_letter');
        });
    }
};
