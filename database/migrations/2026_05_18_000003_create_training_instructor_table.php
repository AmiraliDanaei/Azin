<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('training_instructor')) {
            Schema::create('training_instructor', function (Blueprint $table) {
                $table->id();
                $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
                $table->foreignId('instructor_id')->constrained('instructors')->cascadeOnDelete();
                $table->string('role')->nullable();
                $table->timestamps();
                
                $table->unique(['training_id', 'instructor_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('training_instructor');
    }
};