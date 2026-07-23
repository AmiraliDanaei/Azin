<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>جزئیات کلاس - {{ $class->title }}</title>
    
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
        .info-box {
            background: #f9fafb;
            border-radius: 16px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: space-between;
        }
        .btn-primary {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary:hover {
            background: var(--dark-green);
        }
        .alert-custom { border-radius: 12px; padding: 0.8rem 1rem; margin-bottom: 1.5rem; border-right: 3px solid; }
        .alert-success-custom { background: #d1fae5; color: #059669; border-right-color: #059669; }
        .alert-danger-custom { background: #fee2e2; color: #dc2626; border-right-color: #dc2626; }
        .alert-warning {
            background: #fef3c7;
            color: #d97706;
            border-right: 3px solid #d97706;
            padding: 0.8rem 1rem;
            border-radius: 12px;
        }
        .btn-sm { padding: 0.2rem 0.5rem; font-size: 0.7rem; }
        .btn-success {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.4rem 1rem;
            border-radius: 8px;
        }
        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-danger:hover { background: #dc2626; }
        .avatar-sm { width: 35px; height: 35px; border-radius: 50%; object-fit: cover; }
        .badge { padding: 0.3rem 0.6rem; border-radius: 12px; font-size: 0.7rem; display: inline-block; }
        .badge-success { background: #d1fae5; color: #059669; }
        .badge-danger { background: #fee2e2; color: #dc2626; }
        .badge-secondary { background: #f3f4f6; color: #6b7280; }
        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom th { background: #f3f4f6; padding: 0.8rem; text-align: center; }
        .table-custom td { padding: 0.8rem; text-align: center; border-bottom: 1px solid #e5e7eb; }
        .table-custom tr:hover { background: var(--light-green); }
    </style>
</head>
<body>
<div class="data-card">
    <a href="{{ route('admin.classes.index') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به لیست کلاس‌ها
    </a>
    
    @if(session('success'))
    <div class="alert-custom alert-success-custom">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert-custom alert-danger-custom">{{ session('error') }}</div>
    @endif
    
    <!-- ========== اطلاعات کلاس ========== -->
    <div class="info-box">
        <div><strong>📚 {{ $class->title }}</strong><br><small>{{ $class->code }}</small></div>
        <div>📖 {{ $class->training->title ?? '' }}</div>
        <div>📅 {{ \Morilog\Jalali\Jalalian::fromDateTime($class->start_date)->format('Y/m/d') }} تا {{ \Morilog\Jalali\Jalalian::fromDateTime($class->end_date)->format('Y/m/d') }}</div>
        <div>⏱️ {{ $class->total_sessions }} جلسه</div>
        <div>⚠️ حداکثر غیبت مجاز: 
            @if($class->max_absence !== null)
                <strong style="color: #dc2626;">{{ $class->max_absence }} جلسه</strong> (تنظیم دستی)
            @else
                <strong style="color: #dc2626;">{{ $class->getMaxAbsenceAllowed() }} جلسه</strong> (خودکار)
            @endif
        </div>
        <div>👥 ظرفیت: {{ $class->capacity ?? 'نامحدود' }}</div>
        <div>✅ نمره قبولی: {{ $class->training->pass_score ?? 60 }}</div>
    </div>
    
    <!-- ========== دکمه رفتن به صفحه ثبت نمره و غیبت ========== -->
    <div class="text-center my-4">
        <a href="{{ route('admin.classes.grades', $class->id) }}" class="btn-primary">
            <i class="fas fa-edit ml-1"></i> ثبت نمره و غیبت دانشجویان
        </a>
    </div>
    
    <!-- ========== اضافه کردن پرسنل به کلاس ========== -->
    @if($availableEmployees->count() > 0)
    <div class="card mb-4">
        <div class="card-header" style="background: var(--primary-green); color: white; padding: 0.8rem; border-radius: 12px 12px 0 0;">
            <i class="fas fa-user-plus ml-1"></i> ثبت‌نام پرسنل جدید
        </div>
        <div class="card-body" style="padding: 1rem;">
            <form action="{{ route('admin.classes.enroll', $class->id) }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-8">
                    <select name="employee_id" class="form-select" required>
                        <option value="">انتخاب پرسنل...</option>
                        @foreach($availableEmployees as $emp)
                            <option value="{{ $emp->id }}">
                                {{ $emp->full_name }} ({{ $emp->personnel_code }}) - {{ $emp->factory->name ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn-success">ثبت‌نام</button>
                </div>
            </form>
        </div>
    </div>
    @else
    <div class="alert-warning" style="padding: 0.8rem; border-radius: 12px; margin-bottom: 1rem;">
        ⚠️ هیچ پرسنل دیگری برای ثبت‌نام وجود ندارد.
    </div>
    @endif
    
    <!-- ========== لیست پرسنل ثبت‌نام شده ========== -->
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>عکس</th>
                    <th>نام و نام خانوادگی</th>
                    <th>کد پرسنلی</th>
                    <th>کارخانه</th>
                    <th>بخش</th>
                    <th>نمره</th>
                    <th>تعداد غیبت</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enrollments as $enrollment)
                <tr>
                    <td><img src="{{ $enrollment->employee->photo_url }}" class="avatar-sm"></td>
                    <td>{{ $enrollment->employee->full_name }}</td>
                    <td>{{ $enrollment->employee->personnel_code }}</td>
                    <td>{{ $enrollment->employee->factory->name ?? '-' }}</td>
                    <td>{{ $enrollment->employee->department->name ?? '-' }}</td>
                    <td>
                        @if($enrollment->score !== null)
                            <strong>{{ $enrollment->score }}</strong>
                        @else
                            <span class="badge-secondary" style="padding: 0.2rem 0.5rem; border-radius: 8px;">ثبت نشده</span>
                        @endif
                    </td>
                    <td>
                        @if($enrollment->absence_count > 0)
                            <strong style="color: #dc2626;">{{ $enrollment->absence_count }}</strong>
                        @else
                            {{ $enrollment->absence_count }}
                        @endif
                    </td>
                    <td>
                        @if($enrollment->is_passed)
                            <span class="badge-success">✅ قبول</span>
                        @elseif($enrollment->score !== null)
                            <span class="badge-danger">❌ مردود</span>
                        @else
                            <span class="badge-secondary">⏳ ثبت نشده</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.classes.unenroll', $enrollment->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('آیا از حذف ثبت‌نام این پرسنل اطمینان دارید؟')">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        <i class="fas fa-users fa-2x mb-2 d-block"></i>
                        هیچ پرسنلی در این کلاس ثبت‌نام نشده است.
                     </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>