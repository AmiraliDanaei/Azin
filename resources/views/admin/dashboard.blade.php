@extends('layouts.app')

@section('title', 'داشبورد')

{{-- هدر پیش‌فرض layout را پنهان کن --}}
@section('hide_default_header', true)

@section('content')

{{-- ══════════════════════════════════════
     SIDEBAR
══════════════════════════════════════ --}}
<div class="hd-sidebar" id="hdSidebar">
    <div class="hd-sb-logo">
        <div class="hd-sb-brand"><span>.</span>HRDC SYSTEM</div>
        <div class="hd-sb-sub">آذین طب سلامت رازی</div>
    </div>

    <div class="hd-sb-toggle" id="hdToggleBtn">
        <span class="hd-toggle-text">بستن منو</span>
        <i class="fas fa-chevron-left"></i>
    </div>

    <div class="hd-sb-section">منوی اصلی</div>
    <a href="{{ route('admin.dashboard') }}" class="hd-sb-item hd-sb-active">
        <i class="fas fa-tachometer-alt"></i><span>داشبورد</span>
    </a>
    <a href="{{ route('admin.employees.index') }}" class="hd-sb-item">
        <i class="fas fa-users"></i><span>پرسنل</span>
        <span class="hd-sb-badge">{{ $totalEmployees ?? 0 }}</span>
    </a>
    <a href="{{ route('admin.trainings.index') }}" class="hd-sb-item">
        <i class="fas fa-graduation-cap"></i><span>آموزش‌ها</span>
    </a>
    <a href="{{ route('admin.classes.index') }}" class="hd-sb-item">
        <i class="fas fa-chalkboard"></i><span>کلاس‌ها</span>
    </a>
    <a href="{{ route('admin.instructors.index') }}" class="hd-sb-item">
        <i class="fas fa-chalkboard-teacher"></i><span>اساتید</span>
    </a>

    <div class="hd-sb-section">مدیریت</div>
    <a href="{{ route('admin.factories.index') }}" class="hd-sb-item">
        <i class="fas fa-industry"></i><span>کارخانه‌ها</span>
    </a>
    <a href="{{ route('admin.succession.index') }}" class="hd-sb-item">
        <i class="fas fa-chart-line"></i><span>جانشین‌پروری</span>
    </a>
    <a href="{{ route('admin.import.form') }}" class="hd-sb-item">
        <i class="fas fa-file-import"></i><span>وارد کردن اکسل</span>
    </a>
    <a href="{{ route('admin.backups.index') }}" class="hd-sb-item">
        <i class="fas fa-database"></i><span>مدیریت بکاپ</span>
    </a>

    <div class="hd-sb-section">سیستم</div>
    @if(auth()->user()->isSuperAdmin())
    <a href="{{ route('admin.users.index') }}" class="hd-sb-item">
        <i class="fas fa-users-cog"></i><span>کاربران</span>
    </a>
    @endif

    <div class="hd-sb-footer">
        <div class="hd-sb-user">
            <div class="hd-sb-avatar">
                @if(auth()->user()->nickname)
                    {{ mb_substr(auth()->user()->nickname, 0, 2) }}
                @else
                    {{ mb_substr(auth()->user()->username, 0, 2) }}
                @endif
            </div>
            <div class="hd-sb-uinfo">
                <div class="hd-sb-uname">
                    @if(auth()->user()->nickname){{ auth()->user()->nickname }}
                    @else{{ auth()->user()->username }}@endif
                </div>
                <div class="hd-sb-urole">
                    @if(auth()->user()->isSuperAdmin()) Super Admin
                    @elseif(auth()->user()->isAdmin()) مدیر
                    @else کاربر عادی @endif
                </div>
            </div>
            <i class="fas fa-sign-out-alt hd-sb-logout"
               onclick="event.preventDefault();document.getElementById('hd-logout-form').submit();"></i>
        </div>
    </div>
    <form id="hd-logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
</div>

{{-- دکمه موبایل --}}
<button class="hd-mobile-btn" id="hdMobileBtn"><i class="fas fa-bars"></i></button>

