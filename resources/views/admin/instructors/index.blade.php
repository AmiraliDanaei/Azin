<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مدیریت اساتید</title>
    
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
        .back-home:hover {
            background: var(--light-green);
            color: var(--dark-green);
        }

        .page-header {
            background: white;
            border-radius: 16px;
            padding: 1.2rem 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #f3f4f6;
        }

        .filter-card {
            background: white;
            border-radius: 14px;
            padding: 1.2rem;
            margin-bottom: 1.5rem;
            border: 1px solid #f3f4f6;
        }

        .filter-select {
            width: 100%;
            padding: 0.5rem 0.8rem;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        .btn-green {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }
        .btn-green:hover { background: var(--dark-green); }

        .btn-outline-green {
            background: transparent;
            color: var(--primary-green);
            border: 1px solid var(--primary-green);
            padding: 0.5rem 1rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .table-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #f3f4f6;
        }
        .table-card .card-header {
            background: white;
            border-bottom: 1px solid #f3f4f6;
            padding: 1rem 1.2rem;
        }
        .table-card .card-header h5 { margin: 0; font-weight: 700; font-size: 1rem; }

        .table-custom { margin: 0; width: 100%; border-collapse: collapse; }
        .table-custom thead th {
            background: var(--bg-light);
            color: var(--text-light);
            font-weight: 600;
            border: none;
            padding: 0.8rem 1rem;
            font-size: 0.8rem;
        }
        .table-custom tbody td {
            padding: 0.8rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f3f4f6;
        }
        .table-custom tbody tr:hover { background: var(--light-green); }

        .avatar-table { width: 45px; height: 45px; border-radius: 12px; border: 2px solid var(--light-green); object-fit: cover; }
        .badge-active { background: #d1fae5; color: var(--primary-green); padding: 0.3rem 0.7rem; border-radius: 8px; display: inline-block; }
        .badge-inactive { background: #fee2e2; color: #ef4444; padding: 0.3rem 0.7rem; border-radius: 8px; display: inline-block; }
        .badge-department-sm { display: inline-block; width: 12px; height: 12px; border-radius: 3px; margin: 0 2px; }
        .star-rating-small i { font-size: 0.7rem; color: #fbbf24; }

        .btn-action { padding: 0.3rem 0.6rem; border-radius: 8px; font-size: 0.75rem; margin: 0 2px; text-decoration: none; display: inline-block; }
        .btn-edit { background: #e0e7ff; color: #4f46e5; }
        .btn-delete { background: #fee2e2; color: #ef4444; border: none; cursor: pointer; }
        .btn-view { background: var(--light-green); color: var(--primary-green); }
        .text-muted { color: var(--text-light); font-size: 0.7rem; }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h4 style="margin: 0; font-weight: 700;"><i class="fas fa-chalkboard-teacher ml-2" style="color: var(--primary-green);"></i> مدیریت اساتید</h4>
                <p style="margin: 0.3rem 0 0 0; font-size: 0.85rem;">مدیریت اساتید، ثبت نمرات و ارزیابی عملکرد</p>
            </div>
            <div>
                <a href="{{ route('admin.instructors.create') }}" class="btn-green">
                    <i class="fas fa-plus ml-1"></i> استاد جدید
                </a>
            </div>
        </div>
    </div>

    <div class="filter-card">
        <form method="GET" action="{{ route('admin.instructors.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="filter-select" placeholder="جستجو بر اساس نام، کد..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="department_id" class="filter-select">
                        <option value="">همه بخش‌ها</option>
                        @foreach($departments ?? [] as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="filter-select">
                        <option value="">همه وضعیت‌ها</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>فعال</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn-green w-100">
                        <i class="fas fa-search ml-1"></i> جستجو
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.instructors.index') }}" class="btn-outline-green w-100 d-block">
                        <i class="fas fa-undo-alt"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-card">
        <div class="card-header">
            <h5><i class="fas fa-list ml-2" style="color: var(--primary-green);"></i> لیست اساتید</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-custom text-center mb-0">
                <thead>
                    <tr><th>عکس</th><th>نام و نام خانوادگی</th><th>کد استاد</th><th>بخش‌های تدریس</th><th>میانگین نمره</th><th>وضعیت</th><th>عملیات</th></tr>
                </thead>
                <tbody>
                    @forelse($instructors ?? [] as $instructor)
                    <tr>
                        <td><img src="{{ $instructor->photo_url }}" alt="avatar" class="avatar-table"></td>
                        <td><strong>{{ $instructor->full_name }}</strong></td>
                        <td>{{ $instructor->code }}</td>
                        <td>
                            @foreach($instructor->departments as $dept)
                                <span class="badge-department-sm" style="background-color: {{ $dept->color_code }};" title="{{ $dept->name }}"></span>
                            @endforeach
                            @if($instructor->departments->count() == 0) <span class="text-muted">---</span> @endif
                        </td>
                        <td>
                            <div class="star-rating-small">
                                @php $fullStars = floor($instructor->avg_rating); $halfStar = ($instructor->avg_rating - $fullStars) >= 0.5; @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $fullStars) <i class="fas fa-star"></i>
                                    @elseif($halfStar && $i == $fullStars + 1) <i class="fas fa-star-half-alt"></i>
                                    @else <i class="far fa-star"></i> @endif
                                @endfor
                                <span class="text-muted">({{ number_format($instructor->avg_rating, 1) }})</span>
                            </div>
                        </td>
                        <td>
                            @if($instructor->is_active) <span class="badge-active">فعال</span>
                            @else <span class="badge-inactive">غیرفعال</span> @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.instructors.show', $instructor) }}" class="btn-action btn-view d-inline-block text-center text-decoration-none"><i class="fas fa-eye"></i></a>
                            
                            @if(auth()->user()->role->slug != 'viewer')
                                <a href="{{ route('admin.instructors.edit', $instructor) }}" class="btn-action btn-edit d-inline-block text-center text-decoration-none"><i class="fas fa-edit"></i></a>
                                <button type="button" class="btn-action btn-delete" onclick="confirmDelete({{ $instructor->id }})"><i class="fas fa-trash"></i></button>
                                <form id="delete-form-{{ $instructor->id }}" action="{{ route('admin.instructors.destroy', $instructor) }}" method="POST" style="display: none;">@csrf @method('DELETE')</form>
                            @else
                                <span class="text-muted">دسترسی ندارید</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted py-5"><i class="fas fa-chalkboard-teacher fa-2x mb-2 d-block"></i>هیچ استادی یافت نشد</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($instructors ?? [], 'links'))
            <div class="p-3 d-flex justify-content-center">{{ $instructors->appends(request()->query())->links('pagination::bootstrap-4') }}</div>
        @endif
    </div>
</div>

<script>
    function confirmDelete(id) {
        if (confirm('آیا از حذف این استاد اطمینان دارید؟')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
</body>
</html>