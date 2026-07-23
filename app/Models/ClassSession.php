<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Morilog\Jalali\Jalalian;

class ClassSession extends Model
{
    protected $table = 'class_sessions';
    
    protected $fillable = [
        'training_id', 'title', 'code', 'start_date', 'end_date',
        'total_sessions', 'max_absence', 'capacity', 'status', 'description'
    ];
    
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
    
    // رابطه با دوره آموزشی
    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }
    
    // رابطه با ثبت‌نام‌ها
    public function enrollments(): HasMany
    {
        return $this->hasMany(ClassEnrollment::class, 'class_session_id');
    }
    
    // ========== متد محاسبه حداکثر غیبت مجاز ==========
    /**
     * محاسبه حداکثر غیبت مجاز برای این کلاس
     * اولویت: مقدار دستی max_absence > قانون خودکار (هر 10 جلسه = 1 غیبت)
     */
    public function getMaxAbsenceAllowed()
    {
        // اگر مقدار دستی وارد شده باشد، همان را برگردان
        if ($this->max_absence !== null) {
            return $this->max_absence;
        }
        
        // قانون خودکار: هر 10 جلسه = 1 غیبت مجاز
        if ($this->total_sessions >= 10) {
            return floor($this->total_sessions / 10);
        }
        
        // دوره‌های کمتر از 10 جلسه: 0 غیبت مجاز
        return 0;
    }
    
    // ========== متدهای کمکی برای نمایش تاریخ شمسی ==========
    
    /**
     * دریافت تاریخ شروع به صورت شمسی
     */
    public function getStartDateJalaliAttribute()
    {
        if (!$this->start_date) {
            return null;
        }
        return Jalalian::fromDateTime($this->start_date)->format('Y/m/d');
    }
    
    /**
     * دریافت تاریخ پایان به صورت شمسی
     */
    public function getEndDateJalaliAttribute()
    {
        if (!$this->end_date) {
            return null;
        }
        return Jalalian::fromDateTime($this->end_date)->format('Y/m/d');
    }
    
    /**
     * بررسی ظرفیت کلاس (آیا پر شده است؟)
     */
    public function isFull()
    {
        if (!$this->capacity) {
            return false; // ظرفیت نامحدود
        }
        return $this->enrollments()->count() >= $this->capacity;
    }
    
    /**
     * تعداد باقی‌مانده ظرفیت
     */
    public function remainingCapacity()
    {
        if (!$this->capacity) {
            return -1; // نامحدود
        }
        $remaining = $this->capacity - $this->enrollments()->count();
        return max(0, $remaining);
    }
    
    /**
     * بررسی آیا پرسنل خاصی در این کلاس ثبت‌نام کرده است
     */
    public function isEnrolled($employeeId)
    {
        return $this->enrollments()->where('employee_id', $employeeId)->exists();
    }
    
    /**
     * بررسی وضعیت کلاس بر اساس تاریخ
     */
    public function getDynamicStatus()
    {
        $now = now();
        
        if ($this->status == 'draft') {
            return 'draft';
        }
        
        if ($this->status == 'completed') {
            return 'completed';
        }
        
        if ($now < $this->start_date) {
            return 'registering';
        }
        
        if ($now >= $this->start_date && $now <= $this->end_date) {
            return 'in_progress';
        }
        
        if ($now > $this->end_date) {
            return 'completed';
        }
        
        return $this->status;
    }
    
    /**
     * دریافت متن وضعیت به فارسی
     */
    public function getStatusTextAttribute()
    {
        $status = $this->getDynamicStatus();
        
        return match($status) {
            'draft' => 'پیش‌نویس',
            'registering' => 'در حال ثبت‌نام',
            'in_progress' => 'در حال برگزاری',
            'completed' => 'تمام شده',
            default => 'نامشخص'
        };
    }
    
    /**
     * دریافت کلاس متن وضعیت برای نمایش با رنگ
     */
    public function getStatusClassAttribute()
    {
        $status = $this->getDynamicStatus();
        
        return match($status) {
            'draft' => 'status-draft',
            'registering' => 'status-registering',
            'in_progress' => 'status-in_progress',
            'completed' => 'status-completed',
            default => 'status-draft'
        };
    }
}