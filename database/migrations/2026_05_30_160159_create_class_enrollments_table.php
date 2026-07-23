<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_session_id')->constrained('class_sessions')->onDelete('cascade');
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->date('enrollment_date');
            $table->integer('score')->nullable();
            $table->integer('absence_count')->default(0);
            $table->boolean('is_passed')->default(false);
            $table->boolean('certificate_issued')->default(false);
            $table->timestamps();
            
            $table->unique(['class_session_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_enrollments');
    }
};