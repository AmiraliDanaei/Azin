<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مشاهده آموزش‌های سمت - {{ $position->title }}</title>
    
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

        .info-card {
            background: var(--bg-light);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .badge-count {
            background: var(--primary-green);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }
        .table-custom th {
            background: var(--dark-green);
            color: white;
            padding: 0.8rem;
            text-align: center;
        }
        .table-custom td {
            padding: 0.8rem;
            border-bottom: 1px solid #f3f4f6;
            text-align: center;
        }
        .table-custom tr:hover { background: var(--light-green); }

        .btn-back {
            background: white;
            color: var(--text-dark);
            border: 1px solid #e5e7eb;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
        }
        .btn-back:hover { background: #f3f4f6; }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.position-trainings.index') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به لیست سمت‌ها
    </a>

    <div class="info-card">
        <h4><i class="fas fa-briefcase ml-2" style="color: var(--primary-green);"></i> {{ $position->title }}</h4>
        <p class="text-muted">کد سمت: {{ $position->code }}</p>
        <div>
            <span class="badge-count">{{ $trainings->count() }} آموزش مورد نیاز</span>
        </div>
    </div>

    <div style="background: white; border-radius: 14px; padding: 1.2rem; border: 1px solid #f3f4f6;">
        <h5 class="mb-3"><i class="fas fa-graduation-cap ml-2" style="color: var(--primary-green);"></i> لیست آموزش‌های مورد نیاز</h5>
        
        @if($trainings->count() > 0)
            <table class="table-custom">
                <thead>
                    <tr><th>کد آموزش</th><th>عنوان آموزش</th><th>مدت (ساعت)</th><th>نمره قبولی</th></tr>
                </thead>
                <tbody>
                    @foreach($trainings as $training)
                    <tr>
                        <td><code>{{ $training->code }}</code></td>
                        <td class="text-end">{{ $training->title }}</td>
                        <td>{{ $training->duration_hours }}</td>
                        <td>{{ $training->pass_score }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="text-center text-muted py-5">
                <i class="fas fa-book-open fa-3x mb-3 d-block"></i>
                <p>هیچ آموزشی برای این سمت تعریف نشده است.</p>
                <a href="{{ route('admin.position-trainings.edit', $position->id) }}" class="btn-back">
                    <i class="fas fa-edit ml-1"></i> مدیریت آموزش‌ها
                </a>
            </div>
        @endif
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('admin.position-trainings.edit', $position->id) }}" class="btn-back">
            <i class="fas fa-edit ml-1"></i> ویرایش آموزش‌های این سمت
        </a>
    </div>
</div>

</body>
</html>