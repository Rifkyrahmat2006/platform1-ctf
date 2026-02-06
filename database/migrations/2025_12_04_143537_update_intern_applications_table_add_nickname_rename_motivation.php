<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        });

        // Use CHANGE COLUMN for MariaDB compatibility (RENAME COLUMN not supported in older versions)
        DB::statement('ALTER TABLE intern_applications CHANGE motivation_letter cover_letter TEXT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('intern_applications', function (Blueprint $table) {
            $table->dropColumn('nickname');
        });

        DB::statement('ALTER TABLE intern_applications CHANGE cover_letter motivation_letter TEXT NULL');
    }
};
