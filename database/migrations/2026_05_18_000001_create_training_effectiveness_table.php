<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // چک کردن وجود جدول قبل از ایجاد
        if (!Schema::hasTable('training_effectiveness')) {
            Schema::create('training_effectiveness', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_training_id')->constrained('employee_trainings')->cascadeOnDelete();
                $table->foreignId('supervisor_id')->nullable()->constrained('employees')->nullOnDelete();
                $table->integer('effectiveness_score')->nullable();
                $table->text('feedback')->nullable();
                $table->date('survey_date');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('training_effectiveness');
    }
};