@extends('panel.layouts.master')

@section('content')

@php
    function statusLabel($status) {
        return match($status) {
            'new'        => ['label' => 'جدید', 'class' => 'bg-secondary'],
            'in_review'  => ['label' => 'در حال بررسی', 'class' => 'bg-warning'],
            'processing' => ['label' => 'در حال انجام', 'class' => 'bg-info'],
            'done'       => ['label' => 'ثبت‌نام انجام شد', 'class' => 'bg-success'],
            'canceled'   => ['label' => 'رد شده', 'class' => 'bg-danger'],
            default      => ['label' => $status, 'class' => 'bg-light'],
        };
    }
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">لیست درخواست‌ها</h5>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>تلفن ثابت</th>
                    <th>موبایل</th>
                    <th>نام</th>
                    <th>سرویس</th>
                    <th>وضعیت</th>
                    <th>تاریخ</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($requests as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ $r->phone }}</td>
                        <td>{{ $r->mobile }}</td>
                        <td>{{ $r->first_name }} {{ $r->last_name }}</td>
                        <td>{{ optional($r->service)->title }}</td>
                        @php($s = statusLabel($r->status))
                            
                            <td>
                                <span class="badge {{ $s['class'] }}">
                                    {{ $s['label'] }}
                                </span>
                            </td>

                        <td>{{ $r->created_at }}</td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="{{ route('panel.requests.show', $r) }}">مشاهده</a>
                        </td>
                        <td class="text-nowrap">
    <a class="btn btn-sm btn-primary mb-1"
       href="{{ route('panel.requests.show', $r) }}">
        مشاهده
    </a>

    @if($r->status === 'new')
        <div class="dropdown d-inline">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                    data-bs-toggle="dropdown">
                تغییر وضعیت
            </button>

            <ul class="dropdown-menu">
                <li>
                    <form method="post"
                          action="{{ route('panel.requests.status', $r) }}">
                        @csrf
                        <input type="hidden" name="status" value="done">
                        <button class="dropdown-item text-success">
                            ✅ ثبت‌نام انجام شد
                        </button>
                    </form>
                </li>

                <li>
                    <form method="post"
                          action="{{ route('panel.requests.status', $r) }}">
                        @csrf
                        <input type="hidden" name="status" value="canceled">
                        <button class="dropdown-item text-danger">
                            ❌ رد شد
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    @endif
</td>

                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection
