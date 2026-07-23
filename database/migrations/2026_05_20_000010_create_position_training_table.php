<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('position_training')) {
            Schema::create('position_training', function (Blueprint $table) {
                $table->id();
                $table->foreignId('position_id')->constrained('positions')->cascadeOnDelete();
                $table->foreignId('training_id')->constrained('trainings')->cascadeOnDelete();
                $table->boolean('is_required')->default(true);
                $table->timestamps();
                
                $table->unique(['position_id', 'training_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('position_training');
    }
};