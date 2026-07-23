<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>جزئیات استاد</title>
    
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
            max-width: 1000px;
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

        .profile-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #f3f4f6;
            margin-bottom: 1.5rem;
        }
        .profile-header { display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; border-bottom: 1px solid #f3f4f6; padding-bottom: 1.5rem; margin-bottom: 1.5rem; }
        .profile-avatar { width: 120px; height: 120px; border-radius: 20px; border: 3px solid var(--light-green); object-fit: cover; }
        .profile-info h3 { margin: 0; font-weight: 700; color: var(--text-dark); }

        .info-row { display: flex; flex-wrap: wrap; gap: 1rem; margin-bottom: 0.8rem; }
        .info-item { flex: 1; min-width: 200px; }
        .info-label { font-size: 0.75rem; color: var(--text-light); margin-bottom: 0.2rem; }
        .info-value { font-weight: 600; color: var(--text-dark); font-size: 0.95rem; }

        .section-card {
            background: white;
            border-radius: 14px;
            padding: 1.2rem;
            border: 1px solid #f3f4f6;
            margin-bottom: 1.5rem;
        }
        .section-title { font-weight: 700; color: var(--text-dark); font-size: 1rem; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid var(--light-green); }
        .rating-item { display: flex; justify-content: space-between; align-items: center; padding: 0.8rem; background: var(--bg-light); border-radius: 10px; margin-bottom: 0.5rem; }
        .rating-item:hover { background: var(--light-green); }
        .badge-department { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.7rem; font-weight: 600; color: white; margin: 0 2px; }

        .btn-green { background: var(--primary-green); color: white; border: none; padding: 0.5rem 1rem; border-radius: 10px; font-size: 0.85rem; font-weight: 500; text-decoration: none; display: inline-block; }
        .btn-green:hover { background: var(--dark-green); }
        .btn-edit { background: #4f46e5; color: white; border: none; padding: 0.5rem 1rem; border-radius: 10px; font-weight: 500; text-decoration: none; display: inline-block; }
        .btn-back { background: white; color: var(--text-dark); border: 1px solid #e5e7eb; padding: 0.5rem 1rem; border-radius: 10px; text-decoration: none; display: inline-block; }

        .star-rating-large i { font-size: 1.3rem; margin: 0 2px; color: #fbbf24; }
        .avg-score { font-size: 2rem; font-weight: 700; color: var(--primary-green); }
        .button-group { display: flex; justify-content: center; gap: 1rem; margin-top: 2rem; flex-wrap: wrap; }
        
        /* استایل برای دکمه ویرایش نمره */
        .btn-sm-green { background: var(--primary-green); color: white; border: none; padding: 0.2rem 0.5rem; border-radius: 6px; font-size: 0.75rem; cursor: pointer; }
        .btn-sm-green:hover { background: var(--dark-green); }
        .btn-secondary { background: #6b7280; color: white; border: none; padding: 0.5rem 1rem; border-radius: 10px; }
        .btn-primary { background: var(--primary-green); color: white; border: none; padding: 0.5rem 1rem; border-radius: 10px; }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="profile-card">
        <div class="profile-header">
            <img src="{{ $instructor->photo_url }}" alt="عکس" class="profile-avatar">
            <div class="profile-info">
                <h3>{{ $instructor->full_name }}</h3>
                <p class="text-muted mb-1">کد استاد: {{ $instructor->code }}</p>
                <div>
                    @foreach($instructor->departments as $dept)
                        <span class="badge-department" style="background-color: {{ $dept->color_code }};">{{ $dept->name }}</span>
                    @endforeach
                    @if($instructor->departments->count() == 0) <span class="text-muted">بخشی تعریف نشده</span> @endif
                </div>
            </div>
        </div>

        <div class="info-row">
            <div class="info-item"><div class="info-label">ایمیل</div><div class="info-value">{{ $instructor->email ?? '---' }}</div></div>
            <div class="info-item"><div class="info-label">تلفن</div><div class="info-value">{{ $instructor->phone ?? '---' }}</div></div>
            <div class="info-item"><div class="info-label">وضعیت</div><div class="info-value">@if($instructor->is_active)<span style="color: var(--primary-green);">فعال</span>@else<span style="color: #ef4444;">غیرفعال</span>@endif</div></div>
        </div>

        @if($instructor->description)
        <div class="info-row">
            <div class="info-item"><div class="info-label">توضیحات</div><div class="info-value">{{ $instructor->description }}</div></div>
        </div>
        @endif

        <div class="text-center pt-3 border-top">
            <div class="star-rating-large">
                @php $fullStars = floor($instructor->avg_rating); $halfStar = ($instructor->avg_rating - $fullStars) >= 0.5; $emptyStars = 5 - ceil($instructor->avg_rating); @endphp
                @for($i = 1; $i <= $fullStars; $i++) <i class="fas fa-star"></i> @endfor
                @if($halfStar) <i class="fas fa-star-half-alt"></i> @endif
                @for($i = 1; $i <= $emptyStars; $i++) <i class="far fa-star"></i> @endfor
            </div>
            <div class="avg-score">{{ number_format($instructor->avg_rating, 1) }}</div>
            <div class="info-label">میانگین نمره (از 20)</div>
        </div>
    </div>

    <div class="section-card">
        <div class="section-title"><i class="fas fa-graduation-cap ml-2" style="color: var(--primary-green);"></i> دوره‌های آموزشی تدریس</div>
        @forelse($instructor->trainings as $training)
        <div class="rating-item">
            <div><strong>{{ $training->code }}</strong> - {{ $training->title }}<div class="info-label mt-1">مدت: {{ $training->duration_hours }} ساعت | نمره قبولی: {{ $training->pass_score }}</div></div>
            <div>@if($training->pivot->role)<span class="badge-department" style="background-color: var(--primary-green);">{{ $training->pivot->role }}</span>@endif</div>
        </div>
        @empty
        <div class="text-center text-muted py-4"><i class="fas fa-book-open fa-2x mb-2 d-block"></i>هیچ دوره‌ای برای این استاد ثبت نشده است.</div>
        @endforelse
    </div>

    <!-- ========== بخش نمرات ثبت شده با دکمه ویرایش ========== -->
    <div class="section-card">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 0.5rem;">
            <div class="section-title" style="border-bottom: none; margin-bottom: 0; padding-bottom: 0;"><i class="fas fa-chart-line ml-2" style="color: var(--primary-green);"></i> نمرات ثبت شده</div>
            <a href="{{ route('admin.instructors.rating.form', $instructor) }}" class="btn-green"><i class="fas fa-plus ml-1"></i> ثبت نمره جدید</a>
        </div>
        @forelse($instructor->ratings()->orderBy('rated_date', 'desc')->get() as $rating)
        <div class="rating-item" data-id="{{ $rating->id }}">
            <div>
                <strong>{{ $rating->training->code ?? 'نامشخص' }}</strong> - {{ $rating->training->title ?? '---' }}
                <div class="info-label mt-1">تاریخ ثبت: {{ \Morilog\Jalali\Jalalian::fromDateTime($rating->rated_date)->format('Y/m/d') }} @if($rating->comment) | نظر: {{ $rating->comment }} @endif</div>
            </div>
            <div>
                <span class="rating-score badge-department" style="background-color: {{ $rating->score >= 15 ? '#059669' : ($rating->score >= 10 ? '#f59e0b' : '#ef4444') }}; font-size: 0.9rem;">{{ $rating->score }} از 20</span>
                
                <!-- دکمه ویرایش نمره -->
                <button type="button" class="btn-sm-green ms-2" onclick="openEditRatingModal({{ $rating->id }}, {{ $rating->score }}, '{{ $rating->training->id }}', '{{ \Morilog\Jalali\Jalalian::fromDateTime($rating->rated_date)->format('Y/m/d') }}', '{{ addslashes($rating->comment) }}')">
                    <i class="fas fa-edit"></i> ویرایش
                </button>
            </div>
        </div>
        @empty
        <div class="text-center text-muted py-4"><i class="fas fa-chart-simple fa-2x mb-2 d-block"></i>هیچ نمره‌ای برای این استاد ثبت نشده است.</div>
        @endforelse
    </div>
    <!-- ========== پایان بخش نمرات ثبت شده ========== -->

    <div class="button-group">
        <a href="{{ route('admin.instructors.edit', $instructor) }}" class="btn-edit"><i class="fas fa-edit ml-1"></i> ویرایش اطلاعات</a>
        <a href="{{ route('admin.instructors.index') }}" class="btn-back"><i class="fas fa-arrow-right ml-1"></i> بازگشت به لیست</a>
    </div>
</div>

<!-- ========== مودال ویرایش نمره استاد ========== -->
<div class="modal fade" id="editRatingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">ویرایش نمره استاد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_rating_id">
                <div class="mb-3">
                    <label class="form-label">نمره (0-20)</label>
                    <input type="number" id="edit_score" class="form-control" min="0" max="20" step="0.5">
                </div>
                <div class="mb-3">
                    <label class="form-label">تاریخ ثبت</label>
                    <input type="date" id="edit_rated_date" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">توضیحات</label>
                    <textarea id="edit_comment" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" data-bs-dismiss="modal">انصراف</button>
                <button type="button" class="btn-primary" id="saveRatingBtn">ذخیره تغییرات</button>
            </div>
        </div>
    </div>
</div>
<!-- ========== پایان مودال ویرایش نمره استاد ========== -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let currentRatingId = null;

function openEditRatingModal(ratingId, score, trainingId, ratedDate, comment) {
    currentRatingId = ratingId;
    document.getElementById('edit_score').value = score;
    document.getElementById('edit_rated_date').value = ratedDate;
    document.getElementById('edit_comment').value = comment;
    
    let modal = new bootstrap.Modal(document.getElementById('editRatingModal'));
    modal.show();
}

document.getElementById('saveRatingBtn').addEventListener('click', function() {
    let score = document.getElementById('edit_score').value;
    let ratedDate = document.getElementById('edit_rated_date').value;
    let comment = document.getElementById('edit_comment').value;
    
    Swal.fire({
        title: 'در حال ذخیره...',
        text: 'لطفاً منتظر بمانید',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch('{{ url("/admin/instructors/rating") }}/' + currentRatingId, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            score: score,
            rated_date: ratedDate,
            comment: comment
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // بستن مودال
            bootstrap.Modal.getInstance(document.getElementById('editRatingModal')).hide();
            
            // به‌روزرسانی مقدار نمره در صفحه
            let ratingDiv = document.querySelector(`.rating-item[data-id="${currentRatingId}"]`);
            if (ratingDiv) {
                let scoreSpan = ratingDiv.querySelector('.rating-score');
                if (scoreSpan) scoreSpan.innerHTML = data.new_score + ' از 20';
            }
            
            // به‌روزرسانی میانگین کلی
            let avgSpan = document.querySelector('.avg-score');
            if (avgSpan) avgSpan.innerHTML = data.new_avg;
            
            Swal.fire({
                title: 'موفق!',
                text: data.message,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            
            // ریفرش صفحه بعد 1 ثانیه
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            Swal.fire('خطا', data.message || 'خطا در ذخیره سازی', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('خطا', 'مشکل در ارتباط با سرور', 'error');
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>