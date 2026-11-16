<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tenants belong to one owner. Existing tenants go to the owner of the property they lease;
     * the rest go to the first administrator. Emails now only need to be unique per owner.
     */
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        $fallbackOwner = DB::table('users')->where('role', 'admin')->orderBy('id')->value('id')
            ?? DB::table('users')->orderBy('id')->value('id');

        foreach (DB::table('tenants')->pluck('id') as $tenantId) {
            $ownerId = DB::table('leases')
                ->join('properties', 'properties.id', '=', 'leases.property_id')
                ->where('leases.tenant_id', $tenantId)
                ->orderBy('leases.id')
                ->value('properties.user_id') ?? $fallbackOwner;

            DB::table('tenants')->where('id', $tenantId)->update(['user_id' => $ownerId]);
        }

        Schema::table('tenants', function (Blueprint $table): void {
            $table->dropUnique(['email']);
            $table->unique(['user_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->dropUnique(['user_id', 'email']);
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->unique('email');
        });
    }
};
