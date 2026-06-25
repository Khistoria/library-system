<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    if (!Schema::hasColumn('penalties', 'reason')) {
        Schema::table('penalties', function (Blueprint $table) {
            $table->string('reason')->nullable();
        });
    }
}

public function down(): void
{
    if (Schema::hasColumn('penalties', 'reason')) {
        Schema::table('penalties', function (Blueprint $table) {
            $table->dropColumn('reason');
        });
    }
}
};