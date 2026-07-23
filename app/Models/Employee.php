<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Morilog\Jalali\Jalalian;
use Illuminate\Support\Facades\Storage;

class Employee extends Model
{
    protected $table = 'employees';
    
    protected $fillable = [
        'first_name', 'last_name', 'personnel_code', 'national_code',
        'factory_id', 'department_id', 'sub_department_id', 'position_id',
        'current_level_id', 'join_date', 'last_level_upgrade_date',
        'training_progress', 'experience_stars', 'education_stars', 'total_stars',
        'photo_path', 'email', 'phone', 'is_active', 'supervisor_id', 
        'total_effectiveness_score', 'effectiveness_count', 'is_multi_position',
        'level_color', 'coverage_level',
        'bio',                    // توضیحات کلی درباره پرسنل
        'skills_note',            // نکات مهارتی
        'supervisor_feedback',    // ← جدید: بازخورد سرپرست
    ];
    
    protected $casts = [
        'join_date' => 'date',
        'last_level_upgrade_date' => 'date',
        'is_active' => 'boolean',
        'is_multi_position' => 'boolean',
    ];
    
    protected $appends = ['full_name', 'photo_url'];
    
    // ============================================================
    // 🔗 روابط اصلی
    // ============================================================
    
    public function factory(): BelongsTo
    {
        return $this->belongsTo(Factory::class);
    }
    
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
    
