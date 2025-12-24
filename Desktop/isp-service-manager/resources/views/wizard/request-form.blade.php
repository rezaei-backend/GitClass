<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <title>فرم ثبت درخواست سرویس اینترنت</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="http://parseh724.ir/images/favicon.ico">
    <!-- Jalali Datepicker -->
    <link rel="stylesheet" href="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top, #00B7B5 0, #005461 25%, #F4F4F4 55%);
            font-family: "Vazirmatn", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            min-height: 100vh;
        }

        .app-shell {
            padding: 2rem 0 3rem;
        }

        .app-header {
            color: #fff;
            margin-bottom: 1.5rem;
        }

        .app-logo {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            border: 2px solid rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .app-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .glass-card {
            background-color: rgba(244, 244, 244, .98);
            border-radius: 22px;
            border: 1px solid rgba(0, 86, 97, .08);
            box-shadow:
                0 18px 40px rgba(0, 0, 0, 0.20),
                0 0 0 1px rgba(255, 255, 255, 0.7) inset;
            backdrop-filter: blur(10px);
        }

        .glass-card-header {
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 22px 22px 0 0;
        }

        .section-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #005461;
            display: flex;
            align-items: center;
            gap: .55rem;
        }

        .section-title::before {
            content: "";
            display: inline-block;
            width: 7px;
            height: 22px;
            border-radius: 999px;
            background: linear-gradient(180deg, #018790, #00B7B5);
            box-shadow: 0 0 6px rgba(0, 183, 181, 0.5);
        }

        .form-label {
            font-weight: 500;
            font-size: .9rem;
        }

        .required::after {
            content: " *";
            color: #dc3545;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            border-color: #dde2e6;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #00B7B5;
            box-shadow: 0 0 0 .2rem rgba(0, 183, 181, 0.25);
        }

        .small-hint {
            font-size: .75rem;
            color: #6c757d;
        }

        .file-upload {
            border-radius: 14px;
            border: 1px dashed #00B7B5;
            background: #F4F4F4;
            padding: .9rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            cursor: pointer;
            transition: all .2s ease;
        }

        .file-upload:hover {
            background: #e9f6f6;
            border-color: #018790;
        }

        .file-upload-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00B7B5, #018790);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .file-upload-text {
            flex: 1;
        }

        .file-upload-title {
            font-size: .85rem;
            font-weight: 600;
            color: #005461;
        }

        .file-upload-sub {
            font-size: .75rem;
            color: #6c757d;
        }

        .file-upload-input {
            display: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #00B7B5, #018790);
            border: none;
            border-radius: 999px;
            padding-inline: 2.5rem;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #018790, #005461);
        }

        .pill-badge {
            border-radius: 999px;
            background: rgba(0, 183, 181, 0.08);
            color: #005461;
            padding: .25rem .9rem;
            font-size: .78rem;
        }

        .service-desc {
            min-height: 56px;
            background: #fff;
            border-radius: 12px;
            border: 1px solid #dde2e6;
            padding: .75rem .9rem;
            line-height: 1.8;
            color: #495057;
        }

        .service-desc.is-important {
            position: relative;
            background: #fff5f5;
            border: 1px solid #dc3545;
            color: #b02a37;
            font-weight: 600;
            padding-top: 2.2rem;
            box-shadow: 0 10px 25px rgba(220, 53, 69, .12);
        }

        .service-desc.is-important::before {
            content: "توجه";
            position: absolute;
            top: .55rem;
            right: .75rem;
            font-size: .8rem;
            font-weight: 800;
            color: #dc3545;
        }

        .service-desc.is-important::after {
            content: "⚠️";
            position: absolute;
            top: .52rem;
            right: 3.35rem;
            font-size: 1rem;
            line-height: 1;
        }

        .preview-wrap {
            margin-top: .6rem;
            display: none;
        }

        .preview-img {
            width: 100%;
            max-width: 360px;
            border-radius: 14px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        }

        @media (max-width: 768px) {
            .app-shell {
                padding-top: 1.5rem;
            }

            .glass-card {
                border-radius: 18px;
            }
        }
    </style>
</head>

