@extends('panel.layouts.master')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h5 class="mb-3">داشبورد</h5>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card p-3">کل درخواست‌ها: {{ $requestsCount }}</div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">درخواست‌های جدید: {{ $newRequestsCount }}</div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">کل سرویس‌ها: {{ $servicesCount }}</div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">سرویس‌های فعال: {{ $activeServicesCount }}</div>
        </div>
    </div>
</div>
@endsection