{{-- ══════════════════════════════════════
     MAIN
══════════════════════════════════════ --}}
<div class="hd-main" id="hdMain">
<div class="hd-page">

    {{-- ── Welcome ── --}}
    <div class="hd-welcome">
        <div>
            <h2>
                @if(auth()->user()?->nickname)
                    {{ auth()->user()->nickname }}
                @elseif(auth()->user())
                    {{ auth()->user()->username }}
                @else
                    کاربر
                @endif
                ، خوش آمدید 👋
            </h2>
            <p>امروز {{ \Morilog\Jalali\Jalalian::now()->format('Y/m/d') }}</p>
        </div>
        <div class="hd-pills">
            <div class="hd-pill">
                <div class="n">{{ number_format($totalEmployees ?? 0) }}</div>
                <div class="l">پرسنل</div>
            </div>
            <div class="hd-pill">
                <div class="n">{{ number_format($overallProgress ?? 0, 0) }}%</div>
                <div class="l">پیشرفت</div>
            </div>
            <div class="hd-pill">
                <div class="n">{{ $activeClasses?->count() ?? 0 }}</div>
                <div class="l">کلاس فعال</div>
            </div>
            <div class="hd-pill">
                <div class="n">{{ number_format($avgStars ?? 0, 1) }}★</div>
                <div class="l">میانگین</div>
            </div>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="hd-stats">
        <div class="hd-sc" style="--ac:#059669">
            <div class="hd-sc-tr up">+12%</div>
            <div class="hd-sc-ic"><i class="fas fa-users"></i></div>
            <div class="hd-sc-n">{{ number_format($totalEmployees ?? 0) }}</div>
            <div class="hd-sc-l">کل پرسنل</div>
        </div>
        <div class="hd-sc" style="--ac:#10b981">
            <div class="hd-sc-tr up">+{{ $newEmployees ?? 0 }}</div>
            <div class="hd-sc-ic"><i class="fas fa-user-plus"></i></div>
            <div class="hd-sc-n">{{ number_format($newEmployees ?? 0) }}</div>
            <div class="hd-sc-l">پرسنل جدید ماه جاری</div>
        </div>
        <div class="hd-sc" style="--ac:#3b82f6">
            <div class="hd-sc-ic" style="background:#eff6ff"><i class="fas fa-chalkboard-teacher" style="color:#3b82f6"></i></div>
            <div class="hd-sc-n">{{ number_format($totalInstructors ?? 0) }}</div>
            <div class="hd-sc-l">اساتید</div>
        </div>
        <div class="hd-sc" style="--ac:#8b5cf6">
            <div class="hd-sc-ic" style="background:#f5f3ff"><i class="fas fa-graduation-cap" style="color:#8b5cf6"></i></div>
            <div class="hd-sc-n">{{ number_format($totalTrainings ?? 0) }}</div>
            <div class="hd-sc-l">دوره‌های آموزشی</div>
        </div>
        <div class="hd-sc" style="--ac:#f59e0b">
            <div class="hd-sc-ic" style="background:#fffbeb"><i class="fas fa-star" style="color:#f59e0b"></i></div>
            <div class="hd-sc-n">{{ number_format($avgStars ?? 0, 1) }} <span>/6</span></div>
            <div class="hd-sc-l">میانگین ستاره</div>
        </div>
        <div class="hd-sc" style="--ac:#059669">
            <div class="hd-sc-tr up">+2%</div>
            <div class="hd-sc-ic"><i class="fas fa-chart-line"></i></div>
            <div class="hd-sc-n">{{ number_format($overallProgress ?? 0, 1) }} <span>%</span></div>
            <div class="hd-sc-l">پیشرفت آموزش</div>
        </div>
        <div class="hd-sc" style="--ac:#ef4444">
            <div class="hd-sc-ic" style="background:#fef2f2"><i class="fas fa-trophy" style="color:#ef4444"></i></div>
            <div class="hd-sc-n">{{ number_format($avgInstructorRating ?? 0, 1) }} <span>/20</span></div>
            <div class="hd-sc-l">نمره اساتید</div>
        </div>
        <div class="hd-sc" style="--ac:#0891b2">
            <div class="hd-sc-ic" style="background:#ecfeff"><i class="fas fa-building" style="color:#0891b2"></i></div>
            <div class="hd-sc-n">{{ number_format($totalDepartments ?? 0) }}</div>
            <div class="hd-sc-l">بخش‌ها</div>
        </div>
    </div>

    {{-- ── Row 1: Charts (3 کارت با grid) ── --}}
    <div class="hd-g3">

        {{-- کارت سطوح مهارتی (بزرگتر - 2 برابر) --}}
        <div class="hd-card hd-card-donut">
            <div class="hd-ch">
                <h3><i class="fas fa-layer-group"></i> سطوح مهارتی</h3>
            </div>
            <div class="hd-donut-wrap">
                <div class="hd-donut-chart">
                    <canvas id="donutLevels" width="120" height="120"></canvas>
                </div>
                <div class="hd-donut-legends">
                    @forelse($levelDistribution ?? [] as $level)
                    <div class="hd-leg-row">
                        <span class="hd-leg-dot" style="background:{{ $level->color_code ?? '#6b7280' }};"></span>
                        <span class="hd-leg-name">{{ $level->title }}</span>
                        <span class="hd-leg-val">{{ $level->employees_count ?? 0 }}</span>
                    </div>
                    @empty
                    <div class="hd-empty">داده‌ای وجود ندارد</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- کارت پرجمعیت‌ترین سمت‌ها --}}
        <div class="hd-card hd-card-small">
            <div class="hd-ch">
                <h3><i class="fas fa-briefcase"></i> پرجمعیت‌ترین سمت‌ها</h3>
            </div>
            <div class="hd-mini-chart">
                @forelse($positionDistribution ?? [] as $position)
                @php $pct = $totalEmployees > 0 ? round(($position->employees_count / $totalEmployees) * 100, 1) : 0; @endphp
                <div class="hd-bar-row">
                    <span class="hd-bar-label">{{ Str::limit($position->title, 10) }}</span>
                    <div class="hd-bar-track">
                        <div class="hd-bar-fill" style="width:{{ $pct }}%;background:#059669"></div>
                    </div>
                    <span class="hd-bar-val">{{ $position->employees_count }}</span>
                </div>
                @empty
                <div class="hd-empty">داده‌ای وجود ندارد</div>
                @endforelse
            </div>
        </div>

        {{-- کارت توزیع ستاره‌ها --}}
        <div class="hd-card hd-card-small">
            <div class="hd-ch">
                <h3><i class="fas fa-star"></i> توزیع ستاره‌ها</h3>
            </div>
            <div class="hd-mini-chart">
                @php $starColors = ['#ffd700','#ff8c00','#32cd32','#2196f3','#8b4513','#333333']; @endphp
                @forelse($starDistribution ?? [] as $star => $count)
                @php $pct = $totalEmployees > 0 ? round(($count / $totalEmployees) * 100, 1) : 0; @endphp
                <div class="hd-bar-row">
                    <span class="hd-bar-label">{{ $star }} ستاره</span>
                    <div class="hd-bar-track">
                        <div class="hd-bar-fill" style="width:{{ $pct }}%;background:{{ $starColors[($star-1) % 6] }}"></div>
                    </div>
                    <span class="hd-bar-val">{{ number_format($count) }}</span>
                </div>
                @empty
                <div class="hd-empty">داده‌ای وجود ندارد</div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ── Row 2: Line Chart + KPI ── --}}
    <div class="hd-g31">

        <div class="hd-card">
            <div class="hd-ch">
                <h3><i class="fas fa-chart-line"></i> روند ثبت‌نام ماهانه در کلاس‌ها</h3>
                <span style="font-size:12px;color:#6b7280">6 ماه اخیر</span>
            </div>
            <div style="padding:16px 20px 14px">
                <canvas id="lineEnrollment" height="90"></canvas>
            </div>
        </div>

        <div class="hd-card">
            <div class="hd-ch"><h3><i class="fas fa-tachometer-alt"></i> شاخص‌های کلیدی</h3></div>
            <div class="hd-kpi-row">
                <div class="hd-kpi">
                    <div class="hd-kpi-n" style="color:#059669">{{ number_format($overallProgress ?? 0, 0) }}%</div>
                    <div class="hd-kpi-l">پیشرفت کل</div>
                    <div class="hd-kpi-t" style="color:#059669">↑ بهتر</div>
                </div>
                <div class="hd-kpi">
                    <div class="hd-kpi-n" style="color:#f59e0b">{{ number_format($avgStars ?? 0, 1) }}</div>
                    <div class="hd-kpi-l">میانگین ستاره</div>
                    <div class="hd-kpi-t" style="color:#6b7280">از ۶</div>
                </div>
                <div class="hd-kpi">
                    <div class="hd-kpi-n" style="color:#3b82f6">{{ number_format($passRate ?? 87, 0) }}%</div>
                    <div class="hd-kpi-l">نرخ قبولی</div>
                    <div class="hd-kpi-t" style="color:#059669">↑ +3%</div>
                </div>
            </div>
            <div class="hd-kpi-row" style="padding-top:0">
                <div class="hd-kpi">
                    <div class="hd-kpi-n" style="color:#8b5cf6">{{ number_format($totalTrainings ?? 0) }}</div>
                    <div class="hd-kpi-l">دوره فعال</div>
                    <div class="hd-kpi-t" style="color:#059669">↑ +5</div>
                </div>
                <div class="hd-kpi">
                    <div class="hd-kpi-n" style="color:#ef4444">{{ $activeClasses?->count() ?? 0 }}</div>
                    <div class="hd-kpi-l">کلاس جاری</div>
                    <div class="hd-kpi-t" style="color:#6b7280">—</div>
                </div>
                <div class="hd-kpi">
                    <div class="hd-kpi-n" style="color:#0891b2">{{ number_format($avgInstructorRating ?? 0, 1) }}</div>
                    <div class="hd-kpi-l">نمره اساتید</div>
                    <div class="hd-kpi-t" style="color:#059669">↑ بهتر</div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── Row 3: Tables ── --}}
    <div class="hd-g2">

        <div class="hd-card">
            <div class="hd-ch">
                <h3><i class="fas fa-user-plus"></i> آخرین پرسنل اضافه شده</h3>
                <a href="{{ route('admin.employees.index') }}">مشاهده همه</a>
            </div>
            <table class="hd-tbl">
                <thead>
                    <tr><th>پرسنل</th><th>بخش</th><th>کارخانه</th><th>ستاره</th></tr>
                </thead>
                <tbody>
                    @forelse($latestEmployees ?? [] as $emp)
                    <tr>
                        <td>
                            <div class="hd-emp-row">
                                <img src="{{ $emp->photo_url }}" class="hd-avatar" alt="">
                                <div>
                                    <div class="hd-emp-name">{{ $emp->full_name }}</div>
                                    <div class="hd-emp-sub">{{ $emp->personnel_code }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="hd-dpt" style="background:{{ $emp->department->color_code ?? '#6b7280' }}">
                                {{ $emp->department->name ?? '-' }}
                            </span>
                        </td>
                        <td><span style="font-size:12px;color:#6b7280">{{ $emp->factory->name ?? '-' }}</span></td>
                        <td>
                            <div class="hd-stars">
                                @for($i=1;$i<=6;$i++)
                                    <i class="fas fa-star" style="color:{{ $i <= $emp->total_stars ? '#fbbf24' : '#e5e7eb' }}"></i>
                                @endfor
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="hd-empty">داده‌ای وجود ندارد</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="hd-card">
            <div class="hd-ch">
                <h3><i class="fas fa-trophy"></i> اساتید برتر</h3>
                <a href="{{ route('admin.instructors.index') }}">مشاهده همه</a>
            </div>
            <table class="hd-tbl">
                <thead>
                    <tr><th>رتبه</th><th>نام استاد</th><th>بخش</th><th>نمره</th><th>دوره‌ها</th></tr>
                </thead>
                <tbody>
                    @forelse($topInstructors ?? [] as $index => $instructor)
                    <tr>
                        <td>
                            <div class="hd-rk" style="background:{{ $index===0?'#059669':($index===1?'#9ca3af':($index===2?'#d97706':'#e5e7eb')) }};color:{{ $index>=3?'#374151':'#fff' }}">
                                {{ $index + 1 }}
                            </div>
                        </td>
                        <td><div class="hd-emp-name">{{ $instructor->full_name }}</div></td>
                        <td>
                            @foreach($instructor->departments->take(1) as $dept)
                                <span class="hd-dpt" style="background:{{ $dept->color_code }}">{{ $dept->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            <span style="font-weight:600;color:#059669;font-size:13px">{{ number_format($instructor->avg_rating,1) }}</span>
                            <span style="font-size:11px;color:#6b7280">/20</span>
                        </td>
                        <td><span style="font-size:12px;color:#6b7280">{{ $instructor->trainings_count ?? 0 }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="hd-empty">داده‌ای وجود ندارد</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- ── Row 4: Active Classes ── --}}
    <div class="hd-card" style="margin-bottom:24px">
        <div class="hd-ch">
            <h3><i class="fas fa-chalkboard"></i> کلاس‌های در حال برگزاری</h3>
            <a href="{{ route('admin.classes.index') }}">مشاهده همه</a>
        </div>
        <table class="hd-tbl">
            <thead>
                <tr><th>عنوان کلاس</th><th>کد</th><th>تاریخ شروع</th><th>تاریخ پایان</th><th>ثبت‌نام</th><th>وضعیت</th></tr>
            </thead>
            <tbody>
                @forelse($activeClasses ?? [] as $class)
                <tr>
                    <td style="font-weight:500;font-size:13px">{{ $class->title }}</td>
                    <td style="color:#6b7280;font-size:12px">{{ $class->code }}</td>
                    <td style="color:#6b7280;font-size:12px">{{ $class->getStartDateJalaliAttribute() }}</td>
                    <td style="color:#6b7280;font-size:12px">{{ $class->getEndDateJalaliAttribute() }}</td>
                    <td>{{ $class->enrollments_count }}</td>
                    <td><span class="hd-badge-green">در حال برگزاری</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="hd-empty">هیچ کلاس فعالی وجود ندارد</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>{{-- end hd-page --}}

{{-- ── فوتر ── --}}
{{-- ── فوتر ── --}}
<footer style="
    background: #065f46;
    color: rgba(255,255,255,0.7);
    padding: 18px 20px 14px;
    margin-top: 20px;
    border-radius: 12px 12px 0 0;
    border-top: 3px solid #fbbf24;
    direction: rtl;
    font-size: 12px;
">
    <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">

        {{-- کپی‌رایت --}}
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <span>
                <i class="fas fa-copyright" style="color: #fbbf24;"></i>
                {{ now()->year }}
                <strong style="color: #fbbf24;">سامانه مدیریت آموزش</strong>
            </span>
            <span style="color: rgba(255,255,255,0.2);">|</span>
            <span style="color: rgba(255,255,255,0.5); font-size: 11px;">تمامی حقوق محفوظ است</span>
        </div>

        {{-- توسعه‌دهنده --}}
        <div style="display: flex; align-items: center; gap: 6px;">
            <span style="color: rgba(255,255,255,0.4); font-size: 11px;">طراحی و توسعه:</span>
            <strong style="color: #fbbf24; font-size: 12px;">امیرعلی دانائی</strong>
        </div>

    </div>

    {{-- خط پایانی --}}
    <div style="
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid rgba(255,255,255,0.06);
        text-align: center;
        font-size: 10px;
        color: rgba(255,255,255,0.25);
    ">
        استفاده از ایده و کدهای این سامانه بدون اجازه کتبی مجاز نمی‌باشد
    </div>
</footer>


</div>{{-- end hd-main --}}

{{-- ══════════════════════════════════════
     STYLES
══════════════════════════════════════ --}}
<style>
:root{
    --g1:#059669;--g2:#065f46;--g3:#d1fae5;--g4:#ecfdf5;
    --tx:#111827;--ts:#6b7280;--bg:#f3f4f6;--wh:#fff;--bd:#e5e7eb;
    --ra:12px;--ra2:8px;
    --sb-w:260px;--sb-wc:70px;
}

/* ── Sidebar ── */
.hd-sidebar{
    position:fixed;right:0;top:0;width:var(--sb-w);height:100vh;
    background:var(--g2);z-index:1000;overflow-y:auto;
    transition:width .3s ease;display:flex;flex-direction:column;
}
.hd-sidebar.hd-collapsed{ width:var(--sb-wc) }

/* logo */
.hd-sb-logo{ padding:20px 16px;border-bottom:1px solid rgba(255,255,255,.1) }
.hd-sb-brand{ font-size:17px;font-weight:700;color:#fff }
.hd-sb-brand span{ color:#6ee7b7 }
.hd-sb-sub{ font-size:10px;color:rgba(255,255,255,.5);margin-top:3px }

/* toggle button */
.hd-sb-toggle{
    display:flex;align-items:center;justify-content:space-between;
    background:rgba(255,255,255,.1);margin:10px 8px;
    padding:8px 12px;border-radius:var(--ra2);
    cursor:pointer;color:rgba(255,255,255,.7);font-size:12px;
}
.hd-sb-toggle:hover{ background:rgba(255,255,255,.2) }

/* section label */
.hd-sb-section{
    padding:10px 12px 4px;
    font-size:10px;color:rgba(255,255,255,.35);
}

/* nav item */
.hd-sb-item{
    display:flex;align-items:center;gap:10px;
    padding:9px 14px;border-radius:var(--ra2);
    margin:2px 8px;color:rgba(255,255,255,.65);
    font-size:13px;text-decoration:none;
    transition:background .2s,color .2s;
}
.hd-sb-item:hover{ background:rgba(255,255,255,.12);color:#fff }
.hd-sb-item.hd-sb-active{ background:rgba(255,255,255,.18);color:#fff }
.hd-sb-item i{ font-size:16px;width:20px;flex-shrink:0 }
.hd-sb-badge{
    margin-right:auto;background:rgba(255,255,255,.15);
    font-size:10px;padding:1px 7px;border-radius:20px;color:#fff;
}

/* footer / user */
.hd-sb-footer{ margin-top:auto;padding:12px;border-top:1px solid rgba(255,255,255,.1) }
.hd-sb-user{ display:flex;align-items:center;gap:9px }
.hd-sb-avatar{
    width:34px;height:34px;border-radius:50%;
    background:var(--g1);display:flex;align-items:center;
    justify-content:center;color:#fff;font-size:13px;font-weight:600;flex-shrink:0;
}
.hd-sb-uname{ font-size:12px;color:#fff;font-weight:500 }
.hd-sb-urole{ font-size:10px;color:rgba(255,255,255,.4) }
.hd-sb-logout{
    margin-right:auto;color:rgba(255,255,255,.4);
    font-size:15px;cursor:pointer;
}
.hd-sb-logout:hover{ color:#fff }

/* collapsed state — hide text */
.hd-sidebar.hd-collapsed .hd-sb-brand,
.hd-sidebar.hd-collapsed .hd-sb-sub,
.hd-sidebar.hd-collapsed .hd-sb-section,
.hd-sidebar.hd-collapsed .hd-sb-item span,
.hd-sidebar.hd-collapsed .hd-sb-badge,
.hd-sidebar.hd-collapsed .hd-sb-uinfo,
.hd-sidebar.hd-collapsed .hd-toggle-text{
    display:none;
}
.hd-sidebar.hd-collapsed .hd-sb-item{ justify-content:center;padding:10px }
.hd-sidebar.hd-collapsed .hd-sb-item i{ margin:0 }
.hd-sidebar.hd-collapsed .hd-sb-toggle{ justify-content:center }

/* ── Main ── */
.hd-main{
    margin-right:var(--sb-w);
    transition:margin-right .3s ease;
    padding:20px;min-height:100vh;
    display:flex;flex-direction:column;
}
.hd-main.hd-expanded{ margin-right:var(--sb-wc) }

/* mobile button */
.hd-mobile-btn{
    display:none;position:fixed;bottom:20px;right:20px;z-index:1050;
    background:var(--g1);color:#fff;width:50px;height:50px;
    border-radius:50%;border:none;box-shadow:0 4px 12px rgba(0,0,0,.2);cursor:pointer;
}

/* ── Page ── */
.hd-page{ padding:4px 0 20px }

/* welcome */
.hd-welcome{
    background:var(--g2);border-radius:var(--ra);
    padding:22px 26px;margin-bottom:20px;
    display:flex;align-items:center;justify-content:space-between;
    position:relative;overflow:hidden;
}
.hd-welcome::before{
    content:'';position:absolute;left:-30px;top:-30px;
    width:130px;height:130px;border-radius:50%;background:rgba(255,255,255,.04);
}
.hd-welcome h2{ font-size:17px;font-weight:700;color:#fff;margin-bottom:5px }
.hd-welcome p{ font-size:12px;color:rgba(255,255,255,.55);margin:0 }
.hd-pills{ display:flex;gap:10px;position:relative;z-index:1 }
.hd-pill{
    background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.18);
    border-radius:var(--ra2);padding:10px 18px;text-align:center;min-width:78px;
}
.hd-pill .n{ font-size:20px;font-weight:600;color:#6ee7b7;line-height:1 }
.hd-pill .l{ font-size:10px;color:rgba(255,255,255,.5);margin-top:3px }

/* stat cards */
.hd-stats{
    display:grid;grid-template-columns:repeat(4,minmax(0,1fr));
    gap:12px;margin-bottom:20px;
}
.hd-sc{
    background:var(--wh);border:1px solid var(--bd);border-radius:var(--ra);
    padding:18px 18px 14px;position:relative;overflow:hidden;
    transition:transform .2s,box-shadow .2s;cursor:default;
}
.hd-sc::after{
    content:'';position:absolute;top:0;right:0;width:4px;height:100%;
    background:var(--ac,var(--g1));
}
.hd-sc:hover{ transform:translateY(-3px);box-shadow:0 6px 20px rgba(0,0,0,.08) }
.hd-sc-ic{
    width:40px;height:40px;border-radius:var(--ra2);background:var(--g4);
    display:flex;align-items:center;justify-content:center;margin-bottom:10px;
}
.hd-sc-ic i{ font-size:20px;color:var(--g1) }
.hd-sc-n{ font-size:24px;font-weight:700;color:var(--tx);line-height:1 }
.hd-sc-n span{ font-size:12px;font-weight:400;color:var(--ts) }
.hd-sc-l{ font-size:12px;color:var(--ts);margin-top:4px }
.hd-sc-tr{ position:absolute;top:12px;left:12px;font-size:10px;padding:3px 7px;border-radius:20px }
.up{ background:#dcfce7;color:#15803d }
.dn{ background:#fee2e2;color:#dc2626 }

/* ── GRID 3 کارته ── */
.hd-g3{ 
    display:grid; 
    grid-template-columns: 2fr 1fr 1fr; 
    gap:14px; 
    margin-bottom:16px; 
    min-height:280px;
}

/* ── کارت بزرگ (دونات) ── */
.hd-card-donut {
    grid-column: 1 / 2;
    min-height: 280px;
}

/* ── کارت‌های کوچک ── */
.hd-card-small {
    grid-column: span 1;
    min-height: 280px;
}

/* ── هدر کارت ── */
.hd-card{ 
    background:var(--wh);
    border:1px solid var(--bd);
    border-radius:var(--ra);
    overflow:hidden;
    display:flex;
    flex-direction:column;
}
.hd-ch{
    padding:14px 18px;
    border-bottom:1px solid var(--bd);
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-shrink:0;
}
.hd-ch h3{
    font-size:13.5px;
    font-weight:700;
    color:var(--tx);
    display:flex;
    align-items:center;
    gap:7px;
    margin:0;
}
.hd-ch h3 i{ font-size:15px;color:var(--g1) }
.hd-ch a{ font-size:12px;color:var(--g1);text-decoration:none }
.hd-ch a:hover{ text-decoration:underline }

/* ── دونات ── */
.hd-donut-wrap{ 
    display:flex;
    align-items:center;
    gap:20px;
    padding:16px 20px;
    flex:1;
}
.hd-donut-chart{
    flex-shrink:0;
    width:140px;
    height:140px;
}
.hd-donut-chart canvas{
    width:100% !important;
    height:100% !important;
}
.hd-donut-legends{ 
    flex:1; 
    display:flex;
    flex-direction:column;
    gap:5px;
    min-width:150px;
}
.hd-leg-row{ 
    display:flex;
    align-items:center;
    gap:10px;
    font-size:12.5px;
    color:var(--ts);
    padding:5px 8px;
    background:var(--bg);
    border-radius:6px;
    transition:background 0.2s;
}
.hd-leg-row:hover{
    background:var(--g3);
}
.hd-leg-dot{ 
    width:14px;
    height:14px;
    border-radius:50%;
    flex-shrink:0;
    border:1px solid rgba(0,0,0,0.05);
}
.hd-leg-name{
    flex:1;
    font-weight:500;
    color:#374151;
}
.hd-leg-val{ 
    font-weight:700;
    color:var(--tx);
    font-size:13px;
    min-width:35px;
    text-align:left;
    background:rgba(255,255,255,0.5);
    padding:0 8px;
    border-radius:4px;
}

/* ── مینی بار ── */
.hd-mini-chart{ 
    padding:14px 18px 10px;
    flex:1;
    display:flex;
    flex-direction:column;
    gap:4px;
}
.hd-bar-row{ 
    display:flex;
    align-items:center;
    gap:8px;
    padding:4px 0;
}
.hd-bar-label{
    font-size:11.5px;
    color:var(--ts);
    min-width:75px;
    max-width:90px;
    text-align:right;
    white-space:nowrap;
    overflow:hidden;
    text-overflow:ellipsis;
    font-weight:500;
}
.hd-bar-track{ 
    flex:1; 
    height:8px;
    background:var(--bg);
    border-radius:4px;
    overflow:hidden;
}
.hd-bar-fill{ 
    height:100%;
    border-radius:4px;
    transition:width .6s ease;
}
.hd-bar-val{ 
    font-size:11.5px;
    font-weight:700;
    color:var(--tx);
    min-width:28px;
    text-align:left;
}

/* ── بقیه ── */
.hd-g31{ display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px }
.hd-g2{ display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px }

/* kpi */
.hd-kpi-row{ display:grid;grid-template-columns:repeat(3,1fr);gap:10px;padding:16px 16px 10px }
.hd-kpi{ text-align:center;padding:14px 8px;background:var(--bg);border-radius:var(--ra2) }
.hd-kpi-n{ font-size:26px;font-weight:700;line-height:1 }
.hd-kpi-l{ font-size:12px;color:var(--ts);margin-top:5px }
.hd-kpi-t{ font-size:11px;margin-top:4px;font-weight:600 }

/* table */
.hd-tbl{ width:100%;border-collapse:collapse;font-size:12.5px }
.hd-tbl th{
    padding:10px 14px;text-align:right;
    background:var(--bg);color:var(--ts);
    font-weight:600;border-bottom:1px solid var(--bd);font-size:12px;
}
.hd-tbl td{ padding:11px 14px;border-bottom:1px solid var(--bd);color:var(--tx);vertical-align:middle }
.hd-tbl tr:last-child td{ border-bottom:none }
.hd-tbl tbody tr:hover td{ background:var(--g4) }

.hd-avatar{ width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid var(--g3) }
.hd-emp-row{ display:flex;align-items:center;gap:10px }
.hd-emp-name{ font-weight:600;font-size:12.5px }
.hd-emp-sub{ font-size:11px;color:var(--ts) }
.hd-dpt{ font-size:11px;font-weight:600;color:#fff;padding:3px 10px;border-radius:20px;display:inline-block }
.hd-stars{ display:flex;gap:2px }
.hd-stars i{ font-size:12px }
.hd-rk{
    width:24px;height:24px;border-radius:6px;
    display:flex;align-items:center;justify-content:center;
    font-size:11px;font-weight:700;
}
.hd-badge-green{
    background:#dcfce7;color:#15803d;
    font-size:11px;padding:3px 11px;
    border-radius:20px;display:inline-block;font-weight:600;
}
.hd-empty{ text-align:center;color:var(--ts);padding:24px;font-size:13px }

/* ── Responsive ── */
@media(max-width:1100px){
    .hd-g3{ grid-template-columns:1fr 1fr }
    .hd-card-donut{ grid-column:1/3 }
    .hd-g31{ grid-template-columns:1fr }
}
@media(max-width:768px){
    .hd-sidebar{ transform:translateX(100%) }
    .hd-sidebar.hd-mobile-open{ transform:translateX(0) }
    .hd-main{ margin-right:0 !important }
    .hd-mobile-btn{ display:flex;align-items:center;justify-content:center }
    .hd-stats{ grid-template-columns:repeat(2,1fr) }
    .hd-g3{ grid-template-columns:1fr }
    .hd-card-donut{ grid-column:1/2 }
    .hd-g2{ grid-template-columns:1fr }
    .hd-welcome{ flex-direction:column;gap:14px }
    .hd-pills{ flex-wrap:wrap }
    .hd-donut-wrap{ flex-direction:column;align-items:center }
    .hd-donut-chart{ width:120px;height:120px }
}
</style>

{{-- ══════════════════════════════════════
     SCRIPTS
══════════════════════════════════════ --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
(function(){
    /* ── Sidebar toggle ── */
    const sidebar  = document.getElementById('hdSidebar');
    const main     = document.getElementById('hdMain');
    const toggleBtn = document.getElementById('hdToggleBtn');
    const mobileBtn = document.getElementById('hdMobileBtn');

    const collapsed = localStorage.getItem('hdSidebarCollapsed') === 'true';
    if(collapsed && window.innerWidth > 768){
        sidebar.classList.add('hd-collapsed');
        main.classList.add('hd-expanded');
        if(toggleBtn){
            const txt = toggleBtn.querySelector('.hd-toggle-text');
            const ic  = toggleBtn.querySelector('i');
            if(txt) txt.textContent = 'باز کردن منو';
            if(ic){ ic.classList.remove('fa-chevron-left'); ic.classList.add('fa-chevron-right'); }
        }
    }

    if(toggleBtn){
        toggleBtn.addEventListener('click', function(){
            sidebar.classList.toggle('hd-collapsed');
            main.classList.toggle('hd-expanded');
            const isC = sidebar.classList.contains('hd-collapsed');
            localStorage.setItem('hdSidebarCollapsed', isC);
            const txt = this.querySelector('.hd-toggle-text');
            const ic  = this.querySelector('i');
            if(isC){
                if(txt) txt.textContent = 'باز کردن منو';
                if(ic){ ic.classList.remove('fa-chevron-left'); ic.classList.add('fa-chevron-right'); }
            } else {
                if(txt) txt.textContent = 'بستن منو';
                if(ic){ ic.classList.remove('fa-chevron-right'); ic.classList.add('fa-chevron-left'); }
            }
        });
    }

    if(mobileBtn){
        mobileBtn.addEventListener('click', function(){
            sidebar.classList.toggle('hd-mobile-open');
        });
    }

    document.addEventListener('click', function(e){
        if(window.innerWidth <= 768){
            if(!sidebar.contains(e.target) && !(mobileBtn && mobileBtn.contains(e.target))){
                sidebar.classList.remove('hd-mobile-open');
            }
        }
    });

    /* ── Charts ── */
    Chart.defaults.font.family = "'Vazir','Segoe UI',sans-serif";
    Chart.defaults.font.size   = 11;

    const donutEl = document.getElementById('donutLevels');
    if(donutEl){
        var levelData   = [];
        var levelColors = [];
        @if(isset($levelDistribution) && $levelDistribution->count() > 0)
            levelData   = {!! json_encode($levelDistribution->pluck('employees_count')->toArray()) !!};
            levelColors = {!! json_encode($levelDistribution->pluck('color_code')->toArray()) !!};
        @else
            levelData   = [32,54,68,51,28,15];
            levelColors = ['#ffd700','#ff8c00','#32cd32','#2196f3','#8b4513','#333333'];
        @endif
        new Chart(donutEl,{
            type:'doughnut',
            data:{ datasets:[{ data:levelData, backgroundColor:levelColors, borderWidth:2, borderColor:'#fff', hoverOffset:5 }] },
            options:{ 
                cutout:'68%', 
                plugins:{ 
                    legend:{display:false}, 
                    tooltip:{callbacks:{label:function(ctx){ return ' '+ctx.raw+' نفر'; }}} 
                },
                animation:{duration:800},
                responsive:true,
                maintainAspectRatio:true
            }
        });
    }

    const lineEl = document.getElementById('lineEnrollment');
    if(lineEl){
        var enrollLabels = [];
        var enrollData   = [];
        var passData     = [];
        @if(isset($monthlyEnrollLabels))
            enrollLabels = {!! json_encode($monthlyEnrollLabels) !!};
        @else
            enrollLabels = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور'];
        @endif
        @if(isset($monthlyEnrollData))
            enrollData = {!! json_encode($monthlyEnrollData) !!};
        @else
            enrollData = [42,58,53,71,65,88];
        @endif
        @if(isset($monthlyPassData))
            passData = {!! json_encode($monthlyPassData) !!};
        @else
            passData = [36,50,47,61,58,79];
        @endif
        new Chart(lineEl,{
            type:'line',
            data:{
                labels:enrollLabels,
                datasets:[
                    { label:'ثبت‌نام', data:enrollData, borderColor:'#059669', backgroundColor:'rgba(5,150,105,0.07)', tension:0.4, fill:true, pointRadius:5, pointBackgroundColor:'#059669', borderWidth:2.5 },
                    { label:'قبولی',   data:passData,   borderColor:'#3b82f6', backgroundColor:'rgba(59,130,246,0.05)', tension:0.4, fill:true, pointRadius:5, pointBackgroundColor:'#3b82f6', borderWidth:2.5 }
                ]
            },
            options:{
                responsive:true, maintainAspectRatio:true,
                plugins:{ legend:{ display:true, position:'top', align:'end', labels:{boxWidth:12,padding:14,font:{size:11}} }, tooltip:{mode:'index',intersect:false} },
                scales:{ x:{grid:{display:false},ticks:{font:{size:11},color:'#9ca3af'}}, y:{grid:{color:'rgba(0,0,0,0.04)'},ticks:{font:{size:11},color:'#9ca3af'},beginAtZero:true} },
                animation:{duration:800}
            }
        });
    }
})();
</script>

@endsection