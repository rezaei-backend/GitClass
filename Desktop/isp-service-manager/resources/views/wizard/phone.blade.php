<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>بررسی شماره تلفن ثابت - مرحله ۱</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="http://parseh724.ir/images/favicon.ico">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #005461, #018790, #00B7B5);
            font-family: "Vazirmatn", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            min-height: 100vh;
        }
        .card { border-radius: 16px; box-shadow: 0 12px 30px rgba(0,0,0,0.25); }
        .form-control { border-radius: 12px; }
        .btn-primary { background: #00B7B5; border: none; border-radius: 12px; }
        .btn-primary:hover { background: #018790; }

        .project-header { text-align:center; margin-bottom:1rem; }
        .project-title { font-weight:800; font-size:1.05rem; color:#005461; }
        .project-subtitle { font-size:0.95rem; color:#4b5a5a; }

        .logos { display:flex; justify-content:center; align-items:center; gap:14px; margin-bottom:.75rem; flex-wrap:wrap; }
        .logo-box {
            width:95px; height:60px; border-radius:12px;
            background:#f5f7f7; border:1px solid rgba(0,0,0,0.06);
            display:flex; align-items:center; justify-content:center; overflow:hidden;
        }
        .logo-box img { width:100%; height:100%; object-fit:contain; padding:6px; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-5">

        @if (session('status'))
            <div class="alert alert-success text-center mb-3">{{ session('status') }}</div>
        @endif

        @if ($errors->any() && !session('modal_confirm') && !session('modal_block'))
            <div class="alert alert-danger mb-3">
                <div class="fw-semibold mb-2">لطفاً موارد زیر را اصلاح کنید:</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card p-4 bg-white">

            <div class="project-header">
                <div class="logos">
                    <div class="logo-box">
                        <img src="{{ asset('images/mokhaberat.png') }}" alt="لوگو ۱">
                    </div>
                    <div class="logo-box">
                        <img src="{{ asset('images/parse.jpg') }}" alt="لوگو ۲">
                    </div>
                </div>

                <div class="project-title">طرح ملی فیبر نوری :</div>
                <div class="project-subtitle">پروژه برگردان کابل مسی به فیبر نوری مخابرات ایران</div>
            </div>

            <hr class="my-3">

            <h4 class="mb-3 text-center">مرحله ۱ - بررسی شماره تلفن ثابت</h4>
            <p class="text-muted text-center mb-4">
                لطفاً شماره ثابت خود را وارد کنید.
            </p>

            <form action="{{ route('wizard.phone.submit') }}" method="post" novalidate>
                @csrf

                <div class="mb-3">
                    <label class="form-label">شماره تلفن ثابت (۱۰ رقم بدون صفر)</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control text-end"
                        value="{{ old('phone') }}"
                        required
                        maxlength="10"
                        minlength="10"
                        pattern="[0-9]{10}"
                        inputmode="numeric"
                        placeholder="مثال: 2530001111">

                    @error('phone')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary w-100 py-2 mt-3">
                    ادامه مرحله →
                </button>
            </form>
        </div>

    </div>
</div>

{{-- Block modal (done / in_review / processing) --}}
@if (session('modal_block'))
@php
    $m = session('modal_block');
@endphp
<div class="modal fade" id="blockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;">
            <div class="modal-header">
                <h5 class="modal-title">{{ $m['title'] ?? 'خطا' }}</h5>
                <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="line-height: 2;">
                {{ $m['message'] ?? '' }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">متوجه شدم</button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Confirm modal (new / canceled) --}}
@if (session('modal_confirm'))
@php
    $m = session('modal_confirm');
@endphp
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;">
            <div class="modal-header">
                <h5 class="modal-title">{{ $m['title'] ?? 'توجه' }}</h5>
                <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="line-height: 2;">
                <div class="mb-2">
                    <span class="fw-semibold">وضعیت درخواست قبلی:</span>
                    <span class="badge bg-warning text-dark">{{ $m['status'] ?? '' }}</span>
                </div>
                <div>
                    {{ $m['message'] ?? '' }}
                </div>
            </div>
            <div class="modal-footer d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">بازگشت</button>

                <form action="{{ route('wizard.phone.confirm_continue') }}" method="post" class="m-0">
                    @csrf
                    <input type="hidden" name="token" value="{{ $m['token'] ?? '' }}">
                    <button type="submit" class="btn btn-primary">ادامه و جایگزینی اطلاعات</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@if (session('modal_block'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('blockModal');
    if (!el) return;
    new bootstrap.Modal(el, { backdrop: 'static', keyboard: false }).show();
});
</script>
@endif

@if (session('modal_confirm'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('confirmModal');
    if (!el) return;
    new bootstrap.Modal(el, { backdrop: 'static', keyboard: false }).show();
});
</script>
@endif

</body>
</html>
