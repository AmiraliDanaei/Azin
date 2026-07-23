<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مدیریت کلاس‌ها</title>
    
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
            max-width: 1400px;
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
        .btn-green {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        .btn-green:hover { background: var(--dark-green); }
        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 8px;
            font-size: 0.75rem;
            cursor: pointer;
        }
        .btn-danger:hover { background: #dc2626; }
        .table-custom { margin: 0; width: 100%; border-collapse: collapse; }
        .table-custom thead th { background: var(--bg-light); color: var(--text-light); font-weight: 600; padding: 0.8rem 1rem; text-align: center; }
        .table-custom tbody td { padding: 0.8rem 1rem; vertical-align: middle; text-align: center; border-bottom: 1px solid #f3f4f6; }
        .table-custom tbody tr:hover { background: var(--light-green); }
        .status-badge { padding: 0.2rem 0.6rem; border-radius: 12px; font-size: 0.7rem; font-weight: 600; display: inline-block; }
        .status-draft { background: #f3f4f6; color: #6b7280; }
        .status-registering { background: #dbeafe; color: #2563eb; }
        .status-in_progress { background: #fef3c7; color: #d97706; }
        .status-completed { background: #d1fae5; color: #059669; }
        .alert-custom { border-radius: 12px; padding: 0.8rem 1rem; margin-bottom: 1.5rem; border-right: 3px solid; }
        .alert-success-custom { background: #d1fae5; color: #059669; border-right-color: #059669; }
        .btn-sm {
            padding: 0.3rem 0.8rem;
            font-size: 0.75rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin: 0 0.2rem;
        }
        .btn-info {
            background: #3b82f6;
            color: white;
        }
        .btn-info:hover {
            background: #2563eb;
        }
        .btn-warning {
            background: #f59e0b;
            color: white;
        }
        .btn-warning:hover {
            background: #d97706;
        }
        .filter-section {
            background: var(--bg-light);
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="fas fa-chalkboard ml-2" style="color: var(--primary-green);"></i> مدیریت کلاس‌ها</h4>
        <a href="{{ route('admin.classes.create') }}" class="btn-green">
            <i class="fas fa-plus ml-1"></i> کلاس جدید
        </a>
    </div>
    
    <!-- ========== فیلتر کارخانه ========== -->
    <div class="filter-section">
        <div class="row align-items-end">
            <div class="col-md-3">
                <label class="form-label">فیلتر بر اساس کارخانه</label>
                <select id="factory_filter" class="form-select">
                    <option value="">همه کارخانه‌ها</option>
                    @foreach($factories ?? [] as $factory)
                        <option value="{{ $factory->id }}" {{ request('factory_id') == $factory->id ? 'selected' : '' }}>{{ $factory->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button onclick="filterByFactory()" class="btn btn-primary" style="background: var(--primary-green); border: none;">
                    <i class="fas fa-filter ml-1"></i> اعمال فیلتر
                </button>
                <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary" style="background: #6b7280; border: none;">
                    <i class="fas fa-times ml-1"></i> لغو
                </a>
            </div>
        </div>
    </div>
    <!-- ========== پایان فیلتر کارخانه ========== -->
    
    @if(session('success'))
    <div class="alert-custom alert-success-custom">
        <i class="fas fa-check-circle ml-1"></i> {{ session('success') }}
    </div>
    @endif
    
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>کد کلاس</th>
                    <th>عنوان کلاس</th>
                    <th>دوره آموزشی</th>
                    <th>تاریخ شروع</th>
                    <th>تاریخ پایان</th>
                    <th>تعداد جلسات</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $class)
                <tr>
                    <td><code>{{ $class->code }}</code></td>
                    <td><strong>{{ $class->title }}</strong></td>
                    <td>{{ $class->training->title ?? '-' }}</td>
                    <td>{{ \Morilog\Jalali\Jalalian::fromDateTime($class->start_date)->format('Y/m/d') }}</td>
                    <td>{{ \Morilog\Jalali\Jalalian::fromDateTime($class->end_date)->format('Y/m/d') }}</td>
                    <td>{{ $class->total_sessions }} جلسه</td>
                    <td>
                        @php
                            $statusClass = match($class->status) {
                                'draft' => 'status-draft',
                                'registering' => 'status-registering',
                                'in_progress' => 'status-in_progress',
                                'completed' => 'status-completed',
                                default => 'status-draft'
                            };
                            $statusText = match($class->status) {
                                'draft' => 'پیش‌نویس',
                                'registering' => 'در حال ثبت‌نام',
                                'in_progress' => 'در حال برگزاری',
                                'completed' => 'تمام شده',
                                default => 'نامشخص'
                            };
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                    </td>
                    <!-- ========== ستون عملیات با دکمه حذف ========== -->
                    <td>
                        <a href="{{ route('admin.classes.show', $class) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-door-open ml-1"></i> ورود به کلاس
                        </a>
                        <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit ml-1"></i> ویرایش
                        </a>
                        
                        <form action="{{ route('admin.classes.destroy', $class) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('آیا از حذف این کلاس اطمینان دارید؟')">
                                <i class="fas fa-trash ml-1"></i> حذف
                            </button>
                        </form>
                    </td>
                    <!-- ========== پایان ستون عملیات ========== -->
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        <i class="fas fa-chalkboard fa-2x mb-2 d-block"></i>
                        هیچ کلاسی یافت نشد
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        {{ $classes->links() }}
    </div>
</div>

<script>
function filterByFactory() {
    let factoryId = document.getElementById('factory_filter').value;
    let url = new URL(window.location.href);
    if(factoryId) {
        url.searchParams.set('factory_id', factoryId);
    } else {
        url.searchParams.delete('factory_id');
    }
    window.location.href = url.toString();
}
</script>
</body>
</html>