@extends('panel.layouts.master')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">مدیریت فایل‌های CSV</h5>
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
        <h6 class="mb-3">آپلود / جایگزینی CSV</h6>

        <form method="post" action="{{ route('panel.excel.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label">عنوان</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="مثلاً: منطقه ۱">
                    <div class="text-muted small mt-1">اگر عنوان تکراری باشد، فایل قبلی با فایل جدید جایگزین می‌شود.</div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label">فایل CSV</label>
                    <input type="file" name="file" class="form-control" accept=".csv,text/csv">
                    <div class="text-muted small mt-1">فقط فایل CSV تا سقف ۵ مگابایت.</div>
                </div>

                <div class="col-12 col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">ثبت</button>
                </div>
            </div>
        </form>
    </div>

    <div class="card p-3">
        <h6 class="mb-3">لیست CSVها</h6>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th style="width: 80px;">#</th>
                        <th>عنوان</th>
                        <th>مسیر فایل</th>
                        <th style="width: 140px;">وضعیت</th>
                        <th style="width: 220px;">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($csvFiles as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td class="fw-semibold">{{ $item->title }}</td>
                        <td class="small text-muted">{{ $item->path }}</td>
                        <td>
                            @if($item->is_active)
                                <span class="badge bg-success">فعال</span>
                            @else
                                <span class="badge bg-secondary">غیرفعال</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <form method="post" action="{{ route('panel.excel.toggle', $item) }}">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-primary">
                                        تغییر وضعیت
                                    </button>
                                </form>

                                <form method="post" action="{{ route('panel.excel.destroy', $item) }}" onsubmit="return confirm('آیا از حذف این CSV مطمئن هستید؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        حذف
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted">هیچ فایلی ثبت نشده است.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $csvFiles->links() }}
        </div>
    </div>

</div>
@endsection
