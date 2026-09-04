<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->string('portal_code')->nullable()->unique()->after('phone')
                ->comment('Código de acceso personalizado al portal (usuario y contraseña). Si está vacío, se usa el ID.');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table): void {
            $table->dropColumn('portal_code');
        });
    }
};
