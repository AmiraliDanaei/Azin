<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>جانشین‌پروری</title>
    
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
            transition: all 0.2s;
        }
        .back-home:hover { background: var(--light-green); color: var(--dark-green); }
        
        .page-header {
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--light-green);
            padding-bottom: 0.8rem;
        }
        .page-header h4 {
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }
        .page-header p {
            color: var(--text-light);
            font-size: 0.85rem;
            margin: 0.3rem 0 0 0;
        }
        
        .search-box {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 0.6rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 0.5rem;
            transition: border-color 0.3s;
        }
        .search-box:focus-within {
            border-color: var(--primary-green);
        }
        .search-box input {
            border: none;
            outline: none;
            flex: 1;
            font-size: 0.95rem;
            background: transparent;
        }
        .search-box i {
            color: var(--text-light);
        }
        
        .search-results {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            display: none;
            background: white;
            position: absolute;
            z-index: 100;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .search-result-item {
            padding: 0.7rem 1rem;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
            transition: background 0.2s;
        }
        .search-result-item:last-child { border-bottom: none; }
        .search-result-item:hover {
            background: var(--light-green);
        }
        
        .selected-employee {
            background: var(--light-green);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1rem;
            border-right: 4px solid var(--primary-green);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .selected-employee .emp-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        .selected-employee .emp-info strong {
            font-size: 1.1rem;
            color: var(--text-dark);
        }
        .selected-employee .emp-info .badge {
            background: var(--primary-green);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 8px;
            font-size: 0.75rem;
        }
        
        .btn-green {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: background 0.3s;
        }
        .btn-green:hover {
            background: var(--dark-green);
            color: white;
        }
        .btn-green i { margin-left: 0.5rem; }
        
        .btn-sm-successor {
            background: #8b5cf6;
            color: white;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 8px;
            font-size: 0.75rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-sm-successor:hover { background: #7c3aed; }
        
        .btn-sm-danger {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.3rem 0.8rem;
            border-radius: 8px;
            font-size: 0.75rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-sm-danger:hover { background: #dc2626; }
        
        .table-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #f3f4f6;
            margin-top: 1rem;
        }
        .table-card .card-header {
            background: white;
            padding: 1rem 1.2rem;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .table-card .card-header h5 {
            margin: 0;
            font-weight: 700;
            font-size: 0.95rem;
        }
        
        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }
        .table-custom th {
            background: var(--bg-light);
            padding: 0.8rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-light);
            text-align: center;
        }
        .table-custom td {
            padding: 0.8rem;
            border-bottom: 1px solid #f3f4f6;
            text-align: center;
            vertical-align: middle;
            font-size: 0.85rem;
        }
        .table-custom tr:hover td {
            background: var(--light-green);
        }
        
        .avatar-small {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--light-green);
        }
        
        .badge-factory {
            padding: 0.25rem 0.7rem;
            border-radius: 8px;
            font-size: 0.7rem;
            color: white;
            background: var(--primary-green);
        }
        
        .badge-level {
            padding: 0.25rem 0.7rem;
            border-radius: 8px;
            font-size: 0.7rem;
            color: white;
            display: inline-block;
        }
        
        .progress-custom {
            height: 6px;
            background: #e5e7eb;
            border-radius: 10px;
            width: 80px;
            margin: 0 auto;
            overflow: hidden;
        }
        .progress-custom .progress-bar {
            height: 100%;
            background: var(--primary-green);
            border-radius: 10px;
        }
        
        .compatibility-high {
            background: #d1fae5;
            color: var(--primary-green);
            padding: 0.3rem 0.7rem;
            border-radius: 8px;
            font-size: 0.7rem;
        }
        .compatibility-medium {
            background: #fed7aa;
            color: #f97316;
            padding: 0.3rem 0.7rem;
            border-radius: 8px;
            font-size: 0.7rem;
        }
        .compatibility-low {
            background: #fee2e2;
            color: #ef4444;
            padding: 0.3rem 0.7rem;
            border-radius: 8px;
            font-size: 0.7rem;
        }
        
        .official-badge {
            background: #fbbf24;
            color: #000;
            padding: 0.2rem 0.8rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        
        .info-card {
            background: var(--light-green);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
            border-right: 4px solid var(--primary-green);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-light);
        }
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #e5e7eb;
        }
        
        .spinner {
            display: none;
            text-align: center;
            padding: 2rem;
        }
        .spinner i {
            font-size: 2rem;
            color: var(--primary-green);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body { padding: 1rem; }
            .data-card { padding: 1rem; }
            .selected-employee { flex-direction: column; align-items: stretch; }
            .selected-employee .emp-info { flex-direction: column; align-items: stretch; gap: 0.5rem; }
            .table-custom { font-size: 0.7rem; }
            .table-custom th, .table-custom td { padding: 0.5rem; }
        }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="page-header">
        <h4><i class="fas fa-users-cog ml-2" style="color: var(--primary-green);"></i> جانشین‌پروری</h4>
        <p>نام یا کد پرسنلی را جستجو کنید تا جانشین‌های بالقوه را مشاهده کنید</p>
    </div>

    <!-- جستجوی زنده -->
    <div style="position: relative;">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="نام یا کد پرسنلی را وارد کنید..." autocomplete="off">
            <i class="fas fa-times" id="clearSearch" style="cursor: pointer; display: none; color: #ef4444;"></i>
        </div>
        <div id="searchResults" class="search-results"></div>
    </div>

    <!-- اطلاعات پرسنل انتخاب شده -->
    <div id="selectedEmployeeDiv" style="display: none;">
        <div class="selected-employee" id="selectedEmployeeInfo"></div>
        <button id="searchSuccessorBtn" class="btn-green w-100 mb-3">
            <i class="fas fa-search"></i> پیدا کردن جانشین‌های بالقوه
        </button>
    </div>

    <!-- لودینگ -->
    <div class="spinner" id="loadingSpinner">
        <i class="fas fa-spinner fa-spin"></i>
        <p class="mt-2 text-muted">در حال جستجو...</p>
    </div>

    <!-- نتایج جانشین‌ها -->
    <div id="successorResults" style="display: none;"></div>

</div>

<script>
    let selectedEmployeeId = null;
    let selectedPositionId = null;
    
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    const clearSearch = document.getElementById('clearSearch');
    const selectedEmployeeDiv = document.getElementById('selectedEmployeeDiv');
    const selectedEmployeeInfo = document.getElementById('selectedEmployeeInfo');
    const searchSuccessorBtn = document.getElementById('searchSuccessorBtn');
    const successorResults = document.getElementById('successorResults');
    const loadingSpinner = document.getElementById('loadingSpinner');

    let typingTimer;
    
    // ========== جستجوی زنده ==========
    searchInput.addEventListener('input', function() {
        clearTimeout(typingTimer);
        let val = this.value.trim();
        if(val.length < 2) {
            searchResults.style.display = 'none';
            clearSearch.style.display = 'none';
            return;
        }
        clearSearch.style.display = 'block';
        typingTimer = setTimeout(() => searchEmployees(val), 500);
    });

    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        searchResults.style.display = 'none';
        clearSearch.style.display = 'none';
        selectedEmployeeDiv.style.display = 'none';
        successorResults.style.display = 'none';
        selectedEmployeeId = null;
        selectedPositionId = null;
    });

    // ========== تابع جستجو ==========
    function searchEmployees(keyword) {
        fetch(`/admin/succession/search-ajax?keyword=${encodeURIComponent(keyword)}`)
            .then(res => res.json())
            .then(data => {
                if(data.length === 0) {
                    searchResults.innerHTML = '<div class="search-result-item text-muted">نتیجه‌ای یافت نشد</div>';
                    searchResults.style.display = 'block';
                    return;
                }
                searchResults.innerHTML = data.map(emp => `
                    <div class="search-result-item" onclick="selectEmployee(${emp.id}, '${emp.full_name}', '${emp.personnel_code}', '${emp.position_title}', '${emp.factory_name}', ${emp.position_id})">
                        <strong>${emp.full_name}</strong>
                        <span class="text-muted">(${emp.personnel_code})</span>
                        <br>
                        <small class="text-muted">${emp.position_title} | ${emp.factory_name}</small>
                    </div>
                `).join('');
                searchResults.style.display = 'block';
            })
            .catch(() => {
                searchResults.innerHTML = '<div class="search-result-item text-danger">خطا در ارتباط با سرور</div>';
                searchResults.style.display = 'block';
            });
    }

    // ========== انتخاب پرسنل ==========
    function selectEmployee(id, name, code, position, factory, positionId) {
        selectedEmployeeId = id;
        selectedPositionId = positionId;
        
        selectedEmployeeInfo.innerHTML = `
            <div class="emp-info">
                <strong>${name}</strong>
                <span class="badge">کد: ${code}</span>
                <span class="badge" style="background: #8b5cf6;">${position}</span>
                <span class="badge" style="background: #059669;">${factory}</span>
            </div>
            <div>
                <span class="text-muted" style="font-size: 0.8rem;">
                    <i class="fas fa-info-circle"></i> برای پیدا کردن جانشین‌ها، دکمه زیر را بزنید
                </span>
            </div>
        `;
        selectedEmployeeDiv.style.display = 'block';
        searchResults.style.display = 'none';
        searchInput.value = name;
        successorResults.style.display = 'none';
    }

    // ========== جستجوی جانشین‌ها (نسخه جدید) ==========
    searchSuccessorBtn.addEventListener('click', function() {
        if(!selectedEmployeeId) return;
        
        loadingSpinner.style.display = 'block';
        successorResults.style.display = 'none';
        
        fetch(`/admin/succession/get-successors/${selectedEmployeeId}`)
            .then(res => res.json())
            .then(data => {
                loadingSpinner.style.display = 'none';
                
                if(data.successors.length === 0) {
                    successorResults.innerHTML = `
                        <div class="info-card">
                            <i class="fas fa-info-circle ml-2"></i>
                            <strong>هیچ جانشین بالقوه‌ای یافت نشد</strong>
                            <p class="mt-2 mb-0 text-muted" style="font-size: 0.85rem;">
                                برای این پست هیچ فردی ثبت نشده است. 
                                برای ثبت توانایی پوشش پست، به بخش 
                                <a href="{{ route('admin.employees.index') }}">مدیریت پرسنل</a> 
                                بروید.
                            </p>
                        </div>
                    `;
                    successorResults.style.display = 'block';
                    return;
                }
                
                let html = `
                    <div class="table-card">
                        <div class="card-header">
                            <h5><i class="fas fa-users ml-2" style="color: var(--primary-green);"></i> جانشین‌های بالقوه برای پست «${data.position_title}»</h5>
                            <span class="text-muted small">${data.successors.length} نفر</span>
                        </div>
                        <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>عکس</th>
                                    <th>نام</th>
                                    <th>کد</th>
                                    <th>کارخانه</th>
                                    <th>سمت</th>
                                    <th>سطح</th>
                                    <th>تطابق آموزشی</th>
                                    <th>وضعیت</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                
                data.successors.forEach((s, index) => {
                    const isOfficial = s.is_official;
                    const score = s.score || 0;
                    const trainingMatch = s.training_match || 0;

                    let statusClass = 'compatibility-low';
                    let statusText = 'نیاز به سرمایه‌گذاری';
                    if (trainingMatch >= 80) { 
                        statusClass = 'compatibility-high'; 
                        statusText = 'آماده'; 
                    } else if (trainingMatch >= 50) { 
                        statusClass = 'compatibility-medium'; 
                        statusText = 'نیاز به آموزش'; 
                    }

                    html += `
                        <tr>
                            <td><img src="${s.photo}" class="avatar-small" 
                                onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(s.name)}&background=059669&color=fff&size=40'">
                            </td>
                            <td>
                                <strong>${s.name}</strong>
                                ${isOfficial ? '<br><span class="official-badge"><i class="fas fa-crown"></i> رسمی</span>' : ''}
                            </td>
                            <td style="font-size:0.75rem;color:#6b7280">${s.code}</td>
                            <td><span class="badge-factory">${s.factory || '---'}</span></td>
                            <td style="font-size:0.8rem">${s.position || '---'}</td>
                            <td>
                                <span class="badge-level" style="background:${s.level_color || '#6b7280'}">
                                    ${s.level || 'نامشخص'}
                                </span>
                            </td>
                            <td>
                                <div class="progress-custom">
                                    <div class="progress-bar" style="width:${trainingMatch}%"></div>
                                </div>
                                <span style="font-size:0.7rem">${trainingMatch}% آموزشی</span>
                                <br>
                                <span style="font-size:0.6rem;color:#6b7280">امتیاز کل: ${score}%</span>
                            </td>
                            <td>
                                <span class="${statusClass}">${statusText}</span>
                                <br>
                                <span style="font-size:0.65rem;color:${s.priority_color};font-weight:600">
                                    ● ${s.priority}
                                </span>
                                <br>
                                <span style="font-size:0.6rem;color:#6b7280">
                                    ${s.recommendation}
                                </span>
                            </td>
                            <td>
                                ${isOfficial
                                    ? `<button class="btn-sm-danger" onclick="removeOfficial(${data.position_id})">
                                           <i class="fas fa-times"></i> حذف
                                       </button>`
                                    : `<button class="btn-sm-successor" onclick="setOfficialSuccessor(${data.position_id}, ${s.id})">
                                           <i class="fas fa-crown"></i> انتخاب
                                       </button>`
                                }
                            </td>
                        </tr>
                    `;
                });
                
                html += `
                            </tbody>
                        </table>
                        </div>
                    </div>
                `;
                
                successorResults.innerHTML = html;
                successorResults.style.display = 'block';
            })
            .catch(() => {
                loadingSpinner.style.display = 'none';
                successorResults.innerHTML = '<div class="alert alert-danger">خطا در دریافت اطلاعات</div>';
                successorResults.style.display = 'block';
            });
    });

    // ========== ثبت جانشین رسمی ==========
    function setOfficialSuccessor(positionId, successorId) {
        if(!confirm('آیا از ثبت این فرد به عنوان جانشین رسمی اطمینان دارید؟')) return;
        
        fetch('/admin/succession/set-official', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ position_id: positionId, successor_id: successorId })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                searchSuccessorBtn.click();
            } else {
                alert('خطا: ' + data.message);
            }
        })
        .catch(() => alert('خطا در ارتباط با سرور'));
    }

    // ========== حذف جانشین رسمی ==========
    function removeOfficial(positionId) {
        if(!confirm('آیا از حذف جانشین رسمی اطمینان دارید؟')) return;
        
        fetch(`/admin/succession/remove-official/${positionId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                searchSuccessorBtn.click();
            } else {
                alert('خطا: ' + data.message);
            }
        })
        .catch(() => alert('خطا در ارتباط با سرور'));
    }

    // ========== بستن نتایج با کلیک خارج ==========
    document.addEventListener('click', function(event) {
        const isClickInside = searchResults.contains(event.target) || searchInput.contains(event.target);
        if (!isClickInside) {
            searchResults.style.display = 'none';
        }
    });

    // ========== Enter برای جستجو ==========
    searchInput.addEventListener('keypress', function(e) {
        if(e.key === 'Enter') {
            e.preventDefault();
            const val = this.value.trim();
            if(val.length >= 2) {
                searchEmployees(val);
            }
        }
    });
</script>

</body>
</html>