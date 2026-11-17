<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * How each landlord sends payment receipts: automatically when a payment is recorded, or manually with a button.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('receipt_delivery', 20)->default('automatic')->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('receipt_delivery');
        });
    }
};
