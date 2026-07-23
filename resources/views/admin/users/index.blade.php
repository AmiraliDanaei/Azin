<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مدیریت کاربران</title>
    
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

        .page-header {
            background: white;
            border-radius: 16px;
            padding: 1.2rem 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #f3f4f6;
        }

        .table-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #f3f4f6;
        }
        .table-custom { width: 100%; border-collapse: collapse; margin: 0; }
        .table-custom thead th { background: var(--bg-light); color: var(--text-light); font-weight: 600; padding: 0.8rem 1rem; font-size: 0.8rem; }
        .table-custom tbody td { padding: 0.8rem 1rem; vertical-align: middle; border-bottom: 1px solid #f3f4f6; }
        .table-custom tbody tr:hover { background: var(--light-green); }

        .badge-active { background: #d1fae5; color: var(--primary-green); padding: 0.3rem 0.7rem; border-radius: 8px; display: inline-block; }
        .badge-inactive { background: #fee2e2; color: #ef4444; padding: 0.3rem 0.7rem; border-radius: 8px; display: inline-block; }
        .badge-role { background: #e0e7ff; color: #4f46e5; padding: 0.3rem 0.7rem; border-radius: 8px; display: inline-block; }

        .btn-green {
            background: var(--primary-green);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-action { padding: 0.3rem 0.6rem; border-radius: 8px; font-size: 0.75rem; margin: 0 2px; text-decoration: none; display: inline-block; }
        .btn-edit { background: #e0e7ff; color: #4f46e5; }
        .btn-delete { background: #fee2e2; color: #ef4444; border: none; cursor: pointer; }
        .pagination-custom { padding: 1rem; display: flex; justify-content: center; }
        .text-muted { color: var(--text-light); font-size: 0.7rem; }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 style="margin: 0; font-weight: 700;"><i class="fas fa-users ml-2" style="color: var(--primary-green);"></i> مدیریت کاربران</h4>
                <p style="margin: 0.3rem 0 0 0; font-size: 0.85rem;">تعریف و مدیریت کاربرانی که به سیستم دسترسی دارند</p>
            </div>
            <div>
                @if(auth()->user()->role->slug == 'super_admin')
                <a href="{{ route('admin.users.create') }}" class="btn-green"><i class="fas fa-plus ml-1"></i> کاربر جدید</a>
                @endif
            </div>
        </div>
    </div>

    <div class="table-card">
        <table class="table-custom text-center">
            <thead>
                <tr>
                    <th>یوزرنیم</th>
                    <th>نام نمایشی</th>
                    <th>ایمیل</th>
                    <th>نقش</th>
                    <th>وضعیت</th>
                    <th>تاریخ ایجاد</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $item)
                <tr>
                    <td><strong>{{ $item->username }}</strong></td>
                    <td>{{ $item->nickname ?? '-' }}</td>
                    <td>{{ $item->email ?? '-' }}</td>
                    <td>
                        @if($item->role && $item->role->slug != 'viewer')
                            <span class="badge-role">{{ $item->role->name }}</span>
                        @elseif($item->role)
                            <span class="badge-role">{{ $item->role->name }}</span>
                        @else
                            <span class="text-muted">بدون نقش</span>
                        @endif
                    </td>
                    <td>@if($item->is_active)<span class="badge-active">فعال</span>@else<span class="badge-inactive">غیرفعال</span>@endif</td>
                    <td>{{ \Morilog\Jalali\Jalalian::fromDateTime($item->created_at)->format('Y/m/d') }}</td>
                    <td>
                        @if(auth()->user()->role->slug == 'super_admin')
                            <a href="{{ route('admin.users.edit', $item) }}" class="btn-action btn-edit"><i class="fas fa-edit"></i></a>
                            @if(auth()->id() != $item->id)
                            <button type="button" class="btn-action btn-delete" onclick="confirmDelete({{ $item->id }})"><i class="fas fa-trash"></i></button>
                            <form id="delete-form-{{ $item->id }}" action="{{ route('admin.users.destroy', $item) }}" method="POST" style="display: none;">@csrf @method('DELETE')</form>
                            @endif
                        @else
                            <span class="text-muted">دسترسی ندارید</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-muted py-5 text-center"><i class="fas fa-users-slash fa-2x mb-2 d-block"></i>هیچ کاربری یافت نشد</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($users, 'links'))
    <div class="pagination-custom">{{ $users->links('pagination::bootstrap-4') }}</div>
    @endif
</div>

<script>
    function confirmDelete(id) {
        if(confirm('آیا از حذف این کاربر اطمینان دارید؟')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
</body>
</html>