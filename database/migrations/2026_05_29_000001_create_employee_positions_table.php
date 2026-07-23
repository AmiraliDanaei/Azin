<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('employee_positions')) {
            Schema::create('employee_positions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
                $table->foreignId('position_id')->constrained('positions')->cascadeOnDelete();
                $table->boolean('is_primary')->default(false);
                $table->date('assigned_date')->nullable();
                $table->timestamps();
                
                $table->unique(['employee_id', 'position_id']);
                $table->index(['employee_id', 'is_primary']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_positions');
    }
};