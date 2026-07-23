<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_trainings', function (Blueprint $table) {
            if (!Schema::hasColumn('employee_trainings', 'note')) {
                $table->text('note')->nullable()->after('score');
            }
            if (!Schema::hasColumn('employee_trainings', 'instructor_id')) {
                $table->foreignId('instructor_id')->nullable()->constrained('instructors')->nullOnDelete()->after('note');
            }
        });
    }

    public function down(): void
    {
        Schema::table('employee_trainings', function (Blueprint $table) {
            $table->dropColumn(['note', 'instructor_id']);
        });
    }
};