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
        Schema::create('employee_position_coverages', function (Blueprint $table) {
            $table->id();
            
            // کلید خارجی به جدول کارمندان
            $table->foreignId('employee_id')
                  ->constrained('employees')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            // کلید خارجی به جدول سمت‌ها
            $table->foreignId('position_id')
                  ->constrained('positions')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
            
            // وضعیت فعال/غیرفعال
            $table->boolean('is_active')->default(true);
            
            // تاریخ انتصاب
            $table->timestamp('assigned_date')->nullable();
            
            // زمان‌های ایجاد و بروزرسانی
            $table->timestamps();
            
            // هر کارمند فقط یک بار می‌تواند یک سمت را پوشش دهد
            $table->unique(['employee_id', 'position_id'], 'emp_pos_coverage_unique');
            
            // ایندکس‌ها برای سرعت بیشتر
            $table->index('employee_id', 'emp_pos_coverage_employee_idx');
            $table->index('position_id', 'emp_pos_coverage_position_idx');
            $table->index('is_active', 'emp_pos_coverage_active_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_position_coverages');
    }
};