<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('star_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('star_number'); // 1 تا 6
            $table->integer('min_percentage'); // حداقل درصد
            $table->integer('max_percentage'); // حداکثر درصد
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('star_settings');
    }
};