<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // سرپرست پرسنل (فقط برای ثبت در دیتابیس - دسترسی به سامانه ندارد)
            $table->foreignId('supervisor_id')->nullable()->constrained('employees')->nullOnDelete();
            
            // مجموع نمرات اثربخشی (برای نمایش در پروفایل)
            $table->decimal('total_effectiveness_score', 5, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['supervisor_id']);
            $table->dropColumn(['supervisor_id', 'total_effectiveness_score']);
        });
    }
};