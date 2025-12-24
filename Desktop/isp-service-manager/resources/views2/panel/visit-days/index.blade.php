@extends('panel.layouts.master')

@section('content')
<div class="container-fluid">

    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="mb-0">تنظیم روزهای مراجعه</h4>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="row g-3">

        {{-- کارت فعال/غیرفعال --}}
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">وضعیت نمایش در فرم کاربران</h6>

                    <form method="post" action="{{ route('panel.visit_days.toggle') }}">
                        @csrf

                        <div class="d-flex align-items-center gap-3">
                            <select name="enabled" class="form-select" style="max-width: 220px;">
                                <option value="1" @selected($enabled)>فعال (نمایش داده شود)</option>
                                <option value="0" @selected(!$enabled)>غیرفعال (نمایش داده نشود)</option>
                            </select>

                            <button class="btn btn-primary">ذخیره</button>
                        </div>

                        <div class="text-muted small mt-2">
                            اگر غیرفعال باشد، بخش «روز مراجعه» در فرم کاربران نمایش داده نمی‌شود و اجباری هم نیست.
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- کارت افزودن روز --}}
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">افزودن روز مراجعه</h6>

                    <form method="post" action="{{ route('panel.visit_days.store') }}">
                        @csrf

                        <div class="row g-2 align-items-end">
                            <div class="col-8">
                                <label class="form-label">عنوان روز (مثال: 2 شهریور یا 1404/06/02)</label>
                                <input type="text" name="label" class="form-control" value="{{ old('label') }}" placeholder="مثلاً: 2 شهریور">
                                @error('label')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-4">
                                <button class="btn btn-success w-100">افزودن</button>
                            </div>
                        </div>

                        <div class="text-muted small mt-2">
                            هر تعداد روز خواستید می‌توانید اضافه کنید. روز تکراری اضافه نمی‌شود.
                        </div>
                    </form>

                </div>
            </div>
        </div>

        {{-- لیست روزها --}}
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">لیست روزهای ثبت‌شده</h6>

                    @if($days->isEmpty())
                        <div class="text-muted">هنوز روزی ثبت نشده است.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th style="width:80px;">#</th>
                                        <th>روز مراجعه</th>
                                        <th style="width:160px;">عملیات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($days as $i => $d)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td class="fw-semibold">{{ $d->label }}</td>
                                            <td>
                                                <form method="post" action="{{ route('panel.visit_days.destroy', $d) }}"
                                                      onsubmit="return confirm('حذف شود؟')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger">حذف</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="text-muted small mt-2">
                        ترتیب نمایش فعلاً بر اساس زمان ثبت است. اگر خواستی، در مرحله بعد قابلیت مرتب‌سازی (drag/drop) هم اضافه می‌کنیم.
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
