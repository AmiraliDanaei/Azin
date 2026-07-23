<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // این خط اضافه شد

class Department extends Model
{
    protected $fillable = [
        'name', 'slug', 'color_code', 'parent_id', 'brightness_level', 'description', 'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    // رابطه والد (بخش اصلی)
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }
    
    // رابطه فرزندان (زیربخش‌ها)
    public function children(): HasMany
    {
        return $this->hasMany(Department::class, 'parent_id');
    }
    
    // پرسنل این بخش
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'department_id');
    }
    
    // پرسنل زیربخش
    public function subEmployees(): HasMany
    {
        return $this->hasMany(Employee::class, 'sub_department_id');
    }
    
    // اساتیدی که در این بخش تدریس می‌کنند
    public function instructors(): BelongsToMany
    {
        return $this->belongsToMany(Instructor::class, 'instructor_departments')
                    ->withTimestamps();
    }
    
    // دریافت رنگ با درجه روشنایی
    public function getAppliedColorAttribute(): string
    {
        return $this->color_code;
    }
}