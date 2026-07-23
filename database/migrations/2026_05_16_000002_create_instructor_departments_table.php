<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructor_departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->constrained('instructors')->cascadeOnDelete();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->timestamps();
            
            // یک استاد نمی‌تواند دوبار برای یک بخش ثبت شود
            $table->unique(['instructor_id', 'department_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructor_departments');
    }
};