<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // فقط فیلدهایی که وجود ندارند را اضافه کن
            if (!Schema::hasColumn('employees', 'supervisor_id')) {
                $table->foreignId('supervisor_id')->nullable()->constrained('employees')->nullOnDelete();
            }
            
            if (!Schema::hasColumn('employees', 'total_effectiveness_score')) {
                $table->decimal('total_effectiveness_score', 5, 2)->default(0);
            }
            
            if (!Schema::hasColumn('employees', 'effectiveness_count')) {
                $table->integer('effectiveness_count')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['supervisor_id']);
            $table->dropColumn(['supervisor_id', 'total_effectiveness_score', 'effectiveness_count']);
        });
    }
};