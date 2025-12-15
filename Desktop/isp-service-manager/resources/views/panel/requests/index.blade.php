@extends('panel.layouts.master')

@section('content')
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
                        <td>{{ $r->status }}</td>
                        <td>{{ $r->created_at }}</td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="{{ route('panel.requests.show', $r) }}">مشاهده</a>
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
