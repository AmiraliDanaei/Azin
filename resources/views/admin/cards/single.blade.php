<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>card</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'vazir', DejaVu Sans, sans-serif;
    background: #fff;
    width: 324px;
    height: 204px;
    direction: rtl;
}

.card {
    width: 320px;
    height: 200px;
    border: 2px solid #111;
    border-radius: 6px;
    background: #fff;
    overflow: hidden;
    position: relative;
}

/* ===== HEADER ===== */
.header {
    width: 100%;
    height: 46px;
    border-bottom: 1px solid #ddd;
    text-align: center;
    padding: 3px 0 2px 0;
}

.header-table {
    width: 100%;
    height: 100%;
    border-collapse: collapse;
}
.header-table td { padding: 0; vertical-align: middle; }

.fig-cell { width: 36px; text-align: center; }

.logo-main {
    font-family: 'Arial Black', Arial, sans-serif;
    font-size: 13pt;
    font-weight: 900;
    color: #1a2a6e;
    letter-spacing: 1px;
    direction: ltr;
    line-height: 1;
}
.logo-dot { color: #1565C0; }

.logo-sub {
    font-family: Arial, sans-serif;
    font-size: 6.5pt;
    font-weight: bold;
    color: #1a2a6e;
    direction: ltr;
    line-height: 1.3;
}

.logo-prod {
    font-family: Arial, sans-serif;
    font-size: 5.5pt;
    font-weight: bold;
    color: #2e7d32;
    direction: ltr;
    line-height: 1.3;
}

/* ===== BODY ===== */
.body-table {
    width: 100%;
    border-collapse: collapse;
    height: 138px;
}
.body-table td { padding: 0; vertical-align: middle; }

/* چپ: عکس */
.col-photo {
    width: 88px;
    text-align: center;
    vertical-align: middle;
    padding: 4px 2px 2px 4px;
}

.photo-wrap {
    width: 72px;
    height: 72px;
    border: 2px solid #111;
    border-radius: 36px;
    overflow: hidden;
    margin: 0 auto 3px auto;
    background: #e8e8e8;
}
.photo-wrap img { width: 72px; height: 72px; }

.pos-label {
    font-family: 'vazir', DejaVu Sans, sans-serif;
    font-size: 6pt;
    color: #111;
    font-weight: bold;
    text-align: center;
    direction: rtl;
}

/* وسط: نوارها + ستاره */
.col-bars {
    width: 72px;
    text-align: center;
    vertical-align: middle;
    padding: 4px 2px;
}

.bars-table {
    border-collapse: separate;
    border-spacing: 3px 0;
    margin: 0 auto 5px auto;
}
.bar-td {
    width: 10px;
    height: 50px;
}

.stars-div { text-align: center; }
.star { font-size: 9pt; line-height: 1; }
.star-on  { color: #DAA520; }
.star-off { color: #ccc; }

/* راست: اطلاعات */
.col-info {
    vertical-align: top;
    text-align: right;
    padding: 6px 6px 0 0;
    direction: rtl;
}

.co-name {
    font-family: 'vazir', DejaVu Sans, sans-serif;
    font-size: 5pt;
    color: #888;
    text-align: right;
    direction: rtl;
    margin-bottom: 2px;
}

.emp-name {
    font-family: 'vazir', DejaVu Sans, sans-serif;
    font-size: 14pt;
    font-weight: bold;
    color: #111;
    text-align: right;
    direction: rtl;
    line-height: 1.1;
    margin-bottom: 5px;
}

.info-tbl { width: 100%; border-collapse: collapse; margin-bottom: 3px; }
.info-tbl td { padding: 0; vertical-align: middle; line-height: 1.2; }

.lbl {
    font-family: 'vazir', DejaVu Sans, sans-serif;
    font-size: 7pt;
    color: #444;
    font-weight: bold;
    text-align: right;
    direction: rtl;
    white-space: nowrap;
}
.val {
    font-family: 'vazir', DejaVu Sans, sans-serif;
    font-size: 7pt;
    color: #111;
    font-weight: bold;
    text-align: right;
    direction: rtl;
    white-space: nowrap;
    padding-right: 3px;
}

.badge {
    display: inline;
    background: #333;
    color: #fff;
    font-family: 'vazir', DejaVu Sans, sans-serif;
    font-size: 6pt;
    font-weight: bold;
    padding: 1px 4px;
    border-radius: 2px;
}

/* ===== FOOTER ===== */
.footer {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 16px;
    border-top: 1px solid #ddd;
    text-align: center;
    padding-top: 2px;
}
.footer-txt {
    font-family: Arial, sans-serif;
    font-size: 5.5pt;
    color: #555;
    direction: ltr;
}
.footer-sep { color: #bbb; margin: 0 6px; }
</style>
</head>
<body>
<div class="card">

    <!-- HEADER -->
    <div class="header">
        <table class="header-table"><tr>
            <td class="fig-cell">
                <svg width="24" height="34" viewBox="0 0 24 34">
                    <circle cx="12" cy="4" r="3.5" fill="#4a6fa5"/>
                    <line x1="12" y1="8"  x2="12" y2="21" stroke="#4a6fa5" stroke-width="2"/>
                    <line x1="12" y1="14" x2="4"  y2="20" stroke="#4a6fa5" stroke-width="1.5"/>
                    <line x1="12" y1="14" x2="21" y2="18" stroke="#4a6fa5" stroke-width="1.5"/>
                    <line x1="12" y1="21" x2="7"  y2="33" stroke="#4a6fa5" stroke-width="1.5"/>
                    <line x1="12" y1="21" x2="18" y2="33" stroke="#4a6fa5" stroke-width="1.5"/>
                </svg>
            </td>
            <td>
                <div class="logo-main"><span class="logo-dot">.</span>MEDAZINCO</div>
                <div class="logo-sub">AzinTeb Salamat Razi</div>
                <div class="logo-prod">Production of Orthopedic External Fixators and Implants</div>
            </td>
            <td class="fig-cell">
                <svg width="24" height="34" viewBox="0 0 24 34">
                    <circle cx="12" cy="4" r="3.5" fill="#4a6fa5"/>
                    <line x1="12" y1="8"  x2="12" y2="21" stroke="#4a6fa5" stroke-width="2"/>
                    <line x1="12" y1="14" x2="3"  y2="18" stroke="#4a6fa5" stroke-width="1.5"/>
                    <line x1="12" y1="14" x2="20" y2="20" stroke="#4a6fa5" stroke-width="1.5"/>
                    <line x1="12" y1="21" x2="6"  y2="33" stroke="#4a6fa5" stroke-width="1.5"/>
                    <line x1="12" y1="21" x2="17" y2="33" stroke="#4a6fa5" stroke-width="1.5"/>
                </svg>
            </td>
        </tr></table>
    </div>

    <!-- BODY -->
    <table class="body-table"><tr>

        <!-- عکس -->
        <td class="col-photo">
            <div class="photo-wrap">
                @if(!empty($employee->photo_url))
                    <img src="{{ $employee->photo_url }}" width="72" height="72" alt="">
                @else
                    <svg viewBox="0 0 72 72" width="72" height="72">
                        <rect width="72" height="72" fill="#e0e0e0"/>
                        <circle cx="36" cy="24" r="14" fill="#bbb"/>
                        <ellipse cx="36" cy="66" rx="26" ry="16" fill="#bbb"/>
                    </svg>
                @endif
            </div>
            <div class="pos-label">{{ $employee->position->title ?? '' }}</div>
        </td>

        <!-- نوارها + ستاره -->
        <td class="col-bars">
            <table class="bars-table"><tr>
                @foreach($verticalBars as $barColor)
                    <td class="bar-td" style="background-color:{{ $barColor }};"></td>
                @endforeach
            </tr></table>
            <div class="stars-div">
                @foreach($stars as $star)
                    @if($star === 'full')
                        <span class="star star-on">&#9733;</span>
                    @else
                        <span class="star star-off">&#9733;</span>
                    @endif
                @endforeach
            </div>
        </td>

        <!-- اطلاعات -->
        <td class="col-info">
            <div class="co-name">شرکت دانش بنیان فنآور آذین طب سلامت رازی</div>
            <div class="emp-name">{{ $employee->first_name }} {{ $employee->last_name }}</div>

            <table class="info-tbl"><tr>
                <td class="lbl">کد پرسنلی :</td>
                <td class="val">{{ $employee->personnel_code }}</td>
            </tr></table>

            <table class="info-tbl"><tr>
                <td class="lbl">واحد :</td>
                <td class="val">{{ $employee->department->name ?? '-' }}@if($employee->subDepartment)/{{ $employee->subDepartment->name }}@endif</td>
            </tr></table>

            <table class="info-tbl"><tr>
                <td class="lbl">سمت کاری :</td>
                <td class="val">{{ $employee->position->title ?? '-' }}</td>
            </tr></table>

            <table class="info-tbl"><tr>
                <td class="lbl">سطح مهارت :</td>
                <td class="val"><span class="badge" style="background:{{ $levelColor }};">{{ $levelTitle }}</span></td>
            </tr></table>
        </td>

    </tr></table>

    <!-- FOOTER -->
    <div class="footer">
        <span class="footer-txt">&#128247; @azintebsalamat</span>
        <span class="footer-sep footer-txt">|</span>
        <span class="footer-txt">&#127760; www.azintebsalamat.com</span>
    </div>

</div>
</body>
</html>