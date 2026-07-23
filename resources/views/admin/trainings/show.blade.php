<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>آموزش‌های مورد نیاز - {{ $position->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f3f4f6; padding: 2rem; font-family: 'Vazir', sans-serif; }
        .card { border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h4><i class="fas fa-graduation-cap"></i> آموزش‌های مورد نیاز: {{ $position->title }}</h4>
        </div>
        <div class="card-body">
            @if($trainings->count() > 0)
                <ul class="list-group">
                    @foreach($trainings as $training)
                    <li class="list-group-item">
                        <strong>{{ $training->code }}</strong> - {{ $training->title }}
                        <br><small class="text-muted">مدت: {{ $training->duration_hours }} ساعت | نمره قبولی: {{ $training->pass_score }}</small>
                    </li>
                    @endforeach
                </ul>
            @else
                <div class="alert alert-warning">هیچ آموزشی برای این سمت تعریف نشده است.</div>
            @endif
            <a href="{{ route('admin.position-trainings.index') }}" class="btn btn-secondary mt-3">بازگشت</a>
        </div>
    </div>
</div>
</body>
</html>