    public function subDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'sub_department_id');
    }
    
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }
    
    public function currentLevel(): BelongsTo
    {
        return $this->belongsTo(Level::class, 'current_level_id');
    }
    
    public function completedTrainings(): BelongsToMany
    {
        return $this->belongsToMany(Training::class, 'employee_trainings')
                    ->withPivot('completion_date', 'score', 'note', 'instructor_id', 'survey_result', 'certificate_number')
                    ->withTimestamps();
    }
    
    public function levelUpgradeLogs(): HasMany
    {
        return $this->hasMany(LevelUpgradeLog::class);
    }
    
    // ============================================================
    // 🔗 روابط چندسمتی (اختیاری)
    // ============================================================
    
    public function positions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class, 'employee_positions')
                    ->withPivot('is_primary', 'assigned_date')
                    ->withTimestamps();
    }
    
    public function primaryPosition()
    {
        return $this->belongsToMany(Position::class, 'employee_positions')
                    ->wherePivot('is_primary', true)
                    ->withPivot('assigned_date');
    }
    
    // ============================================================
    // 🆕 روابط جدید برای جانشین‌پروری و توانایی پوشش پست‌ها
    // ============================================================
    
    /**
     * توانایی‌های پوشش پست‌ها (برای جانشین‌پروری)
     */
    public function positionCoverages(): HasMany
    {
        return $this->hasMany(EmployeePositionCoverage::class);
    }

    /**
     * پست‌هایی که این فرد می‌تونه پوشش بده (از طریق رابطه coverages)
     */
    public function coveredPositions(): BelongsToMany
    {
        return $this->belongsToMany(Position::class, 'employee_position_coverages')
                    ->withTimestamps();
    }
    
    // ============================================================
    // 🔗 روابط سرپرست و اثربخشی
    // ============================================================
    
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'supervisor_id');
    }
    
    public function subordinates(): HasMany
    {
        return $this->hasMany(Employee::class, 'supervisor_id');
    }
    
    public function effectivenessReviews(): HasMany
    {
        return $this->hasMany(TrainingEffectiveness::class, 'supervisor_id');
    }
    
    public function myEffectivenessReviews(): HasMany
    {
        return $this->hasMany(TrainingEffectiveness::class, 'employee_training_id', 'id');
    }
    
    // ============================================================
    // 🧮 اکسسورها
    // ============================================================
    
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
    
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path && file_exists(public_path($this->photo_path))) {
            return asset($this->photo_path);
        }
        $name = urlencode($this->first_name . '+' . $this->last_name);
        return "https://ui-avatars.com/api/?name={$name}&background=00a76f&color=fff&size=120";
    }
    
    public function getJoinDateJalaliAttribute(): string
    {
        if (!$this->join_date) {
            return '---';
        }
        return Jalalian::fromDateTime($this->join_date)->format('Y/m/d');
    }
    
    public function getPositionsListAttribute(): string
    {
        if (!$this->is_multi_position) {
            return $this->position?->title ?? 'نامشخص';
        }
        return $this->positions->pluck('title')->implode(' - ');
    }
    
    public function getPrimaryPositionTitleAttribute(): string
    {
        if (!$this->is_multi_position) {
            return $this->position?->title ?? 'نامشخص';
        }
        $primary = $this->positions->where('pivot.is_primary', true)->first();
        return $primary ? $primary->title : ($this->positions->first()?->title ?? 'نامشخص');
    }
    
    public function getPrimaryPositionIdAttribute()
    {
        if (!$this->is_multi_position) {
            return $this->position_id;
        }
        $primary = $this->positions->where('pivot.is_primary', true)->first();
        return $primary ? $primary->id : $this->positions->first()?->id;
    }
    
    // ============================================================
    // 📊 متدهای محاسباتی
    // ============================================================
    
    /**
     * محاسبه ستاره سابقه (هر 2 سال = 1 ستاره، حداکثر 5)
     */
    public function calculateExperienceStars(): int
    {
        if (!$this->join_date) {
            return 0;
        }
        $years = (int) now()->diffInYears($this->join_date);
        return min(floor($years / 2), 5);
    }
    
    public function getRequiredTrainings()
    {
        if ($this->is_multi_position && $this->positions->count() > 0) {
            $allRequiredTrainings = collect();
            foreach ($this->positions as $position) {
                if ($position && $position->requiredTrainings) {
                    $allRequiredTrainings = $allRequiredTrainings->merge($position->requiredTrainings);
                }
            }
            return $allRequiredTrainings->unique('id');
        }
        
        if ($this->position && $this->position->requiredTrainings) {
            return $this->position->requiredTrainings;
        }
        return collect();
    }

    public function calculateTrainingProgress(): float
    {
        $totalRequired = $this->getRequiredTrainings()->count();
        if ($totalRequired == 0) return 100;
        $completed = $this->completedTrainings()->count();
        return round(($completed / $totalRequired) * 100, 2);
    }

    public function calculateEducationStars(): int
    {
        $progress = $this->training_progress;
        
        if ($progress <= 16) return 1;
        if ($progress <= 33) return 2;
        if ($progress <= 50) return 3;
        if ($progress <= 66) return 4;
        if ($progress <= 83) return 5;
        return 6;
    }
    
    /**
     * بروزرسانی ستاره‌ها (فرمول جدید)
     * ستاره کل = 1 (پایه) + ستاره آموزشی + ستاره سابقه
     */
    public function updateStars(): void
    {
        $this->training_progress = $this->calculateTrainingProgress();
        $this->education_stars = $this->calculateEducationStars();
        $this->experience_stars = $this->calculateExperienceStars();
        
        $total = 1 + $this->education_stars + $this->experience_stars;
        $this->total_stars = min($total, 6);
        
        $newLevelId = $this->getLevelIdByStars($this->total_stars);
        
        if ($newLevelId != $this->current_level_id) {
            $this->current_level_id = $newLevelId;
            $this->last_level_upgrade_date = now();
        }
        
        $this->saveQuietly();
    }
    
    /**
     * تعیین سطح بر اساس تعداد ستاره‌ها
     * سطح مستقیماً برابر با تعداد ستاره‌ها است
     */
    public function getLevelIdByStars($stars): int
    {
        if ($stars < 1) return 1;
        if ($stars > 6) return 6;
        return (int)$stars;
    }
    
    public function getCoveredPositionsCount(): int
    {
        $allPositions = Position::where('is_active', true)->get();
        $covered = 0;
        
        foreach ($allPositions as $position) {
            $requiredTrainings = $position->requiredTrainings->pluck('id')->toArray();
            $completedTrainings = $this->completedTrainings()->pluck('training_id')->toArray();
            
            $missing = array_diff($requiredTrainings, $completedTrainings);
            if (empty($missing) && !empty($requiredTrainings)) {
                $covered++;
            }
        }
        
        return $covered;
    }

    /**
     * بررسی و ارتقای سطح بر اساس تعداد پست‌های قابل پوشش
     */
    public function checkAndUpgradeLevel(): bool
    {
        // ========== اصلاح شده: محاسبه صحیح ==========
        $coveredPositions = $this->positionCoverages()->count() + 1; // پست اصلی + پست‌های اضافی
        
        $newLevel = 1;
        if ($coveredPositions >= 6) $newLevel = 6;
        elseif ($coveredPositions >= 5) $newLevel = 5;
        elseif ($coveredPositions >= 4) $newLevel = 4;
        elseif ($coveredPositions >= 3) $newLevel = 3;
        elseif ($coveredPositions >= 2) $newLevel = 2;
        // else سطح 1 (مبتدی)
        
        if ($newLevel != $this->current_level_id) {
            LevelUpgradeLog::create([
                'employee_id' => $this->id,
                'from_level_id' => $this->current_level_id,
                'to_level_id' => $newLevel,
                'training_progress_at_upgrade' => $this->training_progress,
                'reason' => "پوشش {$coveredPositions} پست کاری"
            ]);
            
            $this->current_level_id = $newLevel;
            $this->last_level_upgrade_date = now();
            $this->save();
            return true;
        }
        
        return false;
    }
    
    // ============================================================
    // 🆕 متد بروزرسانی سطح بر اساس پوشش پست‌ها (برای جانشین‌پروری)
    // ============================================================
    
    /**
     * بروزرسانی سطح و رنگ بر اساس تعداد پست‌های قابل پوشش
     * اصلاح شده: پست اصلی + پست‌های اضافی
     */
    public function updateLevelFromCoverages(): void
    {
        // ========== اصلاح شده: +1 برای پست اصلی ==========
        $coverageCount = $this->positionCoverages()->count() + 1;
        
        // ========== تعیین سطح و رنگ ==========
        if ($coverageCount >= 6) {
            $this->current_level_id = 6;  // متخصص
            $this->level_color = '#000000'; // مشکی
            $this->coverage_level = 'متخصص';
        } elseif ($coverageCount >= 5) {
            $this->current_level_id = 5;  // حرفه‌ای
            $this->level_color = '#8B4513'; // قهوه‌ای
            $this->coverage_level = 'حرفه‌ای';
        } elseif ($coverageCount >= 4) {
            $this->current_level_id = 4;  // کاردان
            $this->level_color = '#0088FF'; // آبی
            $this->coverage_level = 'کاردان';
        } elseif ($coverageCount >= 3) {
            $this->current_level_id = 3;  // متوسط
            $this->level_color = '#28A745'; // سبز
            $this->coverage_level = 'متوسط';
        } elseif ($coverageCount >= 2) {
            $this->current_level_id = 2;  // پایه
            $this->level_color = '#FF6B00'; // نارنجی
            $this->coverage_level = 'پایه';
        } else {
            $this->current_level_id = 1;  // مبتدی
            $this->level_color = '#FFD700'; // زرد
            $this->coverage_level = 'مبتدی';
        }
        
        $this->last_level_upgrade_date = now();
        $this->save();
    }
    
    // ============================================================
    // 📊 متدهای جانشین‌پروری
    // ============================================================
    
    public function canReplacePosition(Position $targetPosition): bool
    {
        $targetTrainings = $targetPosition->requiredTrainings()->pluck('training_id')->toArray();
        $completedTrainings = $this->completedTrainings()->pluck('training_id')->toArray();
        
        $missingTrainings = array_diff($targetTrainings, $completedTrainings);
        
        return count($missingTrainings) == 0;
    }

    public function calculatePositionCompatibility(Position $targetPosition): float
    {
        $targetTrainings = $targetPosition->requiredTrainings()->pluck('training_id')->toArray();
        $completedTrainings = $this->completedTrainings()->pluck('training_id')->toArray();
        
        if (empty($targetTrainings)) return 100;
        
        $completedCount = count(array_intersect($targetTrainings, $completedTrainings));
        
        return round(($completedCount / count($targetTrainings)) * 100, 2);
    }
    
    /**
     * دریافت جانشین‌های بالقوه برای پست این فرد
     * (نسخه جدید با اولویت‌بندی هوشمند)
     */
    public function getPotentialSuccessors()
    {
        $targetPositionId = $this->getPrimaryPositionIdAttribute();
        $targetPosition = Position::find($targetPositionId);

        if (!$targetPosition) {
            return collect();
        }

        // آموزش‌های مورد نیاز پست هدف
        $targetTrainings = $targetPosition->requiredTrainings()->pluck('training_id')->toArray();

        $allEmployees = Employee::where('is_active', true)
            ->where('id', '!=', $this->id)
            ->with(['position', 'currentLevel', 'completedTrainings', 'factory', 'department'])
            ->get();

        $scored = [];

        foreach ($allEmployees as $employee) {
            $completedTrainings = $employee->completedTrainings()->pluck('training_id')->toArray();

            // محاسبه درصد تطابق آموزشی
            if (empty($targetTrainings)) {
                $trainingMatch = 100;
                $trainingScore = 60;
            } else {
                $matchCount = count(array_intersect($targetTrainings, $completedTrainings));
                $trainingMatch = round(($matchCount / count($targetTrainings)) * 100, 1);
                $trainingScore = ($trainingMatch / 100) * 60;
            }

            // فیلتر: فقط کسایی که حداقل ۳۰٪ آموزش دیدن نشون بده
            if ($trainingMatch < 30) continue;

            // هم‌بخش بودن — وزن بالا
            $sameDept = ($employee->department_id == $this->department_id);
            $departmentScore = $sameDept ? 25 : 0;

            // هم‌کارخانه بودن
            $sameFactory = ($employee->factory_id == $this->factory_id);
            $factoryScore = $sameFactory ? 10 : 0;

            // سطح (حداکثر ۵ امتیاز)
            $levelScore = (($employee->current_level_id ?? 1) / 6) * 5;

            // امتیاز کل
            $totalScore = round($trainingScore + $departmentScore + $factoryScore + $levelScore, 1);

            // برچسب اولویت
            if ($sameDept && $sameFactory) {
                $priority = 'هم‌بخش و هم‌کارخانه';
                $priorityColor = '#059669';
            } elseif ($sameDept) {
                $priority = 'هم‌بخش';
                $priorityColor = '#0891b2';
            } elseif ($sameFactory) {
                $priority = 'هم‌کارخانه';
                $priorityColor = '#f59e0b';
            } else {
                $priority = 'سایر';
                $priorityColor = '#9ca3af';
            }

            // توضیح پیشنهاد
            if ($trainingMatch >= 80 && $sameDept) {
                $recommendation = 'پیشنهاد اول';
            } elseif ($trainingMatch >= 60 && $sameDept) {
                $recommendation = 'پیشنهاد با آموزش کم';
            } elseif ($trainingMatch >= 80) {
                $recommendation = 'آموزش کافی — بخش متفاوت';
            } else {
                $recommendation = 'نیاز به آموزش بیشتر';
            }

            $scored[] = [
                'employee'         => $employee,
                'score'            => $totalScore,
                'training_match'   => $trainingMatch,
                'priority'         => $priority,
                'priority_color'   => $priorityColor,
                'recommendation'   => $recommendation,
                'same_dept'        => $sameDept,
                'same_factory'     => $sameFactory,
            ];
        }

        // مرتب‌سازی: اول هم‌بخش، بعد امتیاز کل
        usort($scored, function ($a, $b) {
            if ($a['same_dept'] !== $b['same_dept']) {
                return $b['same_dept'] <=> $a['same_dept'];
            }
            return $b['score'] <=> $a['score'];
        });

        return collect($scored);
    }
    
    // ============================================================
    // 🔍 اسکوپ‌ها
    // ============================================================
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeByFactory($query, $factoryId)
    {
        return $query->where('factory_id', $factoryId);
    }
    
    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }
    
    public function scopeByPosition($query, $positionId)
    {
        return $query->where('position_id', $positionId);
    }
    
    public function scopeByLevel($query, $levelId)
    {
        return $query->where('current_level_id', $levelId);
    }
}