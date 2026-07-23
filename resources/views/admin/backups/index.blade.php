<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مدیریت بکاپ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4><i class="fas fa-database ml-2"></i> مدیریت بکاپ</h4>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            
            <!-- فرم گرفتن بکاپ -->
            <form action="{{ route('admin.backups.create') }}" method="POST" class="d-inline-block">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-plus ml-1"></i> گرفتن بکاپ جدید
                </button>
            </form>
            
            <a href="{{ route('admin.backups.restore.form') }}" class="btn btn-warning">
                <i class="fas fa-undo ml-1"></i> ریستور بکاپ
            </a>
            
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right ml-1"></i> بازگشت
            </a>
            
            <hr>
            
            <div class="table-responsive mt-3">
                <table class="table table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>نام فایل</th><th>سایز</th><th>تاریخ ایجاد</th><th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($backups as $backup)
                        <tr>
                            <td><code>{{ $backup['name'] }}</code></td>
                            <td>{{ number_format($backup['size'] / 1024, 2) }} KB</td>
                            <td>{{ \Carbon\Carbon::createFromTimestamp($backup['last_modified'])->format('Y/m/d H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.backups.download', $backup['name']) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-download"></i> دانلود
                                </a>
                                <form action="{{ route('admin.backups.destroy', $backup['name']) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('حذف بکاپ؟')">
                                        <i class="fas fa-trash"></i> حذف
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted text-center">هیچ بکاپی وجود ندارد</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>