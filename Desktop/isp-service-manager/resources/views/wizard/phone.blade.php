<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>بررسی شماره تلفن ثابت - مرحله ۱</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">

    <style>
        /* body {
            background: linear-gradient(135deg, #005461, #018790, #00B7B5);
            font-family: "IRANSans", sans-serif;
            min-height: 100vh;
        } */
body {
    background: linear-gradient(135deg, #005461, #018790, #00B7B5);
    font-family: "Vazirmatn", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    min-height: 100vh;
}

        .card {
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
        }

        .form-control { border-radius: 12px; }

        .btn-primary {
            background: #00B7B5;
            border: none;
            border-radius: 12px;
        }
        .btn-primary:hover { background: #018790; }

        /* ===== Header Inside Card ===== */
        .project-header {
            text-align: center;
            margin-bottom: 1rem;
        }

        .project-title {
            font-weight: 800;
            font-size: 1.05rem;
            color: #005461;
        }

        .project-subtitle {
            font-size: 0.95rem;
            color: #4b5a5a;
        }

        .logos {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            margin-bottom: .75rem;
            flex-wrap: wrap;
        }

        .logo-box {
            width: 95px;
            height: 60px;
            border-radius: 12px;
            background: #f5f7f7;
            border: 1px solid rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain; /* مهم: لوگو کشیده نمیشه */
            padding: 6px;        /* یه فاصله قشنگ دور لوگو */
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-5">

        @if (session('status'))
            <div class="alert alert-success text-center">{{ session('status') }}</div>
        @endif

        <div class="card p-4">

            <!-- هدر داخل کارت -->
            <div class="project-header">
                <div class="logos">
                    <div class="logo-box">
                        <img src="{{ asset('images/mokhaberat.png') }}" alt="لوگو ۱">
                    </div>
                    <div class="logo-box">
                        <img src="{{ asset('images/mokhaberat.png') }}" alt="لوگو ۲">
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

</body>
</html>
