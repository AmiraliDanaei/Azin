<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingEffectiveness extends Model
{
    protected $table = 'training_effectiveness';
    
    protected $fillable = [
        'employee_training_id', 'supervisor_id', 'effectiveness_score', 
        'feedback', 'survey_date', 'is_effective'  // is_effective اضافه شد
    ];
    
    protected $casts = [
        'survey_date' => 'date',
        'is_effective' => 'boolean',
    ];
    
    public function employeeTraining(): BelongsTo
    {
        return $this->belongsTo(EmployeeTraining::class, 'employee_training_id');
    }
    
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'supervisor_id');
    }
}