<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>وارد کردن از اکسل</title>
    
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
            max-width: 900px;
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
        }
        .upload-area {
            border: 2px dashed #e5e7eb;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .upload-area:hover {
            border-color: var(--primary-green);
            background: var(--light-green);
        }
        .btn-green {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-outline {
            background: transparent;
            color: var(--primary-green);
            border: 1px solid var(--primary-green);
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
        }
        .error-list {
            background: #fee2e2;
            border-radius: 12px;
            padding: 1rem;
            margin-top: 1rem;
            max-height: 300px;
            overflow-y: auto;
        }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="text-center mb-4">
        <a href="{{ route('admin.import.template') }}" class="btn-outline">
            <i class="fas fa-download ml-1"></i> دانلود فایل نمونه
        </a>
    </div>

    <form action="{{ route('admin.import.process') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="upload-area" onclick="document.getElementById('fileInput').click()">
            <i class="fas fa-cloud-upload-alt fa-3x" style="color: var(--text-light);"></i>
            <p>برای آپلود فایل کلیک کنید</p>
            <p class="small text-muted">فرمت‌های مجاز: CSV, XLSX, XLS</p>
            <input type="file" name="file" id="fileInput" style="display: none;" accept=".csv,.xlsx,.xls" required>
        </div>
        <div id="fileName" class="text-center mt-2 small text-muted"></div>

        <div class="text-center mt-4">
            <button type="submit" class="btn-green" id="submitBtn">
                <i class="fas fa-upload ml-1"></i> شروع وارد کردن
            </button>
        </div>
    </form>

    @if(session('import_errors'))
    <div class="error-list">
        <strong>خطاها:</strong>
        @foreach(session('import_errors') as $error)
            <div class="small text-danger">• {{ $error }}</div>
        @endforeach
    </div>
    @endif
</div>

<script>
    document.getElementById('fileInput').addEventListener('change', function(e) {
        let name = e.target.files[0]?.name;
        document.getElementById('fileName').innerHTML = name ? '<i class="fas fa-file-excel"></i> ' + name : '';
    });
</script>
</body>
</html>