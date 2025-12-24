@extends('panel.layouts.master')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">اکسل (آپلود qomphone.csv)</h5>
    </div>

    {{-- پیام موفقیت --}}
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    {{-- ارورها --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-2">لطفاً موارد زیر را اصلاح کنید:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card p-3">
        <form method="post" action="{{ route('panel.excel.upload') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">آپلود فایل CSV</label>
                <input type="file" name="file" class="form-control" accept=".csv,text/csv">
                <div class="text-muted small mt-2">
                    فایل باید <strong>CSV</strong> باشد. بعد از آپلود، با نام دقیق <strong>qomphone.csv</strong> ذخیره و جایگزین می‌شود.
                </div>
            </div>

            <button class="btn btn-primary">آپلود و جایگزین</button>
        </form>
    </div>

    <div class="card p-3 mt-3">
        <h6 class="mb-2">وضعیت فایل فعلی</h6>

        @if($exists)
            <div class="text-success fw-semibold">✅ فایل qomphone.csv موجود است.</div>

            @php
                $kb = $meta['size'] ? round($meta['size'] / 1024, 2) : 0;
                $dt = $meta['last_modified'] ? date('Y-m-d H:i:s', $meta['last_modified']) : '—';
            @endphp

            <div class="mt-2 small">
                <div><strong>نام فایل:</strong> {{ $meta['path'] }}</div>
                <div><strong>حجم:</strong> {{ $kb }} KB</div>
                <div><strong>آخرین آپلود:</strong> {{ $dt }}</div>
            </div>
        @else
            <div class="text-muted">فایلی آپلود نشده است.</div>
        @endif
    </div>

</div>
@endsection
