<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * WhatsApp can hide a user's phone number and identify them by username and a business-scoped user ID instead.
     */
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->string('whatsapp_username', 100)->nullable()->after('phone');
            $table->string('whatsapp_user_id', 100)->nullable()->unique()->after('whatsapp_username');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->dropUnique(['whatsapp_user_id']);
            $table->dropColumn(['whatsapp_username', 'whatsapp_user_id']);
        });
    }
};
