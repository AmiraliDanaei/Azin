<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مدیریت پرسنل</title>
    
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
            transition: all 0.2s;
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

        .filter-dropdown { position: relative; display: inline-block; }
        .filter-btn {
            background: white;
            border: 1px solid #e5e7eb;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-size: 0.85rem;
            cursor: pointer;
        }
        .filter-btn:hover { border-color: var(--primary-green); background: var(--light-green); }
        .filter-btn i { margin-left: 0.5rem; color: var(--primary-green); }

        .dropdown-menu-custom {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border: 1px solid #f3f4f6;
            min-width: 220px;
            z-index: 100;
            display: none;
            margin-top: 0.5rem;
        }
        .dropdown-menu-custom.show { display: block; }
        .dropdown-menu-custom .dropdown-item { padding: 0.6rem 1rem; cursor: pointer; font-size: 0.85rem; }
        .dropdown-menu-custom .dropdown-item:hover { background: var(--light-green); }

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

        .avatar-table { width: 40px; height: 40px; border-radius: 50%; border: 2px solid var(--light-green); object-fit: cover; }
        .badge-department { padding: 0.25rem 0.7rem; border-radius: 8px; font-size: 0.7rem; color: white; display: inline-block; }
        .badge-level { padding: 0.25rem 0.7rem; border-radius: 8px; font-size: 0.7rem; color: white; display: inline-block; }
        .star-rating i { font-size: 0.8rem; margin: 0 1px; color: #fbbf24; }

        .btn-view { background: var(--light-green); color: var(--primary-green); padding: 0.3rem 0.7rem; border-radius: 8px; text-decoration: none; }
        .btn-view:hover { background: var(--primary-green); color: white; }
        .btn-edit { background: #e0e7ff; color: #4f46e5; padding: 0.3rem 0.7rem; border-radius: 8px; text-decoration: none; }
        .btn-delete { background: #fee2e2; color: #ef4444; padding: 0.3rem 0.7rem; border-radius: 8px; border: none; cursor: pointer; }

        .pagination-custom { padding: 1rem; display: flex; justify-content: center; }
        .reset-filters { background: none; border: none; color: var(--primary-green); cursor: pointer; margin-right: 1rem; }
        
        .btn-green {
            background: var(--primary-green);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
        }
        .btn-green:hover { background: var(--dark-green); }
        
        .text-muted { color: var(--text-light); font-size: 0.7rem; }
        .d-block { display: block; }
        .small { font-size: 0.7rem; }
        .mt-1 { margin-top: 0.25rem; }
        .mb-2 { margin-bottom: 0.5rem; }
    </style>
</head>
<body>
<div class="data-card">
    <a href="{{ route('admin.dashboard') }}" class="back-home">
        <i class="fas fa-arrow-right ml-1"></i> بازگشت به داشبورد
    </a>

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 2rem;">
            <div>
                <h4 style="margin: 0; font-weight: 700;"><i class="fas fa-users ml-2" style="color: var(--primary-green);"></i> مدیریت پرسنل</h4>
                <p style="margin: 0.5rem 0 0 0; font-size: 0.85rem; color: var(--text-light);">مدیریت اطلاعات، آموزش‌ها و سطوح مهارتی پرسنل</p>
            </div>
            <div>
                <a href="{{ route('admin.employees.create') }}" class="btn-green">
                    <i class="fas fa-plus ml-1"></i> پرسنل جدید
                </a>
            </div>
        </div>
    </div>

    <div class="filter-bar">
        <div style="display: flex; gap: 0.8rem; flex-wrap: wrap;">
            
            <!-- فیلتر کارخانه -->
            <div class="filter-dropdown">
                <button class="filter-btn" id="filterFactoryBtn">
                    <i class="fas fa-factory"></i> کارخانه <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu-custom" id="filterFactoryMenu">
                    <div class="dropdown-item" data-factory="">همه کارخانه‌ها</div>
                    @foreach($factories as $factory)
                        <div class="dropdown-item" data-factory="{{ $factory->id }}">{{ $factory->name }}</div>
                    @endforeach
                </div>
            </div>
            
            <!-- فیلتر بخش -->
            <div class="filter-dropdown">
                <button class="filter-btn" id="filterDepartmentBtn">
                    <i class="fas fa-building"></i> بخش <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu-custom" id="filterDepartmentMenu">
                    <div class="dropdown-item" data-dept="">همه بخش‌ها</div>
                    @foreach($departments as $dept)
                        <div class="dropdown-item" data-dept="{{ $dept->id }}">{{ $dept->name }}</div>
                    @endforeach
                </div>
            </div>
            
            <!-- فیلتر سطح -->
            <div class="filter-dropdown">
                <button class="filter-btn" id="filterLevelBtn">
                    <i class="fas fa-layer-group"></i> سطح <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu-custom" id="filterLevelMenu">
                    <div class="dropdown-item" data-level="">همه سطوح</div>
                    @foreach($levels as $level)
                        <div class="dropdown-item" data-level="{{ $level->id }}">{{ $level->title }}</div>
                    @endforeach
                </div>
            </div>
            
            <!-- فیلتر ستاره -->
            <div class="filter-dropdown">
                <button class="filter-btn" id="filterStarBtn">
                    <i class="fas fa-star"></i> ستاره <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu-custom" id="filterStarMenu">
                    <div class="dropdown-item" data-star="">همه ستاره‌ها</div>
                    @for($i=1;$i<=6;$i++)
                        <div class="dropdown-item" data-star="{{ $i }}">{{ $i }} ستاره</div>
                    @endfor
                </div>
            </div>
            
            <!-- فیلتر سمت -->
            <div class="filter-dropdown">
                <button class="filter-btn" id="filterPositionBtn">
                    <i class="fas fa-briefcase"></i> سمت <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu-custom" id="filterPositionMenu">
                    <div class="dropdown-item" data-position="">همه سمت‌ها</div>
                    @foreach($positions as $position)
                        <div class="dropdown-item" data-position="{{ $position->id }}">{{ $position->title }}</div>
                    @endforeach
                </div>
            </div>
            
            <button class="reset-filters" id="resetFiltersBtn">
                <i class="fas fa-times-circle"></i> پاک کردن فیلترها
            </button>
        </div>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="جستجوی نام یا کد پرسنلی...">
            <button id="clearSearchBtn" class="clear-search" style="display: none;">
                <i class="fas fa-times-circle"></i>
            </button>
        </div>
    </div>

    <div class="table-card">
        <div class="card-header"><h5><i class="fas fa-list ml-2" style="color: var(--primary-green);"></i> لیست پرسنل</h5></div>
        <div class="card-body p-0">
            <table class="table table-custom text-center mb-0">
                <thead>
                    <tr>
                        <th>عکس</th>
                        <th>نام و نام خانوادگی / کارخانه</th>
                        <th>کد پرسنلی</th>
                        <th>بخش</th>
                        <th>سطح</th>
                        <th>ستاره‌ها</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody id="employeesTableBody">
                    @forelse($employees as $employee)
                    <tr>
                        <td><img src="{{ $employee->photo_url }}" class="avatar-table"></td>
                        <td>
                            <strong>{{ $employee->full_name }}</strong>
                            <small class="text-muted d-block" style="font-size: 0.7rem;">
                                <i class="fas fa-factory"></i> {{ $employee->factory->name ?? '---' }}
                            </small>
                        </td>
                        <td>{{ $employee->personnel_code }}</td>
                        <td>
                            <span class="badge-department" style="background-color: {{ $employee->department->color_code ?? '#6b7280' }};">
                                {{ $employee->department->name ?? 'نامشخص' }}
                            </span>
                        </td>
                        <td>
                            @php
                                // استفاده از currentLevel به جای coverage_level
                                $levelTitle = $employee->currentLevel->title ?? 'مبتدی';
                                $levelColor = $employee->currentLevel->color_code ?? '#FFD700';
                                $coverageCount = $employee->positionCoverages->count() + 1;
                            @endphp
                            <span class="badge-level" style="background-color: {{ $levelColor }};">
                                {{ $levelTitle }}
                            </span>
                            <br>
                            <small class="text-muted" style="font-size: 0.6rem;">
                                <i class="fas fa-tasks"></i> {{ $coverageCount }} پست قابل پوشش
                            </small>
                        </td>
                        <td class="star-rating">
                            @php
                                $totalStars = $employee->total_stars ?? 1;
                            @endphp
                            @for($i = 1; $i <= 6; $i++)
                                @if($i <= $totalStars)
                                    <i class="fas fa-star" style="color: #fbbf24;"></i>
                                @else
                                    <i class="far fa-star" style="color: #e5e7eb;"></i>
                                @endif
                            @endfor
                            <span class="text-muted small d-block">({{ $totalStars }}/6)</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.employees.show', $employee) }}" class="btn-view">
                                <i class="fas fa-eye"></i> جزئیات
                            </a>
                            <a href="{{ route('admin.employees.edit', $employee) }}" class="btn-edit">
                                <i class="fas fa-edit"></i> ویرایش
                            </a>
                            <button type="button" class="btn-delete" onclick="deleteEmployee({{ $employee->id }})">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                            
                            <form id="delete-form-{{ $employee->id }}" action="{{ route('admin.employees.destroy', $employee) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-muted py-5 text-center">
                            <i class="fas fa-users-slash fa-2x mb-2 d-block"></i>
                            هیچ پرسنلی یافت نشد
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-custom">{{ $employees->appends(request()->query())->links('pagination::bootstrap-4') }}</div>
    </div>
</div>

<script>
    function deleteEmployee(id) {
        if (confirm('آیا از حذف این پرسنل اطمینان دارید؟')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }

    function setupDropdown(btnId, menuId, callback) {
        let btn = document.getElementById(btnId);
        let menu = document.getElementById(menuId);
        if(!btn || !menu) return;
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            document.querySelectorAll('.dropdown-menu-custom').forEach(m => m.classList.remove('show'));
            menu.classList.toggle('show');
        });
        menu.querySelectorAll('.dropdown-item').forEach(item => {
            item.addEventListener('click', () => { callback(item); menu.classList.remove('show'); });
        });
    }
    
    let currentFilters = { 
        factory_id: '', 
        department_id: '', 
        level_id: '', 
        total_stars: '', 
        position_id: '', 
        search: '' 
    };
    
    function updateFilters() {
        let url = new URL(window.location.href);
        Object.keys(currentFilters).forEach(k => { 
            if(currentFilters[k]) url.searchParams.set(k, currentFilters[k]); 
            else url.searchParams.delete(k); 
        });
        window.location.href = url.toString();
    }
    
    setupDropdown('filterFactoryBtn', 'filterFactoryMenu', (item) => { 
        currentFilters.factory_id = item.dataset.factory || ''; 
        updateFilters(); 
    });
    setupDropdown('filterDepartmentBtn', 'filterDepartmentMenu', (item) => { 
        currentFilters.department_id = item.dataset.dept || ''; 
        updateFilters(); 
    });
    setupDropdown('filterLevelBtn', 'filterLevelMenu', (item) => { 
        currentFilters.level_id = item.dataset.level || ''; 
        updateFilters(); 
    });
    setupDropdown('filterStarBtn', 'filterStarMenu', (item) => { 
        currentFilters.total_stars = item.dataset.star || ''; 
        updateFilters(); 
    });
    setupDropdown('filterPositionBtn', 'filterPositionMenu', (item) => { 
        currentFilters.position_id = item.dataset.position || ''; 
        updateFilters(); 
    });
    
    document.getElementById('resetFiltersBtn').addEventListener('click', () => { 
        window.location.href = window.location.pathname; 
    });
    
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
    document.addEventListener('click', () => { 
        document.querySelectorAll('.dropdown-menu-custom').forEach(m => m.classList.remove('show')); 
    });
</script>
</body>
</html>