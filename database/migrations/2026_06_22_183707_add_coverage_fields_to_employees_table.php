<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'coverage_level')) {
                $table->string('coverage_level')->nullable()->after('total_stars');
            }
            if (!Schema::hasColumn('employees', 'level_color')) {
                $table->string('level_color')->nullable()->after('coverage_level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['coverage_level', 'level_color']);
        });
    }
};