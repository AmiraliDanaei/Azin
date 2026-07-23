<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            
            // اطلاعات پایه
            $table->string('first_name');
            $table->string('last_name');
            $table->string('personnel_code')->unique(); // کد پرسنلی
            $table->string('national_code', 10)->unique()->nullable();
            
            // کلیدهای خارجی
            $table->foreignId('factory_id')->constrained('factories')->cascadeOnDelete();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->foreignId('sub_department_id')->nullable()->constrained('departments')->cascadeOnDelete();
            $table->foreignId('position_id')->constrained('positions')->cascadeOnDelete();
            $table->foreignId('current_level_id')->constrained('levels')->cascadeOnDelete();
            
            // تاریخ‌ها
            $table->date('join_date'); // تاریخ ورود به کار
            $table->date('last_level_upgrade_date')->nullable();
            
            // آمار و پیشرفت
            $table->integer('training_progress')->default(0); // درصد پیشرفت 0-100
            $table->integer('experience_stars')->default(0); // ستاره سابقه
            $table->integer('education_stars')->default(1); // ستاره آموزشی
            $table->integer('total_stars')->default(1); // ستاره کل 1-6
            
            // عکس
            $table->string('photo_path')->nullable();
            
            // اطلاعات تماس
            $table->string('email')->nullable()->unique();
            $table->string('phone', 20)->nullable();
            
            // وضعیت
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            // ایندکس‌ها برای جستجوی سریع
            $table->index(['first_name', 'last_name']);
            $table->index('personnel_code');
            $table->index('training_progress');
            $table->index('total_stars');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};