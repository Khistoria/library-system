<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('password');
            }

            if (!Schema::hasColumn('users', 'account_status')) {
                $table->string('account_status')->default('Active')->after('role');
            }
        });

        Schema::table('penalties', function (Blueprint $table) {
            if (!Schema::hasColumn('penalties', 'reason')) {
                $table->string('reason')->nullable()->after('user_id');
            }
        });

        DB::table('users')
            ->whereNull('role')
            ->update(['role' => 'user']);

        DB::table('users')
            ->whereNull('account_status')
            ->update(['account_status' => 'Active']);
    }

    public function down(): void
    {
        Schema::table('penalties', function (Blueprint $table) {
            if (Schema::hasColumn('penalties', 'reason')) {
                $table->dropColumn('reason');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'account_status')) {
                $table->dropColumn('account_status');
            }

            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};