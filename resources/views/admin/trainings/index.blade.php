<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مدیریت آموزش‌ها</title>
    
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
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .btn-back-home {
            display: inline-block;
            background: white;
            color: var(--primary-green);
            border: 1px solid var(--primary-green);
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            text-decoration: none;
            margin-bottom: 1rem;
            transition: all 0.2s;
        }
        .btn-back-home:hover {
            background: var(--light-green);
            color: var(--dark-green);
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--light-green);
            padding-bottom: 1rem;
            flex-wrap: wrap;
        }

        .header-section h2 {
            color: var(--dark-green);
            font-weight: 700;
            margin-bottom: 0;
        }

        .header-section p {
            color: var(--text-light);
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        .btn-green {
            background: var(--primary-green);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }

        .btn-green:hover {
            background: var(--dark-green);
            color: white;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
            background: var(--bg-light);
            padding: 1rem 1.5rem;
            border-radius: 16px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
        }

        .detail-label {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.8rem;
        }

        .detail-value {
            color: var(--primary-green);
            font-weight: 700;
            font-size: 0.9rem;
        }

        .filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 40px;
            padding: 0.3rem 0.8rem;
        }

        .search-box input {
            border: none;
            outline: none;
            padding: 0.5rem;
            width: 220px;
        }

        .filter-dropdown {
            position: relative;
        }

        .filter-btn {
            background: white;
            border: 1px solid #e5e7eb;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            cursor: pointer;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 16px;
            border: 1px solid #f3f4f6;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .data-table th {
            background: var(--dark-green);
            color: white;
            padding: 1rem;
            font-weight: 600;
            font-size: 0.8rem;
            text-align: center;
        }

        .data-table td {
            padding: 0.8rem 1rem;
            text-align: center;
            border-bottom: 1px solid #f3f4f6;
        }

        .data-table tr:hover {
            background: var(--light-green);
        }

        .badge-active {
            background: #d1fae5;
            color: var(--primary-green);
            padding: 0.3rem 0.7rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #ef4444;
            padding: 0.3rem 0.7rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-assign {
            background: var(--light-green);
            color: var(--primary-green);
            padding: 0.2rem 0.5rem;
            border-radius: 6px;
            font-size: 0.7rem;
            margin: 0 2px;
            display: inline-block;
        }

        .btn-action {
            padding: 0.3rem 0.6rem;
            border-radius: 8px;
            font-size: 0.75rem;
            margin: 0 2px;
            text-decoration: none;
        }

        .btn-edit {
            background: #e0e7ff;
            color: #4f46e5;
        }

        .btn-delete {
            background: #fee2e2;
            color: #ef4444;
            border: none;
            cursor: pointer;
        }
        
        .text-muted { color: var(--text-light); font-size: 0.7rem; }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="btn-back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="header-section">
        <div>
            <h2><i class="fas fa-graduation-cap ml-2" style="color: var(--primary-green);"></i> مدیریت آموزش‌ها</h2>
            <p>تعریف و مدیریت دوره‌های آموزشی</p>
        </div>
        <a href="{{ route('admin.trainings.create') }}" class="btn-green"><i class="fas fa-plus ml-1"></i> آموزش جدید</a>
    </div>

    <div class="details-grid">
        <div class="detail-item">
            <span class="detail-label">کل آموزش‌ها :</span>
            <span class="detail-value">{{ $trainings->total() }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">فعال :</span>
            <span class="detail-value">{{ \App\Models\Training::where('is_active', true)->count() }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">غیرفعال :</span>
            <span class="detail-value">{{ \App\Models\Training::where('is_active', false)->count() }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">میانگین مدت :</span>
            <span class="detail-value">{{ round(\App\Models\Training::avg('duration_hours'), 1) }} ساعت</span>
        </div>
    </div>

    <div class="filter-bar">
        <div style="display: flex; gap: 0.5rem;">
            <div class="filter-dropdown">
                <button class="filter-btn" onclick="toggleStatusMenu()">
                    <i class="fas fa-filter"></i> وضعیت
                </button>
                <div id="statusMenu" style="display: none; position: absolute; background: white; border: 1px solid #e5e7eb; border-radius: 10px; padding: 0.5rem; min-width: 120px;">
                    <div onclick="setStatusFilter('')">همه</div>
                    <div onclick="setStatusFilter('active')">فعال</div>
                    <div onclick="setStatusFilter('inactive')">غیرفعال</div>
                </div>
            </div>
            <button onclick="resetFilters()" class="filter-btn"><i class="fas fa-times"></i> پاک کردن</button>
        </div>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="جستجوی عنوان یا کد...">
        </div>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>کد</th><th>عنوان آموزش</th><th>مدت</th><th>نمره قبولی</th>
                    <th>اختصاص به</th><th>وضعیت</th><th>عملیات</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @include('admin.trainings.partials.table_rows', ['trainings' => $trainings])
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $trainings->links('pagination::bootstrap-4') }}
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function toggleStatusMenu() {
        let menu = document.getElementById('statusMenu');
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    }
    function setStatusFilter(status) {
        window.location.href = '?status=' + status;
    }
    function resetFilters() {
        window.location.href = window.location.pathname;
    }
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let val = this.value;
        if(val.length > 2 || val.length === 0) {
            window.location.href = '?search=' + val;
        }
    });
    
    function confirmDelete(formId) {
        Swal.fire({
            title: 'آیا مطمئن هستید؟',
            text: "این آموزش پس از حذف قابل بازیابی نیست!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'بله، حذف کن',
            cancelButtonText: 'انصراف'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }
</script>
</body>
</html>