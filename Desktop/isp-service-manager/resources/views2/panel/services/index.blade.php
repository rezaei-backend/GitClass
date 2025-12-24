@extends('panel.layouts.master')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">سرویس‌ها</h5>
        <a class="btn btn-primary btn-sm" href="{{ route('panel.services.create') }}">افزودن سرویس</a>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>عنوان</th>
                        <th>قیمت</th>
                        <th>نوع پرداخت</th>
                        <th>وضعیت</th>
                        <th class="text-end">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($services as $s)
                        @php
                            $types = \App\Models\Service::paymentTypes();
                            $pt = $s->payment_type ? ($types[$s->payment_type] ?? $s->payment_type) : '—';
                        @endphp

                        <tr>
                            <td>{{ $s->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $s->title }}</div>
                                @if($s->description)
                                    <div class="text-muted small">{{ \Illuminate\Support\Str::limit($s->description, 80) }}</div>
                                @endif
                            </td>
                            <td>
                                @if(!is_null($s->price))
                                    {{ number_format((int)$s->price) }} تومان
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $pt }}</td>
                            <td>
                                @if($s->is_active)
                                    <span class="badge bg-success">فعال</span>
                                @else
                                    <span class="badge bg-secondary">غیرفعال</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a class="btn btn-outline-primary btn-sm" href="{{ route('panel.services.edit', $s->id) }}">ویرایش</a>

                                <form class="d-inline" method="post" action="{{ route('panel.services.toggle', $s->id) }}">
                                    @csrf
                                    <button class="btn btn-outline-warning btn-sm" type="submit">
                                        {{ $s->is_active ? 'غیرفعال' : 'فعال' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted p-4">سرویسی ثبت نشده</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $services->links() }}
    </div>

</div>
@endsection
