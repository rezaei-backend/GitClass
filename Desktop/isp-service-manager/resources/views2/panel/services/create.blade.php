@extends('panel.layouts.master')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">افزودن سرویس</h5>
        <a class="btn btn-secondary btn-sm" href="{{ route('panel.services.index') }}">بازگشت</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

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
        <form method="post" action="{{ route('panel.services.store') }}" novalidate>
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required">عنوان سرویس</label>
                    <input type="text" name="title" class="form-control"
                           value="{{ old('title') }}" required maxlength="255">
                    @error('title') <div class="small text-danger mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label required">قیمت (تومان)</label>
                    {{-- چون VARCHAR شده، بهتره text باشه تا 250,000 هم قابل ورود باشه --}}
                    <input type="text" name="price" class="form-control"
                           value="{{ old('price') }}" required placeholder="مثال: 250000 یا 250,000">
                    @error('price') <div class="small text-danger mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label required">نوع پرداخت</label>
                    <select name="payment_type" class="form-select" required>
                        <option value="" disabled {{ old('payment_type') ? '' : 'selected' }}>انتخاب کنید...</option>
                        @foreach(\App\Models\Service::paymentTypes() as $key => $label)
                            <option value="{{ $key }}" {{ old('payment_type') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('payment_type') <div class="small text-danger mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                               {{ old('is_active', 1) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">فعال باشد</label>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label required">توضیحات</label>
                    <textarea name="description" class="form-control" rows="4" required
                              placeholder="توضیحات سرویس...">{{ old('description') }}</textarea>
                    @error('description') <div class="small text-danger mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mt-3">
                <button class="btn btn-primary">ثبت سرویس</button>
            </div>
        </form>
    </div>

</div>
@endsection
