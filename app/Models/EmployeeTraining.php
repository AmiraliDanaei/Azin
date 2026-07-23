<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeTraining extends Model
{
    protected $table = 'employee_trainings';
    
    protected $fillable = [
        'employee_id', 'training_id', 'completion_date', 
        'score', 'survey_result', 'certificate_number'
    ];
    
    protected $casts = [
        'completion_date' => 'date',
        'survey_result' => 'array',
    ];
    
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
    
    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }
    
    // رابطه نظرسنجی اثربخشی
    public function effectiveness()
    {
        return $this->hasOne(TrainingEffectiveness::class, 'employee_training_id');
    }
    
    // بررسی قبولی
    public function getIsPassedAttribute(): bool
    {
        return $this->score >= $this->training->pass_score;
    }
    
    // بررسی اینکه آیا ۳ ماه از اتمام گذشته یا نه
    public function isReadyForEffectivenessSurvey(): bool
    {
        return $this->completion_date->addMonths(3)->isPast();
    }
}