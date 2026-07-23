<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructor_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->constrained('instructors')->cascadeOnDelete();
            $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
            
            // نمره 0 تا 20 (شما دستی وارد می‌کنید)
            $table->integer('score')->check('score >= 0 AND score <= 20');
            $table->date('rated_date'); // تاریخ ثبت نمره
            $table->text('comment')->nullable(); // توضیحات
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructor_ratings');
    }
};