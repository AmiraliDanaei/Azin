@extends('layouts.app')

@section('title', 'داشبورد')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>داشبورد مدیریت آموزش پرسنل</h4>
        </div>
        <div class="card-body">
            <div class="alert alert-success">
                سیستم با موفقیت نصب و راه‌اندازی شد!
            </div>
            <p>تاریخ امروز: {{ now() }}</p>
        </div>
    </div>
</div>
@endsection