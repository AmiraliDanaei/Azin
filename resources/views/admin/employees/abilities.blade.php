<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مدیریت توانایی پوشش پست‌ها</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Vazir&display=swap" rel="stylesheet">
    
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
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .back-home {
            display: inline-block;
            background: white;
            color: var(--primary-green);
            border: 1px solid var(--primary-green);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            text-decoration: none;
            margin-bottom: 1rem;
            transition: all 0.2s;
        }
        .back-home:hover { background: var(--light-green); color: var(--dark-green); }
        
        .page-header {
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--light-green);
            padding-bottom: 0.8rem;
        }
        .page-header h4 {
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }
        .page-header p {
            color: var(--text-light);
            font-size: 0.85rem;
            margin: 0.3rem 0 0 0;
        }
        
        .info-card {
            background: var(--light-green);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-right: 4px solid var(--primary-green);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .info-card .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .info-card .info-item strong {
            color: var(--text-dark);
        }
        
        .badge-level {
            padding: 0.3rem 1rem;
            border-radius: 8px;
            color: white;
            font-size: 0.8rem;
            display: inline-block;
        }
        
        .color-preview {
            display: inline-block;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            border: 2px solid #ddd;
        }
        
        .position-card {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 1rem;
            transition: all 0.3s;
            cursor: pointer;
            height: 100%;
        }
        .position-card:hover {
            border-color: var(--primary-green);
            background: var(--bg-light);
        }
        .position-card.selected {
            border-color: var(--primary-green);
            background: var(--light-green);
        }
        .position-card .form-check-input {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        .position-card .form-check-label {
            font-size: 0.95rem;
            font-weight: 500;
        }
        .position-card .badge {
            font-size: 0.65rem;
            padding: 0.2rem 0.6rem;
        }
        .position-card .main-position-badge {
            background: #f59e0b;
            color: #fff;
            font-size: 0.6rem;
            padding: 0.15rem 0.5rem;
            border-radius: 12px;
            margin-right: 5px;
        }
        
        .btn-green {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .btn-green:hover {
            background: var(--dark-green);
            color: white;
        }
        .btn-green i { margin-left: 0.5rem; }
        
        .btn-secondary-custom {
            background: white;
            color: var(--text-dark);
            border: 1px solid #e5e7eb;
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-secondary-custom:hover {
            background: #f3f4f6;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-light);
        }
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #e5e7eb;
        }
        
        .position-count {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-right: 0.5rem;
        }
        
        @media (max-width: 768px) {
            body { padding: 1rem; }
            .data-card { padding: 1rem; }
            .info-card { flex-direction: column; align-items: stretch; }
            .position-card .form-check-label { font-size: 0.85rem; }
        }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="page-header">
        <h4>
            <i class="fas fa-tasks ml-2" style="color: var(--primary-green);"></i>
            مدیریت توانایی پوشش پست‌ها
        </h4>
        <p>
            {{ $employee->full_name }} - 
            <span class="text-muted">کد پرسنلی: {{ $employee->personnel_code }}</span>
            <span class="position-count">| تعداد کل سمت‌ها: {{ $allPositions->count() }}</span>
        </p>
    </div>

    <!-- وضعیت فعلی -->
    <div class="info-card">
        <div class="info-item">
            <strong>سطح فعلی:</strong>
            <span class="badge-level" style="background: {{ $employee->level_color ?? '#6b7280' }};">
                {{ $employee->coverage_level ?? 'نامشخص' }}
            </span>
            <span class="color-preview" style="background: {{ $employee->level_color ?? '#6b7280' }};"></span>
        </div>
        <div class="info-item">
            <strong>پست اصلی:</strong>
            <span class="badge" style="background: #f59e0b; color: white; padding: 0.3rem 1rem; border-radius: 8px;">
                {{ $employee->position->title ?? 'نامشخص' }}
            </span>
        </div>
        <div class="info-item">
            <strong>تعداد پست‌های قابل پوشش:</strong>
            <span class="badge" style="background: var(--primary-green); color: white; padding: 0.3rem 1rem; border-radius: 8px;">
                {{ $employee->positionCoverages->count() + 1 }} پست
            </span>
            <small class="text-muted">({{ $employee->positionCoverages->count() }} پست اضافی + پست اصلی)</small>
        </div>
        <div class="info-item">
            <strong>ستاره‌ها:</strong>
            @for($i=1; $i<=6; $i++)
                @if($i <= $employee->total_stars)
                    <i class="fas fa-star" style="color: #fbbf24;"></i>
                @else
                    <i class="far fa-star" style="color: #e5e7eb;"></i>
                @endif
            @endfor
            <span class="text-muted">({{ $employee->total_stars }}/6)</span>
        </div>
    </div>

    <form action="{{ route('admin.employees.update-abilities', $employee) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-12 mb-3">
                <h5>
                    <i class="fas fa-check-square ml-2" style="color: var(--primary-green);"></i>
                    سمت‌هایی که {{ $employee->first_name }} می‌تواند پوشش دهد:
                </h5>
                <p class="text-muted small">
                    <i class="fas fa-info-circle"></i>
                    با انتخاب هر سمت (به جز سمت اصلی)، سطح و رنگ فرد بروزرسانی می‌شود.
                    <br>
                    <strong>توجه:</strong> ستاره‌ها کاملاً جدا از این موضوع هستند و فقط بر اساس آموزش‌ها محاسبه می‌شوند.
                    <br>
                    <span class="text-success">✅ سمت اصلی با برچسب 🟡 (سمت اصلی) مشخص شده است و قابل انتخاب نیست.</span>
                </p>
                <hr>
            </div>
            
            @php
                $mainPositionId = $employee->position_id;
            @endphp
            
            @forelse($allPositions as $position)
            @php
                $isMainPosition = ($position->id == $mainPositionId);
                $isCovered = in_array($position->id, $coveredPositionIds);
            @endphp
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="position-card {{ $isCovered ? 'selected' : '' }} {{ $isMainPosition ? 'border-warning' : '' }}">
                    <div class="form-check">
                        <input type="checkbox" 
                               name="position_ids[]" 
                               value="{{ $position->id }}"
                               id="pos_{{ $position->id }}"
                               class="form-check-input"
                               {{ $isCovered ? 'checked' : '' }}
                               {{ $isMainPosition ? 'disabled' : '' }}
                               onchange="this.closest('.position-card').classList.toggle('selected')">
                        <label class="form-check-label" for="pos_{{ $position->id }}">
                            {{ $position->title }}
                            @if($isMainPosition)
                                <span class="main-position-badge">🟡 سمت اصلی</span>
                            @endif
                        </label>
                    </div>
                    @if($isCovered)
                        <span class="badge bg-success mt-2">
                            <i class="fas fa-check-circle"></i> قابل پوشش
                        </span>
                    @endif
                    @if($isMainPosition)
                        <span class="badge bg-warning text-dark mt-2">
                            <i class="fas fa-star"></i> سمت اصلی
                        </span>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state">
                    <i class="fas fa-briefcase"></i>
                    <p>هیچ سمت دیگری برای انتخاب وجود ندارد.</p>
                </div>
            </div>
            @endforelse
        </div>
        
        <div class="mt-4 d-flex gap-3 flex-wrap">
            <button type="submit" class="btn-green">
                <i class="fas fa-save ml-1"></i> ذخیره توانایی‌ها
            </button>
            <a href="{{ route('admin.employees.show', $employee) }}" class="btn-secondary-custom">
                <i class="fas fa-arrow-right ml-1"></i> بازگشت
            </a>
        </div>
    </form>
</div>

</body>
</html>