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
    </style>

</head>

<body>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-md-5">

            <div class="card p-4 bg-white">

                <h4 class="mb-3 text-center">مرحله ۲ - تأیید شماره موبایل</h4>
                <p class="text-muted text-center mb-4">
                    لطفاً شماره موبایل خود را وارد کنید . 
                </p>
                @if(session('expected_mobile_last3'))
  <div class="text-muted small mt-2">
    راهنما: سه رقم آخر موبایل ثبت‌شده: {{ session('expected_mobile_last3') }}
  </div>
@endif


                <form action="{{ route('wizard.mobile.submit') }}" method="post">
                    @csrf

                    <label class="form-label">شماره موبایل</label>
                    <input type="text" name="mobile" class="form-control text-end"
                        value="{{ old('mobile', session('verified_mobile')) }}" placeholder="0912xxxxxxx" required>

                    @error('mobile')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <button class="btn btn-primary w-100 py-2 mt-3">
                        ادامه →
                    </button>
                </form>

            </div>

            <div class="text-center small text-white mt-3">
                شماره ثابت شما: {{ session('eligible_phone') }}
            </div>
        </div>
    </div>

</body>

</html>
