<!-- Topbar -->
<div class="navbar-glass navbar navbar-expand-lg px-0 px-lg-4">
    <div class="container-fluid px-lg-0">
        <div class="d-flex align-items-center gap-4">
            <!-- Sidebar Toggle -->
            <div class="d-block d-lg-none">
                <a class="text-inherit" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button">
                    <i class="ti ti-menu-2 fs-4"></i>
                </a>
            </div>
            <div class="d-none d-lg-block">
                <a class="sidebar-toggle d-flex texttooltip p-3" href="javascript:void(0)">
                    <span class="collapse-mini">
                        <i class="ti ti-arrow-bar-left fs-5 text-secondary"></i>
                    </span>
                    <span class="collapse-expanded">
                        <i class="ti ti-arrow-bar-right fs-5 text-secondary"></i>
                        <span class="d-none">Collapse</span>
                    </span>
                </a>
            </div>
        </div>
        
        <!-- Navbar Nav -->
        <ul class="list-unstyled d-flex align-items-center mb-0 gap-2">
            <!-- Search -->
            <li>
                <button type="button" class="btn btn-white" data-bs-toggle="modal" data-bs-target="#searchModal">
                    <i class="ti ti-search fs-5"></i>
                    <small class="ms-1">جستجو...</small>
                </button>
            </li>
            
            <!-- Dark/Light Mode -->
            <li>
                <div class="dropdown">
                    <button class="btn btn-ghost btn-icon rounded-circle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                        <i class="ti ti-sun fs-5"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><button type="button" class="dropdown-item" data-bs-theme-value="light"><i class="ti ti-sun"></i> روشن</button></li>
                        <li><button type="button" class="dropdown-item" data-bs-theme-value="dark"><i class="ti ti-moon-stars"></i> تیره</button></li>
                        <li><button type="button" class="dropdown-item" data-bs-theme-value="auto"><i class="ti ti-circle-half-2"></i> خودکار</button></li>
                    </ul>
                </div>
            </li>
            
            <!-- Notifications -->
            <li>
                <a class="position-relative btn-icon btn-ghost btn rounded-circle" data-bs-toggle="offcanvas" href="#offcanvasNotification" role="button">
                    <i class="ti ti-bell fs-5"></i>
                </a>
            </li>
            
            <!-- User Dropdown -->
            <li class="ms-3 dropdown">
                <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar avatar-sm rounded-circle bg-primary text-white d-flex align-items-center justify-content-center">
                        <span>AD</span>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-md p-0">
                    <div class="p-3 d-flex flex-column gap-2">
                        <a href="#" class="dropdown-item">پروفایل</a>
                        <hr class="my-1">
                        <a href="#" class="dropdown-item text-danger">خروج</a>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>

<!-- Offcanvas Sidebar (Mobile) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">HRDC System</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="navbar-nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">داشبورد</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.employees.index') }}">لیست پرسنل</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.employees.create') }}">ثبت پرسنل جدید</a>
            </li>
        </ul>
    </div>
</div>

<!-- Search Modal -->
<div class="modal fade" id="searchModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <input type="search" class="form-control border-0" placeholder="جستجو...">
                <button type="button" class="btn btn-white btn-sm" data-bs-dismiss="modal">Esc</button>
            </div>
        </div>
    </div>
</div>

<!-- Notifications Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNotification">
    <div class="offcanvas-header">
        <h5>اعلان‌ها</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <p class="text-muted text-center">هیچ اعلانی وجود ندارد</p>
    </div>
</div>