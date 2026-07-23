<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مدیریت آموزش سمت‌ها</title>
    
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
        .back-home:hover { background: var(--light-green); color: var(--dark-green); }

        .page-header {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #f3f4f6;
        }

        .filter-bar {
            background: white;
            border-radius: 14px;
            padding: 0.8rem 1.2rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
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
        .search-box:focus-within { border-color: var(--primary-green); }
        .search-box input { border: none; outline: none; padding: 0.5rem 0; width: 220px; }
        .clear-search { color: #ef4444; background: none; border: none; cursor: pointer; }

        .table-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #f3f4f6;
        }
        .table-card .card-header { background: white; border-bottom: 1px solid #f3f4f6; padding: 1rem 1.2rem; }
        .table-card .card-header h5 { margin: 0; font-weight: 700; font-size: 1rem; }

        .table-custom { margin: 0; }
        .table-custom thead th { background: var(--bg-light); color: var(--text-light); font-weight: 600; padding: 0.8rem 1rem; font-size: 0.8rem; }
        .table-custom tbody td { padding: 0.8rem 1rem; vertical-align: middle; border-color: #f3f4f6; }
        .table-custom tbody tr:hover { background: var(--light-green); }

        .badge-count {
            background: var(--primary-green);
            color: white;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
        }

        .btn-view {
            background: var(--light-green);
            color: var(--primary-green);
            padding: 0.3rem 0.7rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-size: 0.75rem;
        }
        .btn-view:hover { background: var(--primary-green); color: white; }
        
        .btn-edit {
            background: #e0e7ff;
            color: #4f46e5;
            padding: 0.3rem 0.7rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            font-size: 0.75rem;
        }
        .btn-edit:hover { background: #4f46e5; color: white; }

        .pagination-custom { padding: 1rem; display: flex; justify-content: center; }
        .reset-filters { background: none; border: none; color: var(--primary-green); cursor: pointer; }
        
        .alert-success {
            background: #d1fae5;
            color: var(--primary-green);
            border-radius: 12px;
            padding: 0.8rem 1rem;
            margin-bottom: 1.5rem;
            border-right: 3px solid var(--primary-green);
        }
    </style>
</head>
<body>

<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    @if(session('success'))
    <div class="alert-success" id="alertMessage">
        <span><i class="fas fa-check-circle ml-1"></i> {{ session('success') }}</span>
        <span style="cursor: pointer; float: left;" onclick="document.getElementById('alertMessage').style.display='none'">&times;</span>
    </div>
    @endif

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 2rem;">
            <div>
                <h4 style="margin: 0; font-weight: 700;"><i class="fas fa-briefcase ml-2" style="color: var(--primary-green);"></i> مدیریت آموزش سمت‌ها</h4>
                <p style="margin: 0.5rem 0 0 0; font-size: 0.85rem; color: var(--text-light);">مدیریت سمت‌های سازمانی و آموزش‌های مورد نیاز هر سمت</p>
            </div>
        </div>
    </div>

    <div class="filter-bar">
        <div>
            <button class="reset-filters" id="resetFiltersBtn">
                <i class="fas fa-times-circle"></i> پاک کردن جستجو
            </button>
        </div>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="جستجوی عنوان یا کد سمت...">
            <button id="clearSearchBtn" class="clear-search" style="display: none;"><i class="fas fa-times-circle"></i></button>
        </div>
    </div>

    <div class="table-card">
        <div class="card-header">
            <h5><i class="fas fa-list ml-2" style="color: var(--primary-green);"></i> لیست سمت‌ها</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-custom text-center mb-0">
                <thead>
                    <tr>
                        <th>کد سمت</th>
                        <th>عنوان سمت</th>
                        <th>تعداد آموزش‌های مورد نیاز</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($positions as $position)
                    <tr>
                        <td><code>{{ $position->code }}</code></td>
                        <td class="text-end"><strong>{{ $position->title }}</strong></td>
                        <td>
                            @if($position->trainings_count > 0)
                                <span class="badge-count">{{ $position->trainings_count }} آموزش</span>
                            @else
                                <span class="text-muted">هیچ آموزشی</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.position-trainings.show', $position->id) }}" class="btn-view">
                                <i class="fas fa-eye ml-1"></i> مشاهده آموزش‌ها
                            </a>
                            <a href="{{ route('admin.position-trainings.edit', $position->id) }}" class="btn-edit">
                                <i class="fas fa-edit ml-1"></i> مدیریت آموزش
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-muted py-5 text-center">
                            <i class="fas fa-briefcase-slash fa-2x mb-2 d-block"></i>
                            هیچ سمتی یافت نشد
                        </td>
                    </tr>
                    @endforelse
                </tbody>
             </table>
        </div>
        <div class="pagination-custom">
            {{ $positions->appends(request()->query())->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<script>
    // جستجو
    let currentFilters = { search: '' };
    
    function updateFilters() {
        let url = new URL(window.location.href);
        if(currentFilters.search) url.searchParams.set('search', currentFilters.search);
        else url.searchParams.delete('search');
        window.location.href = url.toString();
    }
    
    let searchInput = document.getElementById('searchInput'), clearBtn = document.getElementById('clearSearchBtn'), timeout;
    let urlParams = new URLSearchParams(window.location.search);
    if(urlParams.has('search')) { 
        searchInput.value = urlParams.get('search'); 
        clearBtn.style.display = 'block'; 
    }
    searchInput.addEventListener('input', function() {
        clearTimeout(timeout);
        let val = this.value.trim();
        clearBtn.style.display = val ? 'block' : 'none';
        timeout = setTimeout(() => { currentFilters.search = val; updateFilters(); }, 500);
    });
    clearBtn.addEventListener('click', () => { 
        searchInput.value = ''; 
        clearBtn.style.display = 'none'; 
        currentFilters.search = ''; 
        updateFilters(); 
    });
    document.getElementById('resetFiltersBtn').addEventListener('click', () => { 
        window.location.href = window.location.pathname; 
    });
    
    setTimeout(() => {
        let alert = document.getElementById('alertMessage');
        if(alert) alert.style.display = 'none';
    }, 3000);
</script>
</body>
</html>