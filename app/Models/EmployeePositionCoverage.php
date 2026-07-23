<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeePositionCoverage extends Model
{
    protected $table = 'employee_position_coverages';

    protected $fillable = [
        'employee_id',
        'position_id',
        'is_active',
        'assigned_date',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'assigned_date' => 'datetime',
    ];

    // ============================================================
    // 🔗 روابط
    // ============================================================

    /**
     * کارمند مرتبط
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * سمت مرتبط
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    // ============================================================
    // 🔍 اسکوپ‌ها
    // ============================================================

    /**
     * فقط رکوردهای فعال
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * بر اساس کارمند
     */
    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * بر اساس سمت
     */
    public function scopeByPosition($query, $positionId)
    {
        return $query->where('position_id', $positionId);
    }
}