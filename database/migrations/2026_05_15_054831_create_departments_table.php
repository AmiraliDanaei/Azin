<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // نام بخش
            $table->string('slug')->unique(); // آدرس دهی
            $table->string('color_code')->default('#CCCCCC'); // رنگ بخش
            $table->unsignedBigInteger('parent_id')->nullable(); // برای زیربخش
            $table->foreign('parent_id')->references('id')->on('departments')->onDelete('cascade');
            $table->integer('brightness_level')->default(0); // تنظیم روشنایی
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};