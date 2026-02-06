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
        Schema::table('crm_clients', function (Blueprint $table) {
            $table->string('pic_name')->nullable()->after('whatsapp_number');
            $table->string('pic_whatsapp_number', 20)->nullable()->after('pic_name');
            $table->string('pic_position')->nullable()->after('pic_whatsapp_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_clients', function (Blueprint $table) {
            $table->dropColumn(['pic_name', 'pic_whatsapp_number', 'pic_position']);
        });
    }
};
