<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ثبت نمره استاد</title>
    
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

        .form-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            max-width: 900px;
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

        .form-header {
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        .form-header h4 {
            margin: 0;
            font-weight: 700;
            color: var(--text-dark);
        }
        .form-header p {
            margin: 0.3rem 0 0 0;
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.85rem;
            margin-bottom: 0.4rem;
            display: block;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 0.6rem 0.8rem;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.85rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-green);
            outline: none;
        }

        .btn-save {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-save:hover { background: var(--dark-green); }

        .btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 1px solid #e5e7eb;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
        }
        .btn-cancel:hover { background: #f3f4f6; }

        .required-star { color: #ef4444; margin-right: 3px; }

        .instructor-info {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .instructor-avatar-sm {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            border: 2px solid var(--light-green);
            object-fit: cover;
        }
        .button-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }
        .score-hint { font-size: 0.7rem; color: var(--text-light); margin-top: 0.3rem; }
        .score-badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 8px; font-size: 0.7rem; }
        .score-badge-high { background: #d1fae5; color: #059669; }
        .score-badge-medium { background: #fed7aa; color: #f97316; }
        .score-badge-low { background: #fee2e2; color: #ef4444; }
    </style>
</head>
<body>

<div class="form-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="form-header">
        <h4><i class="fas fa-star ml-2" style="color: var(--primary-green);"></i> ثبت نمره استاد</h4>
        <p>نمره عملکرد استاد را در دوره آموزشی ثبت کنید.</p>
    </div>

    <!-- اطلاعات استاد -->
    <div class="instructor-info">
        <img src="{{ $instructor->photo_url }}" alt="عکس" class="instructor-avatar-sm">
        <div>
            <h5 class="mb-0">{{ $instructor->full_name }}</h5>
            <p class="text-muted mb-0 small">کد استاد: {{ $instructor->code }}</p>
            <div class="mt-1">
                @foreach($instructor->departments as $dept)
                    <span style="display: inline-block; width: 10px; height: 10px; background-color: {{ $dept->color_code }}; border-radius: 2px;"></span>
                @endforeach
            </div>
        </div>
        <div class="ms-auto text-end">
            <div class="small text-muted">میانگین فعلی</div>
            <div class="fw-bold" style="font-size: 1.2rem; color: var(--primary-green);">{{ number_format($instructor->avg_rating, 1) }}</div>
            <div class="small text-muted">از 20</div>
        </div>
    </div>

    <form action="{{ route('admin.instructors.rating.store', $instructor) }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label">دوره آموزشی <span class="required-star">*</span></label>
                <select name="training_id" class="form-select" required>
                    <option value="">انتخاب کنید...</option>
                    @foreach($trainings as $training)
                        <option value="{{ $training->id }}" {{ old('training_id') == $training->id ? 'selected' : '' }}>
                            {{ $training->code }} - {{ $training->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">نمره استاد <span class="required-star">*</span></label>
                <input type="number" name="score" class="form-control" value="{{ old('score') }}" min="0" max="20" step="0.5" required
                    oninput="updateScoreHint(this.value)">
                <div class="score-hint" id="scoreHint"></div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">تاریخ ثبت نمره <span class="required-star">*</span></label>
                <input type="date" name="rated_date" class="form-control" value="{{ old('rated_date', date('Y-m-d')) }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">توضیحات / نظر</label>
            <textarea name="comment" class="form-control" rows="4" placeholder="توضیحات مربوط به عملکرد استاد در این دوره...">{{ old('comment') }}</textarea>
        </div>

        <hr>

        <div class="button-group">
            <button type="submit" class="btn-save">
                <i class="fas fa-save ml-1"></i> ثبت نمره
            </button>
            <a href="{{ route('admin.instructors.show', $instructor) }}" class="btn-cancel">
                <i class="fas fa-times ml-1"></i> انصراف
            </a>
        </div>
    </form>
</div>

<script>
    function updateScoreHint(score) {
        const hintDiv = document.getElementById('scoreHint');
        const numScore = parseFloat(score);
        
        if (isNaN(numScore)) {
            hintDiv.innerHTML = '';
            return;
        }
        
        if (numScore >= 17) {
            hintDiv.innerHTML = '<span class="score-badge score-badge-high">عالی (17-20)</span>';
        } else if (numScore >= 14) {
            hintDiv.innerHTML = '<span class="score-badge score-badge-high">خوب (14-16)</span>';
        } else if (numScore >= 10) {
            hintDiv.innerHTML = '<span class="score-badge score-badge-medium">متوسط (10-13)</span>';
        } else {
            hintDiv.innerHTML = '<span class="score-badge score-badge-low">نیاز به بهبود (0-9)</span>';
        }
    }
    
    const initialScore = document.querySelector('input[name="score"]').value;
    if (initialScore) updateScoreHint(initialScore);
</script>
</body>
</html>