@extends('panel.layouts.master')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">مدیریت روزهای مراجعه</h5>
    </div>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-2">لطفاً موارد زیر را بررسی کنید:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card p-3 mb-3">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label">انتخاب CSV (منطقه)</label>
                <form method="get" action="{{ route('panel.visit_days.index') }}">
                    <select name="csv_file_id" class="form-select" onchange="this.form.submit()">
                        @foreach($csvFiles as $csv)
                            <option value="{{ $csv->id }}" @selected(optional($selectedCsv)->id === $csv->id)>
                                {{ $csv->title }} {{ $csv->is_active ? '' : '(غیرفعال)' }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <div class="text-muted small mt-1">روزهای مراجعه برای CSV انتخاب‌شده نمایش داده می‌شود.</div>
            </div>

            <div class="col-12 col-md-7">
                @if(!$selectedCsv)
                    <div class="alert alert-warning mb-0">هیچ CSVی ثبت نشده است.</div>
                @else
                    <form method="post" action="{{ route('panel.visit_days.store') }}">
                        @csrf
                        <input type="hidden" name="csv_file_id" value="{{ $selectedCsv->id }}">

                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <label class="form-label">عنوان روز</label>
                                <input type="text" name="label" class="form-control" value="{{ old('label') }}" placeholder="مثلاً: شنبه">
                            </div>

                            <div class="col-12 col-md-3">
                                <label class="form-label">ترتیب</label>
                                <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0" max="9999">
                            </div>

                            <div class="col-12 col-md-3 d-flex align-items-end">
                                <button class="btn btn-primary w-100">افزودن</button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="card p-3">
        <h6 class="mb-3">
            لیست روزهای مراجعه
            @if($selectedCsv)
                <span class="text-muted">({{ $selectedCsv->title }})</span>
            @endif
        </h6>

        @if(!$selectedCsv)
            <div class="text-muted">ابتدا یک CSV ثبت کنید.</div>
        @else
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th style="width:80px;">#</th>
                            <th>عنوان</th>
                            <th style="width:120px;">ترتیب</th>
                            <th style="width:140px;">وضعیت</th>
                            <th style="width:220px;">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($visitDays as $day)
                        <tr>
                            <td>{{ $day->id }}</td>
                            <td class="fw-semibold">{{ $day->label }}</td>
                            <td>{{ $day->sort_order }}</td>
                            <td>
                                @if($day->is_active)
                                    <span class="badge bg-success">فعال</span>
                                @else
                                    <span class="badge bg-secondary">غیرفعال</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <form method="post" action="{{ route('panel.visit_days.toggle') }}">
                                        @csrf
                                        <input type="hidden" name="csv_file_id" value="{{ $selectedCsv->id }}">
                                        <input type="hidden" name="visit_day_id" value="{{ $day->id }}">
                                        <button class="btn btn-sm btn-outline-primary">تغییر وضعیت</button>
                                    </form>

                                    <form method="post" action="{{ route('panel.visit_days.destroy', $day) }}" onsubmit="return confirm('آیا از حذف این روز مطمئن هستید؟');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="csv_file_id" value="{{ $selectedCsv->id }}">
                                        <button class="btn btn-sm btn-outline-danger">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">موردی برای نمایش وجود ندارد.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
