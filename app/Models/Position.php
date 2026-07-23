<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Position extends Model
{
    protected $fillable = [
        'title', 'code', 'description', 'skills', 'is_active'
    ];
    
    protected $casts = [
        'skills' => 'array',
        'is_active' => 'boolean',
    ];
    
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
    
    // آموزش‌هایی که این سمت به آنها نیاز دارد (اجباری)
    public function requiredTrainings(): BelongsToMany
    {
        return $this->belongsToMany(Training::class, 'position_training')
                    ->withPivot('is_required')
                    ->withTimestamps();
    }
    
    // آموزش‌های مرتبط با این سمت (از طریق ماتریس قبلی)
    public function trainings(): BelongsToMany
    {
        return $this->belongsToMany(Training::class, 'position_training')
                    ->withPivot('is_required')
                    ->withTimestamps();
    }
}