<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مدیریت آموزش‌های سمت - {{ $position->title }}</title>
    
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .badge-count {
            background: var(--primary-green);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .trainings-list {
            background: white;
            border-radius: 14px;
            padding: 1.2rem;
            border: 1px solid #f3f4f6;
            max-height: 500px;
            overflow-y: auto;
        }

        .training-item {
            padding: 0.6rem;
            margin-bottom: 0.5rem;
            border-radius: 8px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        .training-item:hover { background: var(--light-green); }
        .training-item input { width: 18px; height: 18px; cursor: pointer; }
        .training-item label { flex: 1; cursor: pointer; margin: 0; }

        .search-box {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 40px;
            padding: 0.3rem 0.8rem;
            margin-bottom: 1rem;
        }
        .search-box input { border: none; outline: none; padding: 0.5rem; width: 100%; }

        .btn-submit {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-submit:hover { background: var(--dark-green); }
        
        .btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 1px solid #e5e7eb;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            text-decoration: none;
        }
        .btn-cancel:hover { background: #f3f4f6; }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.position-trainings.index') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به لیست سمت‌ها
    </a>

    <div class="info-card">
        <div>
            <h4 style="margin: 0;"><i class="fas fa-briefcase ml-2" style="color: var(--primary-green);"></i> {{ $position->title }}</h4>
            <p class="text-muted mb-0">کد سمت: {{ $position->code }}</p>
        </div>
        <div>
            <span class="badge-count" id="selectedCount">{{ count($selectedTrainingIds) }}</span>
            <span class="text-muted"> آموزش انتخاب شده</span>
        </div>
    </div>

    <form action="{{ route('admin.position-trainings.update', $position->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="جستجوی آموزش (عنوان یا کد)...">
        </div>

        <div class="trainings-list" id="trainingsList">
            <div class="mb-3 pb-2 border-bottom">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="selectAll">
                    <label class="form-check-label fw-bold" for="selectAll">
                        <i class="fas fa-check-square ml-1"></i> انتخاب همه آموزش‌ها
                    </label>
                </div>
            </div>
            
            @foreach($trainings as $training)
            <div class="training-item" data-title="{{ $training->title }}" data-code="{{ $training->code }}">
                <input type="checkbox" name="training_ids[]" value="{{ $training->id }}" 
                       id="training_{{ $training->id }}"
                       class="form-check-input training-checkbox"
                       {{ in_array($training->id, $selectedTrainingIds) ? 'checked' : '' }}
                       onchange="updateSelectedCount()">
                <label for="training_{{ $training->id }}">
                    <strong>{{ $training->code }}</strong> - {{ $training->title }}
                    <br><small class="text-muted">مدت: {{ $training->duration_hours }} ساعت | نمره قبولی: {{ $training->pass_score }}</small>
                </label>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save ml-1"></i> ذخیره تغییرات
            </button>
            <a href="{{ route('admin.position-trainings.index') }}" class="btn-cancel">
                <i class="fas fa-times ml-1"></i> انصراف
            </a>
        </div>
    </form>
</div>

<script>
    function updateSelectedCount() {
        let checked = document.querySelectorAll('.training-checkbox:checked').length;
        let countSpan = document.getElementById('selectedCount');
        if(countSpan) countSpan.innerText = checked;
    }
    
    // انتخاب همه
    const selectAll = document.getElementById('selectAll');
    if(selectAll) {
        selectAll.addEventListener('change', function() {
            let checkboxes = document.querySelectorAll('.training-checkbox');
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateSelectedCount();
        });
    }
    
    // جستجو
    const searchInput = document.getElementById('searchInput');
    if(searchInput) {
        searchInput.addEventListener('input', function() {
            let searchText = this.value.trim().toLowerCase();
            let items = document.querySelectorAll('.training-item');
            
            items.forEach(item => {
                let title = item.dataset.title?.toLowerCase() || '';
                let code = item.dataset.code?.toLowerCase() || '';
                
                if(title.includes(searchText) || code.includes(searchText)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
</script>
</body>
</html>