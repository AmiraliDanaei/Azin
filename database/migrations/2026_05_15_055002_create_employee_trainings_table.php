<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            
            $table->date('completion_date'); // تاریخ اتمام
            $table->integer('score'); // نمره آزمون
            $table->json('survey_result')->nullable(); // نتیجه نظرسنجی
            $table->text('certificate_number')->nullable(); // شماره گواهی
            
            $table->unique(['employee_id', 'training_id']); // هر پرسنل هر آموزش رو فقط یک بار می‌گذرونه
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_trainings');
    }
};