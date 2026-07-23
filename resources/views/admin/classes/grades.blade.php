<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ثبت نمره و غیبت - {{ $class->title }}</title>
    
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
        .info-box {
            background: #f9fafb;
            border-radius: 16px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: space-between;
        }
        .score-input { width: 80px; text-align: center; }
        .absence-input { width: 70px; text-align: center; }
        .avatar-sm { width: 35px; height: 35px; border-radius: 50%; object-fit: cover; }
        .btn-submit {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-submit:hover { background: var(--dark-green); }
        .badge { padding: 0.3rem 0.6rem; border-radius: 12px; font-size: 0.7rem; display: inline-block; }
        .badge-success { background: #d1fae5; color: #059669; }
        .badge-danger { background: #fee2e2; color: #dc2626; }
        .badge-secondary { background: #f3f4f6; color: #6b7280; }
        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom th { background: var(--dark-green); color: white; padding: 0.8rem; text-align: center; }
        .table-custom td { padding: 0.8rem; border-bottom: 1px solid #f3f4f6; vertical-align: middle; text-align: center; }
        .table-custom tr:hover { background: var(--light-green); }
        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.3rem 0.6rem;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-danger:hover { background: #dc2626; }
        .alert-success { background: #d1fae5; color: #059669; padding: 0.8rem; border-radius: 12px; margin-bottom: 1rem; }
        .alert-danger { background: #fee2e2; color: #dc2626; padding: 0.8rem; border-radius: 12px; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="data-card">
    <a href="{{ route('admin.classes.show', $class->id) }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به اطلاعات کلاس
    </a>
    
    @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert-danger">{{ session('error') }}</div>
    @endif
    
    <!-- اطلاعات کلاس -->
    <div class="info-box">
        <div><strong>📚 {{ $class->title }}</strong><br><small>{{ $class->code }}</small></div>
        <div>📖 {{ $class->training->title ?? '' }}</div>
        <div>📅 {{ \Morilog\Jalali\Jalalian::fromDateTime($class->start_date)->format('Y/m/d') }} تا {{ \Morilog\Jalali\Jalalian::fromDateTime($class->end_date)->format('Y/m/d') }}</div>
        <div>⏱️ {{ $class->total_sessions }} جلسه</div>
        <div>⚠️ حداکثر غیبت مجاز: {{ $class->getMaxAbsenceAllowed() }} جلسه</div>
        <div>✅ نمره قبولی: {{ $class->training->pass_score ?? 60 }}</div>
    </div>
    
    <!-- ========== جدول با فرم Ajax ========== -->
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>عکس</th>
                    <th>نام و نام خانوادگی</th>
                    <th>کد پرسنلی</th>
                    <th>کارخانه</th>
                    <th>بخش</th>
                    <th>نمره (0-100)</th>
                    <th>تعداد غیبت</th>
                    <th>وضعیت</th>
                    <th>حذف</th>
                </tr>
            </thead>
            <tbody id="studentsTableBody">
                @forelse($enrollments as $enrollment)
                <tr id="row-{{ $enrollment->id }}">
                    <td><img src="{{ $enrollment->employee->photo_url }}" class="avatar-sm"></td>
                    <td>{{ $enrollment->employee->full_name }}</td>
                    <td>{{ $enrollment->employee->personnel_code }}</td>
                    <td>{{ $enrollment->employee->factory->name ?? '-' }}</td>
                    <td>{{ $enrollment->employee->department->name ?? '-' }}</td>
                    <td>
                        <input type="number" class="form-control score-input" 
                               data-id="{{ $enrollment->id }}" data-type="score" 
                               value="{{ $enrollment->score }}" min="0" max="100" step="0.5">
                    </td>
                    <td>
                        <input type="number" class="form-control absence-input" 
                               data-id="{{ $enrollment->id }}" data-type="absence" 
                               value="{{ $enrollment->absence_count }}" min="0">
                    </td>
                    <td class="status-td-{{ $enrollment->id }}">
                        @if($enrollment->is_passed)
                            <span class="badge badge-success">✅ قبول</span>
                        @elseif($enrollment->score !== null)
                            <span class="badge badge-danger">❌ مردود</span>
                        @else
                            <span class="badge badge-secondary">⏳ ثبت نشده</span>
                        @endif
                     </td>
                    <td>
                        <button class="btn-danger delete-btn" data-id="{{ $enrollment->id }}">
                            <i class="fas fa-trash"></i> حذف
                        </button>
                     </td>
                 </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        <i class="fas fa-users fa-2x mb-2 d-block"></i>
                        هیچ پرسنلی در این کلاس ثبت‌نام نشده است.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($enrollments->count() > 0)
    <div class="text-center mt-3">
        <button id="saveAllBtn" class="btn-submit">
            <i class="fas fa-save ml-1"></i> ذخیره همه نمرات و غیبت‌ها
        </button>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // ========== ذخیره خودکار وقتی کاربر از input خارج می‌شود ==========
    document.querySelectorAll('.score-input, .absence-input').forEach(input => {
        input.addEventListener('change', function() {
            let id = this.dataset.id;
            let type = this.dataset.type;
            let value = this.value;
            
            fetch('{{ route("admin.classes.ajax.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    id: id,
                    type: type,
                    value: value,
                    class_id: {{ $class->id }}
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // به‌روزرسانی وضعیت قبولی
                    let statusCell = document.querySelector('.status-td-' + id);
                    if (data.is_passed) {
                        statusCell.innerHTML = '<span class="badge badge-success">✅ قبول</span>';
                    } else if (data.score !== null && data.score !== '') {
                        statusCell.innerHTML = '<span class="badge badge-danger">❌ مردود</span>';
                    } else {
                        statusCell.innerHTML = '<span class="badge badge-secondary">⏳ ثبت نشده</span>';
                    }
                    
                    // نمایش پیام موقت
                    Swal.fire({
                        title: 'ذخیره شد',
                        text: data.message || 'نمره با موفقیت ذخیره شد.',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire('خطا', data.message || 'خطا در ذخیره سازی', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('خطا', 'مشکل در ارتباط با سرور', 'error');
            });
        });
    });
    
    // ========== ذخیره همه با یک کلیک ==========
    document.getElementById('saveAllBtn')?.addEventListener('click', function() {
        let allData = [];
        document.querySelectorAll('.score-input').forEach(scoreInput => {
            let id = scoreInput.dataset.id;
            let score = scoreInput.value;
            let absenceInput = document.querySelector(`.absence-input[data-id="${id}"]`);
            let absence = absenceInput ? absenceInput.value : 0;
            allData.push({id: id, score: score, absence: absence});
        });
        
        Swal.fire({
            title: 'در حال ذخیره...',
            text: 'لطفاً منتظر بمانید',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        fetch('{{ route("admin.classes.ajax.update.all") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                class_id: {{ $class->id }},
                data: allData
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // به‌روزرسانی همه وضعیت‌ها
                data.results.forEach(result => {
                    let statusCell = document.querySelector('.status-td-' + result.id);
                    if (result.is_passed) {
                        statusCell.innerHTML = '<span class="badge badge-success">✅ قبول</span>';
                    } else if (result.score !== null && result.score !== '') {
                        statusCell.innerHTML = '<span class="badge badge-danger">❌ مردود</span>';
                    } else {
                        statusCell.innerHTML = '<span class="badge badge-secondary">⏳ ثبت نشده</span>';
                    }
                });
                Swal.fire('موفق', 'همه نمرات و غیبت‌ها ذخیره شد.', 'success');
            } else {
                Swal.fire('خطا', data.message || 'خطا در ذخیره سازی', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire('خطا', 'مشکل در ارتباط با سرور', 'error');
        });
    });
    
    // ========== حذف ثبت‌نام ==========
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            let id = this.dataset.id;
            Swal.fire({
                title: 'حذف ثبت‌نام؟',
                text: 'آیا از حذف این پرسنل از کلاس اطمینان دارید؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف کن',
                cancelButtonText: 'انصراف'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('{{ route("admin.classes.ajax.delete") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({id: id})
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('row-' + id).remove();
                            Swal.fire('حذف شد', 'پرسنل از کلاس حذف شد.', 'success');
                            
                            // اگر ردیفی باقی نماند، پیام نشان بده
                            if (document.querySelectorAll('#studentsTableBody tr').length === 0) {
                                document.getElementById('studentsTableBody').innerHTML = `
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">
                                            <i class="fas fa-users fa-2x mb-2 d-block"></i>
                                            هیچ پرسنلی در این کلاس ثبت‌نام نشده است.
                                        </td>
                                    </tr>
                                `;
                                document.getElementById('saveAllBtn')?.remove();
                            }
                        } else {
                            Swal.fire('خطا', data.message || 'خطا در حذف ثبت‌نام', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('خطا', 'مشکل در ارتباط با سرور', 'error');
                    });
                }
            });
        });
    });
</script>
</body>
</html>