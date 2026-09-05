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
        if (! Schema::hasColumn('leases', 'due_day')) {
            Schema::table('leases', function (Blueprint $table) {
                $table->integer('due_day')->default(5)->after('grace_period_days');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('leases', 'due_day')) {
            Schema::table('leases', function (Blueprint $table) {
                $table->dropColumn('due_day');
            });
        }
    }
};
