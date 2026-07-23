<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Training extends Model
{
    protected $fillable = [
        'title', 'code', 'description', 'duration_hours', 
        'pass_score', 'level_id', 'position_id', 'department_id', 
        'is_active', 'start_date', 'end_date'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];
    
    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }
    
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }
    
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'employee_trainings')
                    ->withPivot('completion_date', 'score', 'survey_result', 'certificate_number')
                    ->withTimestamps();
    }
    
    public function instructors(): BelongsToMany
    {
        return $this->belongsToMany(Instructor::class, 'training_instructor')
                    ->withPivot('role')
                    ->withTimestamps();
    }
    
    // ============================================================
    // 🆕 اضافه کن (رابطه سمت‌های چندگانه)
    // ============================================================
    public function positions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class, 'position_training')
                    ->withPivot('is_required')
                    ->withTimestamps();
    }
    // ============================================================
    
    public function getStartDateAttribute($value)
    {
        return $value;
    }
    
    public function getEndDateAttribute($value)
    {
        return $value;
    }
    
    public function setStartDateAttribute($value)
    {
        $this->attributes['start_date'] = $value;
    }
    
    public function setEndDateAttribute($value)
    {
        $this->attributes['end_date'] = $value;
    }
}