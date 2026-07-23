<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassEnrollment extends Model
{
    protected $table = 'class_enrollments';
    
    protected $fillable = [
        'class_session_id', 'employee_id', 'enrollment_date',
        'score', 'absence_count', 'is_passed', 'certificate_issued'
    ];
    
    protected $casts = [
        'enrollment_date' => 'date',
        'is_passed' => 'boolean',
        'certificate_issued' => 'boolean',
    ];
    
    // رابطه با کلاس
    public function classSession(): BelongsTo
    {
        return $this->belongsTo(ClassSession::class, 'class_session_id');
    }
    
    // رابطه با پرسنل
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}