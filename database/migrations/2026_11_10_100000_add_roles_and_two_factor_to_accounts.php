<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->string('role', 20)->default('staff')->after('password');
            $table->text('app_authentication_secret')->nullable()->after('role');
            $table->text('app_authentication_recovery_codes')->nullable()->after('app_authentication_secret');
        });

        // Admins created before roles existed had full access. Keep it that way
        // so nobody is locked out; demote them to staff afterwards if needed.
        DB::table('admins')->update(['role' => 'super_admin']);

        Schema::table('teachers', function (Blueprint $table) {
            $table->text('app_authentication_secret')->nullable()->after('password');
            $table->text('app_authentication_recovery_codes')->nullable()->after('app_authentication_secret');
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn(['app_authentication_secret', 'app_authentication_recovery_codes']);
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['role', 'app_authentication_secret', 'app_authentication_recovery_codes']);
        });
    }
};
