<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            
            // اطلاعات پایه
            $table->string('first_name'); // نام
            $table->string('last_name'); // نام خانوادگی
            $table->string('code')->unique(); // کد استاد
            
            // اطلاعات تماس
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            
            // عکس
            $table->string('photo_path')->nullable();
            
            // توضیحات
            $table->text('description')->nullable();
            
            // میانگین نمره (شما دستی وارد می‌کنید)
            $table->decimal('avg_rating', 5, 2)->default(0);
            
            // وضعیت
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            // ایندکس‌ها
            $table->index(['first_name', 'last_name']);
            $table->index('code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};