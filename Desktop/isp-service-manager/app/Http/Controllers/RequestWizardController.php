<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\CustomerRequest;
use App\Models\CsvFile;
use App\Models\Service;
use App\Models\VisitDay;
use Illuminate\Http\Request;

class RequestWizardController extends Controller
{
    public function showPhoneForm()
    {
        return view('wizard.phone');
    }

    public function handlePhoneForm(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['required', 'digits:10'],
        ], [
            'phone.required' => 'لطفاً شماره تلفن ثابت را وارد کنید.',
            'phone.digits'   => 'شماره تلفن ثابت باید ۱۰ رقم باشد.',
        ]);

        $inputPhone = $validated['phone'];

        $csvFiles = CsvFile::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'path', 'title']);

        if ($csvFiles->isEmpty()) {
            return back()->withErrors([
                'phone' => 'هیچ فایل CSV فعالی در سیستم ثبت نشده است.',
            ])->withInput();
        }

        $match = $this->findPhoneInCsvFiles($inputPhone, $csvFiles);

        if (!$match) {
            return back()
                ->withErrors(['phone' => 'این شماره شامل طرح نمی‌شود یا در لیست مجاز نیست.'])
                ->withInput();
        }

        $existing = CustomerRequest::query()
            ->where('phone', $match['phone'])
            ->latest('id')
            ->first();

        if ($existing && $existing->status === 'done') {
            return back()
                ->withErrors(['phone' => 'عدم امکان ادامه بدلیل ثبت سرویس'])
                ->withInput();
        }

        if ($existing && in_array($existing->status, ['new', 'in_review', 'processing'], true)) {
            session()->flash(
                'phone_warning',
                'برای این شماره، قبلاً یک درخواست ثبت شده است. اگر دوباره فرم را تکمیل کنید، اطلاعات جدید شما جایگزین اطلاعات قبلی شده و درخواست به‌روز‌رسانی می‌شود.'
            );
        }

        session([
            'eligible_phone'        => $match['phone'],
            'csv_file_id'           => $match['csv_file_id'],
            'expected_mobile'       => $match['mobile'],
            'expected_mobile_last3' => $match['mobile'] ? substr($match['mobile'], -3) : null,
        ]);

        return redirect()->route('wizard.mobile');
    }

    public function showMobileForm()
    {
        if (!session()->has('eligible_phone') || !session()->has('csv_file_id')) {
            return redirect()->route('wizard.phone');
        }

        return view('wizard.mobile');
    }

    // public function submitMobile(Request $request)
    // {
    //     if (!session()->has('eligible_phone') || !session()->has('csv_file_id')) {
    //         return redirect()->route('wizard.phone');
    //     }

    //     $data = $request->validate([
    //         'mobile' => ['required', 'regex:/^09[0-9]{9}$/'],
    //     ], [
    //         'mobile.required' => 'لطفاً شماره موبایل را وارد کنید.',
    //         'mobile.regex'    => 'شماره موبایل نامعتبر است.',
    //     ]);

    //     $inputMobile = $data['mobile'];
    //     $expectedMobile = session('expected_mobile');

    //     if ($expectedMobile) {
    //         if ($this->digitsOnly((string) $expectedMobile) !== $this->digitsOnly((string) $inputMobile)) {
    //             return back()
    //                 ->withErrors(['mobile' => 'شماره موبایل وارد شده با اطلاعات ثبت‌شده مطابقت ندارد.'])
    //                 ->withInput();
    //         }
    //     }

    //     session([
    //         'verified_mobile' => $inputMobile,
    //     ]);

    //     return redirect()->route('wizard.request');
    // }

    public function submitMobile(Request $request)
{
    if (!session()->has('eligible_phone') || !session()->has('csv_file_id')) {
        return redirect()->route('wizard.phone');
    }

    $data = $request->validate([
        'mobile' => ['required', 'regex:/^09[0-9]{9}$/'],
    ], [
        'mobile.required' => 'لطفاً شماره موبایل را وارد کنید.',
        'mobile.regex'    => 'شماره موبایل نامعتبر است.',
    ]);

    session([
        'verified_mobile' => $data['mobile'],
    ]);

    return redirect()->route('wizard.request');
}


    public function showRequestForm()
    {
        if (!session()->has('eligible_phone') || !session()->has('verified_mobile') || !session()->has('csv_file_id')) {
            return redirect()->route('wizard.phone');
        }

        $services = Service::where('is_active', true)->get();

        $csvFileId = (int) session('csv_file_id');

        $visitDays = VisitDay::query()
            ->where('csv_file_id', $csvFileId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'label']);

        $a = random_int(1, 9);
        $b = random_int(1, 9);
        session(['captcha_result' => $a + $b]);

        return view('wizard.request-form', [
            'services'   => $services,
            'visitDays'  => $visitDays,
            'phone'      => session('eligible_phone'),
            'mobile'     => session('verified_mobile'),
            'captcha_a'  => $a,
            'captcha_b'  => $b,
        ]);
    }

    public function storeRequest(Request $request)
    {
        if (!session()->has('eligible_phone') || !session()->has('verified_mobile') || !session()->has('csv_file_id')) {
            return redirect()->route('wizard.phone');
        }

        $request->validate([
            'captcha' => ['required', 'numeric'],
        ], [
            'captcha.required' => 'لطفاً مقدار کپچا را وارد کنید.',
            'captcha.numeric'  => 'کپچا باید عدد باشد.',
        ]);

        if ((int) $request->input('captcha') !== (int) session('captcha_result')) {
            return back()
                ->withErrors(['captcha' => 'کپچا اشتباه وارد شده است. دوباره تلاش کنید.'])
                ->withInput();
        }

        $csvFileId = (int) session('csv_file_id');

        $data = $request->validate([
            'first_name'              => 'required|string|max:50',
            'last_name'               => 'required|string|max:50',
            'father_name'             => 'nullable|string|max:50',
            'national_id'             => 'required|digits:10',
            'birth_date'              => 'nullable|string',

            'city'         => 'nullable|string|max:255',
            'neighborhood' => 'nullable|string',
            'complex'      => 'nullable|string',
            'street'       => 'required|string',
            'alley'        => 'required|string',
            'side_street'  => 'nullable|string',
            'house_number' => 'required|string|max:255',
            'floor'        => 'nullable|string|max:255',
            'unit'         => 'nullable|string|max:255',

            'postal_code'             => 'nullable|digits:10',
            'service_id'              => 'required|exists:services,id',

            'current_provider'        => 'required|in:mokhaberat,other,none',
            'current_provider_name'   => 'required_if:current_provider,other|nullable|string|max:100',

            'current_days_left'       => 'nullable|integer|min:1|max:365',
            'current_traffic_left_mb' => 'nullable|integer|min:0',

            'visit_date'              => 'required|string|max:100',
            'visit_period'            => 'required|in:morning,evening',

            'national_card_image'     => 'required|image|max:4096',
            'bank_receipt_image'      => 'nullable|image|max:4096',
            'current_panel_image'     => 'nullable|image|max:4096',
        ], [
            'first_name.required'  => 'لطفاً نام را وارد کنید.',
            'last_name.required'   => 'لطفاً نام خانوادگی را وارد کنید.',
            'national_id.required' => 'کد ملی الزامی است.',
            'national_id.digits'   => 'کد ملی باید ۱۰ رقم باشد.',
            'street.required'      => 'آدرس را وارد کنید.',
            'service_id.required'  => 'انتخاب سرویس الزامی است.',
            'service_id.exists'    => 'سرویس انتخاب‌شده نامعتبر است.',
            'current_provider.required' => 'لطفاً سرویس‌دهنده فعلی را مشخص کنید.',
            'current_provider_name.required_if' => 'لطفاً نام شرکت ارائه‌دهنده را وارد کنید.',
            'visit_date.required'  => 'روز مراجعه را انتخاب کنید.',
            'visit_period.required'=> 'لطفاً بازه زمانی را انتخاب کنید.',
            'alley.required'        => 'وارد کردن کوچه الزامی است.',
            'house_number.required' => 'وارد کردن پلاک الزامی است.',
            'national_card_image.required' => 'آپلود تصویر کارت ملی الزامی است.',
            'national_card_image.image'    => 'فایل کارت ملی باید تصویر باشد.',
        ]);

        $validVisit = VisitDay::query()
            ->where('csv_file_id', $csvFileId)
            ->where('is_active', true)
            ->where('label', $data['visit_date'])
            ->exists();

        if (!$validVisit) {
            return back()
                ->withErrors(['visit_date' => 'روز مراجعه انتخاب‌شده معتبر نیست.'])
                ->withInput();
        }

        if (($data['current_provider'] ?? null) === 'none') {
            $data['current_days_left'] = null;
            $data['current_traffic_left_mb'] = null;
        }

        if (($data['current_provider'] ?? null) !== 'other') {
            $data['current_provider_name'] = null;
        }

        $data['csv_file_id'] = $csvFileId;
        $data['phone']  = session('eligible_phone');
        $data['mobile'] = session('verified_mobile');

        $data['submit_ip']         = $request->ip();
        $data['submit_user_agent'] = $request->userAgent();
        $data['status']            = 'new';
        $data['is_seen']           = false;

        $service = Service::query()->select('id', 'payment_type')->findOrFail($data['service_id']);

        $address = Address::create([
            'city'         => $data['city'] ?? null,
            'street'       => $data['street'],
            'neighborhood' => $data['neighborhood'] ?? null,
            'alley'        => $data['alley'] ?? null,
            'side_street'  => $data['side_street'] ?? null,
            'house_number' => $data['house_number'] ?? null,
            'floor'        => $data['floor'] ?? null,
            'unit'         => $data['unit'] ?? null,
            'complex'      => $data['complex'] ?? null,
        ]);

        $data['address_id'] = $address->id;

        unset(
            $data['city'],
            $data['street'],
            $data['neighborhood'],
            $data['alley'],
            $data['side_street'],
            $data['house_number'],
            $data['floor'],
            $data['unit'],
            $data['complex']
        );

        $phoneDir = 'requests/' . $data['phone'];

        $data['national_card_image'] = $this->storeToPublicHtml($request, 'national_card_image', $phoneDir);

        $data['bank_receipt_image'] = (($service->payment_type ?? null) === 'prepaid')
            ? $this->storeToPublicHtml($request, 'bank_receipt_image', $phoneDir)
            : null;

        if (($data['current_provider'] ?? null) !== 'none') {
            $data['current_panel_image'] = $this->storeToPublicHtml($request, 'current_panel_image', $phoneDir);
        } else {
            $data['current_panel_image'] = null;
        }

        $customerRequest = CustomerRequest::create($data);

        $customerRequest->load('address');
        $csvContent = $this->makeUtf8BomCsv($customerRequest);

        $csvAbsDir = $this->publicHtmlPath('storage/' . trim($phoneDir, '/'));
        if (!is_dir($csvAbsDir)) {
            @mkdir($csvAbsDir, 0755, true);
        }
        @file_put_contents($csvAbsDir . '/info.csv', $csvContent);

        session()->forget([
            'eligible_phone',
            'verified_mobile',
            'captcha_result',
            'expected_mobile',
            'expected_mobile_last3',
            'csv_file_id',
        ]);

        return redirect()
            ->route('wizard.phone')
            ->with('status', 'درخواست شما با موفقیت ثبت شد.');
    }

    private function findPhoneInCsvFiles(string $inputPhone, $csvFiles): ?array
    {
        foreach ($csvFiles as $csvFile) {
            // $absPath = storage_path('app/' . ltrim((string) $csvFile->path, '/'));
            $absPath = storage_path('app/private/' . ltrim((string) $csvFile->path, '/'));



            if (!is_file($absPath)) {
                continue;
            }

            $handle = fopen($absPath, 'r');
            if ($handle === false) {
                continue;
            }

            $header = fgetcsv($handle, 0, ',');
            if ($header === false) {
                fclose($handle);
                continue;
            }

            $phoneColumnIndex  = null;
            $mobileColumnIndex = null;

            foreach ($header as $index => $title) {
                $t = $this->cleanCsvHeader($title);
                if ($t === 'شماره تلفن') $phoneColumnIndex = $index;
                if ($t === 'موبایل' || $t === 'شماره موبایل' || $t === 'تلفن همراه') $mobileColumnIndex = $index;
            }

            if ($phoneColumnIndex === null) {
                fclose($handle);
                continue;
            }

            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                if (!isset($row[$phoneColumnIndex])) continue;

                $phoneValue = $this->digitsOnly((string) $row[$phoneColumnIndex]);

                if ($phoneValue === $inputPhone) {
                    $mobileValue = null;

                    if ($mobileColumnIndex !== null && isset($row[$mobileColumnIndex])) {
                        $m = $this->digitsOnly((string) $row[$mobileColumnIndex]);
                        $mobileValue = $m !== '' ? $m : null;
                    }

                    fclose($handle);

                    return [
                        'csv_file_id' => (int) $csvFile->id,
                        'phone'       => $phoneValue,
                        'mobile'      => $mobileValue,
                    ];
                }
            }

            fclose($handle);
        }

        return null;
    }

    private function digitsOnly(string $value): string
    {
        return preg_replace('/\D+/', '', $value) ?? '';
    }

    private function storeToPublicHtml(Request $request, string $field, string $phoneDir): ?string
    {
        if (!$request->hasFile($field)) return null;

        $file = $request->file($field);
        if (!$file->isValid()) return null;

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = $field . '_' . now()->format('Ymd_His') . '_' . uniqid() . '.' . $ext;

        $absDir = $this->publicHtmlPath('storage/' . trim($phoneDir, '/'));
        if (!is_dir($absDir)) {
            @mkdir($absDir, 0755, true);
        }

        $file->move($absDir, $filename);

        return trim($phoneDir, '/') . '/' . $filename;
    }

    private function publicHtmlPath(string $relative): string
    {
        $base = env('PUBLIC_HTML_PATH');

        if (!$base || !is_dir($base)) {
            $guess = dirname(base_path()) . '/public_html';
            if (is_dir($guess)) $base = $guess;
        }

        if (!$base) {
            return public_path($relative);
        }

        return rtrim($base, '/') . '/' . ltrim($relative, '/');
    }

    private function cleanCsvHeader($s): string
    {
        $s = (string) $s;
        $s = preg_replace('/^\xEF\xBB\xBF/', '', $s);
        $s = preg_replace('/[\x{200C}\x{200D}\x{FEFF}]/u', '', $s);
        $s = trim($s);
        $s = str_replace(['ي','ك'], ['ی','ک'], $s);
        return $s;
    }

    private function makeUtf8BomCsv(CustomerRequest $r): string
    {
        $a = $r->address;

        $addressTextParts = array_filter([
            $a?->city ? "شهر: {$a->city}" : null,
            $a?->neighborhood ? "محله: {$a->neighborhood}" : null,
            $a?->complex ? "مجتمع: {$a->complex}" : null,
            $a?->street ? "آدرس: {$a->street}" : null,
            $a?->alley ? "کوچه: {$a->alley}" : null,
            $a?->side_street ? "فرعی: {$a->side_street}" : null,
            $a?->house_number ? "پلاک: {$a->house_number}" : null,
            $a?->floor ? "طبقه: {$a->floor}" : null,
            $a?->unit ? "واحد: {$a->unit}" : null,
        ]);

        $fullAddressText = implode(' | ', $addressTextParts);

        $header = [
            'id','csv_file_id','phone','mobile','first_name','last_name','father_name','national_id','birth_date',
            'address_id','address_text','postal_code','service_id','current_provider','current_provider_name',
            'current_days_left','current_traffic_left_mb','visit_date','visit_period',
            'national_card_image','bank_receipt_image','current_panel_image','created_at',
        ];

        $row = [
            $r->id,
            $r->csv_file_id,
            $r->phone,
            $r->mobile,
            $r->first_name,
            $r->last_name,
            $r->father_name,
            $r->national_id,
            $r->birth_date,
            $r->address_id,
            $fullAddressText,
            $r->postal_code,
            $r->service_id,
            $r->current_provider,
            $r->current_provider_name,
            $r->current_days_left,
            $r->current_traffic_left_mb,
            $r->visit_date,
            $r->visit_period,
            $r->national_card_image,
            $r->bank_receipt_image,
            $r->current_panel_image,
            $r->created_at,
        ];

        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, $header, ';');
        fputcsv($stream, $row, ';');

        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return "\xEF\xBB\xBF" . $csv;
    }
}
