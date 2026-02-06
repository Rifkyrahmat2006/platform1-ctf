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
        Schema::table('crm_project_pics', function (Blueprint $table) {
            $table->unsignedInteger('spk_sequence')->nullable()->after('spk_number')->comment('Nomor urut SPK global');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_project_pics', function (Blueprint $table) {
            $table->dropColumn('spk_sequence');
        });
    }
};
