<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ریستور بکاپ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-white">
            <h4><i class="fas fa-exclamation-triangle ml-2"></i> ریستور بکاپ - هشدار!</h4>
        </div>
        <div class="card-body">
            <div class="alert alert-danger">
                <strong>⚠️ توجه!</strong> ریستور بکاپ باعث بازنشانی کامل دیتابیس می‌شود.
                تمام اطلاعات فعلی حذف و با اطلاعات بکاپ جایگزین می‌شود.
            </div>
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            
            <form action="{{ route('admin.backups.restore') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">انتخاب فایل بکاپ</label>
                    <select name="backup_file" class="form-control" required>
                        <option value="">انتخاب کنید...</option>
                        @foreach($backups as $backup)
                            <option value="{{ $backup['name'] }}">
                                {{ $backup['name'] }} - {{ number_format($backup['size'] / 1024, 2) }} KB
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="confirm" name="confirm" value="1" required>
                    <label class="form-check-label" for="confirm">
                        من از عواقب ریستور بکاپ آگاه هستم و تایید می‌کنم
                    </label>
                </div>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-undo ml-1"></i> شروع ریستور
                </button>
                <a href="{{ route('admin.backups.index') }}" class="btn btn-secondary">انصراف</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>