<body>

    <div class="app-shell">
        <div class="container">

            <div class="app-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="app-logo">
                        <img src="{{ asset('images/parse.jpg') }}" alt="Logo">
                    </div>
                    <div>
                        <h1 class="h5 mb-1 fw-semibold">سامانه ثبت درخواست سرویس اینترنت</h1>
                        <p class="mb-0 small" style="opacity:.9">
                            لطفاً اطلاعات زیر را به‌صورت دقیق وارد کنید تا کارشناسان ما با شما تماس بگیرند.
                        </p>
                    </div>
                </div>
                <div class="pill-badge">
                    زمان تقریبی تکمیل فرم: کمتر از ۳ دقیقه ⏱
                </div>
            </div>

            <div class="glass-card">
                <div
                    class="glass-card-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="fw-semibold text-muted">فرم اطلاعات متقاضی</span>
                    <span class="small text-secondary">فیلدهای دارای * الزامی هستند.</span>
                </div>

                <div class="card-body p-4">

                    @if ($errors->any())
                        <div class="alert alert-danger small mb-4">
                            لطفاً خطاهای مشخص‌شده در فرم را برطرف کنید.
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="container mt-3">
                            <div class="alert alert-danger">
                                <div class="fw-semibold mb-2">لطفاً موارد زیر را اصلاح کنید:</div>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">شماره تلفن ثابت</label>
                                <input type="text" class="form-control text-end js-digit-normalize"
                                    value="{{ $phone }}" disabled readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">شماره موبایل</label>
                                <div class="input-group">
                                    <input type="text" id="mobile_input"
                                        class="form-control text-end js-digit-normalize" value="{{ $mobile ?? '—' }}"
                                        disabled readonly>
                                    <button type="button" class="btn btn-outline-secondary"
                                        id="btn_edit_mobile">ویرایش</button>
                                </div>
                                <div class="small-hint mt-1">در صورت نیاز می‌توانید شماره موبایل را اصلاح کنید.</div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('wizard.request.store') }}" method="post" enctype="multipart/form-data"
                        novalidate>
                        @csrf

                        <input type="hidden" name="mobile_edit" id="mobile_edit_hidden" value="{{ $mobile ?? '' }}">

                        <!-- Hidden defaults for technician visit (temporarily) -->
                        {{-- <input type="hidden" name="visit_period" value="{{ old('visit_period', 'morning') }}">
                    <input type="hidden" name="visit_date" id="visit_date_hidden" value="{{ old('visit_date') }}"> --}}

                        <div class="mb-4">
                            <div class="section-title mb-3">اطلاعات شخصی</div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label required" for="first_name">نام</label>
                                    <input type="text" class="form-control text-end" id="first_name"
                                        name="first_name" value="{{ old('first_name') }}" required maxlength="50"
                                        placeholder="مثال: علی">
                                    @error('first_name')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label required" for="last_name">نام خانوادگی</label>
                                    <input type="text" class="form-control text-end" id="last_name" name="last_name"
                                        value="{{ old('last_name') }}" required maxlength="50"
                                        placeholder="مثال: رضایی">
                                    @error('last_name')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="father_name">نام پدر</label>
                                    <input type="text" class="form-control text-end" id="father_name"
                                        name="father_name" value="{{ old('father_name') }}" maxlength="50"
                                        placeholder="مثال: محمد">
                                    @error('father_name')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label required" for="national_id">کد ملی</label>
                                    <input type="text" class="form-control text-end js-digit-normalize"
                                        id="national_id" name="national_id" value="{{ old('national_id') }}"
                                        required minlength="10" maxlength="10" pattern="[0-9]{10}"
                                        inputmode="numeric" placeholder="۱۰ رقم">
                                    <div class="small-hint">فقط اعداد، ۱۰ رقم</div>
                                    @error('national_id')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label required" for="phone_display">شماره تلفن ثابت</label>
                                    <input type="text" class="form-control text-end js-digit-normalize"
                                        id="phone_display" name="phone_display" value="{{ $phone }}" disabled
                                        readonly>
                                    <div class="small-hint">این شماره از مرحله قبلی تأیید شده است.</div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="birth_date">تاریخ تولد (شمسی)</label>
                                    <input type="text" class="form-control text-end js-digit-normalize"
                                        id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                                        placeholder="مثال: 1375/01/15" data-jdp data-jdp-only-date="true">
                                    <div class="small-hint">با کلیک روی فیلد، تقویم شمسی باز می‌شود.</div>
                                    @error('birth_date')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required" for="national_card_image">تصویر کارت
                                        ملی</label>
                                    <label class="file-upload" for="national_card_image">
                                        <div class="file-upload-text">
                                            <div class="file-upload-title">آپلود تصویر کارت ملی</div>
                                            <div class="file-upload-sub">فرمت مجاز: JPG, PNG — حداکثر حجم پیشنهادی: ۲
                                                مگابایت</div>
                                        </div>
                                        <div class="file-upload-icon">⬆</div>
                                    </label>
                                    <input type="file" required class="file-upload-input js-preview-input"
                                        id="national_card_image" name="national_card_image" accept="image/*"
                                        data-preview-target="#preview_national_card">
                                    @error('national_card_image')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror

                                    <div class="preview-wrap" id="preview_national_card_wrap">
                                        <img class="preview-img" id="preview_national_card" alt="پیش‌نمایش کارت ملی">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="section-title mb-3">آدرس و مشخصات محل</div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label required" for="city">شهر</label>
                                    <input type="text" class="form-control text-end" id="city"
                                        name="city" value="{{ old('city') }}" maxlength="255"
                                        placeholder="مثال: قم">
                                    @error('city')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="neighborhood">محله</label>
                                    <input type="text" class="form-control text-end" id="neighborhood"
                                        name="neighborhood" value="{{ old('neighborhood') }}"
                                        placeholder="مثال: پردیسان">
                                    @error('neighborhood')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label required" for="street">خیابان / آدرس اصلی</label>
                                    <textarea class="form-control text-end" id="street" name="street" rows="2" required
                                        placeholder="مثال: خیابان ...، پلاک ...">{{ old('street') }}</textarea>
                                    @error('street')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label required" for="alley">کوچه</label>
                                    <input required type="text" class="form-control text-end" id="alley"
                                        name="alley" value="{{ old('alley') }}" placeholder="مثال: کوچه ۱۲">
                                    @error('alley')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="side_street">فرعی</label>
                                    <input type="text" class="form-control text-end" id="side_street"
                                        name="side_street" value="{{ old('side_street') }}"
                                        placeholder="مثال: فرعی ۳">
                                    @error('side_street')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label" for="complex">نام مجتمع</label>
                                    <input type="text" class="form-control text-end" id="complex"
                                        name="complex" value="{{ old('complex') }}" placeholder="مثال: مجتمع یاس">
                                    @error('complex')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label required" for="house_number">پلاک</label>
                                    <input required type="text" class="form-control text-end js-digit-normalize"
                                        id="house_number" name="house_number" value="{{ old('house_number') }}"
                                        maxlength="255" placeholder="مثال: ۱۲">
                                    @error('house_number')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label" for="floor">طبقه</label>
                                    <input type="text" class="form-control text-end js-digit-normalize"
                                        id="floor" name="floor" value="{{ old('floor') }}" maxlength="255"
                                        placeholder="مثال: ۳">
                                    @error('floor')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label" for="unit">واحد</label>
                                    <input type="text" class="form-control text-end js-digit-normalize"
                                        id="unit" name="unit" value="{{ old('unit') }}" maxlength="255"
                                        placeholder="مثال: ۸">
                                    @error('unit')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="section-title mb-3">سرویس درخواستی</div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required" for="service_id">انتخاب سرویس اینترنت</label>
                                    <select class="form-select" id="service_id" name="service_id" required>
                                        <option value="" disabled {{ old('service_id') ? '' : 'selected' }}>
                                            انتخاب کنید...</option>
                                        @foreach ($services as $service)
                                            <option value="{{ $service->id }}"
                                                data-payment-type="{{ $service->payment_type }}"
                                                data-description="{{ e($service->description ?? '') }}"
                                                {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                                {{ $service->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('service_id')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">توضیحات سرویس</label>
                                    <div id="service_description_box" class="service-desc">
                                        لطفاً یک سرویس انتخاب کنید...
                                    </div>
                                </div>

                                <div class="col-md-6" id="bank_receipt_wrapper" style="display:none;">
                                    <label class="form-label" for="bank_receipt_image">تصویر فیش بانکی (فقط برای
                                        پیش‌پرداخت)</label>
                                    <label class="file-upload" for="bank_receipt_image">
                                        <div class="file-upload-text">
                                            <div class="file-upload-title">آپلود فیش بانکی</div>
                                            <div class="file-upload-sub">در صورت نیاز برای سرویس‌های پیش‌پرداخت.</div>
                                        </div>
                                        <div class="file-upload-icon">⬆</div>
                                    </label>
                                    <input type="file" class="file-upload-input js-preview-input"
                                        id="bank_receipt_image" name="bank_receipt_image" accept="image/*"
                                        data-preview-target="#preview_bank_receipt">
                                    @error('bank_receipt_image')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror

                                    <div class="preview-wrap" id="preview_bank_receipt_wrap">
                                        <img class="preview-img" id="preview_bank_receipt" alt="پیش‌نمایش فیش بانکی">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="section-title mb-3">سرویس اینترنت فعلی شما</div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label d-block required">در حال حاضر سرویس اینترنت شما از
                                        کجاست؟</label>

                                    @php $provider = old('current_provider', 'mokhaberat'); @endphp

                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="current_provider"
                                                id="provider_mokhaberat" value="mokhaberat"
                                                {{ $provider === 'mokhaberat' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="provider_mokhaberat">مخابرات</label>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="current_provider"
                                                id="provider_other" value="other"
                                                {{ $provider === 'other' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="provider_other">سایر شرکت‌ها</label>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="current_provider"
                                                id="provider_none" value="none"
                                                {{ $provider === 'none' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="provider_none">در حال حاضر سرویس
                                                ندارم</label>
                                        </div>
                                    </div>

                                    @error('current_provider')
                                        <div class="small text-danger mt-1 d-block">{{ $message }}</div>
                                    @enderror

                                    <div id="other_provider_name_wrapper" class="mt-3"
                                        style="display: {{ $provider === 'other' ? 'block' : 'none' }};">
                                        <label class="form-label" for="current_provider_name">نام شرکت ارائه‌دهنده
                                            اینترنت</label>
                                        <input type="text" class="form-control text-end"
                                            id="current_provider_name" name="current_provider_name"
                                            value="{{ old('current_provider_name') }}"
                                            placeholder="مثال: شاتل، آسیاتک، پارس‌آنلاین و ...">
                                        @error('current_provider_name')
                                            <div class="small text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div id="current_service_details_wrapper" class="row g-3 m-0"
                                    style="display: {{ $provider === 'none' ? 'none' : 'flex' }};">
                                    <div class="col-md-6">
                                        <label class="form-label" for="current_panel_image">تصویر پنل سرویس فعلی (در
                                            صورت وجود)</label>
                                        <label class="file-upload" for="current_panel_image">
                                            <div class="file-upload-text">
                                                <div class="file-upload-title">آپلود تصویر پنل فعلی</div>
                                                <div class="file-upload-sub">اسکرین‌شات حجم و زمان باقی‌مانده.</div>
                                            </div>
                                            <div class="file-upload-icon">⬆</div>
                                        </label>
                                        <input type="file" class="file-upload-input js-preview-input"
                                            id="current_panel_image" name="current_panel_image" accept="image/*"
                                            data-preview-target="#preview_current_panel">
                                        @error('current_panel_image')
                                            <div class="small text-danger mt-1">{{ $message }}</div>
                                        @enderror

                                        <div class="preview-wrap" id="preview_current_panel_wrap">
                                            <img class="preview-img" id="preview_current_panel"
                                                alt="پیش‌نمایش پنل فعلی">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label" for="current_traffic_left_mb">ترافیک باقی‌مانده
                                            (MB)</label>
                                        <input type="number" class="form-control text-end js-digit-normalize"
                                            id="current_traffic_left_mb" name="current_traffic_left_mb"
                                            value="{{ old('current_traffic_left_mb') }}" min="0"
                                            step="100" placeholder="مثال: 5000">
                                        @error('current_traffic_left_mb')
                                            <div class="small text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="section-title mb-3">زمان مراجعه</div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label required" for="visit_date">روز مراجعه</label>
                                    <select class="form-select" id="visit_date" name="visit_date" required>
                                        <option value="" disabled {{ old('visit_date') ? '' : 'selected' }}>
                                            انتخاب کنید...</option>
                                        @foreach ($visitDays as $day)
                                            <option value="{{ $day->label }}"
                                                {{ old('visit_date') === $day->label ? 'selected' : '' }}>
                                                {{ $day->label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('visit_date')
                                        <div class="small text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label required d-block">بازه مراجعه</label>
                                    @php $vp = old('visit_period', 'morning'); @endphp

                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="visit_period"
                                                id="vp_morning" value="morning"
                                                {{ $vp === 'morning' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="vp_morning">صبح</label>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="visit_period"
                                                id="vp_evening" value="evening"
                                                {{ $vp === 'evening' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="vp_evening">عصر</label>
                                        </div>
                                    </div>

                                    @error('visit_period')
                                        <div class="small text-danger mt-1 d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <div class="mb-4">
                            <label class="form-label d-block">لطفاً حاصل جمع زیر را وارد کنید:</label>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-light text-dark border px-3 py-2 js-digit-normalize">
                                    {{ $captcha_a }} + {{ $captcha_b }} = ?
                                </span>
                                <input type="text" name="captcha" class="form-control text-end js-digit-normalize"
                                    style="max-width: 120px;" value="{{ old('captcha') }}" required
                                    inputmode="numeric">
                            </div>
                            @error('captcha')
                                <div class="small text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="pt-3 border-top">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div class="small-hint">
                                    با زدن دکمه زیر، درخواست شما ثبت شده و در صف بررسی کارشناسان قرار می‌گیرد.
                                </div>
                                <button type="submit" class="btn btn-primary">ثبت درخواست</button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/@majidh1/jalalidatepicker/dist/jalalidatepicker.min.js"></script>

    <script>
        jalaliDatepicker.startWatch({
            minDate: 'attr',
            maxDate: 'attr',
            autoHide: true,
        });

        document.addEventListener('DOMContentLoaded', function() {

            // Convert Persian/Arabic digits to English digits in inputs (live)
            function toEnglishDigits(str) {
                if (str === null || str === undefined) return '';
                const map = {
                    '۰': '0',
                    '۱': '1',
                    '۲': '2',
                    '۳': '3',
                    '۴': '4',
                    '۵': '5',
                    '۶': '6',
                    '۷': '7',
                    '۸': '8',
                    '۹': '9',
                    '٠': '0',
                    '١': '1',
                    '٢': '2',
                    '٣': '3',
                    '٤': '4',
                    '٥': '5',
                    '٦': '6',
                    '٧': '7',
                    '٨': '8',
                    '٩': '9'
                };
                return String(str).replace(/[۰-۹٠-٩]/g, (d) => map[d] ?? d);
            }

            function normalizeInputDigits(el) {
                if (!el || typeof el.value !== 'string') return;
                const normalized = toEnglishDigits(el.value);
                if (normalized !== el.value) el.value = normalized;
            }

            document.querySelectorAll('input.js-digit-normalize, textarea.js-digit-normalize').forEach((el) => {
                el.addEventListener('input', function() {
                    normalizeInputDigits(el);
                });
                normalizeInputDigits(el);
            });

            // Set a safe default visit_date (today in jalali format is unknown here, so send a fallback)
            // This will prevent validation errors while the UI is hidden.
            const visitHidden = document.getElementById('visit_date_hidden');
            if (visitHidden && !visitHidden.value) {
                // Fallback string; you can change it later when enabling the section
                visitHidden.value = '1403/01/01';
            }

            // Mobile edit toggle (unlock/edit + keep value in hidden field)
            const mobileInput = document.getElementById('mobile_input');
            const mobileHidden = document.getElementById('mobile_edit_hidden');
            const btnEditMobile = document.getElementById('btn_edit_mobile');

            if (btnEditMobile && mobileInput && mobileHidden) {
                btnEditMobile.addEventListener('click', function() {
                    const isDisabled = mobileInput.hasAttribute('disabled');

                    if (isDisabled) {
                        mobileInput.removeAttribute('disabled');
                        mobileInput.removeAttribute('readonly');
                        mobileInput.focus();
                        btnEditMobile.textContent = 'قفل';
                    } else {
                        mobileInput.setAttribute('disabled', 'disabled');
                        mobileInput.setAttribute('readonly', 'readonly');
                        btnEditMobile.textContent = 'ویرایش';
                    }

                    mobileHidden.value = toEnglishDigits(mobileInput.value || '');
                });

                mobileInput.addEventListener('input', function() {
                    normalizeInputDigits(mobileInput);
                    mobileHidden.value = mobileInput.value || '';
                });

                mobileHidden.value = toEnglishDigits(mobileInput.value || '');
            }

            // Preview selected images
            function showPreview(inputEl, imgSelector) {
                const imgEl = document.querySelector(imgSelector);
                const wrapEl = imgEl ? imgEl.closest('.preview-wrap') : null;

                if (!inputEl || !inputEl.files || !inputEl.files[0] || !imgEl || !wrapEl) return;

                const file = inputEl.files[0];
                if (!file.type || !file.type.startsWith('image/')) return;

                const url = URL.createObjectURL(file);
                imgEl.src = url;
                wrapEl.style.display = 'block';

                imgEl.onload = function() {
                    try {
                        URL.revokeObjectURL(url);
                    } catch (e) {}
                };
            }

            document.querySelectorAll('.js-preview-input').forEach((inputEl) => {
                inputEl.addEventListener('change', function() {
                    const target = inputEl.getAttribute('data-preview-target');
                    if (target) showPreview(inputEl, target);
                });
            });

            // Toggle UI blocks based on current provider selection
            const providerRadios = document.querySelectorAll('input[name="current_provider"]');
            const detailsWrapper = document.getElementById('current_service_details_wrapper');
            const otherProviderWrapper = document.getElementById('other_provider_name_wrapper');
            const otherProviderInput = document.getElementById('current_provider_name');

            function updateProviderUI() {
                const selected = document.querySelector('input[name="current_provider"]:checked');
                if (!selected) return;

                const value = selected.value;

                if (detailsWrapper) {
                    detailsWrapper.style.display = (value === 'none') ? 'none' : 'flex';
                }

                if (otherProviderWrapper) {
                    otherProviderWrapper.style.display = (value === 'other') ? 'block' : 'none';
                }

                if (value !== 'other' && otherProviderInput) {
                    otherProviderInput.value = otherProviderInput.value;
                }
            }

            providerRadios.forEach(radio => radio.addEventListener('change', updateProviderUI));
            updateProviderUI();

            // Toggle bank receipt uploader based on selected service payment type + render description
            // Also apply "important" style only for service id=4 (your latest condition)
            const serviceSelect = document.getElementById('service_id');
            const receiptWrapper = document.getElementById('bank_receipt_wrapper');
            const receiptInput = document.getElementById('bank_receipt_image');
            const descBox = document.getElementById('service_description_box');

            function updateServiceUI() {
                if (!serviceSelect) return;

                const opt = serviceSelect.options[serviceSelect.selectedIndex];
                const selectedServiceId = serviceSelect.value ? String(serviceSelect.value) : '';
                const paymentType = (opt && opt.dataset && opt.dataset.paymentType) ? opt.dataset.paymentType : '';
                const description = (opt && opt.dataset && opt.dataset.description) ? opt.dataset.description : '';

                if (descBox) {
                    descBox.textContent = description ? description : 'برای این سرویس توضیحی ثبت نشده است.';

                    if (selectedServiceId === '4') {
                        descBox.classList.add('is-important');
                    } else {
                        descBox.classList.remove('is-important');
                    }
                }

                const showReceipt = (paymentType === 'prepaid');
                if (receiptWrapper) {
                    receiptWrapper.style.display = showReceipt ? 'block' : 'none';
                }
                if (!showReceipt && receiptInput) {
                    receiptInput.value = '';
                    const prev = document.getElementById('preview_bank_receipt_wrap');
                    if (prev) prev.style.display = 'none';
                }
            }

            if (serviceSelect) {
                serviceSelect.addEventListener('change', updateServiceUI);
                updateServiceUI();
            }

            // Before submit: normalize all digit fields one more time
            const form = document.querySelector('form[action="{{ route('wizard.request.store') }}"]');
            if (form) {
                form.addEventListener('submit', function() {
                    document.querySelectorAll('input.js-digit-normalize, textarea.js-digit-normalize')
                        .forEach((el) => {
                            normalizeInputDigits(el);
                        });
                    if (mobileHidden && mobileInput) {
                        mobileHidden.value = toEnglishDigits(mobileInput.value || '');
                    }
                    if (visitHidden) {
                        visitHidden.value = toEnglishDigits(visitHidden.value || '');
                    }
                });
            }
        });
    </script>

</body>

</html>
