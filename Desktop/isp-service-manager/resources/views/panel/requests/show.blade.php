@extends('panel.layouts.master')

@section('content')
    @php
        $files = [
            ['field' => 'national_card_image', 'label' => 'کارت ملی'],
            ['field' => 'bank_receipt_image', 'label' => 'فیش بانکی'],
            ['field' => 'current_panel_image', 'label' => 'تصویر پنل سرویس فعلی'],
        ];

        $imgExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $a = $request->address; // آدرس
    @endphp

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">جزئیات درخواست #{{ $request->id }}</h5>

            <div class="d-flex gap-2">
                <a class="btn btn-secondary btn-sm" href="{{ route('panel.requests.index') }}">بازگشت</a>

                <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()">چاپ</button>

                <a class="btn btn-success btn-sm" href="{{ route('panel.requests.download', $request->id) }}">
                    دانلود فایل‌ها (ZIP)
                </a>
            </div>
        </div>

        <style>
            @media print {

                .btn,
                .layout-menu,
                .layout-navbar,
                .sidebar,
                .navbar,
                .no-print {
                    display: none !important;
                }

                .card {
                    border: 1px solid #ccc !important;
                }
            }

            .kv {
                display: flex;
                gap: .5rem;
                align-items: center;
                flex-wrap: wrap;
            }

            .kv strong {
                min-width: 150px;
                display: inline-block;
            }

            .img-thumb {
                width: 100%;
                max-width: 260px;
                border-radius: 10px;
                border: 1px solid #e5e7eb;
            }
        </style>

        <div class="card p-3">
            <div class="row g-3">

                {{-- اطلاعات پایه --}}
                <div class="col-md-4 kv"><strong>تلفن ثابت:</strong> <span>{{ $request->phone }}</span></div>
                <div class="col-md-4 kv"><strong>موبایل:</strong> <span>{{ $request->mobile }}</span></div>
                <div class="col-md-4 kv"><strong>سرویس:</strong>
                    <span>{{ optional($request->service)->title ?? '—' }}</span></div>

                <div class="col-md-4 kv"><strong>نام:</strong> <span>{{ $request->first_name }}</span></div>
                <div class="col-md-4 kv"><strong>نام خانوادگی:</strong> <span>{{ $request->last_name }}</span></div>
                <div class="col-md-4 kv"><strong>نام پدر:</strong> <span>{{ $request->father_name ?? '—' }}</span></div>

                <div class="col-md-4 kv"><strong>کد ملی:</strong> <span>{{ $request->national_id }}</span></div>
                <div class="col-md-4 kv"><strong>تاریخ تولد:</strong> <span>{{ $request->birth_date ?? '—' }}</span></div>
                <div class="col-md-4 kv"><strong>تاریخ ثبت:</strong> <span>{{ $request->created_at }}</span></div>

                <div class="col-12">
                    <hr>
                </div>

                {{-- سرویس فعلی --}}
                <div class="col-md-4 kv">
                    <strong>سرویس فعلی:</strong>
                    <span>
                        @if ($request->current_provider === 'mokhaberat')
                            مخابرات
                        @elseif($request->current_provider === 'other')
                            سایر
                        @elseif($request->current_provider === 'none')
                            ندارد
                        @else
                            —
                        @endif
                    </span>
                </div>

                <div class="col-md-4 kv"><strong>نام شرکت:</strong>
                    <span>{{ $request->current_provider_name ?? '—' }}</span></div>

                <div class="col-md-4 kv">
                    <strong>بازه حضور:</strong>
                    <span>
                        @if ($request->visit_period === 'morning')
                            صبح
                        @elseif($request->visit_period === 'evening')
                            عصر
                        @else
                            —
                        @endif
                    </span>
                </div>

                <div class="col-md-4 kv"><strong>تاریخ مراجعه:</strong> <span>{{ $request->visit_date ?? '—' }}</span>
                </div>
                <div class="col-md-4 kv"><strong>روز باقی‌مانده:</strong>
                    <span>{{ $request->current_days_left ?? '—' }}</span></div>
                <div class="col-md-4 kv"><strong>حجم باقی‌مانده (MB):</strong>
                    <span>{{ $request->current_traffic_left_mb ?? '—' }}</span></div>

                <div class="col-12">
                    <hr>
                </div>

                {{-- آدرس --}}
                <div class="col-12">
                    <h6 class="mb-2">آدرس</h6>

                    @if ($a)
                        <div class="row g-2">
                            <div class="col-md-4 kv"><strong>شهر:</strong> <span>{{ $a->city ?? '—' }}</span></div>
                            <div class="col-md-4 kv"><strong>محله:</strong> <span>{{ $a->neighborhood ?? '—' }}</span>
                            </div>
                            <div class="col-md-4 kv"><strong>مجتمع:</strong> <span>{{ $a->complex ?? '—' }}</span></div>

                            <div class="col-12 kv"><strong>آدرس اصلی:</strong> <span>{{ $a->street ?? '—' }}</span></div>

                            <div class="col-md-4 kv"><strong>کوچه:</strong> <span>{{ $a->alley ?? '—' }}</span></div>
                            <div class="col-md-4 kv"><strong>فرعی:</strong> <span>{{ $a->side_street ?? '—' }}</span></div>
                            <div class="col-md-4 kv"><strong>پلاک:</strong> <span>{{ $a->house_number ?? '—' }}</span>
                            </div>

                            <div class="col-md-4 kv"><strong>طبقه:</strong> <span>{{ $a->floor ?? '—' }}</span></div>
                            <div class="col-md-4 kv"><strong>واحد:</strong> <span>{{ $a->unit ?? '—' }}</span></div>
                        </div>
                    @else
                        <div class="text-muted">آدرس ثبت نشده</div>
                    @endif
                </div>

                <div class="col-12">
                    <hr>
                </div>

                {{-- فایل‌ها --}}
                <div class="col-12">
                    <h6 class="mb-2">فایل‌ها</h6>

                    <div class="row g-3">
                        @foreach ($files as $f)
                            @php
                                $field = $f['field'];
                                $label = $f['label'];

                                $path = $request->{$field};
                                // $url = $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null;
                                $url = $path ? asset('storage/' . $path) : null;


                                $ext = $path ? strtolower(pathinfo($path, PATHINFO_EXTENSION)) : null;
                                $isImage = $ext && in_array($ext, $imgExt, true);
                            @endphp

                            <div class="col-md-4">
                                <div class="border rounded p-2 h-100">
                                    <div class="fw-semibold mb-2">{{ $label }}</div>

                                    @if ($path)
                                        <a href="{{ $url }}" target="_blank" class="d-inline-block mb-2">مشاهده /
                                            دانلود</a>

                                        @if ($isImage)
                                            <img src="{{ $url }}" class="img-thumb" alt="{{ $label }}">
                                        @else
                                            <div class="text-muted small">پیش‌نمایش ندارد</div>
                                        @endif
                                    @else
                                        <div class="text-muted">فایلی ثبت نشده</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>


            </div>
        </div>
    </div>
@endsection
