<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instructor extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'code', 'email', 'phone',
        'photo_path', 'description', 'avg_rating', 'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'avg_rating' => 'decimal:2',
    ];
    
    // نام کامل
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
    
    // آدرس عکس
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path && file_exists(public_path($this->photo_path))) {
            return asset($this->photo_path);
        }
        $name = urlencode($this->first_name . '+' . $this->last_name);
        return "https://ui-avatars.com/api/?name={$name}&background=059669&color=fff&size=120";
    }
    
    // بخش‌هایی که این استاد تدریس می‌کند
    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class, 'instructor_departments')
                    ->withTimestamps();
    }
    
    // دوره‌هایی که این استاد تدریس می‌کند
    public function trainings(): BelongsToMany
    {
        return $this->belongsToMany(Training::class, 'training_instructor')
                    ->withPivot('role')
                    ->withTimestamps();
    }
    
    // نمرات ثبت شده برای این استاد
    public function ratings(): HasMany
    {
        return $this->hasMany(InstructorRating::class);
    }
    
    // بروزرسانی میانگین نمره
    public function updateAvgRating(): void
    {
        $this->avg_rating = $this->ratings()->avg('score') ?? 0;
        $this->saveQuietly();
    }
    
    // دریافت رنگ‌بندی بخش‌ها (برای نمایش)
    public function getDepartmentColorsAttribute(): array
    {
        return $this->departments->pluck('color_code')->toArray();
    }
}