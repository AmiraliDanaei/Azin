<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>جزئیات پرسنل</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazir&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-green: #059669;
            --light-green: #d1fae5;
            --dark-green: #065f46;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f9fafb;
        }

        * { font-family: 'Vazir', sans-serif; }

        body {
            background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .data-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .back-home {
            display: inline-block;
            background: white;
            color: var(--primary-green);
            border: 1px solid var(--primary-green);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            text-decoration: none;
            margin-bottom: 1rem;
        }
        .back-home:hover { background: var(--light-green); }

        .profile-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #f3f4f6;
            margin-bottom: 1.5rem;
        }
        .profile-header { display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; border-bottom: 1px solid #f3f4f6; padding-bottom: 1.5rem; margin-bottom: 1.5rem; }
        .profile-avatar { width: 120px; height: 120px; border-radius: 20px; object-fit: cover; display: block; }
        
        /* ========== استروک دور عکس بر اساس رنگ بخش ========== */
        .profile-avatar-wrapper {
            display: inline-block;
            padding: 4px;
            border-radius: 24px;
            background: #e5e7eb;
            box-shadow: 0 0 0 4px rgba(255,255,255,0.3);
        }
        .profile-avatar-wrapper .profile-avatar {
            border: 3px solid white;
            border-radius: 20px;
            display: block;
        }
        /* ========== پایان استروک دور عکس ========== */
        
        .profile-info h3 { margin: 0; font-weight: 700; color: var(--text-dark); }
        .badge-department, .badge-level { display: inline-block; padding: 0.3rem 0.8rem; border-radius: 8px; font-size: 0.8rem; color: white; margin-top: 0.5rem; }
        .info-row { display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 0.8rem; }
        .info-item { flex: 1; min-width: 200px; }
        .info-label { font-size: 0.75rem; color: var(--text-light); margin-bottom: 0.2rem; }
        .info-value { font-weight: 600; color: var(--text-dark); font-size: 0.95rem; }
        .progress-section { background: var(--bg-light); border-radius: 12px; padding: 1rem; margin-bottom: 1rem; }
        .progress-label { display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.85rem; }
        .progress-bar-custom { height: 8px; background: #e5e7eb; border-radius: 10px; overflow: hidden; }
        .progress-bar-fill { background: linear-gradient(90deg, var(--primary-green), #10b981); height: 100%; border-radius: 10px; }
        .star-rating-large i { font-size: 1.5rem; margin: 0 2px; color: #fbbf24; }
        .section-card { background: white; border-radius: 14px; padding: 1.2rem; border: 1px solid #f3f4f6; margin-bottom: 1.5rem; }
        .section-title { font-weight: 700; color: var(--text-dark); font-size: 1rem; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid var(--light-green); }
        .training-item { display: flex; justify-content: space-between; align-items: center; padding: 0.8rem; background: var(--bg-light); border-radius: 10px; margin-bottom: 0.5rem; flex-wrap: wrap; gap: 0.5rem; }
        .training-item:hover { background: var(--light-green); }
        .training-title { font-weight: 600; font-size: 0.9rem; }
        .training-code { font-size: 0.7rem; color: var(--text-light); }
        .badge-passed { background: #d1fae5; color: var(--primary-green); padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.7rem; }
        .badge-pending { background: #fee2e2; color: #ef4444; padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.7rem; }
        .badge-note {
            background: #0ea5e9;
            color: white;
            padding: 0.15rem 0.6rem;
            border-radius: 12px;
            font-size: 0.65rem;
            display: inline-block;
        }
        .badge-instructor {
            background: #8b5cf6;
            color: white;
            padding: 0.15rem 0.6rem;
            border-radius: 12px;
            font-size: 0.65rem;
            display: inline-block;
        }
        .btn-sm-green { background: var(--primary-green); color: white; border: none; padding: 0.3rem 0.8rem; border-radius: 8px; font-size: 0.75rem; cursor: pointer; }
        .btn-sm-green:hover { background: var(--dark-green); }
        .btn-sm-danger { background: #ef4444; color: white; border: none; padding: 0.3rem 0.8rem; border-radius: 8px; font-size: 0.75rem; cursor: pointer; }
        .btn-sm-danger:hover { background: #dc2626; }
        .btn-save { background: var(--primary-green); color: white; border: none; padding: 0.5rem 1.2rem; border-radius: 10px; font-weight: 600; }
        .btn-cancel { background: white; color: var(--text-light); border: 1px solid #e5e7eb; padding: 0.5rem 1.2rem; border-radius: 10px; font-weight: 600; }
        .btn-delete { background: #ef4444; color: white; border: none; padding: 0.5rem 1.2rem; border-radius: 10px; font-weight: 600; cursor: pointer; }
        .btn-edit { background: #4f46e5; color: white; border: none; padding: 0.5rem 1.2rem; border-radius: 10px; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-card { background: #8b5cf6; color: white; border: none; padding: 0.5rem 1.2rem; border-radius: 10px; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-primary { background: var(--primary-green); color: white; border: none; padding: 0.5rem 1.2rem; border-radius: 10px; font-weight: 600; cursor: pointer; }
        .btn-secondary { background: #6b7280; color: white; border: none; padding: 0.5rem 1.2rem; border-radius: 10px; font-weight: 600; cursor: pointer; }
        .button-group { display: flex; justify-content: center; gap: 1rem; margin-top: 2rem; flex-wrap: wrap; }
        
        .position-badge {
            display: inline-block;
            background: #e0e7ff;
            color: #4f46e5;
            padding: 0.2rem 0.6rem;
            border-radius: 12px;
            font-size: 0.75rem;
            margin: 2px;
        }
        .position-primary {
            background: var(--primary-green);
            color: white;
        }
        .btn-warning {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 8px;
            font-size: 0.75rem;
            cursor: pointer;
        }
        .btn-warning:hover { background: #d97706; }
        .ms-1 { margin-left: 0.25rem; }
        .d-flex { display: flex; }
        .justify-content-between { justify-content: space-between; }
        .align-items-center { align-items: center; }
        .gap-2 { gap: 0.5rem; }
        .mt-3 { margin-top: 1rem; }
        .mb-2 { margin-bottom: 0.5rem; }
        
        /* استایل مخصوص توانایی پوشش */
        .ability-level-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 8px;
            font-size: 0.85rem;
            color: white;
        }
        .ability-count-badge {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary-green);
        }
        .coverage-tag {
            display: inline-block;
            background: #dbeafe;
            color: #1e40af;
            padding: 0.2rem 0.8rem;
            border-radius: 12px;
            font-size: 0.75rem;
            margin: 2px;
        }

        /* استایل نظر سرپرست */
        .feedback-quote {
            font-size: 1.2rem;
            color: #8b5cf6;
            opacity: 0.5;
            line-height: 1;
        }
        .feedback-card {
            background: #f5f3ff;
            border: 1px solid #ede9fe;
            border-right: 4px solid #8b5cf6;
            border-radius: 12px;
            padding: 1rem 1.2rem;
        }
        .feedback-text {
            font-size: 0.95rem;
            line-height: 1.8;
            color: var(--text-dark);
        }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="profile-card">
        <!-- ============================================================ -->
        <!-- بخش هدر پروفایل با استروک دور عکس بر اساس رنگ بخش -->
        <!-- ============================================================ -->
        <div class="profile-header">
            <div class="profile-avatar-wrapper" style="background: {{ $employee->department->color_code ?? '#6b7280' }}; box-shadow: 0 0 0 4px {{ $employee->department->color_code ?? '#6b7280' }}33;">
                <img src="{{ $employee->photo_url }}" alt="عکس" class="profile-avatar">
            </div>
            <div class="profile-info">
                <h3>
                    {{ $employee->full_name }}
                    <span style="font-size: 0.9rem; color: #6b7280;">
                        <i class="fas fa-factory"></i> {{ $employee->factory->name ?? '---' }}
                    </span>
                </h3>
                <div>
                    <span class="badge-department" style="background-color: {{ $employee->department->color_code ?? '#6b7280' }}">
                        {{ $employee->department->name ?? 'نامشخص' }}
                        @if($employee->subDepartment) / {{ $employee->subDepartment->name }} @endif
                    </span>
                    <span class="badge-level" style="background-color: {{ $employee->currentLevel->color_code ?? '#6b7280' }}">
                        سطح: {{ $employee->currentLevel->title ?? 'نامشخص' }}
                    </span>
                </div>
            </div>
        </div>
        <!-- ============================================================ -->

        <div class="info-row">
            <div class="info-item"><div class="info-label">کد پرسنلی</div><div class="info-value">{{ $employee->personnel_code }}</div></div>
            <div class="info-item"><div class="info-label">کد ملی</div><div class="info-value">{{ $employee->national_code ?? '---' }}</div></div>
        </div>

        <!-- نمایش سمت‌ها (پشتیبانی از چندسمتی) -->
        <div class="info-row">
            <div class="info-item">
                <div class="info-label">سمت</div>
                <div class="info-value">
                    @if($employee->is_multi_position && $employee->positions->count() > 0)
                        @foreach($employee->positions as $pos)
                            <span class="position-badge" style="display: inline-block; background: #e0e7ff; color: #4f46e5; padding: 0.2rem 0.6rem; border-radius: 12px; font-size: 0.75rem; margin: 2px;">
                                {{ $pos->title }}
                                @if($pos->pivot->is_primary) 
                                    <i class="fas fa-star" style="font-size: 0.7rem; color: #fbbf24;"></i> (اصلی)
                                @endif
                            </span>
                        @endforeach
                    @else
                        <span class="position-badge" style="display: inline-block; background: #e0e7ff; color: #4f46e5; padding: 0.2rem 0.6rem; border-radius: 12px; font-size: 0.75rem;">
                            {{ $employee->position->title ?? 'نامشخص' }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="info-row">
            <div class="info-item"><div class="info-label">تاریخ ورود</div><div class="info-value">{{ $employee->getJoinDateJalaliAttribute() }}</div></div>
            <div class="info-item">
                <div class="info-label">سابقه کار</div>
                <div class="info-value">
                    @php
                        $joinDate = $employee->join_date;
                        $now = now();
                        
                        $daysTotal = $joinDate->diffInDays($now);
                        $years = floor($daysTotal / 365);
                        $months = floor(($daysTotal % 365) / 30);
                        $days = ($daysTotal % 365) % 30;
                    @endphp
                    
                    @if($years > 0) {{ $years }} سال @endif
                    @if($months > 0) {{ $months }} ماه @endif
                    @if($days > 0 || ($years == 0 && $months == 0)) {{ $days }} روز @endif
                    @if($daysTotal == 0) امروز شروع شده @endif
                </div>
            </div>
            <div class="info-item"><div class="info-label">ایمیل</div><div class="info-value">{{ $employee->email ?? '---' }}</div></div>
        </div>

        <div class="info-row">
            <div class="info-item"><div class="info-label">تلفن</div><div class="info-value">{{ $employee->phone ?? '---' }}</div></div>
            <div class="info-item"><div class="info-label">وضعیت</div><div class="info-value">@if($employee->is_active)<span style="color: var(--primary-green);">فعال</span>@else<span style="color: #ef4444;">غیرفعال</span>@endif</div></div>
            <div class="info-item"><div class="info-label">تاریخ آخرین ارتقا</div><div class="info-value">{{ $employee->last_level_upgrade_date ? \Morilog\Jalali\Jalalian::fromDateTime($employee->last_level_upgrade_date)->format('Y/m/d') : '---' }}</div></div>
        </div>

        <div class="progress-section">
            <div class="progress-label"><span>پیشرفت کلی آموزش‌ها</span><span>{{ number_format($employee->training_progress, 1) }}%</span></div>
            <div class="progress-bar-custom"><div class="progress-bar-fill" style="width: {{ $employee->training_progress }}%"></div></div>
            
            <!-- ========== ستاره‌ها با دکمه ویرایش ========== -->
            <div class="mt-3 text-center star-rating-large">
                @php
                    $totalStars = $employee->total_stars ?? 1;
                @endphp
                @for($i = 1; $i <= 6; $i++)
                    @if($i <= $totalStars)
                        <i class="fas fa-star" style="color: #fbbf24; font-size: 1.5rem;"></i>
                    @else
                        <i class="far fa-star" style="color: #e5e7eb; font-size: 1.5rem;"></i>
                    @endif
                @endfor
                <div class="info-label mt-2">ستاره کل: {{ $totalStars }} از 6</div>
                
                <!-- دکمه ویرایش ستاره -->
                <button type="button" class="btn-warning mt-2" data-bs-toggle="modal" data-bs-target="#editStarsModal">
                    <i class="fas fa-edit ml-1"></i> ویرایش ستاره‌ها
                </button>
            </div>
            <!-- ========== پایان بخش ستاره‌ها ========== -->
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- بخش نظر سرپرست (جدید) -->
    <!-- ============================================================ -->
    @if($employee->supervisor_feedback)
    <div class="section-card">
        <div class="section-title">
            <i class="fas fa-user-tie ml-2" style="color: #8b5cf6;"></i>
            نظر سرپرست
        </div>
        <div class="feedback-card">
            <div class="d-flex align-items-start gap-2">
                <i class="fas fa-quote-right feedback-quote"></i>
                <div>
                    <p class="feedback-text mb-0">
                        {{ $employee->supervisor_feedback }}
                    </p>
                    <small class="text-muted mt-2 d-block">
                        <i class="far fa-calendar-alt ml-1"></i>
                        تاریخ ثبت: {{ $employee->updated_at ? \Morilog\Jalali\Jalalian::fromDateTime($employee->updated_at)->format('Y/m/d') : '---' }}
                    </small>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- ============================================================ -->

    <!-- ============================================================ -->
    <!-- بخش توضیحات و نکات -->
    <!-- ============================================================ -->
    @if($employee->bio || $employee->skills_note)
    <div class="section-card">
        <div class="section-title">
            <i class="fas fa-info-circle ml-2" style="color: var(--primary-green);"></i>
            توضیحات و نکات
        </div>
        @if($employee->bio)
        <div class="alert alert-info">
            <strong><i class="fas fa-user ml-1"></i> درباره پرسنل:</strong>
            <p class="mb-0 mt-1">{{ $employee->bio }}</p>
        </div>
        @endif
        @if($employee->skills_note)
        <div class="alert alert-warning">
            <strong><i class="fas fa-tools ml-1"></i> نکات مهارتی:</strong>
            <p class="mb-0 mt-1">{{ $employee->skills_note }}</p>
        </div>
        @endif
    </div>
    @endif
    <!-- ============================================================ -->

    <!-- ============================================================ -->
    <!-- بخش سطح و رنگ (بر اساس پوشش پست‌ها) - اصلاح شده با coverage_level -->
    <!-- ============================================================ -->
    <div class="section-card">
        <div class="section-title d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-tasks ml-2" style="color: var(--primary-green);"></i>
                سطح و رنگ (توانایی پوشش پست‌ها)
            </div>
            <a href="{{ route('admin.employees.abilities', $employee->id) }}" class="btn-sm-green">
                <i class="fas fa-edit ml-1"></i> مدیریت توانایی‌ها
            </a>
        </div>
        
        @php
            // استفاده از coverage_level و level_color که توسط updateLevelFromCoverages تنظیم می‌شوند
            $levelTitle = $employee->coverage_level ?? 'مبتدی';
            $levelColor = $employee->level_color ?? '#FFD700';
            $coverageCount = $employee->positionCoverages->count() + 1;
        @endphp
        
        <div class="row">
            <div class="col-md-4">
                <div class="alert alert-info text-center" style="background: #f8f9fa; border-right: 4px solid {{ $levelColor }};">
                    <strong>سطح فعلی:</strong>
                    <br>
                    <span class="badge-level" style="background: {{ $levelColor }}; color: #fff; padding: 8px 20px; font-size: 1.1rem; border-radius: 10px;">
                        {{ $levelTitle }}
                    </span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-info text-center" style="background: #f8f9fa;">
                    <strong>رنگ:</strong>
                    <br>
                    <span style="display: inline-block; width: 50px; height: 50px; border-radius: 50%; background: {{ $levelColor }}; border: 3px solid #ddd;"></span>
                    <br>
                    <small class="text-muted">{{ $levelColor }}</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="alert alert-success text-center" style="background: #f0fdf4; border: 1px solid #d1fae5;">
                    <strong>تعداد پست‌های قابل پوشش:</strong>
                    <br>
                    <span style="font-size: 1.5rem; font-weight: 700; color: var(--primary-green);">
                        {{ $coverageCount }}
                    </span>
                    <br>
                    <small class="text-muted">
                        ({{ $employee->positionCoverages->count() }} پست اضافی + پست اصلی)
                    </small>
                </div>
            </div>
        </div>
        
        @if($employee->positionCoverages->count() > 0)
        <div class="row mt-3">
            <div class="col-12">
                <strong class="mb-2 d-block">پست‌های قابل پوشش:</strong>
            </div>
            @foreach($employee->positionCoverages as $coverage)
            <div class="col-md-3 col-sm-6 mb-2">
                <div class="training-item" style="background: #f0fdf4; border: 1px solid #d1fae5; border-radius: 10px; padding: 0.5rem 1rem;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success"></i>
                        <span>{{ $coverage->position->title }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center text-muted py-3">
            <i class="fas fa-info-circle"></i>
            این پرسنل فقط پست اصلی خود را پوشش می‌دهد.
        </div>
        @endif
    </div>
    <!-- ============================================================ -->

    <!-- ========== کلاس‌های شرکت کرده ========== -->
    <div class="section-card">
        <div class="section-title"><i class="fas fa-chalkboard ml-2" style="color: var(--primary-green);"></i> کلاس‌های شرکت کرده</div>
        @php
            $completedClasses = \App\Models\ClassEnrollment::with('classSession.training')
                ->where('employee_id', $employee->id)
                ->get();
        @endphp
        @forelse($completedClasses as $class)
        <div class="training-item">
            <div>
                <div class="training-title">{{ $class->classSession->title ?? '' }}</div>
                <div class="training-code">
                    کد: {{ $class->classSession->code ?? '' }} | 
                    دوره: {{ $class->classSession->training->title ?? '' }} |
                    نمره: {{ $class->score ?? 'ثبت نشده' }} |
                    غیبت: {{ $class->absence_count ?? 0 }} |
                    تاریخ: {{ \Morilog\Jalali\Jalalian::fromDateTime($class->classSession->end_date)->format('Y/m/d') }}
                </div>
            </div>
            <div>
                @if($class->is_passed)
                    <span class="badge-passed"><i class="fas fa-trophy ml-1"></i> قبول</span>
                @else
                    <span class="badge-pending"><i class="fas fa-exclamation-triangle ml-1"></i> مردود/در انتظار</span>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center text-muted py-4">
            <i class="fas fa-book-open fa-2x mb-2 d-block"></i>
            هنوز در هیچ کلاسی شرکت نکرده است.
        </div>
        @endforelse
    </div>

    <!-- ========== آموزش‌های گذرانده شده (با نمایش توضیحات و استاد) ========== -->
    <div class="section-card">
        <div class="section-title"><i class="fas fa-check-circle ml-2" style="color: var(--primary-green);"></i> آموزش‌های گذرانده شده</div>
        
        @forelse($employee->completedTrainings as $completed)
        <div class="training-item">
            <div>
                <div class="training-title">{{ $completed->title }}</div>
                <div class="training-code">
                    کد: {{ $completed->code }} | 
                    تاریخ: {{ \Morilog\Jalali\Jalalian::fromDateTime($completed->pivot->completion_date)->format('Y/m/d') }} | 
                    نمره: <span id="training-score-{{ $completed->id }}">{{ $completed->pivot->score }}</span>
                    
                    @if($completed->pivot->note)
                        <br>
                        <span class="badge-note">
                            <i class="fas fa-comment ml-1"></i> نظر: {{ $completed->pivot->note }}
                        </span>
                    @endif
                    
                    @if($completed->pivot->instructor_id)
                        <br>
                        <span class="badge-instructor">
                            <i class="fas fa-chalkboard-teacher ml-1"></i> 
                            استاد: {{ $completed->pivot->instructor->full_name ?? 'نامشخص' }}
                        </span>
                    @endif
                </div>
            </div>
            <div>
                @if($completed->pivot->score >= $completed->pass_score)
                    <span class="badge-passed"><i class="fas fa-trophy ml-1"></i> قبول</span>
                @else
                    <span class="badge-pending"><i class="fas fa-exclamation-triangle ml-1"></i> مردود</span>
                @endif
                
                @if(auth()->user()->role->slug != 'viewer')
                    <!-- دکمه ویرایش نمره -->
                    <button type="button" class="btn-sm-green ms-1" onclick="openEditTrainingModal({{ $completed->id }}, {{ $completed->pivot->score }}, '{{ $completed->title }}', '{{ \Morilog\Jalali\Jalalian::fromDateTime($completed->pivot->completion_date)->format('Y/m/d') }}')">
                        <i class="fas fa-edit"></i>
                    </button>
                    
                    <!-- دکمه حذف (بازگشت به حالت قبل) -->
                    <button type="button" class="btn-sm-danger ms-1" onclick="confirmDeleteTraining({{ $completed->id }}, '{{ $completed->title }}')">
                        <i class="fas fa-trash"></i>
                    </button>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center text-muted py-4">
            <i class="fas fa-book-open fa-2x mb-2 d-block"></i>
            هنوز هیچ آموزشی گذرانده نشده است.
        </div>
        @endforelse
    </div>

    <!-- ========== آموزش‌های مورد نیاز ========== -->
    <div class="section-card">
        <div class="section-title"><i class="fas fa-graduation-cap ml-2" style="color: var(--primary-green);"></i> آموزش‌های مورد نیاز</div>
        
        @forelse($requiredTrainings as $training)
            @php 
                $completed = $employee->completedTrainings->contains('id', $training->id);
                $classSession = \App\Models\ClassSession::where('training_id', $training->id)
                    ->where('status', 'completed')
                    ->first();
            @endphp
            
            @if(!$completed)
            <div class="training-item">
                <div>
                    <div class="training-title">{{ $training->title }}</div>
                    <div class="training-code">
                        کد: {{ $training->code }} | مدت: {{ $training->duration_hours }} ساعت | نمره قبولی: {{ $training->pass_score }}
                    </div>
                </div>
                <div>
                    @if(auth()->user()->role->slug != 'viewer')
                        @if($classSession)
                        <button type="button" class="btn-sm-green" data-bs-toggle="modal" data-bs-target="#gradeModal{{ $training->id }}">
                            <i class="fas fa-edit ml-1"></i> ثبت نمره
                        </button>
                        @else
                        <button type="button" class="btn-sm-green" data-bs-toggle="modal" data-bs-target="#directGradeModal{{ $training->id }}">
                            <i class="fas fa-edit ml-1"></i> ثبت مستقیم نمره
                        </button>
                        @endif
                    @endif
                </div>
            </div>
            
            <!-- مودال ثبت نمره برای کلاس موجود (با فیلد note) -->
            @if($classSession)
            <div class="modal fade" id="gradeModal{{ $training->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('admin.employees.direct-grade', [$employee, $training]) }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">ثبت نمره برای آموزش: {{ $training->title }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">نمره آزمون (0-100)</label>
                                    <input type="number" name="score" class="form-control" min="0" max="100" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">تعداد غیبت (در کلاس)</label>
                                    <input type="number" name="absence_count" class="form-control" min="0" value="0">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">تاریخ اتمام</label>
                                    <input type="text" name="completion_date" class="form-control" value="{{ \Morilog\Jalali\Jalalian::now()->format('Y/m/d') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">نظر استاد یا توضیحات</label>
                                    <textarea name="note" class="form-control" rows="2" placeholder="مثال: عملکرد خوب، نیاز به تمرین بیشتر، ..."></textarea>
                                </div>
                                <input type="hidden" name="class_session_id" value="{{ $classSession->id }}">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn-cancel" data-bs-dismiss="modal">انصراف</button>
                                <button type="submit" class="btn-save">ثبت نمره</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @else
            <!-- مودال ثبت مستقیم نمره (بدون کلاس) (با فیلد note) -->
            <div class="modal fade" id="directGradeModal{{ $training->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('admin.employees.direct-grade', [$employee, $training]) }}" method="POST">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">ثبت مستقیم نمره برای آموزش: {{ $training->title }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">نمره آزمون (0-100)</label>
                                    <input type="number" name="score" class="form-control" min="0" max="100" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">تاریخ اتمام</label>
                                    <input type="text" name="completion_date" class="form-control" value="{{ \Morilog\Jalali\Jalalian::now()->format('Y/m/d') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">نظر استاد یا توضیحات</label>
                                    <textarea name="note" class="form-control" rows="2" placeholder="مثال: عملکرد خوب، نیاز به تمرین بیشتر، ..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn-cancel" data-bs-dismiss="modal">انصراف</button>
                                <button type="submit" class="btn-save">ثبت نمره</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
            @endif
        @empty
            <div class="text-center text-muted py-4">
                <i class="fas fa-check-circle fa-2x mb-2 d-block" style="color: var(--primary-green);"></i>
                تبریک! تمام آموزش‌های مورد نیاز را گذرانده‌اید.
            </div>
        @endforelse
    </div>

    <!-- ========== دکمه‌های پایین صفحه (با اعمال دسترسی) ========== -->
    <div class="button-group">
        @if(auth()->user()->role->slug != 'viewer')
            <a href="{{ route('admin.employees.edit', $employee) }}" class="btn-edit"><i class="fas fa-edit ml-1"></i> ویرایش اطلاعات</a>
            <button type="button" class="btn-delete" onclick="confirmDelete()"><i class="fas fa-trash ml-1"></i> حذف پرسنل</button>
        @endif
        
        <a href="{{ route('admin.employees.index') }}" class="btn-cancel text-decoration-none"><i class="fas fa-arrow-right ml-1"></i> بازگشت به لیست</a>
    </div>

    <form id="delete-form" action="{{ route('admin.employees.destroy', $employee) }}" method="POST" style="display: none;">@csrf @method('DELETE')</form>
</div>

<!-- ========== مودال ویرایش ستاره‌ها ========== -->
<div class="modal fade" id="editStarsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.employees.update-stars', $employee) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">ویرایش ستاره‌های پرسنل</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ستاره آموزشی</label>
                        <input type="number" name="education_stars" class="form-control" 
                               value="{{ $employee->education_stars }}" min="1" max="6">
                        <small class="text-muted">بر اساس پیشرفت آموزش (1-6)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ستاره سابقه کار</label>
                        <input type="number" name="experience_stars" class="form-control" 
                               value="{{ $employee->experience_stars }}" min="0" max="5">
                        <small class="text-muted">بر اساس سابقه کار (0-5)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ستاره کل</label>
                        <input type="number" name="total_stars" class="form-control" 
                               value="{{ $employee->total_stars }}" min="1" max="6">
                        <small class="text-muted">در صورت تغییر ستاره کل، سطح به طور خودکار هماهنگ می‌شود</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn-primary">ذخیره تغییرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========== مودال ویرایش نمره آموزش ========== -->
<div class="modal fade" id="editTrainingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editTrainingForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">ویرایش نمره آموزش</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">عنوان آموزش</label>
                        <input type="text" id="training_title" class="form-control" readonly disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">نمره (0-100)</label>
                        <input type="number" name="score" id="edit_training_score" class="form-control" min="0" max="100" step="0.5" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تاریخ اتمام</label>
                        <input type="text" name="completion_date" id="edit_completion_date" class="form-control" placeholder="مثال: 1404/01/15" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn-primary">ذخیره تغییرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // ========== تعریف روت‌ها در متغیرهای جاوااسکریپت ==========
    let updateTrainingUrl = '{{ route("admin.employees.update-training", ["training" => ":id"]) }}';
    let removeTrainingUrl = '{{ route("admin.employees.remove-training", ["employee" => $employee->id, "training" => ":id"]) }}';
    
    function confirmDelete() { 
        if(confirm('آیا از حذف این پرسنل اطمینان دارید؟')) 
            document.getElementById('delete-form').submit(); 
    }
    
    // باز کردن مودال ویرایش آموزش
    function openEditTrainingModal(trainingId, currentScore, title, completionDate) {
        document.getElementById('training_title').value = title;
        document.getElementById('edit_training_score').value = currentScore;
        document.getElementById('edit_completion_date').value = completionDate || '';
        
        let form = document.getElementById('editTrainingForm');
        form.action = updateTrainingUrl.replace(':id', trainingId);
        
        let modal = new bootstrap.Modal(document.getElementById('editTrainingModal'));
        modal.show();
    }
    
    // تأیید حذف آموزش (بازگشت به حالت قبل)
    function confirmDeleteTraining(trainingId, title) {
        Swal.fire({
            title: 'حذف آموزش',
            text: 'آیا از حذف آموزش "' + title + '" اطمینان دارید؟ این آموزش از لیست گذرانده شده حذف می‌شود و ستاره‌ها به روز می‌شوند.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'بله، حذف کن',
            cancelButtonText: 'انصراف'
        }).then((result) => {
            if (result.isConfirmed) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = removeTrainingUrl.replace(':id', trainingId);
                
                let csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);
                
                let method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';
                form.appendChild(method);
                
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>