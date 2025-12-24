<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <title>مرحله ۲ - تأیید شماره موبایل</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/x-icon" href="http://parseh724.ir/images/favicon.ico">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #005461, #018790, #00B7B5);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            min-height: 100vh;
        }

        .card {
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
        }

        .form-control {
            border-radius: 12px;
        }

        .btn-primary {
            background: #00B7B5;
            border: none;
            border-radius: 12px;
        }

        .btn-primary:hover {
            background: #018790;
        }

        .hint {
            font-size: .85rem;
            color: #6c757d;
        }

        .modal-content {
            border-radius: 16px;
        }

        .modal-header {
            border-bottom: 1px solid rgba(0, 0, 0, .06);
        }

        .modal-footer {
            border-top: 1px solid rgba(0, 0, 0, .06);
        }
    </style>
</head>

<body>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-md-5">

            @if (session('status'))
                <div class="alert alert-success text-center">
                    {{ session('status') }}
                </div>
            @endif

            <div class="card p-4 bg-white">

                <h4 class="mb-2 text-center">مرحله ۲ - تأیید شماره موبایل</h4>
                <p class="text-muted text-center mb-4">
                    لطفاً شماره موبایل خود را وارد کنید.
                </p>

                <form action="{{ route('wizard.mobile.submit') }}" method="post" novalidate>
                    @csrf

                    <label class="form-label">شماره موبایل</label>
                    <input
                        type="text"
                        name="mobile"
                        class="form-control text-end"
                        value="{{ old('mobile', session('pending_mobile', session('verified_mobile'))) }}"
                        placeholder="0912xxxxxxx"
                        required
                        inputmode="numeric"
                        maxlength="11">

                    <div class="hint mt-2">
                        مثال: 09123456789
                    </div>

                    @error('mobile')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror

                    <button class="btn btn-primary w-100 py-2 mt-3" name="action" value="preview">
                        ادامه →
                    </button>
                </form>

            </div>

            <div class="text-center small text-white mt-3">
                شماره ثابت شما: {{ session('eligible_phone') }}
            </div>
        </div>
    </div>

    {{-- ====== MODAL ====== --}}
    @php
        $showModal = session('show_mobile_modal') === true;
        $csvMobile = session('csv_mobile');        // ممکنه null باشه
        $pendingMobile = session('pending_mobile'); // موبایلی که کاربر وارد کرده
    @endphp

    <div class="modal fade" id="mobileConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">تأیید شماره موبایل</h5>
                    <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-info mb-0" style="border-radius: 12px;">
                        <div class="fw-semibold mb-2">
                            در سامانه ما شماره موبایل شما:
                            <span class="fw-bold">{{ $csvMobile ?: 'ثبت نشده' }}</span>
                            می‌باشد.
                        </div>

                        <div class="mb-2">
                            شماره وارد شده:
                            <span class="fw-bold">{{ $pendingMobile }}</span>
                        </div>

                        <div class="small text-muted">
                            شماره در دسترس را جهت ادامه کار تایید کنید.
                        </div>
                    </div>
                </div>

                <div class="modal-footer d-flex gap-2">
                    {{-- بازگشت: فقط مودال بسته میشه تا کاربر ویرایش کنه --}}
                    <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">
                        بازگشت (ویرایش)
                    </button>

                    {{-- تایید: فقط این دکمه اجازه رفتن به مرحله بعد را می‌دهد --}}
                    <form action="{{ route('wizard.mobile.submit') }}" method="post" class="w-50 m-0">
                        @csrf
                        <input type="hidden" name="action" value="confirm">
                        <input type="hidden" name="mobile" value="{{ $pendingMobile }}">
                        <button class="btn btn-primary w-100">
                            تایید و ادامه →
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if($showModal)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var modalEl = document.getElementById('mobileConfirmModal');
                var modal = new bootstrap.Modal(modalEl, { backdrop: 'static', keyboard: false });
                modal.show();
            });
        </script>
    @endif

</body>

</html>
